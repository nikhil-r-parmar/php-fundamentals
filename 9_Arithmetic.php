
<!-- Write a php program to perform arithmetic operations (simple calculator) -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: Arial, sans-serif;
            background: #eef2ff;
        }
        .card {
            width: 300px;
            padding: 24px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 8px 20px #0002;
            text-align: center;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin: 6px 0;
            box-sizing: border-box;
        }
        button {
            border: 0;
            border-radius: 6px;
            background: #4f46e5;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="card">
        <form method="post">
            <input type="number" name="firstNo" placeholder="Enter first number" required>
            <input type="number" name="secondNo" placeholder="Enter second number" required> 

            <button type="submit" name="add">Add (+)</button>
            <button type="submit" name="subtract">Subtract (-)</button>
            <button type="submit" name="multiply">Multiply (*)</button>
            <button type="submit" name="divide">Divide (/)</button>
        </form>
    </div>
    <?php 
        $sum = "";
        $sub = "";
        $mult = "";
        $div = "";

        if($_POST) {

            if (isset($_POST["add"])) {
                $sum = $_POST["firstNo"] + $_POST["secondNo"];
                echo "<p><b>Addition: $sum</b></p>";

            } else if (isset($_POST["subtract"])) {
                $sub = $_POST["firstNo"] - $_POST["secondNo"];
                echo "<p><b>Subtraction: $sub</b></p>";

            } else if (isset($_POST["multiply"])) {
                $mult = $_POST["firstNo"] * $_POST["secondNo"];
                echo "<p><b>Multiplication: $mult</b></p>";

            } else {
                $div = $_POST["firstNo"] / $_POST["secondNo"];
                echo "<p><b>Division: $div</b></p>";

            }

        }

    ?>
</body>
</html>