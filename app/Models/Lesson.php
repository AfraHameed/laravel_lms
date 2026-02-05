<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    // Fields that can be mass assigned
    protected $fillable = ['course_id', 'title', 'content'];

    // Relationship: A lesson belongs to a course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
