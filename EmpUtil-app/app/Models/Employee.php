<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'id';
    protected $fillable = ['emp_id', 'name', 'title', 'employeetype', 'location', 'termdate', 'hiredate', 'employeetype'];

    public function hours()
    {
        return $this->hasMany(Hour::class, 'emp_id', 'emp_id');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'emp_id');
    }

    use HasFactory;
}
