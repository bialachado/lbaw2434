<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;
      protected $table = 'askleic.vote';

      protected $fillable = [
          'vote_type',
          'user_id',
      ];
  
      protected $primaryKey = 'vote_id';
  
      protected $keyType = 'int';
  
      public $incrementing = true;
  
      public $timestamps = false;
  
      
      public function user()
      {
          return $this->belongsTo(User::class, 'user_id', 'user_id');
      }
  
      
      public function question()
      {
          return $this->hasOneThrough(Question::class, VoteOnQuestion::class, 'vote_id', 'question_id', 'vote_id', 'question_id');
      }
  
      public function answer()
      {
          return $this->hasOneThrough(Answer::class, VoteOnAnswer::class, 'vote_id', 'answer_id', 'vote_id', 'answer_id');
      }
      
      public function scopeUpvotes($query)
      {
        return $query->where('vote_type', true);
      }
      
      public function scopeDownvotes($query)
      {
        return $query->where('vote_type', false);
      }
}
