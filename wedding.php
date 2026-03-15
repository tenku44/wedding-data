<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Title</title>
    <link rel="stylesheet" href="styles.css">
    <style>
    </style>
</head>
<body>

    
    <div>
        <?php
            $username = "redacted";
            $password = "redacted";
            $servername = "redacted";
            $dbname = "redacted";

            $conn = mysqli_connect($servername, $username, $password, $dbname);

            if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
            }
        ?>
    </div>

    <script src="script.js"></script>

    <script>

    </script>
</body>
</html>
