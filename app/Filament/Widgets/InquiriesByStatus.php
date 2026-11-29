<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use Filament\Widgets\ChartWidget;

class InquiriesByStatus extends ChartWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected ?string $heading = 'Inquiries by status';

    protected ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $counts = Inquiry::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $colors = [
            'pending'   => '#f59e0b',
            'scheduled' => '#3b82f6',
            'completed' => '#22c55e',
            'cancelled' => '#ef4444',
        ];

        return [
            'datasets' => [[
                'data' => $counts->values(),
                'backgroundColor' => $counts->keys()->map(fn ($s) => $colors[$s] ?? '#71717a'),
                'borderWidth' => 0,
            ]],
            'labels' => $counts->keys()->map(fn ($s) => ucfirst($s)),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['position' => 'bottom']],
            'scales' => ['x' => ['display' => false], 'y' => ['display' => false]],
        ];
    }

    public static function canView(): bool
    {
        return auth()->user()->isManager();
    }
}