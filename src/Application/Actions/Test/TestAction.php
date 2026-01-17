<?php
namespace App\Application\Actions\Test;

use App\Application\Actions\ActionBase;
use Psr\Log\LoggerInterface;


abstract class TestAction extends ActionBase
{
    public function __construct(LoggerInterface $logger)
    {
        parent::__construct($logger);
    }
}
