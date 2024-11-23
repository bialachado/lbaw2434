<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected $table = 'tag'; 

    protected $primaryKey = 'tag_id';

    public $timestamps = false;

    protected $keyType = 'int';

    protected $fillable = [
        'acronym', 
        'full_name', 
        'description'
    ]; 

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($tag) {
            if (strlen($tag->description) > 300) {
                throw new \InvalidArgumentException("Description must not exceed 300 characters.");
            }
        });
    }

    // Relationship to Questions (many-to-many)
    public function questions()
    {
        return $this->belongsToMany(
            Question::class,
            'askleic.question_has_tag', // Tabela pivot
            'tag_id', // Chave estrangeira de tag
            'question_id' // Chave estrangeira de question
        );
    }
}
