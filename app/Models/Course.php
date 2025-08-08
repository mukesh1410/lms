<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['name','description','max_seats'];

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments')->withTimestamps();
    }

    public function remainingSeats(): int
    {
        return max(0, $this->max_seats - $this->enrollments()->count());
    }

    public function isFull(): bool
    {
        return $this->enrollments()->count() >= $this->max_seats;
    }
}
