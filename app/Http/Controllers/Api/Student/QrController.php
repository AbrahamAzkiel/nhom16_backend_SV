namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Services\QrService;

class QrController extends Controller
{
    public function getQr(QrService $qrService)
    {
        $qr = $qrService->generate(auth()->user());

        return response()->json(['qr' => $qr]);
    }
}