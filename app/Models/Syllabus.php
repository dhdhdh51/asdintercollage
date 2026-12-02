<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Syllabus extends Model
{
    // "Syllabus" does not pluralize to "syllabi" via Laravel's inflector,
    // so set the table name explicitly.
    protected $table = 'syllabi';

    protected $fillable = ['class_id', 'title', 'description', 'file_path', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }
}
