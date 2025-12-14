<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Commission Rate
    |--------------------------------------------------------------------------
    |
    | The commission rate applied to trades. Default is 1.5% (0.015).
    |
    */
    'commission_rate' => env('TRADING_COMMISSION_RATE', '0.015'),

    /*
    |--------------------------------------------------------------------------
    | Supported Symbols
    |--------------------------------------------------------------------------
    |
    | List of trading symbols supported by the platform.
    |
    */
    'symbols' => ['BTC', 'ETH'],

    /*
    |--------------------------------------------------------------------------
    | Decimal Precision
    |--------------------------------------------------------------------------
    |
    | Number of decimal places for price and amount calculations.
    |
    */
    'precision' => 8,
];
