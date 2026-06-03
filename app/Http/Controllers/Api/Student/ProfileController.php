namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function index()
    {
        return response()->json(auth()->user()->studentProfile);
    }
}