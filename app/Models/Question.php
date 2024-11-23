<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Answer;
use App\Models\AnswerToQuestion;
use App\Models\VoteOnQuestion;
use App\Models\Vote;
use App\Models\Tag;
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
        'author_id',
        'tag_id'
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

    public function tag()
    {
        return $this->belongsTo(Tag::class, 'tag_id', 'tag_id');
    }

    public function scopeSearch(Builder $query, $term)
    {
        $term = preg_replace('/[^\w\sáàãâäéèêëíìîïóòôöúùûüç]/i', ' ', $term);
        $term = preg_replace('/\s+/', ' & ', $term); 

        if (empty($term)) {
            // If term is empty after sanitization, return a message
            session()->flash('error', 'Your search term is invalid or empty. Please try again with valid terms.');
            return redirect()->route('search'); // Redirect to the search page
        }

        return $query->selectRaw(
            "question.*, ts_rank(to_tsvector('english', question.content), to_tsquery('english', ?)) AS rank",
            [$term]
        )
        ->join('answer_to_question', 'question.question_id', '=', 'answer_to_question.question_id') 
        ->join('answer', 'answer_to_question.answer_id', '=', 'answer.answer_id')
        ->whereRaw(
            "(to_tsvector('english', question.content) @@ to_tsquery('english', ?)) OR 
            (to_tsvector('english', answer.content) @@ to_tsquery('english', ?))",
            [$term, $term]
        )
        ->distinct()
        ->orderByDesc('rank');
        
    }

    
}
