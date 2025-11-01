<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class BackupAccomodations extends Command
{
    protected $signature = 'backup:accomodations';
    protected $description = 'Backup accommodations where related event end_internal_date was 15 days ago';

    public function handle()
    {
        $targetDate = Carbon::now()->subDays(15)->toDateString(); 

        DB::transaction(function () use ($targetDate) {
            // Build query using whereDate to ignore time portion
            $query = DB::table('accomodations as a')
                ->leftJoin('event_settings as e', 'a.event_id', '=', 'e.event_id')
                ->where('e.end_internal_date', $targetDate)
                ->select('a.*');

            // Log SQL and bindings
            // Log::info('BackupAccomodations Query: ' . $query->toSql());
            // Log::info('Bindings: ', $query->getBindings());

            // Fetch records
            $records = $query->get();

            if ($records->isEmpty()) {
                $this->info('No records found for backup.');
                return;
            }

            // Prepare data for bulk insert
            $backupData = $records->map(function ($record) {
                $data = (array) $record;
                $data['backedup_at'] = now();
                return $data;
            })->toArray();

            // Insert into backup table
            DB::table('backup_accomodations')->insert($backupData);

            // Delete original records
            $idsToDelete = collect($records)->pluck('id')->toArray();
            DB::table('accomodations')->whereIn('id', $idsToDelete)->delete();

            $this->info(count($backupData) . ' records backed up and deleted.');
        });
    }
}
