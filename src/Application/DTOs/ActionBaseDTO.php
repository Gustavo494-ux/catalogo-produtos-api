<?php

namespace App\Application\DTOs;

class ActionBaseDTO
{
    public function __construct(
        public bool $sucesso,
        public string $mensagem,
        public string $timestamp,
        public ?object $dados = null    
    ) {
        $this->timestamp = date('c');
    }

    public static function sucesso(string $mensagem, ?object $dados = null): self
    {
        return new self(true, $mensagem,date('c'), $dados);
    }

    public static function erro(string $mensagem, ?object $dados = null): self
    {
        return new self(false, $mensagem, date('c'),$dados);
    }
}
