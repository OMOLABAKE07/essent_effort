<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinRequest extends Model
{
    use HasFactory;
	public $incrementing = false;
    protected $guarded = [];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            $user->id = Uuid::uuid4();
        });
    }
	public function classes()
    {
        return $this->belongsTo(Classes::class,'class_id', 'id');
    }
}
