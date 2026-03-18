<?php namespace App\Models;
use CodeIgniter\Model;

class EventModel extends Model {
    protected $table = 'events';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'category', 'event_name', 'status', 'payment_type', 
        'amount', 'event_date', 'event_time', 'event_image', 'details',
        'admin_status' // Yeh naya field add kiya
    ];
}