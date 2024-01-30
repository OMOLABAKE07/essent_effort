<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Package extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function modules():BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'package_module', 'package_id', 'module_id')->orderBy('mod_name');
    }
}
