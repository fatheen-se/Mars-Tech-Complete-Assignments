<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["confirm_delete"], $_POST["id"])) {
    $id = (int)$_POST["id"];
    $stmt = mysqli_prepare($mysqli, "DELETE FROM residents WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (mysqli_stmt_execute($stmt)) {
        $msg = "Record deleted successfully.";
        $ok = true;
    } else {
        $msg = "Delete failed: " . mysqli_error($mysqli);
        $ok = false;
    }
    mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Status</title>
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
    <h1 class="<?php echo $ok ? 'ok' : 'err'; ?>"><?php echo $ok ? 'Deleted' : 'Failed'; ?></h1>
    <p><?php echo htmlspecialchars($msg); ?></p>
    <div class="back"><a href="index.php">Home</a> | <a href="Results.php?all=1">View All</a></div>
</div>
</body>
</html>
<?php
    exit();
}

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
    <title>Delete Resident</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 40px; }
        .wrap { max-width: 500px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); text-align: center; }
        h1 { color: #333; }
        .info { text-align: left; margin: 20px 0; }
        .info p { margin: 4px 0; }
        .btns { margin-top: 20px; }
        .btns button { padding: 10px 20px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin: 0 10px; color: #fff; }
        .yes { background: #e74c3c; }
        .no { background: #3498db; }
        .back { margin-top: 20px; }
        .back a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Delete Resident</h1>
    <p>Are you sure you want to delete this resident?</p>
    <div class="info">
        <p><b>ID:</b> <?php echo htmlspecialchars($row["id"]); ?></p>
        <p><b>Name:</b> <?php echo htmlspecialchars($row["full_name"]); ?></p>
        <p><b>NIC:</b> <?php echo htmlspecialchars($row["nic"]); ?></p>
        <p><b>Address:</b> <?php echo htmlspecialchars($row["address"]); ?></p>
    </div>
    <form method="post" action="Delete.php">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row["id"]); ?>">
        <div class="btns">
            <button type="submit" name="confirm_delete" value="1" class="yes">Yes, Delete</button>
            <button type="button" class="no" onclick="window.location.href='index.php'">Cancel</button>
        </div>
    </form>
    <div class="back"><a href="index.php">Home</a></div>
</div>
</body>
</html>
