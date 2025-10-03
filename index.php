<?php
/**
 * Simple PHP Hello World Application
 *
 * This is a basic PHP script that demonstrates:
 * - Basic PHP syntax
 * - Variables
 * - Functions
 * - Output
 */

// Define a greeting function
function greet($name) {
    return "Hello, " . htmlspecialchars($name) . "!";
}

// Get current date and time
$currentDateTime = date('Y-m-d H:i:s');

// Display greeting
$userName = "World";
$greeting = greet($userName);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
        }
        .info {
            color: #666;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo $greeting; ?></h1>
        <p>Welcome to my first PHP project on GitHub!</p>
        <div class="info">
            <p><strong>Current time:</strong> <?php echo $currentDateTime; ?></p>
            <p><strong>PHP version:</strong> <?php echo phpversion(); ?></p>
            <p><strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></p>
        </div>
    </div>
</body>
</html>
