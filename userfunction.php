
<?php
    /*User defined functions that passes two parameters as Name1 and Name2 then concentrate
    the name in output as full name*/
    function getFullName($Name1, $Name2) {
        $fullName = $Name1 . " " . $Name2;
        //return $fullName;
        return $Name1 . " " . $Name2;
    }
    echo getFullName("John", "Doe");
    //form
?>