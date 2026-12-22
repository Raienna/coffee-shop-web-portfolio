<?php
return [
    /*
    |--------------------------------------------------------------------------
    | Role-Based Redirects
    |--------------------------------------------------------------------------
    |
    | Define the route names for each role. When a user logs in, they will be
    | redirected to the corresponding route based on their role. If no role
    | matches, the default route will be used.
    |
    */

    'redirects' => [
        'super admin' => 'admin.dashboard', // Redirect for super admin
        'admin' => 'admin.dashboard',      // Redirect for admin
        'kitchen' => 'kitchen.orders.index', // Redirect for kitchen staff
        'bar' => 'kitchen.bar.index',      // Redirect for bar staff
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Redirect
    |--------------------------------------------------------------------------
    |
    | Define the default route name to redirect users if their role is not
    | explicitly defined in the 'redirects' array above.
    |
    */

    'default' => 'dashboard', // Default fallback route
];