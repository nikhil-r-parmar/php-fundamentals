
<!-- Write a PHP program to demonstrate data types in php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Types</title>
    <style>
        .details{color:red; font-family:Arial}
    </style>
</head>
<body>
    <?php 

        // Integer
        $age = 18;
        $rollNo = 15;

        // Character
        $grade = 'A';

        // Float
        $percentage = 91.5;

        // String
        $name = "Nikhil Parmar";
        $course = "BCA";

        // double
        $college_fees = 32000.00;

        // boolean
        $isStudent = true;


        echo "<h2 class='details'>Roll No: $rollNo</h2><br>";
        echo "<h2 class='details'>Name: $name</h2><br>";
        echo "<h2 class='details'>Age: $age</h2><br>";

        echo "<h2 class='details'>Course: $course</h2><br>";
        echo "<h2 class='details'>Percentage: $percentage</h2><br>";
        echo "<h2 class='details'>Grade: $grade</h2><br>";
        echo "<h2 class='details'>Fees: $college_fees</h2><br>";

        if($isStudent) {
            echo "<h2 class='details'>He is currently only Student</h2><br>";

        } else {
            echo "<h2 class='details'>He is currently working professional</h2><br>";

        }

    ?>
</body>
</html>