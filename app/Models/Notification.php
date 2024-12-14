<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    // Nome correto da tabela na base de dados
    protected $table = 'notification';

    // Colunas que podem ser preenchidas
    protected $fillable = [
        'user_id',
        'question_id',
        'answer_id',
        'responder_id',
        'created_at',
        'is_read',
    ];

    // Relacionamento com o utilizador
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relacionamento com a pergunta
    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    // Relacionamento com a resposta
    public function answer()
    {
        return $this->belongsTo(Answer::class, 'answer_id');
    }
}
