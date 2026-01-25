<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

interface DatabaseConnectionInterface
{
    public function getConnection(): \PDO;
}
