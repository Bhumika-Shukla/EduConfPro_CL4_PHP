<?php

namespace App\Models;

use CodeIgniter\Model;

class CertificateModel extends Model
{
    // Make sure this table name matches image_f7db98.jpg exactly
    protected $table            = 'certificates'; 
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'user_id', 
        'student_name', 
        'event_name', 
        'category', 
        'issue_date', 
        'description', 
        'certificate_uid'
    ];
    protected $useTimestamps    = true;
}