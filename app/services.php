<?php

declare(strict_types=1);

use App\Domain\Usuario\UsuarioService;
use App\Domain\Usuario\UsuarioServiceInterface;
use DI\ContainerBuilder;

return function (ContainerBuilder $containerBuilder) {
    $containerBuilder->addDefinitions([        
        UsuarioServiceInterface::class=> \DI\autowire(UsuarioService
        ::class),
    ]);    
};
