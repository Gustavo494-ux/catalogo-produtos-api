<?php
namespace App\Application\Actions\Usuario;

use App\Application\Actions\ActionBase;
use App\Domain\Usuario\UsuarioServiceInterface;
use Psr\Log\LoggerInterface;

abstract class UsuarioAction extends ActionBase
{   
    protected UsuarioServiceInterface $usuarioService;
    public function __construct(LoggerInterface $logger, UsuarioServiceInterface $usuarioService)
    {
        parent::__construct($logger);
        $this->usuarioService = $usuarioService;
    }
}
