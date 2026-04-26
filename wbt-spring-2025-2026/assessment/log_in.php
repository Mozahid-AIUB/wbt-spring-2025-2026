<?php


$pageTitle = "Home Page";
$siteName  = "My PHP Website";

$currentYear = date("Y"); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #4CAF50;
            padding: 12px 30px;
            overflow: hidden;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            margin-right: 20px;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        .navbar a.active {
            border-bottom: 2px solid white;
            padding-bottom: 2px;
        }

        .content {
            margin: 30px;
        }

        h1 {
            margin-bottom: 5px;
        }

        /* Info table */
        .info-table {
            border-collapse: collapse;
            width: 500px;
            margin-top: 15px;
        }

        .info-table td {
            padding: 8px 12px;
            border: 1px solid #ddd;
        }

        .info-table td:first-child {
            font-weight: bold;
            background-color: #f2f2f2;
            width: 140px;
        }


        .footer {
            margin-top: 40px;
            padding: 12px 30px;
            background-color: #f2f2f2;
            border-top: 1px solid #ddd;
            font-size: 13px;
            color: #555;
        }
    </style>
</head>
<body>


    <div class="navbar">
        <a href="index.php" class="active">Home</a>
        <a href="contact.php">Contact</a>
    </div>

    <div class="content">

        <h1>Welcome to <?= $siteName ?></h1>
        <p>This is the home page. This website is built using HTML and PHP.</p>

        <?php
            echo "<p>Today's date is: <strong>" . date("d F Y") . "</strong></p>";
        ?>

        <h3>Site Information</h3>
        <table class="info-table">
            <tr>
                <td>Site Name</td>
                <td><?= $siteName ?></td>
            </tr>
            <tr>
                <td>Page</td>
                <td><?= $pageTitle ?></td>
            </tr>
            <tr>
                <td>Language</td>
                <td>PHP + HTML</td>
            </tr>
            <tr>
                <td>Current Year</td>
                <td><?= $currentYear ?></td>
            </tr>
        </table>

        <br>
        <p>Go to the <a href="contact.php">Contact Page</a> to send us a message.</p>

    </div>

    <!-- Footer -->
    <div class="footer">
        &copy; <?= $currentYear ?> <?= $siteName ?>. All rights reserved.
    </div>

</body>
</html>