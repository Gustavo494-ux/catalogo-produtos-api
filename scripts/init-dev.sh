#!/bin/bash

# composer require slim/slim:"4.*"
composer require slim/psr7
composer install 
composer dump-autoload -o
# php -S 0.0.0.0:80 -t public
sleep infinity