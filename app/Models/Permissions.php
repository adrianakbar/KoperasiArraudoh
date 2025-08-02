<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permissions extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'module',
        'description',
    ];
    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function roles(): BelongsToMany
    {
        // Parameter kedua ('role_permissions') adalah nama tabel pivot.
        return $this->belongsToMany(Role::class, 'role_permissions');
    }
}
