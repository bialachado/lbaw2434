<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\UserPostsAnswers;
use App\Models\Vote;
use App\Models\VoteOnAnswer;

class Answer extends Model
{
    protected $table = 'askleic.answer';

    protected $primaryKey = 'answer_id';

    public $timestamps = false;  // Disable the default timestamps as we're manually handling them

    protected $keyType = 'int';

    protected $fillable = [ 
        'content', 
        'created_date', 
        'edited_date', 
        'verified'
    ];

    protected $dates = ['created_date', 'edited_date'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function($answer)
        {
            // If created_date is not set, use current timestamp (though it's now handled by the database default)
            if(!$answer->created_date)
            {
                $answer->created_date = Carbon::now();
            }

            if(!$answer->verified)
            {
                $answer->verified = FALSE;
            }


        });

        static::updating(function($answer)
        {
            $answer->edited_date = Carbon::now(); 
        });
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class, 
            'askleic.user_posts_answer', 
            'answer_id',                 
            'user_id'                    
        )->using(UserPostsAnswer::class);
    }

    public function votes()
    {
        return $this->belongsToMany(
            Vote::class, 
            'askleic.vote_on_answer', 
            'answer_id',  
            'vote_id' 
        )->using(VoteOnAnswer::class); 
    }

    public function isVerified()
    {
        return $this->verified === true;
    }

    public function question()
    {
    return $this->hasOne(AnswerToQuestion::class, 'answer_id', 'answer_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id', 'user_id');
    }
}
