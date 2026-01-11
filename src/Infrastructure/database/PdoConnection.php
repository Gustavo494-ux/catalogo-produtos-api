<?php
namespace App\Infrastructure\Database;

use PDO;
use PDOException;
use Psr\Container\ContainerInterface;

class PdoConnection 
{
    private static ?PDO $instance = null;
    private string $dsn;
    private array $options;

    public function __construct(string $host, string $dbname, string $user, string $pass, string $driver = 'mysql') 
    {
        $this->dsn = "{$driver}:host={$host};dbname={$dbname};charset=utf8mb4";
        $this->options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        try {
            self::$instance = new PDO($this->dsn, $user, $pass, $this->options);
        } catch (PDOException $e) {
            throw new PDOException("Erro de conexão: " . $e->getMessage());
        }
    }

    public static function getInstance(): ?PDO 
    {
        return self::$instance;
    }

    public static function create(ContainerInterface $container): self 
    {
        $settings = $container->get('settings')['db'];
        return new self(
            $settings['DB_HOST'],
            $settings['DB_DATABASE'], 
            $settings['DB_USER'],
            $settings['DB_PASSWORD']
        );
    }
}
