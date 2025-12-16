<?php

namespace App\Models;

use CodeIgniter\Model;

class CostsheetModel extends Model
{
    protected $table = 'costsheet';
    protected $primaryKey = 'id';

   protected $allowedFields = [
    'customer_name',
    'mobile_number',
    'flat_no',
    'type',
    'area',
    'rate',
    'carpet_area',
    'agr_cost',
    'mseb',
    'society_formation',
    'club_house',
    'total_paid',
    'stamp_duty',
    'maintenance',  
    'registration',
    'gst',
    'total_cost'
];

}
