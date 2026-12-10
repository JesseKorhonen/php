<?php

namespace App\Controllers;
use App\Models\Students as StudentsModel;
use App\Models\grades as GradesModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class Students extends ResourceController
{    
protected $students;
protected $grades;
public function __construct()
    {
        $this->students = new StudentsModel();
        $this->grades = new GradesModel();
        }
    public function index()
    {
        $students = $this->students->findAll();
        foreach($students as &$student) {
            $student["grades"] = $this->grades->where("studentcode", $student["studentcode"])->findAll();
        }
        return $this->respond($students);   
    }
    public function create() {
        $validation = $this->validate([
            "name" => "required",
            "email" => "required|valid_email|is_unique[students.email]",
            "studentcode" => "required|regex_match[/^[A-Za-z]{2}[0-9]{4}$/]|is_unique[students.studentcode]"
        ]);
        if (!$validation) {
            return $this->failValidationErrors($this->validator->getErrors());
        }
        $student= [
            "name" => $this->request->getVar("name"),
            "email" => $this->request->getVar("email"),
            "studentcode" => $this->request->getVar("studentcode"),                 
        ];
        $id = $this->students->insert($student);
        if ($id) {
            $student["id"] = $id;
            return $this->respondCreated($student);
        } else {
            return $this->fail('Sorry! no student created');
        }
    }
    public function show($id = null) {
        $student = $this->students->find($id);
        if ($student) {
            $student["grades"] = $this->grades ->where("studentcode", $student["studentcode"])->findAll();            
        return $this->respond($student);
        } else {
            return $this->failNotFound('Sorry! no student found');    
        }
    }
    public function findByStudentcode($studentcode = null) {
        $student = $this->students->where("studentcode", $studentcode)->first();
        if ($student) {
            $student["grades"] = $this->grades ->where("studentcode", $student["studentcode"])->findAll();
            return $this->respond($student);
        }else {
            return $this->failNotFound('Sorry! no student found');    
        }
        }
    }