<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    // The attributes that are mass assignable.
    protected $fillable = ['name', 'roleCode', 'description'];

    // The table associated with the model.
    protected $table = 'roles';

    // The primary key associated with the table.
    protected $primaryKey = 'id';

    // Indicates if the IDs are auto-incrementing.
    public $incrementing = true;

    // Indicates if the model should be timestamped.
    public $timestamps = true;

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
