<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\APIController;

class SyncApiCommand extends Command
{
    protected $signature = 'sync:api {id}';
    protected $description = 'Sync CKAN API dataset berdasarkan ID source';

    public function handle()
    {
        $id = $this->argument('id');

        // langsung panggil controller
        app(APIController::class)->syncById($id);

        $this->info("Sync API dengan ID {$id} selesai.");
    }
}
