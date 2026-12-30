<?php

namespace App\Enums;

enum ArchitectureApproach: string
{
    case Monolith = 'monolith';
    case ModularMonolith = 'modular_monolith';
    case Microservices = 'microservices';
    case Other = 'other';
}
