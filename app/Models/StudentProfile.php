namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    protected $fillable = [
        'user_id',
        'student_code',
        'full_name',
        'date_of_birth',
        'gender',
        'phone',
        'class',
        'faculty'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}