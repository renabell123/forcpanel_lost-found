<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use stdClass;

class BackfillItemNumbers extends Command
{
    protected $signature = 'backfill:item-numbers {--dry-run}';
    protected $description = 'Backfill missing item_number values for found_items and lost_items';

    public function handle(): int
    {
        $dry = $this->option('dry-run');

        $this->info('Scanning found_items...');
        /** @var stdClass[] $found */
        $found = DB::table('found_items')->whereNull('item_number')->orWhere('item_number', '')->get();
        $this->info('Found ' . count($found) . ' found_items without item_number.');

        foreach ($found as $item) {
            /** @var stdClass $item */
            $generated = 'ORG' . $item->organization_id . '-F' . str_pad((string)$item->id, 6, '0', STR_PAD_LEFT);
            $this->line("#{$item->id} -> {$generated}");
            if (!$dry) {
                DB::table('found_items')->where('id', $item->id)->update(['item_number' => $generated]);
            }
        }

        $this->info('Scanning lost_items...');
        /** @var stdClass[] $lost */
        $lost = DB::table('lost_items')->whereNull('item_number')->orWhere('item_number', '')->get();
        $this->info('Found ' . count($lost) . ' lost_items without item_number.');

        foreach ($lost as $item) {
            /** @var stdClass $item */
            $generated = 'ORG' . $item->organization_id . '-L' . str_pad((string)$item->id, 6, '0', STR_PAD_LEFT);
            $this->line("#{$item->id} -> {$generated}");
            if (!$dry) {
                DB::table('lost_items')->where('id', $item->id)->update(['item_number' => $generated]);
            }
        }

        $this->info('Done. Run with --dry-run to preview, or without to apply changes.');
        return 0;
    }
}
