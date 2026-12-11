<?php

namespace App\Models;

use CodeIgniter\Model;

class Grades extends Model
{
    protected $table            = 'grades';
    protected $primaryKey       = 'gradeid';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ["studentcode", "coursecode", "grade"];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        "studentcode"=> "required|regex_match[/^[A-Za-z]{2}[0-9]{4}$/]",
        "coursecode"=> "required",
        "grade"=> "required"
        ];
}