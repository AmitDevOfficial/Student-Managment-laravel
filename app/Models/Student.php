<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'id';

    public function books(){
        return $this->hasMany(Book::class, 'stu_id', 'stu_id');
    }
}
