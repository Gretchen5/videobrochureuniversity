// webpack.mix.js

let mix = require('laravel-mix');


mix.js('src/js/app.js', 'js')
.sass('src/scss/app.scss', 'css')
.setPublicPath('dist')
.copy('node_modules/slick-carousel/slick/slick.min.js', 'dist/js/slick.min.js') // Copy Slick Carousel JS file
.copy('node_modules/slick-carousel/slick/slick.css', 'dist/css/slick.css'); // Copy Slick Carousel CSS file


