<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AdminUser;
use App\Models\ModeratorUser;
use App\Models\VerifiedUser;
use App\Models\UserPostsAnswer;
use App\Models\Question;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    //use HasFactory, Notifiable;

    protected $table = 'askleic.user';

    protected $primaryKey = 'user_id';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'password',
        'description',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function admin()
    {
        return $this->hasOne(AdminUser::class, 'user_id', 'admin_id');
    }

    public function moderator()
    {
        return $this->hasOne(ModeratorUser::class, 'user_id', 'moderator_id');
    }

    public function verifiedUser()
    {
        return $this->hasOne(VerifiedUser::class, 'user_id', 'user_id');
    }

    public function answers()
    {
        return $this->belongsToMany(
            Answer::class, 
            'askleic.user_posts_answer',
            'user_id',                  
            'answer_id'                 
        )->using(UserPostsAnswer::class); 
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'author_id', 'user_id');
    }
}
