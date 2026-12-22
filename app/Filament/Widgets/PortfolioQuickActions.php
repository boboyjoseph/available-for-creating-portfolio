<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class PortfolioQuickActions extends Widget
{
    protected string $view = 'filament.widgets.portfolio-quick-actions';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 2;

    protected function getViewData(): array
    {
        return [
            'actions' => [
                [
                    'label' => 'Projects',
                    'description' => 'Create and organize your work',
                    'url' => url('/admin/projects'),
                    'icon' => 'heroicon-o-rectangle-stack',
                ],
                [
                    'label' => 'Skills',
                    'description' => 'Update your capabilities',
                    'url' => url('/admin/skills'),
                    'icon' => 'heroicon-o-bolt',
                ],
                [
                    'label' => 'Experience',
                    'description' => 'Manage your work history',
                    'url' => url('/admin/experiences'),
                    'icon' => 'heroicon-o-briefcase',
                ],
                [
                    'label' => 'Messages',
                    'description' => 'Read portfolio inquiries',
                    'url' => url('/dashboard/messages'),
                    'icon' => 'heroicon-o-envelope',
                ],
            ],
        ];
    }
}
