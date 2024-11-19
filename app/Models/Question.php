<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Question extends Model
{
    protected $table = 'question';

    protected $primaryKey = 'question_id';

    public $timestamps = false;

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
            if(!$question->created_date)
            {
                $question->created_date = Carbon::now();
            }
        });

        static::updating(function($question)
        {
            $question->edited_date = Carbon::now();
        });
    }

        
        /*public function author()
        {
            return this->belongsTo(User)            
        }
        */
}
