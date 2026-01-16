<?php

namespace CatalogoProdutos\Routes;

use Slim\App;

class Routes {    
    public static function configurar(App $app) {
        $app = TesteRoutes::create($app);
        return $app;
    }
}