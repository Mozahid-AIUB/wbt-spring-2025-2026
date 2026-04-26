<?php 
ini_set('display_errors', 1);
error_reporting(E_ALL);

$fNameErr = $lNameErr = $emailErr = $phoneErr = $passErr = "";
$fName = $lName = $email = $phone = "";

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["firstname"])) { $fNameErr = "First Name is required"; } 
    else { $fName = test_input($_POST["firstname"]); }

    if (empty($_POST["lastname"])) { $lNameErr = "Last Name is required"; } 
    else { $lName = test_input($_POST["lastname"]); }

    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    if (empty($_POST["phone"])) { $phoneErr = "Phone required"; } 
    else { $phone = test_input($_POST["phone"]); }

    if (empty($_POST["password"])) {
        $passErr = "Password is required";
    } else {
        $password = $_POST["password"];
        if (strlen($password) < 8) {
            $passErr = "Password must be at least 8 characters long";
        }
    }

    if (empty($fNameErr) && empty($lNameErr) && empty($emailErr) && empty($phoneErr) && empty($passErr)) {
        echo "<h3 style='text-align:center; color:green; position: absolute; top: 10%; width: 100%;'>Registration Successful!</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup Page</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .error { color: #d93025; font-size: 12px; font-weight: bold; }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }
        input[type="submit"]:hover { background-color: #0056b3; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Signup Form</h2>
        
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            
            <label>First Name:</label>
            <input type="text" name="firstname" value="<?php echo $fName;?>">
            <span class="error"><?php echo $fNameErr;?></span><br><br>

            <label>Last Name:</label>
            <input type="text" name="lastname" value="<?php echo $lName;?>">
            <span class="error"><?php echo $lNameErr;?></span><br><br>

            <label>Email Address:</label>
            <input type="email" name="email" value="<?php echo $email;?>">
            <span class="error"><?php echo $emailErr;?></span><br><br>

            <label>Phone Number:</label>
            <input type="text" name="phone" value="<?php echo $phone;?>">
            <span class="error"><?php echo $phoneErr;?></span><br><br>

            <label>Password (Min 8 chars):</label>
            <input type="password" name="password">
            <span class="error"><?php echo $passErr;?></span><br><br>

            <input type="submit" name="signup" value="Create Account" style="width: 100%;">

        </form>
    </div>

</body>
</html>