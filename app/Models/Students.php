<?php

namespace App\Models;

use CodeIgniter\Model;

class Students extends Model
{
    protected $table            = 'students';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ["studentcode", "name", "email", "studypoints", ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
    "name"=> "required",
    "email"=>"required|valid_email",
    "studentcode"=> "required|regex_match[/^[A-Za-z]{2}[0-9]{4}$/]",
    "studypoints"=> "required"
    ];   
}