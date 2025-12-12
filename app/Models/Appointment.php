<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'barber_id',
        'customer_name',
        'services',
        'appointment_date',
        'appointment_time',
        'total_price',
        'status',
        'notes',
    ];

    protected $casts = [
        'services' => 'array',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function barber() {
        return $this->belongsTo(Barber::class);
    }
}
