<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Usuario;

use App\Domain\Enums\PerfilUsuarioEnum;
use App\Domain\Usuario\Usuario;
use App\Domain\Usuario\UsuarioRepositoryInterface;
use App\Infrastructure\Persistence\DatabaseConnection;
use PDO;

class UsuarioRepository implements UsuarioRepositoryInterface
{
    protected PDO $connection;
    public function __construct()
    {
        $this->connection = DatabaseConnection::getInstance()->getConnection();
    }

    public function criar(Usuario $usuario): int{
        $stmt = $this->connection->prepare("INSERT INTO usuario (email, senha_hash, perfil, created_at) "+
        "values (?,?,?,?)");

        $stmt->execute([
            $usuario->getEmail(),
            $usuario->getSenha(),
            $usuario->getPerfil(),
            $usuario->getCriadoEm()
        ]);
        return (int) $this->connection->lastInsertId();
    }

    public function lista(): array{
        return [];
    }

    public function buscarPorId(int $id): Usuario{
        return new Usuario(1,"email","senha", PerfilUsuarioEnum::ADMIN);
    }

    public function atualizar(int $id, Usuario $usuario): void{

    }

    public function deletarPorId(int $id): void{

    }
}
