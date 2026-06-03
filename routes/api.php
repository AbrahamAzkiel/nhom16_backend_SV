use App\Http\Controllers\Api\Student\ProfileController;
use App\Http\Controllers\Api\Student\QrController;
use App\Http\Controllers\Api\Student\AttendanceController;

Route::middleware(['auth:sanctum', 'student'])
    ->prefix('student')
    ->group(function () {

    Route::get('/profile', [ProfileController::class, 'index']);
    Route::get('/qr', [QrController::class, 'getQr']);
    Route::post('/checkin', [AttendanceController::class, 'checkin']);
    Route::get('/history', [AttendanceController::class, 'history']);

});