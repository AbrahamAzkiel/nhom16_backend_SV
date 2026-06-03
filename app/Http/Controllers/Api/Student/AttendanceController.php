namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AttendanceService;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    public function checkin(Request $request, AttendanceService $service)
    {
        $result = $service->checkin(auth()->user(), $request->event_id);

        if (isset($result['error'])) {
            return response()->json(['message' => $result['error']], 400);
        }

        return response()->json(['message' => 'Điểm danh thành công']);
    }

    public function history()
    {
        return Attendance::with('event')
            ->where('student_id', auth()->id())
            ->get();
    }
}