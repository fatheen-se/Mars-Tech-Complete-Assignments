<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Report</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 20px; }
        .wrap { max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        .info { margin-bottom: 20px; }
        .info p { margin: 6px 0; font-size: 16px; }
        .info b { color: #333; }
        .bmi { text-align: center; font-size: 24px; font-weight: bold; color: #3498db; margin: 20px 0; }
        .cat { text-align: center; font-size: 18px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; color: #333; }
        .highlight { background: #eaf4fd; font-weight: bold; }
        .back { text-align: center; margin-top: 20px; }
        .back a { color: #3498db; text-decoration: none; font-size: 15px; }
    </style>
</head>
<body>
<div class="wrap">
<?php
session_start();
if (!isset($_SESSION["Name"], $_SESSION["Gender"], $_SESSION["Age"], $_SESSION["Height"], $_SESSION["Weight"])) {
    header("Location: Form.php");
    exit();
}
$Name = $_SESSION["Name"];
$Gender = $_SESSION["Gender"];
$Age = $_SESSION["Age"];
$Height = (float)$_SESSION["Height"];
$Weight = (float)$_SESSION["Weight"];

$BMI = 703 * $Weight / ($Height * $Height);
$BMI = round($BMI, 2);

if ($BMI < 18.5) {
    $Category = "Under Healthy weight";
} elseif ($BMI <= 24.9) {
    $Category = "Healthy Weight";
} elseif ($BMI <= 29.9) {
    $Category = "Overweight";
} elseif ($BMI <= 34.9) {
    $Category = "Obese I";
} elseif ($BMI <= 39.9) {
    $Category = "Obese II";
} else {
    $Category = "Obese III";
}

// Load the BMI chart from BMI_Chart.txt into an array
$chart = [];
$lines = @file("BMI_Chart.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
if ($lines !== false) {
    foreach ($lines as $line) {
        $parts = explode(",", $line, 2);
        if (count($parts) === 2) {
            $chart[] = ["category" => trim($parts[0]), "range" => trim($parts[1])];
        }
    }
}
?>
<h1>BMI Report</h1>
<div class="info">
    <p><b>Name:</b> <?php echo $Name; ?></p>
    <p><b>Gender:</b> <?php echo $Gender; ?></p>
    <p><b>Age:</b> <?php echo $Age; ?></p>
    <p><b>Height:</b> <?php echo $Height; ?> in</p>
    <p><b>Weight:</b> <?php echo $Weight; ?> lb</p>
</div>
<div class="bmi">BMI: <?php echo $BMI; ?></div>
<div class="cat">Category: <?php echo $Category; ?></div>

<table>
    <tr><th>BMI Category</th><th>BMI Range</th></tr>
    <?php foreach ($chart as $row): ?>
    <tr class="<?php echo ($row["category"] === $Category) ? "highlight" : ""; ?>">
        <td><?php echo $row["category"]; ?></td>
        <td><?php echo $row["range"]; ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<div class="back"><a href="Form.php">Calculate again</a></div>
</div>
</body>
</html>