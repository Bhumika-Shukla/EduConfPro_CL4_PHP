<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';

    // In fields ko allow karna zaroori hai taaki 'security' logic kaam kare
    protected $allowedFields = [
        'username', 
        'email', 
        'password', 
        'role',
        'security_question', // Added
        'security_answer'    // Added
    ];
}