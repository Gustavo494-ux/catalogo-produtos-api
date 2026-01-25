<?php

declare(strict_types=1);

namespace App\Domain\Usuario;

use App\Domain\User\UserNotFoundException;
use App\Domain\Usuario\Usuario;

interface UsuarioRepositoryInterface
{

    /**
     * @param Usuario $usuario
     */
    public function criar(Usuario $usuario): int;

    /**
     * @return Usuario[]
     */
    public function lista(): array;

    /**
     * @param int $id
     * @return Usuario
     * @throws UserNotFoundException
     */
    public function buscarPorId(int $id): Usuario;

    /**
     * @param int $id
     * @param Usuario $usuario
     */
    public function atualizar(int $id, Usuario $usuario): void;

    /**
     * @param int $id
     */

    public function deletarPorId(int $id): void;
}
