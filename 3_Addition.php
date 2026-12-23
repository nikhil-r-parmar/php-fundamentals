
<!-- Write a PHP program to perform Addition -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Addition</title>
</head>
<body>
    <h1>Addition of two Numbers</h1>
    <form method="post">
        <label for="firstNo">
            First Number: <input type="number" id="firstNo" name="firstNo" required>
        </label><br><br>
        <label for="secondNo">
            Second Number: <input type="number" id="secondNo" name="secondNo" required>
        </label><br><br>

        <button type="submit">Add</button>
    </form>

    <?php 
        $firstNo = "";
        $secondNo = "";
        $sum = "";

        if($_POST) {
            $firstNo = $_POST["firstNo"];
            $secondNo = $_POST["secondNo"];

            $sum = $firstNo + $secondNo;

            echo "Sum : $sum";
        }
    ?>
</body>
</html>