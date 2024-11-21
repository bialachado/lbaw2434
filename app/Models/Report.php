<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $table = 'askleic.report';

    protected $fillable = [
        'motive',
        'report_type',
        'date',
        'reporter_id',
    ];

    protected $primaryKey = 'report_id';

    protected $keyType = 'int';

    public $timestamps = false;

    /**
     * Relacionamento com o utilizador que criou o report
     */
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id', 'user_id');
    }

    /**
     * Relacionamento com a pergunta (se o report for de uma pergunta)
     */
    public function question()
    {
        return $this->belongsToMany(
            Question::class,
            'askleic.question_reports',
            'report_id',
            'question_id'
        );
    }

    /**
     * Relacionamento com a resposta (se o report for de uma resposta)
     */
    public function answer()
    {
        return $this->belongsToMany(
            Answer::class,
            'askleic.answer_reports',
            'report_id',
            'answer_id'
        );
    }

    /**
     *  todos os reports pendentes
     */
    public function scopePending($query)
    {
        return $query->whereDoesntHave('resolution');
    }

    /**
     * Marcar um report como resolvido
     */
    public function markAsResolved()
    {
        return $this->update(['resolved' => true]);
    }
}
