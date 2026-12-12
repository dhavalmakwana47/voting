<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ReportDownload;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CleanExpiredDownloads extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clean-expired-downloads';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up report downloads files and database records older than 24 hours';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiryTime = Carbon::now()->subHours(24);
        
        // Get all downloads requested more than 24 hours ago
        $expiredDownloads = ReportDownload::where('created_at', '<', $expiryTime)->get();

        $recordsDeleted = 0;
        $filesDeleted = 0;

        foreach ($expiredDownloads as $download) {
            // Delete physical file from public disk if path exists
            if ($download->file_path && Storage::disk('public')->exists($download->file_path)) {
                Storage::disk('public')->delete($download->file_path);
                $filesDeleted++;
            }
            
            // Delete database record
            $download->delete();
            $recordsDeleted++;
        }

        $this->info("Successfully deleted {$recordsDeleted} expired download records and {$filesDeleted} physical files.");
        
        return Command::SUCCESS;
    }
}
