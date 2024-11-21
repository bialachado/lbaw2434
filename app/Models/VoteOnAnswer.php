<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class VoteOnAnswer extends Pivot
{
    use HasFactory;

    // tabela associada
    protected $table = 'askleic.vote_on_answer';

    // Sem primary key individual (chave composta)
    protected $primaryKey = null;

    public $incrementing = false;

    // Sem timestamps
    public $timestamps = false;

    protected $fillable = [
        'vote_id',
        'answer_id',
    ];
}