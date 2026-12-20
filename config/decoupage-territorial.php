<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Run the package migrations automatically
    |--------------------------------------------------------------------------
    |
    | When true, the package migrations run with your own `php artisan migrate`.
    | Set it to false if you publish the migrations to change them.
    |
    */

    'run_migrations' => true,

    /*
    |--------------------------------------------------------------------------
    | Table names
    |--------------------------------------------------------------------------
    */

    'tables' => [
        'departements' => 'departements',
        'communes' => 'communes',
        'arrondissements' => 'arrondissements',
        'quartiers' => 'quartiers',
    ],

];
