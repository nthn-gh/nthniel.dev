<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // Columns we are allowed to fill with Project::create() and ->update()
    protected $fillable = [
        'title',
        'description',
        'category',
        'project_url',
    ];
}
