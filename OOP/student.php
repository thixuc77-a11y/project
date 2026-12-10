<?php 
    class person{
        protected string $name;
        protected int $age;

        public function __construct(string $name, int $age){
            $this->name = $name;
            $this->age = $age;
        }

        public function showInfo(){
            echo "name: ".$this->name."<br>";
            echo "age: ".$this->age."<br>";
        }
    }


    class student extends person{
        private string $id;

        public function __construct(string $name, int $age, string $id){
            parent::__construct($name, $age);
            $this->id = $id;
        }

        public function showInfo(): void{
            parent::showInfo();
            echo "id: ".$this->id."<br>";
        }
    }

    $student = new student(name: "Nguyen Van A", age: 20, id: "SV001");
    $student->showInfo();
?>