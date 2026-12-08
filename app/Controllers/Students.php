<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class Students extends ResourceController
{
private $student;        
    
public function __construct()
    {
        $this->students = new Student();
    }
    public function addStudent()
    {
    $validation = $this->validate([
        "name"=> "required",
        "email"=> "required|valid_email|is_unique[students.email]",
        "studentcode" => "required|regex_match[/^[A-Za-z]{2}[0-9]{4}$/]|is_unique[students.studentcode]",
        ]);
        if (!$validation) {
            return $this->failValidationErrors($this->validator->getErrors());
        }
        $student =[
            "name" => $this->request->getVar("name"),
            "email" => $this->request->getVar("email"),
            "studentcode" => $this->request->getVar("studentcode")
            ];
        $studentId = $this->students->insert($student);
        if ($studentId) {
            $student['id'] = $studentId;
            return $this->respondCreated($student);
        }
        return $this->fail('Sorry! no student created');
    }    
        
    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        //
    }

    /**
     * Return a new resource object, with default properties.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        //
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        //
    }

    /**
     * Return the editable properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function edit($id = null)
    {
        //
    }

    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        //
    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        //
    }
}
