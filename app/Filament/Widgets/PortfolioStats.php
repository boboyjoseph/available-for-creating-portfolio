<?php

namespace App\Filament\Widgets;

use App\Models\Experience;
use App\Models\Message;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PortfolioStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Projects', Project::count())
                ->description('Portfolio projects')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('primary')
                ->url(url('/admin/projects')),

            Stat::make('Skills', Skill::count())
                ->description('Listed capabilities')
                ->descriptionIcon('heroicon-m-bolt')
                ->color('success')
                ->url(url('/admin/skills')),

            Stat::make('Experiences', Experience::count())
                ->description('Work history entries')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('warning')
                ->url(url('/admin/experiences')),

            Stat::make('Active users', User::where('is_active', true)->count())
                ->description('Enabled accounts')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make('Unread messages', Schema::hasTable('messages')
                ? Message::where('is_read', false)->count()
                : 0)
                ->description('New portfolio inquiries')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('warning')
                ->url(url('/dashboard/messages')),
        ];
    }

    protected function getColumns(): int | array | null
    {
        return [
            'default' => 1,
            'sm' => 2,
            'xl' => 5,
        ];
    }
}