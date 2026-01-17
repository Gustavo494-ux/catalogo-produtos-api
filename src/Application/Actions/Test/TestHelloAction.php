<?php

declare(strict_types=1);

namespace App\Application\Actions\Test;

use App\Application\DTOs\ActionBaseDTO;
use Psr\Http\Message\ResponseInterface as Response;

class TestHelloAction extends TestAction
{
    /**
     * {@inheritdoc}
     */
    protected function action(): Response
    {
        $mensagem = 'Catalogo Produtos v1!';
        $this->logger->error($mensagem);
        return $this->respostaJson(ActionBaseDTO::sucesso($mensagem));
    }
}
