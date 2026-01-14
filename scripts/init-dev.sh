#!/bin/bash

composer require slim/slim:"4.*"
composer require slim/psr7
composer install 
php -S 0.0.0.0:80 -t public