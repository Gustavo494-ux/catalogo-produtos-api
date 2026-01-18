<?php
namespace App\Application\Enums;

enum SimNaoEnum: string {
    case SIM = '1';
    case NAO = '0';

    public function label(): string {
        return match($this) {
            self::SIM => 'Ativo',
            self::NAO => 'Inativo',
        };
    }

    public function isSIM(): bool {
        return $this === self::SIM;
    }  
}
