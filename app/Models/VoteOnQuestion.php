<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoteOnQuestion extends Model
{
    use HasFactory;

    // tabela associada
    protected $table = 'askleic.vote_on_question';

    protected $fillable = [
        'vote_id',
        'question_id',
    ];

    // Sem primary key individual (chave composta)
    protected $primaryKey = null;

    public $incrementing = false;

    // Sem timestamps
    public $timestamps = false;
}
