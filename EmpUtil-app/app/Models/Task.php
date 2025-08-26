<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'tasks';
    protected $primaryKey = 'id';
    protected $fillable = ['task_id', 'category'];

    public function hours()
    {
        return $this->hasMany(Hour::class, 'TaskID', 'task_id');
    }

    use HasFactory;
}
