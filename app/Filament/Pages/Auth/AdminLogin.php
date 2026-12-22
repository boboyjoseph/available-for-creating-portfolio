<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login;
use Illuminate\Contracts\Support\Htmlable;

class AdminLogin extends Login
{
    public function getTitle(): string | Htmlable
    {
        return 'Portfolio Admin Login';
    }

    public function getHeading(): string | Htmlable | null
    {
        return 'Welcome back';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return 'Sign in to manage projects, skills, and experiences.';
    }
}
