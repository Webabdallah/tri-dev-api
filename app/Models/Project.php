<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'subtitle',
        'slug',
        'description',
        'category',
        'image_url',
        'video_url',
        'schema_url',
        'github_url',
        'youtube_url',
        'tags',
        'is_published',
    ];

    protected $casts = [
        'tags' => 'array',
        'is_published' => 'boolean',
    ];

    // Relation Many-to-Many avec Skills
    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'project_skill');
    }
}