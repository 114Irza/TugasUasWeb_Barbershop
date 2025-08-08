<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'reservation_date',
        'reservation_time',
        'status',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // Accessor untuk format tanggal
    public function getReservationDateAttribute($value)
    {
        return Carbon::parse($value)->format('d-m-Y');
    }

    // Accessor untuk format waktu
    public function getReservationTimeAttribute($value)
    {
        return Carbon::parse($value)->format('H:i');
    }
}
