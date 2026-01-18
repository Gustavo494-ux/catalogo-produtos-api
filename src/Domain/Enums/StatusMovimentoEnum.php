<?php
namespace App\Application\Enums;
enum StatusMovimentoEnum: string {
    case PENDENTE = 'pendente';
    case PAGO = 'pago';
    case CANCELADO = 'cancelado';

    public function label(): string {
        return match($this) {
            self::PENDENTE => 'Pendente',
            self::PAGO => 'Pago',
            self::CANCELADO => 'Cancelado',
        };
    }

    public function isFinalizado(): bool {
        return in_array($this, [self::PAGO, self::CANCELADO]);
    }

    public static function options(): array {
        return array_map(fn($case) => [
            'value' => $case->value,
            'label' => $case->label()
        ], self::cases());
    }
}
