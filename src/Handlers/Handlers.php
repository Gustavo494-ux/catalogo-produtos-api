<?php
namespace CatalogoProdutos\Handlers;

use CatalogoProdutos\Handlers\HttpErrorHandler;
use Slim\App;

class Handlers
{
    public static function configurar(App $app): App
    {
        $customHandler = new HttpErrorHandler($app->getCallableResolver(), $app->getResponseFactory());
        $errorMiddleware = $app->addErrorMiddleware(true, true, true);
        $errorMiddleware->setDefaultErrorHandler($customHandler);
        return $app;
    }
}
