<?php
namespace CatalogoProdutos;

use CatalogoProdutos\Handlers\Handlers;
use CatalogoProdutos\Middlewars\Middlewars;
use CatalogoProdutos\Routes\Routes;
use Slim\Factory\AppFactory;
use Dotenv\Dotenv;

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$app = AppFactory::create();
$app = Handlers::configurar($app);
$app = Middlewars::configurar($app);
$app = Routes::configurar($app);

$app->run();