#!/bin/bash

cp -a vendor/almasaeed2010/adminlte/dist/css/* ../modules/adminui/www/adminlte-assets/css/
cp -a vendor/almasaeed2010/adminlte/dist/js/* ../modules/adminui/www/adminlte-assets/js/
cp -a vendor/almasaeed2010/adminlte/dist/assets/* ../modules/adminui/www/adminlte-assets/assets/
cp -a vendor/twbs/bootstrap-icons/font/* ../modules/adminui/www/adminlte-assets/bootstrap-icons/

wget https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js
mv overlayscrollbars.browser.es6.min.js ../modules/adminui/www/adminlte-assets/
wget https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js
mv popper.min.js ../modules/adminui/www/adminlte-assets/
wget https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js
mv bootstrap.min.js ../modules/adminui/www/adminlte-assets/

