<?php

namespace App\Policies;

class InspectionPolicy extends CheckoutablePermissionsPolicy
{
    protected function columnName()
    {
        return 'inspections';
    }
}
