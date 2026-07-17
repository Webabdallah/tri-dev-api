<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'description',
        'tags',
        'sort_order',
    ];

    protected $casts = [
        'tags' => 'array',
    ];

    // Relation Many-to-Many avec Projects
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_skill');
    }
}