<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class AdminUser extends Model
{
    protected $table = 'askleic.admin';  // Admin table

    protected $primaryKey = 'admin_id';  // Primary key

    public $timestamps = false;  // Disable timestamps if needed

    protected $fillable = [
        'admin_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'admin_id', 'user_id');  
    }
}
