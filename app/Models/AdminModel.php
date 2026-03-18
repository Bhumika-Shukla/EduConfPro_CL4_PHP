<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model 
{
    protected $table      = 'admins';
    protected $primaryKey = 'id';
    
    // Yahan 'favorite_color' add kar diya gaya hai taaki reset process kaam kare
    protected $allowedFields = ['username', 'email', 'password', 'favorite_color'];
}