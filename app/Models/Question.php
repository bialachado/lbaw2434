<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Answer;
use App\Models\AnswerToQuestion;
use App\Models\Vote;
use App\Models\VoteOnQuestion;
use App\Models\Report;
use App\Models\QuestionReports;

use Carbon\Carbon;


class Question extends Model
{
    protected $table = 'askleic.question';

    protected $primaryKey = 'question_id';

    public $timestamps = false;  // Disable the default timestamps as we're manually handling them

    protected $keyType = 'int';

    protected $fillable = [
        'title', 
        'content', 
        'created_date', 
        'edited_date', 
        'author_id'
    ];

    protected $dates = ['created_date', 'edited_date'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function($question)
        {
            // If created_date is not set, use current timestamp (though it's now handled by the database default)
            if(!$question->created_date)
            {
                $question->created_date = Carbon::now();
            }
        });

        static::updating(function($question)
        {
            $question->edited_date = Carbon::now();  // Update the edited_date on update
        });
    }

    // Add relationship to user
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id', 'user_id');
    }

    public function votes()
    {
        return $this->belongsToMany(
            Vote::class, 
            'askleic.vote_on_question', 
            'question_id',  
            'vote_id' 
        )->using(VoteOnQuestion::class); 
    }

    public function answers()
    {
        return $this->belongsToMany(
            Answer::class,         
            'askleic.answer_to_question', 
            'question_id',          
            'answer_id'             
        )->using(AnswerToQuestion::class); 
    }

    public function reports()
    {
        return $this->belongsToMany(
            Report::class,
            'askleic.question_reports',
            'question_id',
            'report_id'
        )->using(QuestionReports::class);
    }
}
