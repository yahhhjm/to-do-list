<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        // 'bio',
        // 'twitter_url',
        // 'github_url',
        // 'linkedin_url',
        // 'profile_picture',
    ];
}
