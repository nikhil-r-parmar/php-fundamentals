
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
    <form action="#" method="post">
        <label for="firstno">
            First Number: <input type="number" id="firstno" name="firstno" required>
        </label><br><br>
        <label for="secondno">
            Second Number: <input type="number" id="secondno" name="secondno" required>
        </label>
    </form>

    <?php 
        if($_POST) {
            $fistNo = $_POST["firstno"];
            $secondNo = $POST["secondno"];

            $sum = firstNo + secondNo;

            echo "Sum : $sum";
        }
    ?>
</body>
</html>