<?php
namespace App\Application\Actions\Usuario;

use App\Application\Actions\ActionBase;
use Psr\Log\LoggerInterface;


abstract class UsuarioAction extends ActionBase
{
    public function __construct(LoggerInterface $logger)
    {
        parent::__construct($logger);
        // $this->userRepository = $userRepository;
    }
}
