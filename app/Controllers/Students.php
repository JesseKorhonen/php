<?php

namespace App\Controllers;
use App\Models\Students;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class Students extends ResourceController
{    
protected $students;
public function __construct()
    {
        $this->students = new Students();
    }
    public function findAll()
    {
        $students = $this->students->findAll();
        return $this->respond($students);   
    }
    }
