<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class AdminUser extends Model
{
    protected $table = 'admin';  // Admin table

    protected $primaryKey = 'admin_id';  // Primary key

    public $timestamps = false;  // Disable timestamps if needed

    protected $fillable = [
        'admin_id',
    ];

    // The inverse of the relationship to the User model
    public function user()
    {
        return $this->belongsTo(User::class, 'admin_id', 'user_id');  
    }
}
