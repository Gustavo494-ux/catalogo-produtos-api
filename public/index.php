<?php
use CatalogoProdutos\Handlers\HttpErrorHandler;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use Dotenv\Dotenv;

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$app = AppFactory::create();

$app->addRoutingMiddleware();
$app->addBodyParsingMiddleware();

$customHandler = new HttpErrorHandler($app->getCallableResolver(), $app->getResponseFactory());
$errorMiddleware = $app->addErrorMiddleware(true, true, true);
$errorMiddleware->setDefaultErrorHandler($customHandler);


// Rotas exemplo (expanda com suas)
$app->get('/', function (Request $request, Response $response) {
    phpinfo();exit;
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

$app->run();