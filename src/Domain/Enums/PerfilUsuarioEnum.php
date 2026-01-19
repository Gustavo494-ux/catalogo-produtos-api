<?php
namespace App\Domain\Enums;

enum PerfilUsuarioEnum: string {
    case ADMIN = 'admin';
    case USUARIO = 'usuario';

    public function label(): string {
        return match($this) {
            self::ADMIN => 'Administrador',
            self::USUARIO => 'Usuário',
        };
    }
}