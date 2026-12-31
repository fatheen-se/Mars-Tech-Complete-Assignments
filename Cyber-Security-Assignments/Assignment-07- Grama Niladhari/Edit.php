<?php
require_once "config.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$row = null;
if ($id > 0) {
    $stmt = mysqli_prepare($mysqli, "SELECT * FROM residents WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
}

if (!$row) {
    echo "Resident not found. <a href='index.php'>Home</a>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modify Resident</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 20px; }
        .wrap { max-width: 620px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        .row { margin-bottom: 16px; }
        .row label { display: block; font-weight: bold; margin-bottom: 6px; color: #333; }
        .row input[type="text"], .row input[type="date"], .row input[type="email"], .row input[type="tel"], .row textarea { width: 100%; padding: 8px; border: 2px solid #ddd; border-radius: 5px; font-size: 15px; box-sizing: border-box; }
        .row textarea { resize: vertical; min-height: 60px; }
        .radio-group label { font-weight: normal; margin-right: 15px; }
        .btns { text-align: center; margin-top: 20px; }
        .btns input { padding: 10px 20px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin: 0 10px; color: #fff; }
        .btns input[type="submit"] { background: #3498db; }
        .back { text-align: center; margin-top: 20px; }
        .back a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Modify Resident</h1>
    <form method="post" action="Update.php">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row["id"]); ?>">
        <div class="row">
            <label>Full Name:</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($row["full_name"]); ?>">
        </div>
        <div class="row">
            <label>Date of Birth:</label>
            <input type="date" name="dob" value="<?php echo htmlspecialchars($row["dob"]); ?>">
        </div>
        <div class="row">
            <label>NIC (12 digits):</label>
            <input type="text" name="nic" value="<?php echo htmlspecialchars($row["nic"]); ?>">
        </div>
        <div class="row">
            <label>Address:</label>
            <textarea name="address"><?php echo htmlspecialchars($row["address"]); ?></textarea>
        </div>
        <div class="row">
            <label>Phone (10 digits):</label>
            <input type="tel" name="phone" value="<?php echo htmlspecialchars($row["phone"]); ?>">
        </div>
        <div class="row">
            <label>Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($row["email"]); ?>">
        </div>
        <div class="row">
            <label>Occupation:</label>
            <input type="text" name="occupation" value="<?php echo htmlspecialchars($row["occupation"] ?? ""); ?>">
        </div>
        <div class="row">
            <label>Gender:</label>
            <div class="radio-group">
                <label><input type="radio" name="gender" value="Male" <?php if ($row["gender"] === "Male") echo "checked"; ?>> Male</label>
                <label><input type="radio" name="gender" value="Female" <?php if ($row["gender"] === "Female") echo "checked"; ?>> Female</label>
                <label><input type="radio" name="gender" value="Other" <?php if ($row["gender"] === "Other") echo "checked"; ?>> Other</label>
            </div>
        </div>
        <div class="row">
            <label>Registered Date:</label>
            <input type="date" name="registered_date" value="<?php echo htmlspecialchars(substr($row["registered_date"], 0, 10)); ?>">
        </div>
        <div class="btns">
            <input type="submit" name="submit" value="Update">
        </div>
    </form>
    <div class="back"><a href="index.php">Home</a></div>
</div>
</body>
</html>
