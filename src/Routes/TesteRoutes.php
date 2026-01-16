<?php

namespace CatalogoProdutos\Routes;

use Slim\App;
use Slim\Psr7\Request;
use Slim\Psr7\Response;

class TesteRoutes
{
    public static function create(App $app): App
    {
        $app->get('/', function (Request $request, Response $response) {
            phpinfo();
            exit;
            var_dump(php_ini_loaded_file(), php_ini_scanned_files());
            $response->getBody()->write(json_encode(['message' => 'API Catálogo Produtos v1.0']));
            return $response->withHeader('Content-Type', 'application/json');
        });

        $app->get('/info', function (Request $request, Response $response) {
            // phpinfo();exit;
            xdebug_info();
            return $response->withHeader('Content-Type', 'application/json');
        });

        // Rota para testar erro 500
        $app->get('/test-500', function (Request $request, Response $response) {
            // Força erro interno: divisão por zero ou memória exaurida
            $div = 1 / 0;  // RuntimeException capturada como SERVER_ERROR

            // Ou erro fatal: função inexistente
            // undefined_function();

            $response->getBody()->write('OK');
            return $response;
        });

        return $app;
    }
}
