<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $table = 'askleic.report';
    
    protected $primaryKey = 'report_id';

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'report_id',
        'motive',
        'date',
        'reporter_id'
    ];

    /**
     * Relacionamento com o utilizador que criou o report
     */
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id', 'user_id');
    }
}
