<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grama Niladhari Residents Module</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; padding: 40px; text-align: center; }
        .wrap { max-width: 600px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); }
        h1 { color: #333; margin-bottom: 10px; }
        p { color: #666; margin-bottom: 30px; }
        .btn { display: block; padding: 12px 20px; margin: 10px auto; width: 260px; background: #3498db; color: #fff; text-decoration: none; border-radius: 5px; font-size: 16px; }
        .btn:hover { background: #2980b9; }
        .btn.search { background: #27ae60; }
        .btn.search:hover { background: #1e8449; }
        .btn.view { background: #8e44ad; }
        .btn.view:hover { background: #7d3c98; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Grama Niladhari Residents Module</h1>
    <p>Manage resident records in the assigned area.</p>
    <a class="btn" href="Form.php">Add New Resident</a>
    <a class="btn search" href="Search.php">Search Residents</a>
    <a class="btn view" href="Results.php?all=1">View All Residents</a>
</div>
</body>
</html>
