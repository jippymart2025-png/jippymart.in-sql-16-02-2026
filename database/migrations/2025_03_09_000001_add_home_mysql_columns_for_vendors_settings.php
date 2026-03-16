<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations - ensure tables/columns exist for home page MySQL migration from Firebase.
     */
    public function up(): void
    {
        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('document_name')->unique();
                $table->json('fields')->nullable();
            });
        }

        if (Schema::hasTable('vendors')) {
            if (!Schema::hasColumn('vendors', 'working_hours')) {
                Schema::table('vendors', function (Blueprint $table) {
                    $table->json('working_hours')->nullable();
                });
            }
            if (!Schema::hasColumn('vendors', 'restaurant_slug')) {
                Schema::table('vendors', function (Blueprint $table) {
                    $table->string('restaurant_slug')->nullable();
                });
            }
            if (!Schema::hasColumn('vendors', 'zone_slug')) {
                Schema::table('vendors', function (Blueprint $table) {
                    $table->string('zone_slug')->nullable();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('vendors')) {
            $cols = ['working_hours', 'restaurant_slug', 'zone_slug'];
            foreach ($cols as $c) {
                if (Schema::hasColumn('vendors', $c)) {
                    Schema::table('vendors', function (Blueprint $table) use ($c) {
                        $table->dropColumn($c);
                    });
                }
            }
        }
        // Do not drop settings - may be used elsewhere
    }
};
