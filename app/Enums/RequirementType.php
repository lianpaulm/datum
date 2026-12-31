<?php

namespace App\Enums;

enum RequirementType: string
{
    case Functional = 'functional';
    case NonFunctional = 'non_functional';
    case BusinessRule = 'business_rule';
}
