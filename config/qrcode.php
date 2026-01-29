<?php

return [

    /*
    |--------------------------------------------------------------------------
    | QR Code Driver
    |--------------------------------------------------------------------------
    |
    | This option controls the default QR Code driver that will be used by
    | the QrCode facade. Supported drivers: "gd", "imagick"
    |
    */

    'driver' => env('QRCODE_DRIVER', 'gd'), // PENTING: Setel default ke 'gd'

    /*
    |--------------------------------------------------------------------------
    | Image Manipulator Driver
    |--------------------------------------------------------------------------
    |
    | This option controls the default image manipulator driver that will be
    | used by the QrCode facade. Supported drivers: "gd", "imagick"
    |
    */

    'image_manipulator' => env('QRCODE_MANIPULATOR', 'gd'), // PENTING: Setel default ke 'gd'

    // ... konfigurasi lainnya (bisa dikosongkan/dibiarkan default jika tidak tahu)
];
