<?php

declare(strict_types=1);

namespace App\Application\Actions\Usuario;

use App\Application\Actions\Usuario\UsuarioAction;
use App\Application\DTOs\ActionBaseDTO;
use Psr\Http\Message\ResponseInterface as Response;

class DestalhesUsuarioAction extends UsuarioAction
{
    /**
     * {@inheritdoc}
     */
    protected function action(): Response
    {
        $mensagem = "Action DestalhesUsuarioAction não implementada";
        $this->logger->error($mensagem);
        return $this->respostaJson(ActionBaseDTO::erro($mensagem), 501);
    }
}
