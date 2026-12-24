
<!-- Write a PHP program to print Age, name, course using varibales. -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Details</title>
    <style>
        .details{color:blue};
    </style>
</head>
<body>
    <?php
        $name = "Nikhil";
        $age = 18;
        $course = "BCA";

        echo "<h1 class='details'>Name: $name</h1><br>";
        echo "<h1 class='details'>Age: $age</h1><br>";
        echo "<h1 class='details'>Course: $course</h1><br>";
    ?>
</body>
</html>