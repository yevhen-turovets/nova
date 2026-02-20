<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Category;

class RecalculateCategorySortIndexes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'categories:recalculate-sort';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculates sort indexes for categories and their subcategories';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting to recalculate category sort indexes...');

        Category::recalculateSortIndexes();

        $this->info('Category sort indexes recalculated successfully.');

        return 0;
    }
}
