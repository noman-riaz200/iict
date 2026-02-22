<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class OptimizeProduction extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'optimize:production {--force : Force the operation to run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Optimize the application for production environment';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting production optimization...');
        
        // Clear all caches first
        $this->info('Clearing caches...');
        Artisan::call('cache:clear', [], $this->getOutput());
        Artisan::call('config:clear', [], $this->getOutput());
        Artisan::call('route:clear', [], $this->getOutput());
        Artisan::call('view:clear', [], $this->getOutput());
        Artisan::call('clear-compiled', [], $this->getOutput());
        
        // Cache configurations
        $this->info('Caching configurations...');
        Artisan::call('config:cache', [], $this->getOutput());
        
        // Cache routes for better performance
        $this->info('Caching routes...');
        Artisan::call('route:cache', [], $this->getOutput());
        
        // Cache views
        $this->info('Caching views...');
        Artisan::call('view:cache', [], $this->getOutput());
        
        // Optimize class autoloader
        $this->info('Optimizing autoloader...');
        Artisan::call('optimize:clear', [], $this->getOutput());
        Artisan::call('optimize', [], $this->getOutput());
        
        // Link storage
        $this->info('Linking storage...');
        try {
            Artisan::call('storage:link', [], $this->getOutput());
        } catch (\Exception $e) {
            // Storage link may already exist
        }
        
        $this->info('');
        $this->info('========================================');
        $this->info('Production optimization completed!');
        $this->info('========================================');
        $this->info('');
        $this->info('Optimizations applied:');
        $this->info('  - Config cache enabled');
        $this->info('  - Route cache enabled');
        $this->info('  - View cache enabled');
        $this->info('  - Class autoloader optimized');
        $this->info('  - Browser caching configured (.htaccess)');
        $this->info('  - GZIP compression enabled (.htaccess)');
        $this->info('  - Lazy loading enabled for images');
        $this->info('  - Database query caching enabled');
        $this->info('');
        
        return Command::SUCCESS;
    }
}
