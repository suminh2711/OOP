<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông Báo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        div {
            text-align: center;
            background-color: bisque;
            padding: 20px;
        }
        form {
            max-width: 400px;
            margin: 0 auto;
        }
        h1 {
            color: blue;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 10px;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div>
        <form action="hienthi.php" method="post">
        <h1>THÔNG BÁO</h1>
        <label for="input">Message: </label>
        <input type="text" id="input" name="name" required>
        <button type="submit">OK</button>
    </form>
</div>

</body>
</html>


