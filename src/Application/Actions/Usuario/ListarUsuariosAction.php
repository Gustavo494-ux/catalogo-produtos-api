<?php

declare(strict_types=1);

namespace App\Application\Actions\Usuario;

use App\Application\Actions\Usuario\UsuarioAction;
use App\Application\DTOs\ActionBaseDTO;
use Psr\Http\Message\ResponseInterface as Response;

class ListarUsuariosAction extends UsuarioAction
{
    /**
     * {@inheritdoc}
     */
    protected function action(): Response
    {
        $this->logger->error("Action ListarUsuariosAction não implementada");
        return $this->respostaJson(ActionBaseDTO::erro("Action ListarUsuariosAction não implementada"), 501);
    }
}
