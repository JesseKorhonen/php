<?php

namespace App\Database\Migrations;

    use CodeIgniter\Database\Migration;

    class Students extends Migration
    {
        public function up()
        {
        $this->forge->addField([
        "id"=>[
        "type"=> "INT",
        "auto_increment"=> true
            ],
        "username"=>[
        "type"=> "VARCHAR",
        "constraint"=> "100",
        "null"=> false,
        ],
        "password"=>[
            "type"=> "VARCHAR",
            "constraint"=> "255",
            "null"=> false
        ],
                    ]);
        $this->forge->addKey("id", true);
        $this->forge->createTable("users");                
        $this->forge->addField([
        "id"=>[
        "type"=> "INT",
        ],
        "studentid"=>[
        "type"=> "INT",
        "auto_increment" => true,
        ],
        "studentcode"=>[
        "type"=> "CHAR",
        "constraint"=> "6",
        "null"=> false,
        ],
        "name"=>[
        "type"=> "VARCHAR",
        "constraint"=> "100",
        "null"=> false
        ],
        "email"=>[
        "type"=> "VARCHAR",
        "constraint"=> "50",
        "null"=> false
        ],
        "studypoints"=>[
        "type"=> "INT",
        "default"=> 0
        ]
    ]);
    $this->forge->addUniqueKey("studentcode");
    $this->forge->addKey("studentid", true);
    $this->forge->addForeignKey("id", "users", "id");
    $this->forge->createTable("students");                
    $this->forge->addField([
    "gradeid"=>[
        "type"=> "INT",
        "auto_increment"=> true
    ],
    "studentcode"=>[
        "type"=> "CHAR",
        "constraint"=> "6",
        "null"=> false
    ],
    "coursecode"=>[
        "type"=> "VARCHAR",
        "constraint"=> "15"
        ],
    "grade"=>[
        "type"=> "int"
    ]
    ]);
    $this->forge->addUniqueKey(["studentcode", "coursecode"], "UC_grade");
    $this->forge->addForeignKey("studentcode", "students", "studentcode");
    $this->forge->addKey("gradeid", true);
    $this->forge->createTable("grades");                
    }
    public function down()
        {
        $this->forge->dropTable("grades");
        $this->forge->dropTable("students");
        $this->forge->dropTable("students");
        }
    }
