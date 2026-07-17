<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
        'profile_image_url',
        'cv_file_url',
        'linkedin_url',
        'github_url',
        'twitter_url',
    ];
}
