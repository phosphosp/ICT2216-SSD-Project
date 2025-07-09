<?php
// error.php

// Set the HTTP response code
http_response_code(500);

// Display a user-friendly message
echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Error</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8d7da;
            color: #721c24;
            text-align: center;
            padding: 50px;
        }
        h1 {
            font-size: 2em;
        }
        p {
            font-size: 1.2em;
        }
        a {
            color: #0056b3;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h1>Something went wrong.</h1>
    <p>We are sorry for the inconvenience. Please try again later.</p>
    <p><a href='/'>Return to Homepage</a></p>
</body>
</html>";
?>