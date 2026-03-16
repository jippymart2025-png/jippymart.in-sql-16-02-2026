
// Legacy Firebase initialisation guard.
// On pages where Firebase SDK is not loaded, this becomes a no-op to avoid runtime errors.
if (typeof firebase !== 'undefined' && firebase && typeof firebase.initializeApp === 'function') {
    var firebaseConfig = {
        apiKey: $.decrypt($.cookie('XSRF-TOKEN-AK')),
        authDomain: $.decrypt($.cookie('XSRF-TOKEN-AD')),
        databaseURL: $.decrypt($.cookie('XSRF-TOKEN-DU')),
        projectId: $.decrypt($.cookie('XSRF-TOKEN-PI')),
        storageBucket: $.decrypt($.cookie('XSRF-TOKEN-SB')),
        messagingSenderId: $.decrypt($.cookie('XSRF-TOKEN-MS')),
        appId: $.decrypt($.cookie('XSRF-TOKEN-AI')),
        measurementId: $.decrypt($.cookie('XSRF-TOKEN-MI'))
    };

    firebase.initializeApp(firebaseConfig);
}