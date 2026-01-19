<?php

declare(strict_types=1);

namespace App\Domain\Usuario;

use App\Domain\Enums\PerfilUsuarioEnum;
use DateTime;
use JsonSerializable;

class Usuario implements JsonSerializable
{
    private ?int $id;

    private string $email;

    private string $senha;

    private PerfilUsuarioEnum $perfil;
    private DateTime $criado_em;
    private DateTime $atualizado_em;

    public function __construct(?int $id, 
        string $email, 
        string $senha, 
        PerfilUsuarioEnum $perfil
        )
    {
        $this->id = $id;
        $this->email = $email;
        $this->senha = $senha;
        $this->perfil = $perfil;
        $this->criado_em = new DateTime();
        $this->atualizado_em = new DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getSenha(): string
    {
        return $this->senha;
    }

    public function getPerfil(): PerfilUsuarioEnum
    {
        return $this->perfil;
    }

    public function getCriadoEm(): DateTime
    {
        return $this->criado_em;
    }

    public function getAtualizadoEm(): DateTime
    {
        return $this->atualizado_em;
    }

    #[\ReturnTypeWillChange]
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'senha' => $this->senha,
            'perfil' => $this->perfil->label(),
            'criadoEm' => $this->criado_em->format('d/m/Y h:i:s'),
            'atualizadoEm' => $this->atualizado_em->format('d/m/Y h:i:s'),
        ];
    }
}
