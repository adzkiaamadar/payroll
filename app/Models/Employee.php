<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Salary;

class Employee extends Model
{
    protected $table = 'employees';
    protected $fillable = [
        'name',
        'nip',
        'position',
        'salary',
        'join_date',
    ];

    public function salaries(){
        return $this->hasMany(Salary::class);
    }
}
