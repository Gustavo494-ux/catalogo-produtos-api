<?php 
namespace CatalogoProdutos\Middlewars;

use Slim\App;
class Middlewars {
    public static function configurar(App $app): App{
        $app->addRoutingMiddleware();
        $app->addBodyParsingMiddleware();
        return $app;
    }
}
