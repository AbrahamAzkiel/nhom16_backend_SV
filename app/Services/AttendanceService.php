namespace App\Services;

use App\Models\Attendance;
use App\Models\Event;

class AttendanceService
{
    public function checkin($student, $event_id)
    {
        $event = Event::find($event_id);

        if (!$event) {
            return ['error' => 'Event không tồn tại'];
        }

        if (now()->lt($event->start_time) || now()->gt($event->end_time)) {
            return ['error' => 'Ngoài thời gian điểm danh'];
        }

        $exists = Attendance::where([
            'student_id' => $student->id,
            'event_id' => $event_id
        ])->exists();

        if ($exists) {
            return ['error' => 'Đã điểm danh'];
        }

        Attendance::create([
            'student_id' => $student->id,
            'event_id' => $event_id,
            'checkin_time' => now(),
            'status' => 'success'
        ]);

        return ['success' => true];
    }
}