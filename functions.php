<?php

// User defined functions without parameters/arguments
function AddNumbers(){
    $a = 20;
    $b = 30;
    $sum = $a + $b;
    echo "The sum of $a and $b is: $sum";
}
AddNumbers();

// User defined functions with parameters/arguments
function AddTwoNumbers($num1, $num2){
    $sum = $num1 + $num2;
    echo "The sum of $num1 and $num2 is: $sum";
}
AddTwoNumbers(50, 60);

// Built-in functions
/*1.External php files inclusion functions
    include() - includes and evaluates the specified file
    include_once() - includes and evaluates the specified file during the execution of the script.
    This is a behavior similar to the include() function, with the only difference being that if the code from a file has already been included,
    it will not be included again, and include_once() returns TRUE.
    require() - includes and evaluates the specified file. If the file is not found, it will produce a fatal error and stop the script.
    require_once() - includes and evaluates the specified file during the execution of the script.*/
    
/*2.php-mysql database functions
    mysqli_connect() - opens a new connection to the MySQL server
    mysqli_query() - performs a query against the database
    mysqli_fetch_array() - fetches a result row as an associative array, a numeric array, or both
    mysqli_fetch_assoc() - fetches a result row as an associative array
    mysqli_fetch_object() - fetches a result row as an object
    mysqli_num_rows() - gets the number of rows in a result
    mysqli_close() - closes a previously opened database connection*/
