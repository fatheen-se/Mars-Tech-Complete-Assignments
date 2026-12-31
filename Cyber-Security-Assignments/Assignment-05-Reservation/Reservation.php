<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Reservation</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 20px; }
        .wrap { max-width: 700px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        h2 { color: #333; margin: 20px 0 10px; font-size: 18px; }
        .row { margin-bottom: 18px; }
        .row label { display: inline-block; width: 160px; font-weight: bold; vertical-align: top; }
        .row select, .row input[type="text"], .row input[type="number"], .row input[type="date"] { padding: 6px; border: 2px solid #ddd; border-radius: 5px; font-size: 15px; width: 220px; }
        .row input:focus, .row select:focus { border-color: #3498db; outline: none; }
        .error { color: #e74c3c; font-size: 13px; margin-left: 8px; }
        .btns { text-align: center; margin-top: 20px; }
        .btns input { padding: 10px 20px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin: 0 10px; color: #fff; }
        .btns input[type="submit"] { background: #3498db; }
        .btns input[type="submit"]:hover { background: #2980b9; }
        .btns input[type="reset"] { background: #e74c3c; }
        .btns input[type="reset"]:hover { background: #c0392b; }
        .radio-group { display: inline-block; }
        .radio-group label { width: auto; font-weight: normal; margin-right: 15px; }
        .act { margin-left: 160px; margin-bottom: 8px; }
        .act input[type="number"] { width: 80px; margin-left: 10px; }
    </style>
</head>
<body>
<div class="wrap">
<?php
session_start();

$hotels = [
    "Riverside hotel" => [
        "Standard Double" => 7500,
        "Deluxe Twin Room" => 8500,
        "Executive Suite" => 10000,
    ],
    "Lagoon view hotel" => [
        "Standard Double" => 8500,
        "Deluxe Twin Room" => 10000,
        "Executive Suite" => 12500,
    ],
    "Nature Villa" => [
        "Standard Double" => 10000,
        "Deluxe Twin Room" => 12500,
        "Executive Suite" => 15000,
    ],
    "Beach Resort" => [
        "Standard Double" => 12500,
        "Deluxe Twin Room" => 15000,
        "Executive Suite" => 20000,
    ],
];

$activities = [
    "Spa" => 5000,
    "Cycling" => 400,
    "Swimming" => 1000,
    "Gym" => 850,
];

$errors = [];
$CustomerName = $Hotel = $RoomType = $CheckIn = $CheckOut = $Board = "";
$ActHours = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $CustomerName = test_input($_POST["CustomerName"] ?? "");
    if ($CustomerName === "") {
        $errors["CustomerName"] = "Customer name is required";
    } elseif (!preg_match("/^[a-zA-Z .'-]+$/", $CustomerName)) {
        $errors["CustomerName"] = "Customer name must contain letters only";
    }

    $Hotel = test_input($_POST["Hotel"] ?? "");
    if ($Hotel === "" || !isset($hotels[$Hotel])) {
        $errors["Hotel"] = "Please select a hotel";
    }

    $RoomType = test_input($_POST["RoomType"] ?? "");
    if ($RoomType === "") {
        $errors["RoomType"] = "Please select a room type";
    } elseif (isset($hotels[$Hotel]) && !isset($hotels[$Hotel][$RoomType])) {
        $errors["RoomType"] = "Invalid room type for this hotel";
    }

    $CheckIn = test_input($_POST["CheckIn"] ?? "");
    $CheckOut = test_input($_POST["CheckOut"] ?? "");
    $checkInDate = null;
    $checkOutDate = null;
    if ($CheckIn === "") {
        $errors["CheckIn"] = "Check-in date is required";
    } else {
        $checkInDate = DateTime::createFromFormat("Y-m-d", $CheckIn);
        if (!$checkInDate || $checkInDate->format("Y-m-d") !== $CheckIn) {
            $errors["CheckIn"] = "Invalid check-in date";
        }
    }
    if ($CheckOut === "") {
        $errors["CheckOut"] = "Check-out date is required";
    } else {
        $checkOutDate = DateTime::createFromFormat("Y-m-d", $CheckOut);
        if (!$checkOutDate || $checkOutDate->format("Y-m-d") !== $CheckOut) {
            $errors["CheckOut"] = "Invalid check-out date";
        }
    }
    $Days = 0;
    if (empty($errors["CheckIn"]) && empty($errors["CheckOut"]) && $checkInDate && $checkOutDate) {
        if ($checkOutDate <= $checkInDate) {
            $errors["CheckOut"] = "Check-out must be after check-in";
        } else {
            $diff = $checkInDate->diff($checkOutDate);
            $Days = (int)$diff->days;
            if ($Days <= 0) {
                $errors["CheckOut"] = "Stay must be at least 1 day";
            }
        }
    }

    $Board = test_input($_POST["Board"] ?? "");
    if ($Board === "" || !in_array($Board, ["Full Board", "Half Board"], true)) {
        $errors["Board"] = "Please select a board type";
    }

    foreach ($activities as $name => $rate) {
        $val = test_input($_POST["Act_" . $name] ?? "");
        if ($val === "") {
            $ActHours[$name] = 0;
        } elseif (!is_numeric($val) || (float)$val < 0) {
            $errors["Act_" . $name] = "Hours must be 0 or more";
            $ActHours[$name] = $val;
        } else {
            $ActHours[$name] = (float)$val;
        }
    }

    if (empty($errors)) {
        $_SESSION["CustomerName"] = $CustomerName;
        $_SESSION["Hotel"] = $Hotel;
        $_SESSION["RoomType"] = $RoomType;
        $_SESSION["CheckIn"] = $CheckIn;
        $_SESSION["CheckOut"] = $CheckOut;
        $_SESSION["Days"] = $Days;
        $_SESSION["Board"] = $Board;
        $_SESSION["ActHours"] = $ActHours;
        header("Location: Charges.php");
        exit();
    }
} else {
    foreach ($activities as $name => $rate) {
        $ActHours[$name] = "";
    }
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, "UTF-8");
}
?>
<h1>Hotel Reservation</h1>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <div class="row">
        <label>Customer Name:</label>
        <input type="text" name="CustomerName" value="<?php echo $CustomerName; ?>">
        <span class="error"><?php echo $errors["CustomerName"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Hotel Name:</label>
        <select name="Hotel">
            <option value="">-- Select Hotel --</option>
            <?php foreach ($hotels as $h => $rooms): ?>
                <option value="<?php echo $h; ?>" <?php if ($Hotel === $h) echo "selected"; ?>><?php echo $h; ?></option>
            <?php endforeach; ?>
        </select>
        <span class="error"><?php echo $errors["Hotel"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Room Type:</label>
        <select name="RoomType">
            <option value="">-- Select Room Type --</option>
            <?php
            $roomList = ["Standard Double", "Deluxe Twin Room", "Executive Suite"];
            foreach ($roomList as $r): ?>
                <option value="<?php echo $r; ?>" <?php if ($RoomType === $r) echo "selected"; ?>><?php echo $r; ?></option>
            <?php endforeach; ?>
        </select>
        <span class="error"><?php echo $errors["RoomType"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Check-in Date:</label>
        <input type="date" name="CheckIn" value="<?php echo $CheckIn; ?>">
        <span class="error"><?php echo $errors["CheckIn"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Check-out Date:</label>
        <input type="date" name="CheckOut" value="<?php echo $CheckOut; ?>">
        <span class="error"><?php echo $errors["CheckOut"] ?? ""; ?></span>
    </div>
    <div class="row">
        <label>Board Basis:</label>
        <div class="radio-group">
            <label><input type="radio" name="Board" value="Full Board" <?php if ($Board === "Full Board") echo "checked"; ?>> Full Board</label>
            <label><input type="radio" name="Board" value="Half Board" <?php if ($Board === "Half Board") echo "checked"; ?>> Half Board</label>
        </div>
        <span class="error"><?php echo $errors["Board"] ?? ""; ?></span>
    </div>
    <h2>Activities (enter hours, 0 for none)</h2>
    <?php foreach ($activities as $name => $rate): ?>
        <div class="act">
            <label style="display:inline-block;width:120px;font-weight:normal;"><?php echo $name; ?> (Rs. <?php echo number_format($rate); ?>/hr):</label>
            <input type="number" name="Act_<?php echo $name; ?>" min="0" step="0.5" value="<?php echo $ActHours[$name]; ?>">
            <span class="error"><?php echo $errors["Act_" . $name] ?? ""; ?></span>
        </div>
    <?php endforeach; ?>
    <div class="btns">
        <input type="submit" value="Reserve">
        <input type="reset" value="Clear">
    </div>
</form>
</div>
</body>
</html>