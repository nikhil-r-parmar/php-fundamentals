
<!-- Write a PHP program to check given number is odd or even -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OddEven</title>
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
        <h1>Odd/Even Checker</h1>
        <form method="post">
            <input type="number" name="number" placeholder="Enter the number" required>
            <button type="submit">Check Number</button>
        </form>

        <?php 
        
            if($_POST) {
                $num = $_POST["number"];

                if($num % 2 == 0) {
                    echo "<p><b>Given Number '$num' is Even";
                    
                } else {
                    echo "<p><b>Given Number '$num' is Odd";

                }

            }
        ?>
    </div>
</body>
</html>