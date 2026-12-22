<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login;
use Illuminate\Contracts\Support\Htmlable;

class SuperAdminLogin extends Login
{
    public function getTitle(): string | Htmlable
    {
        return 'Super Admin Login';
    }

    public function getHeading(): string | Htmlable | null
    {
        return 'Super admin access';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return 'Manage users and system-wide portfolio settings.';
    }
}
