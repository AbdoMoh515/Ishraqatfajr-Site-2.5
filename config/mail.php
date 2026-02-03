<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    */
    'default' => env('MAIL_MAILER', 'failover'),

    /*
    |--------------------------------------------------------------------------
    | Mailer Configurations
    |--------------------------------------------------------------------------
    */
    'mailers' => [

        'brevo' => [
            'transport'  => 'smtp',
            'host'       => env('BREVO_HOST', 'smtp-relay.brevo.com'),
            'port'       => env('BREVO_PORT', 587),
            'encryption' => env('BREVO_ENCRYPTION', 'tls'),
            'username'   => env('BREVO_USERNAME'),
            'password'   => env('BREVO_PASSWORD'),
            'timeout'    => null,
        ],

        'mailersend' => [
            'transport'  => 'smtp',
            'host'       => env('MAILERSEND_HOST', 'smtp.mailersend.net'),
            'port'       => env('MAILERSEND_PORT', 587),
            'encryption' => env('MAILERSEND_ENCRYPTION', 'tls'),
            'username'   => env('MAILERSEND_USERNAME'),
            'password'   => env('MAILERSEND_PASSWORD'),
            'timeout'    => null,
        ],

        // The "failover" transport will try Brevo first, then MailerSend if Brevo fails.
        'failover' => [
            'transport' => 'failover',
            'mailers'   => ['brevo', 'mailersend'],
        ],

        // Optional: write emails to the log (useful for testing)
        'log' => [
            'transport' => 'log',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Global "From" Address
    |--------------------------------------------------------------------------
    */
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'no-reply@ishraqatfajr.online'),
        'name'    => env('MAIL_FROM_NAME', 'Ishraqatfajr'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Markdown Mail Settings
    |--------------------------------------------------------------------------
    */
    'markdown' => [
        'theme' => 'default',

        'paths' => [
            resource_path('views/vendor/mail'),
        ],
    ],
];

