namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrService
{
    public function generate($student)
    {
        $data = [
            'student_id' => $student->id,
            'time' => now(),
            'hash' => hash_hmac('sha256', $student->id, config('app.key'))
        ];

        return base64_encode(
            QrCode::format('png')->size(300)->generate(json_encode($data))
        );
    }
}