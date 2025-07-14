<?php

namespace App\Models;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MinistryStaff extends Model
{
    use HasFactory;
    /**
     * The data type of the auto-incrementing ID.
     *
     * @var string
     */
    protected $keyType = 'string';
    
    public $incrementing = false;

    protected $primaryKey = 'user_id';
    
    protected $with = ['user', 'lga'];
    protected $guarded = [];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    

    public function lga(): BelongsTo
    {
        return $this->belongsTo(StateLga::class, 'zonal_lga_id', 'id');
    }


    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($instance) {
            
        });

        static::created(function ($instance) {
            // $instance->user->assignRole('ministry_staff');
            if($instance->staff_type == 'zonal'){
                $roles = Role::where('name', 'zonal_officer')->first();
                $instance->user->roles()->attach($roles);
            }else{
                $roles = Role::where('name', 'ministry_staff')->first();
                $instance->user->roles()->attach($roles);
            }
            
        });
    }
}
