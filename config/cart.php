<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default tax rate
    |--------------------------------------------------------------------------
    |
    | This value is the default tax rate that will be used when calculating
    | tax for items in the shopping cart. For Nigeria, VAT is typically 7.5%
    |
    */
    'tax' => 7.5,

    /*
    |--------------------------------------------------------------------------
    | Shopping cart instance
    |--------------------------------------------------------------------------
    |
    | Default shopping cart instance name
    |
    */
    'default_instance' => 'default',

    /*
    |--------------------------------------------------------------------------
    | Default number format
    |--------------------------------------------------------------------------
    |
    | The default number format for monetary values
    |
    */
    'format' => [
        'decimals' => 2,
        'decimal_point' => '.',
        'thousand_separator' => ','
    ],
];