<?php
namespace App\Application\Enums;

enum TipoMovimentoEnum: string {
    case ENTRADA = 'entrada';
    case SAIDA = 'saida';

    public function label(): string {
        return match($this) {
            self::ENTRADA => 'Entrada (Compra)',
            self::SAIDA => 'Saída (Venda)',
        };
    }

    public function impactaEstoquePositivo(): bool {
        return $this === self::ENTRADA;
    }
}
