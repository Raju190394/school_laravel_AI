<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $table = 'staff';

    protected $fillable = [
        'user_id',
        'prefix',
        'name',
        'father_or_husband_name',
        'gender',
        'contact',
        'email',
        'qualification',
        'specialization',
        'photo',
        'position_id',
        'salary',
        'status',
    ];

    protected $casts = [
        'salary' => 'decimal:2',
    ];

    /**
     * Get the user associated with the staff member.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the position of the staff member.
     */
    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * Get the documents for the staff member.
     */
    public function documents()
    {
        return $this->hasMany(StaffDocument::class);
    }
}
