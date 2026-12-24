
<?php
    // Write a php program to implementt arrays in php

    // 1. Indexed Array
    $fruits = ["Mango", "Banana", "Orange", "Watermelon"];
    echo "$fruits[0]<br>";

    // 2. Associative Array
    $user = ["Name" => "Nikhil", "Role" => "Admin"];
    echo $user["Name"]."<br>";

    // 3. Multidimensional Array
    $students = [
        ["rollNo" => 18, "name" => "Nikhil"],
        ["rollNo" => 45, "name" => "Prem"]
    ];
    echo $students[1]["rollNo"];
?>