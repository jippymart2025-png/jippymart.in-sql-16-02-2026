<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\VendorUsers;
use App\Models\User;

class DeliveryAddressController extends Controller
{
    public function __construct()
    {
        if (!isset($_COOKIE['address_name'])) {
            \Redirect::to('set-location')->send();
        }

        $this->middleware('auth');
    }

    public function index()
    {
        [$userId, $shippingAddresses] = $this->getCurrentUserAddresses();

        return view('delivery_address.index', [
            'userId'            => $userId,
            'shippingAddresses' => $shippingAddresses,
        ]);
    }

    /**
     * Save or update a shipping address (MySQL-backed, replaces Firebase).
     */
    public function save(Request $request)
    {
        $request->validate([
            'address'   => 'required|string|max:255',
            'locality'  => 'required|string|max:255',
            'landmark'  => 'nullable|string|max:255',
            'save_as'   => 'required|string|max:50',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'id'        => 'nullable|string|max:191',
        ]);

        [$userModel, $shipping] = $this->getCurrentUserModelAndAddresses();

        $id = $request->input('id');
        if (!$id) {
            // Create new address
            $id = 'ADR' . strtoupper(uniqid());
        }

        $addressData = [
            'address'   => $request->input('address'),
            'addressAs' => $request->input('save_as'),
            'id'        => $id,
            'isDefault' => false,
            'landmark'  => $request->input('landmark'),
            'locality'  => $request->input('locality'),
            'location'  => [
                'latitude'  => (float) $request->input('latitude'),
                'longitude' => (float) $request->input('longitude'),
            ],
        ];

        // If no addresses yet, first one becomes default
        if (empty($shipping)) {
            $addressData['isDefault'] = true;
            $shipping[] = $addressData;
        } else {
            $found = false;
            foreach ($shipping as $idx => $addr) {
                if (isset($addr['id']) && (string) $addr['id'] === (string) $id) {
                    // Preserve default flag on edit
                    $addressData['isDefault'] = !empty($addr['isDefault']);
                    $shipping[$idx] = $addressData;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $shipping[] = $addressData;
            }
        }

        $this->persistShippingAddresses($userModel, $shipping);

        return response()->json([
            'success'   => true,
            'addresses' => $shipping,
        ]);
    }

    /**
     * Mark a shipping address as default.
     */
    public function markDefault(Request $request)
    {
        $request->validate([
            'id' => 'required|string|max:191',
        ]);

        [$userModel, $shipping] = $this->getCurrentUserModelAndAddresses();

        $targetId = $request->input('id');
        $found = false;

        foreach ($shipping as $idx => $addr) {
            if (isset($addr['id']) && (string) $addr['id'] === (string) $targetId) {
                $shipping[$idx]['isDefault'] = true;
                $found = true;
            } else {
                $shipping[$idx]['isDefault'] = false;
            }
        }

        if (!$found) {
            return response()->json([
                'success' => false,
                'message' => 'Address not found',
            ], 404);
        }

        $this->persistShippingAddresses($userModel, $shipping);

        return response()->json([
            'success'   => true,
            'addresses' => $shipping,
        ]);
    }

    /**
     * Delete a shipping address.
     */
    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|string|max:191',
        ]);

        [$userModel, $shipping] = $this->getCurrentUserModelAndAddresses();

        $targetId = $request->input('id');
        $new = [];
        $hadDefaultDeleted = false;

        foreach ($shipping as $addr) {
            if (!isset($addr['id']) || (string) $addr['id'] !== (string) $targetId) {
                $new[] = $addr;
            } else {
                $hadDefaultDeleted = !empty($addr['isDefault']);
            }
        }

        // If default was deleted, ensure first remaining becomes default
        if (!empty($new)) {
            $anyDefault = false;
            foreach ($new as $addr) {
                if (!empty($addr['isDefault'])) {
                    $anyDefault = true;
                    break;
                }
            }
            if (!$anyDefault) {
                $new[0]['isDefault'] = true;
            }
        }

        $this->persistShippingAddresses($userModel, $new);

        return response()->json([
            'success'   => true,
            'addresses' => $new,
        ]);
    }

    /**
     * Helper: get current authenticated user's id and decoded addresses.
     *
     * @return array [userId, addresses]
     */
    private function getCurrentUserAddresses(): array
    {
        [$userModel, $addresses] = $this->getCurrentUserModelAndAddresses();

        if ($userModel instanceof VendorUsers) {
            $id = (string) $userModel->id;
        } else {
            $id = (string) ($userModel->id ?? Auth::id());
        }

        return [$id, $addresses];
    }

    /**
     * Helper: load VendorUsers or User model plus decoded shippingAddress array.
     *
     * @return array [model, addresses]
     */
    private function getCurrentUserModelAndAddresses(): array
    {
        $auth = Auth::user();
        if (!$auth) {
            abort(401, 'Unauthenticated');
        }

        $email = $auth->email ?? null;
        $vendorUser = $email ? VendorUsers::where('email', $email)->first() : null;

        if ($vendorUser) {
            $addresses = $this->decodeShippingAddresses($vendorUser->shippingAddress ?? null);
            return [$vendorUser, $addresses];
        }

        $user = User::find($auth->id);
        $addresses = $this->decodeShippingAddresses($user->shippingAddress ?? null ?? []);

        return [$user, $addresses];
    }

    /**
     * Decode shipping addresses from DB value.
     *
     * @param mixed $value
     * @return array
     */
    private function decodeShippingAddresses($value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    /**
     * Persist shipping addresses back to the appropriate user model.
     *
     * @param \Illuminate\Database\Eloquent\Model $model
     * @param array $addresses
     * @return void
     */
    private function persistShippingAddresses($model, array $addresses): void
    {
        // If the column is cast to array/json in the model, assigning array is fine.
        // Otherwise, JSON-encode to be safe.
        try {
            $model->shippingAddress = $addresses;
        } catch (\Throwable $e) {
            $model->shippingAddress = json_encode($addresses);
        }

        $model->save();
    }
}
