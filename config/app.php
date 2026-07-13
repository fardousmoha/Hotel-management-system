<?php

declare(strict_types=1);

return [
    'name'           => 'Hotel Management System',
    'url'            => 'http://localhost/Hotel%20management',
    'timezone'       => 'Asia/Riyadh',
    'locale'         => 'en',
    'currency'       => 'USD',
    'currency_symbol'=> '$',
    'tax_rate'       => 15.00,
    'session_lifetime' => 7200,
    'remember_days'  => 30,
    'upload_max_size'=> 5242880, // 5MB
    'allowed_images' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
    'per_page'       => 15,
    'debug'          => true,
];
