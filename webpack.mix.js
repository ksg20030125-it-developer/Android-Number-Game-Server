let mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js([
        'resources/assets/js/app.js',
        'public/assets/js/utils.js',
        'public/assets/js/main.js'
    ], 'public/js')
    .extract([
        'perfect-scrollbar',
        'datatables',
        'datatables.net-responsive',
        'vue',
        'sweetalert'/* 
        'jquery',
        'animate.css',
        'd3',
        'mobile-detect',
        'pnotify',*/
    ])
    
    mix.styles([
        'public/assets/icons/fuse-icon-font/style.css',
        'public/assets/vendor/fuse-html/fuse-html.min.css',
        'public/assets/css/main.css'
    ], 'public/css/all.css')
    mix.sass('resources/assets/sass/app.scss', 'public/css');

if (mix.inProduction()) {
    mix.version();
}