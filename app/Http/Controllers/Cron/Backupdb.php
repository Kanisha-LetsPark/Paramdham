<?php

namespace App\Http\Controllers\Cron;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class Backupdb extends Controller
{
    public function index()
    {
        $targetDate = Carbon::now()->subDays(15)->toDateString();

        DB::transaction(function () use ($targetDate) {

            // === 1) Backup & delete for statuses 1,2,3,4,5,7,8 ===
            $inserted = DB::statement("
                INSERT INTO backup_accomodations (
                    id, event_id, source, reg_id, photo, fname, lname, gender, age,
                    address, address1, city, state, zipcode, mobile, association,
                    member, agency_name, visit_purpose, duration, accomodation,
                    total_people, arrival_date, departure_date, checkbox, reference,
                    comments, status, segregate, created_at, updated_at, building_id,
                    room_id, bed_id, is_re_allocated, allocated_at, allocated_by,
                    checkin_by, checkin_at, approved_by, approved_at, checkout_by,
                    checkout_at, canceled_alloc_by, canceled_alloc_at, participated,
                    expected, specific_learn, emobile, relationship, email, marital,
                    education, occupation, reg_type, studied, part_sadhana, goal_sadhana,
                    designation, zone_center, sanidhya_before, sangh_name, tap_sadhana,
                    name_dlaw, photo_dlaw, mobile_dlaw, name_inlaw, photo_inlaw,
                    mobile_inlaw, age_dlaw, age_mlaw, is_deleted, deleted_by,
                    deleted_at, revoke_by, revoked_at, seva_types, seva_skills,
                    seva_why, seva_types_two, confirmed_by, confirmed_at,
                    utm_source, utm_medium, utm_campaign, travel_mode,
                    backedup_at
                )
                SELECT 
                    a.id, a.event_id, a.source, a.reg_id, a.photo, a.fname, a.lname, a.gender, a.age,
                    a.address, a.address1, a.city, a.state, a.zipcode, a.mobile, a.association,
                    a.member, a.agency_name, a.visit_purpose, a.duration, a.accomodation,
                    a.total_people, a.arrival_date, a.departure_date, a.checkbox, a.reference,
                    a.comments, a.status, a.segregate, a.created_at, a.updated_at, a.building_id,
                    a.room_id, a.bed_id, a.is_re_allocated, a.allocated_at, a.allocated_by,
                    a.checkin_by, a.checkin_at, a.approved_by, a.approved_at, a.checkout_by,
                    a.checkout_at, a.canceled_alloc_by, a.canceled_alloc_at, a.participated,
                    a.expected, a.specific_learn, a.emobile, a.relationship, a.email, a.marital,
                    a.education, a.occupation, a.reg_type, a.studied, a.part_sadhana, a.goal_sadhana,
                    a.designation, a.zone_center, a.sanidhya_before, a.sangh_name, a.tap_sadhana,
                    a.name_dlaw, a.photo_dlaw, a.mobile_dlaw, a.name_inlaw, a.photo_inlaw,
                    a.mobile_inlaw, a.age_dlaw, a.age_mlaw, a.is_deleted, a.deleted_by,
                    a.deleted_at, a.revoke_by, a.revoked_at, a.seva_types, a.seva_skills,
                    a.seva_why, a.seva_types_two, a.confirmed_by, a.confirmed_at,
                    a.utm_source, a.utm_medium, a.utm_campaign, a.travel_mode,
                    NOW()
                FROM accomodations a
                LEFT JOIN event_settings e ON a.event_id = e.event_id
                WHERE DATE(e.end_internal_date) <= ?
                  AND a.status IN (1,2,3,4,5,7,8)
            ", [$targetDate]);

            if ($inserted) {
                // Delete after successful insert
                $deleted = DB::table('accomodations as a')
                    ->leftJoin('event_settings as e', 'a.event_id', '=', 'e.event_id')
                    ->whereDate('e.end_internal_date', '<=', $targetDate)
                    ->whereIn('a.status', [1, 2, 3, 4, 5, 7, 8])
                    ->delete();

                Log::channel('backup')->info("{$deleted} records backed up and deleted for date {$targetDate}");
            } else {
                Log::channel('backup')->info("No backup records found for {$targetDate}");
            }

            // === 2) Archive update for status = 6 ===
            $archived = DB::table('accomodations as a')
                ->leftJoin('event_settings as e', 'a.event_id', '=', 'e.event_id')
                ->whereDate('e.end_internal_date', '<=', $targetDate)
                ->where('a.status', 6)
                ->update(['a.is_archive' => 1]);

            if ($archived > 0) {
                Log::channel('backup')->info("{$archived} records updated as archived (status=6) for date {$targetDate}");
            }
        });
    }

    public function remove_data()
    {
        $deleted = DB::table('backup_accomodations')
            ->whereDate('backedup_at', '<', now()->subMonths(6))
            ->delete();

        Log::channel('backup')->info("Deleted {$deleted} old backup records older than 6 months.");
    }
}
