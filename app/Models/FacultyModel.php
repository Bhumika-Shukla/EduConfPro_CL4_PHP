<?php

namespace App\Models;

use CodeIgniter\Model;

class FacultyModel extends Model
{
    protected $table      = 'faculties';
    protected $primaryKey = 'id';

    // Yahan bhi 'user_id' add karein
    protected $allowedFields = [
        'user_id', 
        'mobile', 
        'department', 
        'designation'
    ];
}