<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Verifactu Enabled
    |--------------------------------------------------------------------------
    |
    | Enable or disable Verifactu functionality globally
    |
    */
    'enabled' => env('VERIFACTU_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Environment
    |--------------------------------------------------------------------------
    |
    | Supported: "test", "production"
    | Test environment uses AEAT pre-production servers
    |
    */
    'environment' => env('VERIFACTU_ENV', 'test'),

    /*
    |--------------------------------------------------------------------------
    | Default Currency
    |--------------------------------------------------------------------------
    |
    | Default currency for invoices
    |
    */
    'default_currency' => 'EUR',

    /*
    |--------------------------------------------------------------------------
    | Issuer Configuration
    |--------------------------------------------------------------------------
    |
    | Default issuer information
    |
    */
    'issuer' => [
        'name' => env('VERIFACTU_ISSUER_NAME', ''),
        'vat' => env('VERIFACTU_ISSUER_VAT', ''),
        'country' => env('VERIFACTU_ISSUER_COUNTRY', 'ES'),
        'address' => env('VERIFACTU_ISSUER_ADDRESS', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | System Information
    |--------------------------------------------------------------------------
    |
    | Information about your invoicing system as required by AEAT
    |
    */
    'system' => [
        'name' => env('VERIFACTU_SYSTEM_NAME', 'LaravelVerifactu'),
        'id_sif' => env('VERIFACTU_SYSTEM_ID_SIF', '01'),
        'version' => env('VERIFACTU_SYSTEM_VERSION', '1.0'),
        'installation_number' => env('VERIFACTU_INSTALLATION_NUMBER', '001'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Certificate Configuration
    |--------------------------------------------------------------------------
    |
    | Path to your qualified electronic certificate and password
    |
    */
    'certificate' => [
        'path' => env('VERIFACTU_CERT_PATH', storage_path('app/private/cert.pem')),
        'password' => env('VERIFACTU_CERT_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | AEAT URLs
    |--------------------------------------------------------------------------
    |
    | URLs for AEAT services (test and production)
    |
    */
    'urls' => [
        'test' => [
            'qr' => 'https://prewww2.aeat.es/wlpl/TIKE-CONT/ValidarQR',
            'soap' => 'https://prewww1.aeat.es/wlpl/TIKE-CONT/ws/SistemaFacturacion',
        ],
        'production' => [
            'qr' => 'https://www2.agenciatributaria.gob.es/wlpl/TIKE-CONT/ValidarQR',
            'soap' => 'https://www1.aeat.es/wlpl/TIKE-CONT/ws/SistemaFacturacion',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Options
    |--------------------------------------------------------------------------
    |
    | Additional configuration options
    |
    */
    'options' => [
        'auto_send_to_aeat' => env('VERIFACTU_AUTO_SEND', false),
        'require_breakdowns' => env('VERIFACTU_REQUIRE_BREAKDOWNS', true),
        'prevent_deletion' => env('VERIFACTU_PREVENT_DELETION', true),
        'auto_generate_pdf' => env('VERIFACTU_AUTO_GENERATE_PDF', true),
        'auto_generate_qr' => env('VERIFACTU_AUTO_GENERATE_QR', true),
    ],
]; 