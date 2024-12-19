<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\UserPostsAnswers;
use App\Models\Vote;
use App\Models\VoteOnAnswer;
use App\Models\AnswerToAnswer;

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
        'verified',
        'answer_tsvectors'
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
            $answer->edited_date = Carbon::now();  // Update the edited_date on update
        });

        static::deleting(function($answer) {
            // Manually delete associated records

            // Delete related votes (if your Answer has a relationship with votes)
            $answer->votes()->delete();

            // Delete related users (if you have a 'users' relationship, like for likes or comments)
            $answer->users()->delete();

            // Delete the association between the answer and the question
            $answer->answerToQuestion()->delete();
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

    public function author()
    {
        return $this->hasOneThrough(
            User::class,                    // Modelo de destino (User)
            UserPostsAnswer::class,         // Modelo intermediário (UserPostsAnswer)
            'answer_id',                    // Chave estrangeira na tabela intermediária (UserPostsAnswer)
            'user_id',                       // Chave estrangeira no modelo de destino (User)
            'answer_id',                    // Chave primária no modelo Answer
            'user_id'                       // Chave primária no modelo UserPostsAnswer
        );
    }

    /*
    public function votes()
    {
        return $this->belongsToMany(
            Vote::class,
            'askleic.vote_on_answer',
            'answer_id',
            'vote_id'
        )->withPivot('vote_type');
    }
        */
        public function votes()
{
    return $this->belongsToMany(
        Vote::class,
        'askleic.vote_on_answer',
        'answer_id',
        'vote_id'
    )->select(
        'askleic.vote.*',
        'askleic.vote_on_answer.answer_id as vote_answer_id'
    );
}


    public function isVerified()
    {
        return $this->verified === true;
    }

    public function question()
    {
    return $this->hasOne(AnswerToQuestion::class, 'answer_id', 'answer_id');
    }

    public function mother_answer()
    {
        return $this->belongsToMany(
            Answer::class,          // The related model (Answer)
            'askleic.answer_to_answer',  // The pivot table name
            'answer_reply',         // The foreign key on the pivot table (the child answer)
            'answer'                // The related key on the pivot table (the mother answer)
        )->using(AnswerToAnswer::class);  // Use the pivot model if necessary
    }

    public function getQuestionId()
{
    // First, try to find the answer's question directly
    if ($this->question) {
        return $this->question->question_id;
    }

    // If no direct question, check the mother answer (i.e., the related answer)
    $motherAnswer = $this->mother_answer()->first();

    if ($motherAnswer && $motherAnswer->question) {
        return $motherAnswer->question->question_id;
    }
    return null;
}


    public function answerToQuestion()
    {
        return $this->hasOne(AnswerToQuestion::class, 'answer_id');  // Specify the correct foreign key
    }

    public function verify()
    {
        // Check if the answer is already verified
        if ($this->verified) {
            throw new \Exception('Answer is already verified.');
        }

        // Update the verified field to true
        $this->verified = true;

        // Save the changes
        $this->save();

        // Return the updated instance
        return $this;
    }

    public function answers()
    {
        return $this->belongsToMany(
            Answer::class,         
            'askleic.answer_to_answer', 
            'answer',          
            'answer_reply'             
        )->using(AnswerToAnswer::class); 
    }


    public function getReplyCount()
    {
        return $this->answers()->count(); 
    }

    public function getUpvotesAttribute()
{
    return $this->votes()->where('vote_type', true)->count();
}

public function getDownvotesAttribute()
{
    return $this->votes()->where('vote_type', false)->count();
}

public function upvotesCount()
{
    return $this->votes()
        ->where('askleic.vote.vote_type', true)
        ->count();
}

public function downvotesCount()
{
    return $this->votes()
        ->where('askleic.vote.vote_type', false)
        ->count();
}

}
