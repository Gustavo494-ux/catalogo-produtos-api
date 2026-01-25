<?php
namespace App\Domain\Usuario;


use App\Domain\Enums\PerfilUsuarioEnum;
use App\Domain\Usuario\Usuario;
use App\Domain\Usuario\UsuarioRepositoryInterface;
use Psr\Log\LoggerInterface;

class UsuarioService implements UsuarioServiceInterface{
    protected UsuarioRepositoryInterface $usuarioRepository;

    public function __construct(LoggerInterface $logger, UsuarioRepositoryInterface $usuarioRepository)
    {
        $this->usuarioRepository = $usuarioRepository;
    }

    
    public function criar(Usuario $usuario): void{
        if(!$this->hasExists($usuario)) return;
        $this->isValido($usuario);
        $usuarioPreparado = $this->prepararParaSalvar($usuario);
        $this->usuarioRepository->criar($usuarioPreparado);
    }

    
    public function hasExists(Usuario $usuario): bool{
        return true;
    }

    
    public function isValido(Usuario $usuario): bool{
        return false;
    }

    
    public function prepararParaSalvar(Usuario  $usuario):Usuario{
        return new Usuario(
            0,"","", PerfilUsuarioEnum::USUARIO
        );
    }
}