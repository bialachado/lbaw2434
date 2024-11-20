<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoteOnAnswer extends Model
{
    use HasFactory;

    protected $table = 'askleic.vote_on_answer'; // Nome da tabela
    public $timestamps = false; // Se a tabela não usa timestamps

    protected $fillable = [
        'vote_id',
        'answer_id',
    ];
}