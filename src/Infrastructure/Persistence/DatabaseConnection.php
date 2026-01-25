<?php

declare(strict_types=1);
namespace App\Infrastructure\Persistence;

use App\Infrastructure\Persistence\DatabaseConnectionInterface;
use PDO;
use RuntimeException;

/**
 * Gerenciador de conexão PDO com Singleton e configuração via ambiente
 */
final class DatabaseConnection implements DatabaseConnectionInterface
{
    private static ?self $instance = null;
    private ?PDO $pdo = null;

    /**
     * Construtor privado - usa configuração padrão ou env vars
     */
    private function __construct(private readonly string $dsn, private readonly string $username, private readonly string $password, private readonly array $options)
    {
        $this->validateConfig();
    }

    /**
     * Retorna instância singleton com configuração automática
     */
    public static function getInstance(?string $dsn = null, ?string $username = null, ?string $password = null, array $options = []): self
    {
        if (self::$instance === null) {
            self::$instance = new self(
                dsn: $dsn ?? self::buildDsn(),
                username: $username ?? (getenv('DB_USER')),
                password: $password ?? getenv('DB_PASSWORD'),
                options: array_merge(self::defaultOptions(), $options)
            );
        }

        return self::$instance;
    }

    /**
     * Monta DSN padrão do seu projeto catalogo_produtos
     */
    private static function buildDsn(): string
    {
        $defaults = [
            'driver' => 'mysql',
            'host' => getenv('DB_HOST'),
            'port' => getenv('DB_PORTA'),
            'dbname' => getenv('DB_DATABASE'),
        ];

        return sprintf(
            '%s:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $defaults['driver'],
            $defaults['host'],
            $defaults['port'],
            $defaults['dbname']
        );
    }

    /**
     * Opções PDO padrão otimizadas
     */
    private static function defaultOptions(): array
    {
        return [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ];
    }

    /**
     * Valida configuração antes da conexão
     */
    private function validateConfig(): void
    {
        if (empty($this->dsn) || empty($this->username)) {
            throw new RuntimeException('Configuração de banco inválida: DSN e usuário são obrigatórios');
        }
    }

    /**
     * {@inheritDoc}
     */
    public function getConnection(): PDO
    {
        return $this->pdo ??= new PDO(
            $this->dsn,
            $this->username,
            $this->password,
            $this->options
        );
    }
}
