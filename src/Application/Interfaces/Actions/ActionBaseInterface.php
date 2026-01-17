<?php
namespace App\Application\Interfaces\Actions;

use App\Application\DTOs\ActionBaseDTO;
use Psr\Http\Message\ResponseInterface as Response;

interface ActionBaseInterface{     
    // public function obterParametroQuery(string $chave, mixed $padrao = null): mixed;
    // public function obterParametroPath(string $chave): ?string;
    // public function obterTodosParametros(): array;
    public function respostaJson(ActionBaseDTO $dados, int $status = 200): Response;
}
