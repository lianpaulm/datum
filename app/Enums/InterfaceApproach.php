<?php

namespace App\Enums;

enum InterfaceApproach: string
{
    case None = 'none';
    case Rest = 'rest';
    case Graphql = 'graphql';
    case Other = 'other';
}
