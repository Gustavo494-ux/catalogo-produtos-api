<?php

namespace App\Domain\Usuario;

interface UsuarioServiceInterface {
    /**
     * @param Usuario $usuario
     */
    public function criar(Usuario $usuario): void;

    /**
     * Verifica se o usuário já existe
     * @param Usuario $usuario
     * @return bool
     */
    public function hasExists(Usuario $usuario): bool;

    /**
     * @param Usuario $usuario
     * @return bool
     */
    public function isValido(Usuario $usuario): bool;

    /**
     * Prepara o usuário para 
     * @param Usuario $usuario
     * @return Usuario
     */
    public function prepararParaSalvar(Usuario  $usuario):Usuario;
}