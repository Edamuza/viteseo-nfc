<?php

/*
|--------------------------------------------------------------------------
| Apple Wallet passes
|--------------------------------------------------------------------------
| A card's "Add to Apple Wallet" pass is signed with ViteSEO's own Pass Type
| ID certificate from the Apple Developer Program. Until all four values
| below are set and both files are readable, the feature stays switched off:
| no button is shown and the .pkpass route answers 404.
|
| Setup (once):
|  1. developer.apple.com > Certificates, IDs & Profiles > Identifiers >
|     Pass Type IDs: register one, e.g. pass.ph.viteseo.nfc.
|  2. Create a "Pass Type ID Certificate" for it; download and install it,
|     then export it from Keychain as a .p12.
|  3. Convert to PEM (OpenSSL 3 needs -legacy for Keychain exports):
|       openssl pkcs12 -legacy -in pass.p12 -clcerts -nokeys -out pass-cert.pem
|       openssl pkcs12 -legacy -in pass.p12 -nocerts -nodes  -out pass-key.pem
|  4. Download Apple's WWDR intermediate (G4) and convert it:
|       openssl x509 -inform der -in AppleWWDRCAG4.cer -out wwdr.pem
|  5. Put the three PEM files outside the web root (e.g. storage/app/wallet/,
|     chmod 600) and set the variables below in .env.
*/

return [

    'pass_type_id' => env('WALLET_PASS_TYPE_ID'),

    'team_id' => env('WALLET_TEAM_ID'),

    // Path to the Pass Type ID certificate (PEM).
    'certificate' => env('WALLET_CERTIFICATE'),

    // Path to its private key (PEM), and the key's password if it has one.
    'key' => env('WALLET_KEY'),
    'key_password' => env('WALLET_KEY_PASSWORD'),

    // Path to Apple's WWDR intermediate certificate (PEM).
    'wwdr' => env('WALLET_WWDR_CERTIFICATE'),

    'organization' => env('WALLET_ORGANIZATION', 'ViteSEO'),

];
