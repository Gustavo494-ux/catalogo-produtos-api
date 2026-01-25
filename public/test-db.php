<?php
// test-db.php - Usa $_ENV (variáveis reais ambiente)

declare(strict_types=1);

function testDatabaseConnection(): void
{
    // Pega VARIÁVEIS AMBIENTE reais (não $_ENV['env'])
    $host = getenv('DB_HOST');
    $port = getenv('DB_PORTA');
    $dbname = getenv('DB_DATABASE');
    $user = getenv('DB_USER');
    $pass = getenv('DB_PASSWORD');

    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

    echo "🧪 Testando conexão...\n";
    echo "DSN: $dsn\n";
    echo "User: $user\n";
    echo "Host: $host:$port\n";
    echo "DB: $dbname\n\n";

    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        echo "✅ PDO Drivers: " . implode(', ', PDO::getAvailableDrivers()) . "\n";
        
        // Ping
        $pdo->query('SELECT 1');
        echo "✅ Ping OK!\n";
        
        // Banco atual
        $stmt = $pdo->query('SELECT DATABASE() as db');
        echo "✅ Banco conectado: " . $stmt->fetch()['db'] . "\n";
        
        // Tabelas exemplo
        $stmt = $pdo->query("SHOW TABLES LIKE '%usuario%'");
        echo "📊 Tabelas usuario: " . $stmt->rowCount() . "\n";

        echo "\n🎉 CONEXÃO PERFEITA! DatabaseConnection OK.\n";

    } catch (PDOException $e) {
        echo "❌ PDO: " . $e->getMessage() . "\n";
        echo "🔍 Verifique: php -m | grep pdo_mysql\n";
    } catch (Throwable $e) {
        echo "❌ ERRO: " . $e->getMessage() . "\n";
    }
}

// Testa seu singleton
function testSingleton(): void
{
    try {
        // Ajuste path pro seu DatabaseConnection
        require_once 'App/Infrastructure/Persistence/DatabaseConnection.php'; 
        
        echo "\n🧪 DatabaseConnection::getInstance()...\n";
        $db = App\Infrastructure\Persistence\DatabaseConnection::getInstance();
        $pdo = $db->getConnection();
        echo "✅ Singleton: " . get_class($pdo) . "\n";
        
    } catch (Throwable $e) {
        echo "❌ Singleton: " . $e->getMessage() . "\n";
    }
}

testDatabaseConnection();
testSingleton();
