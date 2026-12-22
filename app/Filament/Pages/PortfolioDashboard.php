<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\PortfolioQuickActions;
use App\Filament\Widgets\PortfolioStats;
use Filament\Pages\Dashboard;
use Illuminate\Contracts\Support\Htmlable;

class PortfolioDashboard extends Dashboard
{
    protected static ?string $title = 'Overview';

    public function getHeading(): string | Htmlable | null
    {
        return 'Portfolio workspace';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return 'Manage your portfolio content and keep track of incoming inquiries.';
    }

    public function getWidgets(): array
    {
        return [
            PortfolioStats::class,
            PortfolioQuickActions::class,
        ];
    }

    public function getColumns(): int | array
    {
        return [
            'default' => 1,
            'md' => 2,
            'xl' => 4,
        ];
    }
}
