<?php

namespace App\Filament\Widgets;

use App\Models\Visitor;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Carbon\Carbon;

class VisitorChart extends ChartWidget
{
    protected static ?string $heading = 'Visitor Analytics';

    protected static ?int $sort = 2;
    
    protected int | string | array $columnSpan = 'full';

    public ?string $filter = 'week';

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'ticks' => [
                        'stepSize' => 1,
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }

    protected function getFilters(): ?array
    {
        return [
            'today' => 'Today',
            'week' => 'Last 7 Days',
            'month' => 'Last 30 Days',
            'year' => 'This Year',
        ];
    }

    protected function getData(): array
    {
        $activeFilter = $this->filter;
        
        // Default to 'week' if no filter is active (e.g. first load if not set)
        // Usually Filament sets first option as default? No, default is null unless set.
        // I should set a default property `public ?string $filter = 'week';`
        
        if (!$activeFilter) {
            $activeFilter = 'week';
        }

        switch ($activeFilter) {
            case 'today':
                $data = Trend::model(Visitor::class)
                    ->between(
                        start: now()->startOfDay(),
                        end: now()->endOfDay(),
                    )
                    ->perHour()
                    ->count();
                break;
            case 'week':
                $data = Trend::model(Visitor::class)
                    ->between(
                        start: now()->subDays(7),
                        end: now(),
                    )
                    ->perDay()
                    ->count();
                break;
            case 'month':
                $data = Trend::model(Visitor::class)
                    ->between(
                        start: now()->subDays(30),
                        end: now(),
                    )
                    ->perDay()
                    ->count();
                break;
            case 'year':
                $data = Trend::model(Visitor::class)
                    ->between(
                        start: now()->startOfYear(),
                        end: now()->endOfYear(),
                    )
                    ->perMonth()
                    ->count();
                break;
             default:
                $data = Trend::model(Visitor::class)
                    ->between(
                        start: now()->subDays(7),
                        end: now(),
                    )
                    ->perDay()
                    ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Visitors',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                    'fill' => 'start',
                    'borderColor' => '#6366f1',
                    'backgroundColor' => 'rgba(99, 102, 241, 0.1)',
                ],
            ],
            'labels' => $data->map(function (TrendValue $value) use ($activeFilter) {
                $date = Carbon::parse($value->date);
                
                if ($activeFilter === 'year') {
                    return $date->locale('id')->translatedFormat('F');
                } elseif ($activeFilter === 'today') {
                    return $date->format('H:00');
                }
                
                return $date->locale('id')->translatedFormat('d M');
            }),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
