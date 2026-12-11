<?php

namespace App\Controllers;
use App\Models\Students as StudentsModel;
use App\Models\grades as GradesModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use Config\Database;
class Students extends ResourceController
{    
protected $students;
protected $grades;
protected $db;
public function __construct()
    {
        $this->students = new StudentsModel();
        $this->grades = new GradesModel();
        $this->db = Database::connect();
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
     public function addgrade() {
        $validation = $this->validate([    
            "coursecode"=> "required",
            "grade"=> "required",
            "studypoints"=> "required|integer"
            ]);
        if (!$validation) {
            return $this->failValidationErrors($this->validator->getErrors());
        }
        $grade =[
            "studentcode" => $this->request->getVar("studentcode"),
            "coursecode" => $this->request->getVar("coursecode"),
            "grade" => $this->request->getVar("grade"),
        ];
        $studentcode = $this->request->getVar("studentcode");
        $studypoints = (int) $this->request->getVar("studypoints");
        $student = $this->students->where("studentcode", $studentcode)->first();
        if (!$student) {
            return $this->failNotFound("error!");    
        }
        $student["grades"] = $this->grades ->where("studentcode", $student["studentcode"])->findAll();
        $this->db->transStart();
        $this->grades->insert($grade);
        $this->students->update($student["id"], [
        "studypoints" => (int) $student["studypoints"] + (int)$studypoints]);
     $this->db->transComplete();
     if ($this->db->transStatus() === false) {
        return $this->fail("Grade could not be added");
     }else {
        return $this->respond($student);   
     }
        }
     public function updategrade($studentcode = null) {
        $validation = $this->validate([
            "coursecode" => "required",
            "grade" => "required"
        ]); 
        if(!$validation) {
            return $this->failValidationErrors($this->validator->getErrors());
        }   
     $student = $this->students->where("studentcode", $studentcode)->first();
        if(!$student) {
            return $this->failNotFound("error!");    
        }  
     $grade = $this->grades->where(["studentcode" => $studentcode, "coursecode" => $this->request->getVar("coursecode")])->first();
     if(!$grade) {
        return $this->failNotFound("error!");    
     }
     $newgrade =[
        "grade" => $this->request->getVar("grade")
        ];
        $this->grades->update($grade["gradeid"], $newgrade);
        $student["grade"] = $newgrade["grade"];
        return $this->respond($student);
     }
     public function findbelowlimit($studypoints = null) {
        $students = $this->students->where("studypoints < ", $studypoints)->findAll();
        if($students) {
        foreach($students as &$student) {
            $student["grades"] = $this->grades->where("studentcode", $student["studentcode"])->findAll();
        }
        }else{   
        return $this->fail("Not found!");           
        }
        }
    }