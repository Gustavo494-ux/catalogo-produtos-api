<?php

declare(strict_types=1);

use App\Application\Actions\User\ListUsersAction;
use App\Application\Actions\User\ViewUserAction;
use App\Application\Actions\Usuario\AtualizarUsuarioAction;
use App\Application\Actions\Usuario\CriarUsuarioAction;
use App\Application\Actions\Usuario\DeletarUsuarioAction;
use App\Application\Actions\Usuario\DestalhesUsuarioAction;
use App\Application\Actions\Usuario\ListarUsuariosAction;
use App\Application\Actions\Usuario\LoginAction;
use App\Application\Actions\Usuario\LogoutAction;
use App\Application\Actions\Usuario\RegistrarUsuarioAction;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;
use Slim\Interfaces\RouteCollectorProxyInterface as Group;

return function (App $app) {
    $app->options('/{routes:.*}', function (Request $request, Response $response) {
        // CORS Pre-Flight OPTIONS Request Handler
        return $response;
    });

    $app->group('/v1', function (Group $v1) {
        $v1->group('/publico', function (Group $publico) {
            $publico->get('/',  function (Request $request, Response $response, $args) {
                $response->getBody()->write("Hello");
                return $response;
            });
             $publico->get('/info',  function (Request $request, Response $response, $args) {
                phpinfo();
                return $response;
            });
        });

        $v1->group('/seguro', function (Group $seguro) {
            $seguro->group('/auth', function (Group $usuarios) {
                $usuarios->post('/registrar', RegistrarUsuarioAction::class);
                $usuarios->post('/LoginAction', LoginAction::class);
                $usuarios->post('/LogoutAction', LogoutAction::class);
            });

            $seguro->group('/admin', function (Group $admin) {
                $admin->group('/usuarios', function (Group $usuarios) {
                    $usuarios->get('', ListarUsuariosAction::class);
                    $usuarios->get('/{id}', DestalhesUsuarioAction::class);
                    $usuarios->post('', CriarUsuarioAction::class);
                    $usuarios->put('/{id}', AtualizarUsuarioAction::class);
                    $usuarios->delete('', DeletarUsuarioAction::class);
                });
            });
        });
    });


    $app->group('/users', function (Group $group) {
        $group->get('', ListUsersAction::class);
        $group->get('/{id}', ViewUserAction::class);
    });
};
