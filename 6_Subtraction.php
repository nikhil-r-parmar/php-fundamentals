
<!-- write a php program to perform subtraction -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subtraction</title>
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
        <h1>Subtraction</h1>
        <form method="post">
            <label for="firstNo">
                <input type="number" name="firstNo" placeholder="Enter first number" required> 
            </label><br><br>
            <label for="secondNo">
                <input type="snumber" name="secondNo" placeholder="Enter second number" required> 
            </label><br><br>
            <button type="submit">Subtract</button>
        </form>
    </div>

    <?php
        $sub = "";

        if($_POST) {

            $sub = $_POST["firstNo"] - $_POST["secondNo"];

            echo "<p><b>Subtraction: $sub</b></p>";
        }
    ?>
</body>
</html>