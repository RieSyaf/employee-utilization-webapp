<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hour extends Model
{


    public function employee()
    {
        return $this->belongsTo(Employee::class, 'emp_id', 'emp_id');
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'TaskID', 'task_id');
    }

    use HasFactory;
}
