<?php
require_once "config.php";

$search = "";
if (isset($_GET["all"]) && $_GET["all"] == "1") {
    $search = "";
} elseif ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["search_button"])) {
    $search = trim($_POST["search_query"] ?? "");
} elseif (isset($_GET["q"])) {
    $search = trim($_GET["q"]);
}

if ($search === "") {
    $sql = "SELECT * FROM residents ORDER BY id DESC";
    $stmt = mysqli_prepare($mysqli, $sql);
} else {
    $like = "%" . $search . "%";
    $sql = "SELECT * FROM residents WHERE full_name LIKE ? OR address LIKE ? OR nic LIKE ? ORDER BY id DESC";
    $stmt = mysqli_prepare($mysqli, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 20px; }
        .wrap { max-width: 800px; margin: 0 auto; }
        h1 { text-align: center; color: #333; }
        .card { background: #fff; border-left: 5px solid #3498db; padding: 20px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,.05); }
        .field { margin: 4px 0; }
        .label { font-weight: bold; color: #3498db; display: inline-block; width: 140px; }
        .actions { margin-top: 12px; }
        .actions a { display: inline-block; padding: 6px 14px; margin-right: 8px; border-radius: 5px; color: #fff; text-decoration: none; font-size: 14px; }
        .modify { background: #3498db; }
        .delete { background: #e74c3c; }
        .no-results { text-align: center; color: #666; margin-top: 40px; }
        .back { text-align: center; margin-top: 20px; }
        .back a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Search Results</h1>
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="card">
                <div class="field"><span class="label">ID:</span> <?php echo htmlspecialchars($row["id"]); ?></div>
                <div class="field"><span class="label">Full Name:</span> <?php echo htmlspecialchars($row["full_name"]); ?></div>
                <div class="field"><span class="label">Date of Birth:</span> <?php echo htmlspecialchars($row["dob"]); ?></div>
                <div class="field"><span class="label">NIC:</span> <?php echo htmlspecialchars($row["nic"]); ?></div>
                <div class="field"><span class="label">Address:</span> <?php echo htmlspecialchars($row["address"]); ?></div>
                <div class="field"><span class="label">Phone:</span> <?php echo htmlspecialchars($row["phone"]); ?></div>
                <div class="field"><span class="label">Email:</span> <?php echo htmlspecialchars($row["email"]); ?></div>
                <div class="field"><span class="label">Occupation:</span> <?php echo htmlspecialchars($row["occupation"] ?? "-"); ?></div>
                <div class="field"><span class="label">Gender:</span> <?php echo htmlspecialchars($row["gender"]); ?></div>
                <div class="field"><span class="label">Registered Date:</span> <?php echo htmlspecialchars($row["registered_date"]); ?></div>
                <div class="actions">
                    <a class="modify" href="Edit.php?id=<?php echo urlencode($row["id"]); ?>">Modify</a>
                    <a class="delete" href="Delete.php?id=<?php echo urlencode($row["id"]); ?>">Delete</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="no-results">No matching records found.</p>
    <?php endif; ?>
    <div class="back">
        <a href="Search.php">Search Again</a> | <a href="index.php">Home</a>
    </div>
</div>
</body>
</html>
<?php
mysqli_stmt_close($stmt);
?>
