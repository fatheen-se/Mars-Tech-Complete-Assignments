<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Resident</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 20px; }
        .wrap { max-width: 620px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        .row { margin-bottom: 16px; }
        .row label { display: block; font-weight: bold; margin-bottom: 6px; color: #333; }
        .row input[type="text"], .row input[type="date"], .row input[type="email"], .row input[type="tel"], .row textarea, .row select { width: 100%; padding: 8px; border: 2px solid #ddd; border-radius: 5px; font-size: 15px; box-sizing: border-box; }
        .row textarea { resize: vertical; min-height: 60px; }
        .radio-group label { font-weight: normal; margin-right: 15px; }
        .error { color: #e74c3c; font-size: 13px; }
        .btns { text-align: center; margin-top: 20px; }
        .btns input { padding: 10px 20px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin: 0 10px; color: #fff; }
        .btns input[type="submit"] { background: #3498db; }
        .btns input[type="submit"]:hover { background: #2980b9; }
        .btns input[type="reset"] { background: #e74c3c; }
        .success { text-align: center; }
        .success h2 { color: #27ae60; }
        .success a { color: #3498db; text-decoration: none; }
        .back { text-align: center; margin-top: 20px; }
        .back a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrap">
<?php
require_once "config.php";

$errors = [];
$full_name = $dob = $nic = $address = $phone = $email = $occupation = $gender = $registered_date = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = test_input($_POST["full_name"] ?? "");
    if ($full_name === "") {
        $errors["full_name"] = "Full name is required";
    } elseif (!preg_match("/^[a-zA-Z .'-]+$/", $full_name)) {
        $errors["full_name"] = "Full name must contain letters only";
    }

    $dob = test_input($_POST["dob"] ?? "");
    if ($dob === "") {
        $errors["dob"] = "Date of birth is required";
    }

    $nic = test_input($_POST["nic"] ?? "");
    if ($nic === "") {
        $errors["nic"] = "NIC is required";
    } elseif (strlen($nic) > 12) {
        $errors["nic"] = "NIC must be at most 12 characters";
    }

    $address = test_input($_POST["address"] ?? "");
    if ($address === "") {
        $errors["address"] = "Address is required";
    }

    $phone = test_input($_POST["phone"] ?? "");
    if ($phone === "") {
        $errors["phone"] = "Phone number is required";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors["phone"] = "Phone number must be 10 digits";
    }

    $email = test_input($_POST["email"] ?? "");
    if ($email === "") {
        $errors["email"] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format";
    }

    $occupation = test_input($_POST["occupation"] ?? "");

    $gender = test_input($_POST["gender"] ?? "");
    if ($gender === "" || !in_array($gender, ["Male", "Female", "Other"], true)) {
        $errors["gender"] = "Please select a gender";
    }

    $registered_date = test_input($_POST["registered_date"] ?? "");
    if ($registered_date === "") {
        $registered_date = date("Y-m-d");
    }

    if (empty($errors)) {
        $occ = ($occupation === "") ? null : $occupation;
        $reg = $registered_date . " 00:00:00";
        $stmt = mysqli_prepare($mysqli, "INSERT INTO residents (full_name, dob, nic, address, phone, email, occupation, gender, registered_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssssssss", $full_name, $dob, $nic, $address, $phone, $email, $occ, $gender, $reg);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            echo '<div class="success">';
            echo '<h2>Resident Added Successfully</h2>';
            echo '<p><b>Full Name:</b> ' . htmlspecialchars($full_name) . '</p>';
            echo '<p><b>Date of Birth:</b> ' . htmlspecialchars($dob) . '</p>';
            echo '<p><b>NIC:</b> ' . htmlspecialchars($nic) . '</p>';
            echo '<p><b>Address:</b> ' . htmlspecialchars($address) . '</p>';
            echo '<p><b>Phone:</b> ' . htmlspecialchars($phone) . '</p>';
            echo '<p><b>Email:</b> ' . htmlspecialchars($email) . '</p>';
            echo '<p><b>Occupation:</b> ' . htmlspecialchars($occupation === "" ? "-" : $occupation) . '</p>';
            echo '<p><b>Gender:</b> ' . htmlspecialchars($gender) . '</p>';
            echo '<p><b>Registered Date:</b> ' . htmlspecialchars($registered_date) . '</p>';
            echo '<div class="back"><a href="Form.php">Add Another</a> | <a href="index.php">Home</a></div>';
            echo '</div>';
            echo '</div></body></html>';
            exit();
        } else {
            if (mysqli_errno($mysqli) == 1062) {
                $errors["nic"] = "NIC already exists";
            } else {
                $errors["general"] = "Database error: " . mysqli_error($mysqli);
            }
            mysqli_stmt_close($stmt);
        }
    }
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, "UTF-8");
}
?>
<h1>Add Resident</h1>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <?php if (isset($errors["general"])): ?>
        <p class="error"><?php echo $errors["general"]; ?></p>
    <?php endif; ?>
    <div class="row">
        <label>Full Name:</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>">
        <span class="error"><?php echo $errors["full_name"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Date of Birth:</label>
        <input type="date" name="dob" value="<?php echo htmlspecialchars($dob); ?>">
        <span class="error"><?php echo $errors["dob"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>NIC (12 digits):</label>
        <input type="text" name="nic" value="<?php echo htmlspecialchars($nic); ?>">
        <span class="error"><?php echo $errors["nic"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Address:</label>
        <textarea name="address"><?php echo htmlspecialchars($address); ?></textarea>
        <span class="error"><?php echo $errors["address"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Phone (10 digits):</label>
        <input type="tel" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
        <span class="error"><?php echo $errors["phone"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <span class="error"><?php echo $errors["email"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Occupation:</label>
        <input type="text" name="occupation" value="<?php echo htmlspecialchars($occupation); ?>">
        <span class="error"><?php echo $errors["occupation"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Gender:</label>
        <div class="radio-group">
            <label><input type="radio" name="gender" value="Male" <?php if ($gender === "Male") echo "checked"; ?>> Male</label>
            <label><input type="radio" name="gender" value="Female" <?php if ($gender === "Female") echo "checked"; ?>> Female</label>
            <label><input type="radio" name="gender" value="Other" <?php if ($gender === "Other") echo "checked"; ?>> Other</label>
        </div>
        <span class="error"><?php echo $errors["gender"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Registered Date:</label>
        <input type="date" name="registered_date" value="<?php echo htmlspecialchars($registered_date); ?>">
    </div>
    <div class="btns">
        <input type="submit" value="Add Resident">
        <input type="reset" value="Clear">
    </div>
</form>
<div class="back"><a href="index.php">Home</a></div>
</div>
</body>
</html>
