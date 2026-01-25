<?php

declare(strict_types=1);

namespace App\Application\Actions\Usuario;

use App\Application\Actions\Usuario\UsuarioAction;
use App\Domain\Enums\PerfilUsuarioEnum;
use App\Application\DTOs\ActionBaseDTO;
use App\Domain\Usuario\Usuario;
use Psr\Http\Message\ResponseInterface as Response;

class CriarUsuarioAction extends UsuarioAction
{
    /**
     * {@inheritdoc}
     */
    protected function action(): Response
    {
        $usuario = new Usuario(
            1,
            "email@teste.com.br",
            "Senha123@",
            PerfilUsuarioEnum::ADMIN,
        );


        $this->usuarioService->criar($usuario);

        $dados = (object) $usuario->jsonSerialize();
        return $this->respostaJson(ActionBaseDTO::sucesso("Usuário criado",$dados), 201);
        
        $this->logger->error($mensagem);
        return $this->respostaJson(ActionBaseDTO::erro($mensagem), 501);
    }
}
