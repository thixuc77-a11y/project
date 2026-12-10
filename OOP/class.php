<?php
Class Student {
    public  $id;
    public  $name;
    public  $age;

    publc function __construct( $id, $name, $age) {
        $this->id = $id;
        $this->name = $name;
        $this->age = $age;
    }

    public function showInfo() void {
       echo"div class =Carh p-3 shadow-sm";
       echo"h5 clas= text-primary'> Thông Tin Sinh Viên </h5>";
       echo"<p><b>Tuổi: </b> $this->name </p>";
       echo"<p;><b>Tuổi: </b> $this->age </p;
            echo "</div>";

    }
}
?>