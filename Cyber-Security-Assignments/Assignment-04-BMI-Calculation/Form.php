<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 20px; }
        .wrap { max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        .row { margin-bottom: 18px; }
        .row label { display: inline-block; width: 120px; font-weight: bold; }
        .row input[type="text"], .row input[type="number"] { padding: 6px; border: 2px solid #ddd; border-radius: 5px; font-size: 15px; width: 220px; }
        .row input:focus { border-color: #3498db; outline: none; }
        .error { color: #e74c3c; font-size: 13px; margin-left: 8px; }
        .btns { text-align: center; margin-top: 20px; }
        .btns input { padding: 10px 20px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin: 0 10px; color: #fff; }
        .btns input[type="submit"] { background: #3498db; }
        .btns input[type="submit"]:hover { background: #2980b9; }
        .btns input[type="reset"] { background: #e74c3c; }
        .btns input[type="reset"]:hover { background: #c0392b; }
        .radio-group { display: inline-block; }
        .radio-group label { width: auto; font-weight: normal; margin-right: 15px; }
    </style>
</head>
<body>
<div class="wrap">
<?php
session_start();

$errors = [];
$Name = $Gender = $Age = $Height = $Weight = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $Name = test_input($_POST["Name"] ?? "");
    if ($Name === "") {
        $errors["Name"] = "Name is required";
    } elseif (!preg_match("/^[a-zA-Z-' ]*$/", $Name)) {
        $errors["Name"] = "Only letters and white space allowed";
    }

    $Gender = test_input($_POST["Gender"] ?? "");
    if ($Gender === "") {
        $errors["Gender"] = "Gender is required";
    } elseif (!in_array($Gender, ["Male", "Female"], true)) {
        $errors["Gender"] = "Invalid gender";
    }

    $Age = test_input($_POST["Age"] ?? "");
    if ($Age === "") {
        $errors["Age"] = "Age is required";
    } elseif (!ctype_digit($Age) || (int)$Age <= 0) {
        $errors["Age"] = "Age must be a positive number";
    }

    $Height = test_input($_POST["Height"] ?? "");
    if ($Height === "") {
        $errors["Height"] = "Height is required";
    } elseif (!is_numeric($Height) || (float)$Height <= 0) {
        $errors["Height"] = "Height must be a positive number";
    }

    $Weight = test_input($_POST["Weight"] ?? "");
    if ($Weight === "") {
        $errors["Weight"] = "Weight is required";
    } elseif (!is_numeric($Weight) || (float)$Weight <= 0) {
        $errors["Weight"] = "Weight must be a positive number";
    }

    if (empty($errors)) {
        $_SESSION["Name"] = $Name;
        $_SESSION["Gender"] = $Gender;
        $_SESSION["Age"] = $Age;
        $_SESSION["Height"] = $Height;
        $_SESSION["Weight"] = $Weight;
        header("Location: BMI_Report.php");
        exit();
    }
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, "UTF-8");
}
?>
<h1>BMI Calculator</h1>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <div class="row"><label>Name:</label><input type="text" name="Name" value="<?php echo $Name; ?>"><span class="error"><?php echo $errors["Name"] ?? ""; ?></span></div>
    <div class="row"><label>Gender:</label>
        <div class="radio-group">
            <label><input type="radio" name="Gender" value="Male" <?php if ($Gender === "Male") echo "checked"; ?>> Male</label>
            <label><input type="radio" name="Gender" value="Female" <?php if ($Gender === "Female") echo "checked"; ?>> Female</label>
        </div>
        <span class="error"><?php echo $errors["Gender"] ?? ""; ?></span>
    </div>
    <div class="row"><label>Age:</label><input type="number" name="Age" value="<?php echo $Age; ?>"><span class="error"><?php echo $errors["Age"] ?? ""; ?></span></div>
    <div class="row"><label>Height (in):</label><input type="text" name="Height" value="<?php echo $Height; ?>"><span class="error"><?php echo $errors["Height"] ?? ""; ?></span></div>
    <div class="row"><label>Weight (lb):</label><input type="text" name="Weight" value="<?php echo $Weight; ?>"><span class="error"><?php echo $errors["Weight"] ?? ""; ?></span></div>
    <div class="btns">
        <input type="submit" value="Submit">
        <input type="reset" value="Clear">
    </div>
</form>
</div>
</body>
</html>