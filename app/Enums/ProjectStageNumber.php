<?php

namespace App\Enums;

enum ProjectStageNumber: int
{
    case DiscoveryAndRequirements = 1;
    case ProjectPlanning = 2;
    case UserFlowsAndUiDesign = 3;
    case SystemArchitecture = 4;
    case DatabaseAndApiDesign = 5;
    case DevelopmentAndIntegration = 6;
    case TestingAndReview = 7;
    case Deployment = 8;
    case MaintenanceAndRefactoring = 9;
}
