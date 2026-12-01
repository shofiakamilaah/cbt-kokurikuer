<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\CanteenSale;
use App\Models\DutyAssignment;
use App\Models\SortedWaste;
use App\Models\User;
use App\Models\WasteDelivery;
use App\Models\WednesdayCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DeleteStudent
{
    public function handle(User $student, int $teacherId): void
    {
        DB::transaction(function () use ($student, $teacherId): void {
            if ($student->profile_photo_path && Storage::disk('public')->exists($student->profile_photo_path)) {
                Storage::disk('public')->delete($student->profile_photo_path);
            }

            Attendance::where('recorded_by', $student->id)->update(['recorded_by' => $teacherId]);
            DutyAssignment::where('created_by', $student->id)->update(['created_by' => $teacherId]);
            Assignment::where('created_by', $student->id)->update(['created_by' => $teacherId]);

            DutyAssignment::where('user_id', $student->id)->delete();
            Assignment::where('student_id', $student->id)->delete();
            WednesdayCollection::where('contributor_id', $student->id)
                ->orWhere('user_id', $student->id)
                ->delete();
            WasteDelivery::where('user_id', $student->id)->delete();
            ActivityLog::where('user_id', $student->id)->delete();
            SortedWaste::where('user_id', $student->id)->delete();
            CanteenSale::where('user_id', $student->id)->delete();

            $student->delete();
        });
    }
}
