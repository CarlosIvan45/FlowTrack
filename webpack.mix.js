const mix = require('laravel-mix');

/*
|--------------------------------------------------------------------------
| Mix Asset Management
|--------------------------------------------------------------------------
*/

mix.styles([
    'resources/css/style.css',
    'resources/css/sidebar.css',
    'resources/css/dashboardusers.css',
    'resources/css/qrcodes.css',
    'resources/css/reports.css',
], 'public/css/flowtrack.css');


mix.js([
    'resources/js/app.js',
    'resources/js/login.js',
    'resources/js/register.js',
    'resources/js/forgot-password.js',
    'resources/js/reset-password.js',
    'resources/js/dashboard.js',
    'resources/js/dashboardusers.js',
    'resources/js/qrcodes.js',
    'resources/js/reports.js',
], 'public/js/flowtrack.js'); 

mix.copy('resources/img/FlowTrack.png', 'public/img/FlowTrack.png');

// Es crucial mantener el versionado para cache-busting
mix.version();