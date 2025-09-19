<?php

namespace App\Models;

use App\Models\Term;
use App\Models\Session;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SessionTerm extends Model
{
    use HasFactory;

    protected $table = 'session_terms';

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $fillable = [
        'id', 'session_id', 'term_id', 'status', 'enable_result_upload'
    ];

    protected $with = ['term','session'];

    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    public function session()
    {
        return $this->belongsTo(Session::class);
    }

    
    public function term_weeks()
    {
        return $this->hasMany(SessionTermWeek::class, 'session_term_id', 'id');
    }


    public function student_registration()
    {
        return $this->hasMany(Registration::class, 'session_term_id', 'id');
    }
}
