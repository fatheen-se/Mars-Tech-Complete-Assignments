<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internet Usage Bill</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 20px; }
        .wrap { max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        .row { margin-bottom: 18px; }
        .row label { display: inline-block; width: 160px; font-weight: bold; vertical-align: top; }
        .row select, .row input[type="text"], .row input[type="number"] { padding: 6px; border: 2px solid #ddd; border-radius: 5px; font-size: 15px; width: 220px; }
        .row input:focus, .row select:focus { border-color: #3498db; outline: none; }
        .error { color: #e74c3c; font-size: 13px; margin-left: 8px; }
        .btns { text-align: center; margin-top: 20px; }
        .btns input { padding: 10px 20px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin: 0 10px; color: #fff; }
        .btns input[type="submit"] { background: #3498db; }
        .btns input[type="submit"]:hover { background: #2980b9; }
        .btns input[type="reset"] { background: #e74c3c; }
        .btns input[type="reset"]:hover { background: #c0392b; }
        .chk { margin-left: 160px; }
    </style>
</head>
<body>
<div class="wrap">
<?php
session_start();

$packages = [
    "Basic" => 760,
    "Web Lite" => 1520,
    "Any Blast" => 2340,
    "Family Plan" => 3790,
];

$errors = [];
$ClientName = $AccountNumber = $Package = "";
$ExtraGB = "";
$Fiber = "Fibre";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ClientName = test_input($_POST["ClientName"] ?? "");
    if ($ClientName === "") {
        $errors["ClientName"] = "Client name is required";
    } elseif (!preg_match("/^[a-zA-Z .'-]+$/", $ClientName)) {
        $errors["ClientName"] = "Client name must contain letters only";
    }

    $AccountNumber = test_input($_POST["AccountNumber"] ?? "");
    if ($AccountNumber === "") {
        $errors["AccountNumber"] = "Account number is required";
    } elseif (!preg_match("/^[0-9]+$/", $AccountNumber)) {
        $errors["AccountNumber"] = "Account number must be numeric";
    }

    $Fiber = test_input($_POST["Fiber"] ?? "Fibre");
    if ($Fiber !== "4G" && $Fiber !== "Fibre") {
        $Fiber = "Fibre";
    }

    $Package = test_input($_POST["Package"] ?? "");
    if ($Package === "" || !isset($packages[$Package])) {
        $errors["Package"] = "Please select an internet package";
    }

    $ExtraGB = test_input($_POST["ExtraGB"] ?? "");
    if ($ExtraGB === "") {
        $errors["ExtraGB"] = "Extra GB used is required";
    } elseif (!is_numeric($ExtraGB) || (float)$ExtraGB < 0) {
        $errors["ExtraGB"] = "Extra GB must be 0 or more";
    }

    if (empty($errors)) {
        $_SESSION["ClientName"] = $ClientName;
        $_SESSION["AccountNumber"] = $AccountNumber;
        $_SESSION["Fiber"] = $Fiber;
        $_SESSION["Package"] = $Package;
        $_SESSION["ExtraGB"] = (float)$ExtraGB;
        header("Location: Bill.php");
        exit();
    }
} else {
    $ExtraGB = "";
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, "UTF-8");
}
?>
<h1>Internet Usage Bill</h1>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <div class="row">
        <label>Client's Name:</label>
        <input type="text" name="ClientName" value="<?php echo $ClientName; ?>">
        <span class="error"><?php echo $errors["ClientName"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Account Number:</label>
        <input type="text" name="AccountNumber" value="<?php echo $AccountNumber; ?>">
        <span class="error"><?php echo $errors["AccountNumber"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Connection Type:</label>
        <div class="chk">
            <label style="font-weight:normal;"><input type="radio" name="Fiber" value="4G" <?php if ($Fiber === "4G") echo "checked"; ?>> 4G</label>
            <label style="font-weight:normal; margin-left:10px;"><input type="radio" name="Fiber" value="Fibre" <?php if ($Fiber === "Fibre") echo "checked"; ?>> Fibre</label>
        </div>
    </div>
    <div class="row">
        <label>Internet Package:</label>
        <select name="Package">
            <option value="">-- Select Package --</option>
            <?php foreach ($packages as $p => $r): ?>
                <option value="<?php echo $p; ?>" <?php if ($Package === $p) echo "selected"; ?>><?php echo $p; ?></option>
            <?php endforeach; ?>
        </select>
        <span class="error"><?php echo $errors["Package"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Extra GB Used:</label>
        <input type="number" name="ExtraGB" min="0" step="1" value="<?php echo $ExtraGB; ?>">
        <span class="error"><?php echo $errors["ExtraGB"] ?? ""; ?></span>
    </div>
    <div class="btns">
        <input type="submit" value="Calculate">
        <input type="reset" value="Clear">
    </div>
</form>
</div>
</body>
</html>
