namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'student_id',
        'event_id',
        'checkin_time',
        'status'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}