<?php 
namespace App\Application\Actions;

use App\Application\Actions\Action;
use App\Application\DTOs\ActionBaseDTO;
use App\Application\Interfaces\Actions\ActionBaseInterface;
use Psr\Log\LoggerInterface;
use Psr\Http\Message\ResponseInterface as Response;

abstract class ActionBase extends Action implements ActionBaseInterface
{
    public function __construct(LoggerInterface $logger)
    {
        parent::__construct($logger);
        // $this->userRepository = $userRepository;
    }

    // public function obterParametroQuery(Request $request, string $chave, mixed $padrao = null): mixed
    // {
    //     $params = $request->getQueryParams();
    //     return $params[$chave] ?? $padrao;
    // }

    // public function obterParametroPath(Request $request, string $chave): ?string
    // {
    //     $rota = $request->getAttribute('route');
    //     $argumentos = $rota?->getArguments() ?? [];
    //     return $argumentos[$chave] ?? null;
    // }

    // public function obterTodosParametros(Request $request): array
    // {
    //     $bodyConteudo = $request->getBody()->getContents();
    //     $body = json_decode($bodyConteudo, true) ?? [];
    //     return array_merge(
    //         $request->getQueryParams(),
    //         $request->getAttributes(),
    //         $body
    //     );
    // }

    public function respostaJson(ActionBaseDTO $dados, int $status = 200): Response
    {       
        return $this->respondWithData($dados, $status);
    }
}
