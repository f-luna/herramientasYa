<?php

namespace App\Filament\Widgets;

use App\Enums\ToolStatus;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Tool;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CatalogStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalTools = Tool::query()->count();
        $visibleTools = Tool::query()->visible()->count();
        $publishedTools = Tool::query()->where('status', ToolStatus::Published)->count();
        $draftTools = Tool::query()->where('status', ToolStatus::Draft)->count();
        $activeCategories = Category::query()->active()->count();
        $totalCategories = Category::query()->count();
        $unreadMessages = ContactMessage::query()->unread()->count();

        return [
            Stat::make('Herramientas', $totalTools)
                ->description($visibleTools.' visibles en el sitio')
                ->descriptionIcon(Heroicon::OutlinedEye)
                ->color('primary')
                ->icon(Heroicon::OutlinedWrenchScrewdriver),
            Stat::make('Publicadas', $publishedTools)
                ->color('success')
                ->icon(Heroicon::OutlinedCheckCircle),
            Stat::make('Borradores', $draftTools)
                ->color('warning')
                ->icon(Heroicon::OutlinedPencilSquare),
            Stat::make('Categorías activas', $activeCategories)
                ->description($totalCategories.' en total')
                ->descriptionIcon(Heroicon::OutlinedFolder)
                ->color('info')
                ->icon(Heroicon::OutlinedFolder),
            Stat::make('Mensajes sin leer', $unreadMessages)
                ->color($unreadMessages > 0 ? 'danger' : 'gray')
                ->icon(Heroicon::OutlinedEnvelope),
        ];
    }
}
