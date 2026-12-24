
<!-- Write a PHP program to implement variable scope in php. -->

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

        $global = "This is Global Variable"; // global

        function scope() {
            global $global; // using global

            $local = "This is Local Variable";  // local

            static $staticVar = "This is static Variable";  // static 

            echo "<h2 class='details'>$global</h2>";
            echo "<h2 class='details'>$local</h2>";
            echo "<h2 class='details'>$staticVar</h2>";
        }

        scope();

    ?>
</body>
</html>