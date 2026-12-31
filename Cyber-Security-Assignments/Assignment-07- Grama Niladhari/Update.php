<?php
require_once "config.php";

$errors = [];
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["submit"])) {
    header("Location: index.php");
    exit();
}

$id = (int)($_POST["id"] ?? 0);
$full_name = test_input($_POST["full_name"] ?? "");
$dob = test_input($_POST["dob"] ?? "");
$nic = test_input($_POST["nic"] ?? "");
$address = test_input($_POST["address"] ?? "");
$phone = test_input($_POST["phone"] ?? "");
$email = test_input($_POST["email"] ?? "");
$occupation = test_input($_POST["occupation"] ?? "");
$gender = test_input($_POST["gender"] ?? "");
$registered_date = test_input($_POST["registered_date"] ?? "");

if ($full_name === "" || !preg_match("/^[a-zA-Z .'-]+$/", $full_name)) $errors[] = "Invalid full name";
if ($dob === "") $errors[] = "Date of birth is required";
if ($nic === "" || strlen($nic) > 12) $errors[] = "Invalid NIC";
if ($address === "") $errors[] = "Address is required";
if ($phone === "" || !preg_match("/^[0-9]{10}$/", $phone)) $errors[] = "Invalid phone";
if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email";
if ($gender === "" || !in_array($gender, ["Male", "Female", "Other"], true)) $errors[] = "Invalid gender";
if ($registered_date === "") $registered_date = date("Y-m-d");

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Status</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 40px; }
        .wrap { max-width: 500px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); text-align: center; }
        h1 { color: #333; }
        .ok { color: #27ae60; }
        .err { color: #e74c3c; }
        .back { margin-top: 20px; }
        .back a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrap">
<?php
if (!empty($errors)) {
    echo "<h1 class='err'>Update Failed</h1>";
    foreach ($errors as $e) echo "<p class='err'>" . htmlspecialchars($e) . "</p>";
    echo "<div class='back'><a href='Edit.php?id=" . urlencode($id) . "'>Back</a></div>";
    exit();
}

$occ = ($occupation === "") ? null : $occupation;
$reg = $registered_date . " 00:00:00";
$stmt = mysqli_prepare($mysqli, "UPDATE residents SET full_name=?, dob=?, nic=?, address=?, phone=?, email=?, occupation=?, gender=?, registered_date=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "sssssssssi", $full_name, $dob, $nic, $address, $phone, $email, $occ, $gender, $reg, $id);
if (mysqli_stmt_execute($stmt)) {
    echo "<h1 class='ok'>Update Successful</h1>";
    echo "<p>Resident record updated.</p>";
} else {
    echo "<h1 class='err'>Update Failed</h1>";
    echo "<p class='err'>" . htmlspecialchars(mysqli_error($mysqli)) . "</p>";
}
mysqli_stmt_close($stmt);
?>
    <div class="back"><a href="index.php">Home</a> | <a href="Results.php?all=1">View All</a></div>
</div>
</body>
</html>
