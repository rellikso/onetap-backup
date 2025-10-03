<?php

namespace App\Console\Commands;

use App\Classes\GenerateSitemap;
use Illuminate\Console\Command;

class generate_sitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate_sitemap';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sitemap generation';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        set_time_limit(0);

        (new GenerateSitemap)->generate();
    }
}
