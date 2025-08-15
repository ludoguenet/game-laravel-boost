<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Character;

class CharacterStats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:character-stats';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Show statistics about characters';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $totalCharacters = Character::query()->count();

        if ($totalCharacters === 0) {
            $this->warn('No characters found.');
            return self::SUCCESS;
        }

        $this->info('Character statistics');
        $this->line('');

        $this->line("Total characters: {$totalCharacters}");

        $this->line('');
        $this->components->twoColumnDetail('Breakdown by class', '');

        $charactersByClass = Character::query()
            ->select('class_name', 'class_key')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('class_name', 'class_key')
            ->orderByDesc('count')
            ->orderBy('class_name')
            ->get();

        $this->table(
            ['Class', 'Key', 'Count'],
            $charactersByClass->map(function ($row) {
                return [
                    (string) $row->class_name,
                    (string) $row->class_key,
                    (string) $row->count,
                ];
            })->toArray()
        );

        $this->line('');
        $this->components->twoColumnDetail('Overall stat ranges', '');

        $overall = Character::query()
            ->selectRaw('AVG(life) as avg_life, MIN(life) as min_life, MAX(life) as max_life')
            ->selectRaw('AVG(atk) as avg_atk, MIN(atk) as min_atk, MAX(atk) as max_atk')
            ->selectRaw('AVG(def) as avg_def, MIN(def) as min_def, MAX(def) as max_def')
            ->first();

        $this->table(
            ['Stat', 'Avg', 'Min', 'Max'],
            [
                ['LIFE', $this->formatFloat($overall->avg_life), (string) $overall->min_life, (string) $overall->max_life],
                ['ATK', $this->formatFloat($overall->avg_atk), (string) $overall->min_atk, (string) $overall->max_atk],
                ['DEF', $this->formatFloat($overall->avg_def), (string) $overall->min_def, (string) $overall->max_def],
            ]
        );

        $this->line('');
        $this->components->twoColumnDetail('Per-class average stats', '');

        $perClassStats = Character::query()
            ->select('class_name')
            ->selectRaw('AVG(life) as avg_life')
            ->selectRaw('AVG(atk) as avg_atk')
            ->selectRaw('AVG(def) as avg_def')
            ->groupBy('class_name')
            ->orderBy('class_name')
            ->get();

        $this->table(
            ['Class', 'Avg LIFE', 'Avg ATK', 'Avg DEF'],
            $perClassStats->map(function ($row) {
                return [
                    (string) $row->class_name,
                    $this->formatFloat($row->avg_life),
                    $this->formatFloat($row->avg_atk),
                    $this->formatFloat($row->avg_def),
                ];
            })->toArray()
        );

        $this->line('');
        $this->components->twoColumnDetail('Recent creations (last 10 days with activity)', '');

        $recentDaily = Character::query()
            ->whereNotNull('created_at')
            ->selectRaw("DATE(created_at) as day")
            ->selectRaw('COUNT(*) as count')
            ->groupBy('day')
            ->orderByRaw('day desc')
            ->limit(10)
            ->get();

        if ($recentDaily->isNotEmpty()) {
            $this->table(
                ['Day', 'Count'],
                $recentDaily->map(fn ($row) => [(string) $row->day, (string) $row->count])->toArray()
            );
        } else {
            $this->line('No recent creation activity.');
        }

        return self::SUCCESS;
    }

    protected function formatFloat(float $value, int $decimals = 2): string
    {
        return number_format($value, $decimals);
    }
}
