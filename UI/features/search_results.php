<?php

session_start();

require_once($_SERVER['DOCUMENT_ROOT'] . '/UI/config/db.php');

$truck_type = $_GET['truck_type'] ?? '';

$trucks = [];

if (!empty($truck_type)) {

    $stmt = $conn->prepare(
        "SELECT * FROM trucks
         WHERE truck_type = ?
         AND availability = 'available'"
    );

    $stmt->bind_param("s", $truck_type);

    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {

        $trucks[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Available Trucks | TruckPro</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/UI/assets/search_results.css">

    <style>

        body{
            margin:0;
            font-family:'Inter',sans-serif;

            background:
            linear-gradient(
            rgba(0,0,0,0.8),
            rgba(0,0,0,0.8)
            ),
            url('searchbg.jpg');

            background-size:cover;
            background-position:center;
            background-attachment:fixed;

            min-height:100vh;

            color:white;
        }

        .page-title{
            text-align:center;
            font-size:48px;
            font-weight:700;

            margin-top:60px;
            margin-bottom:50px;
        }

        .truck-grid{

            display:grid;

            grid-template-columns:
            repeat(auto-fit,minmax(320px,1fr));

            gap:30px;

            padding:40px 5%;
        }

        .truck-card{

            background:rgba(255,255,255,0.08);

            backdrop-filter:blur(12px);

            border:1px solid rgba(255,255,255,0.1);

            border-radius:18px;

            padding:30px;

            transition:0.3s ease;

            box-shadow:
            0 8px 25px rgba(0,0,0,0.25);
        }

        .truck-card:hover{

            transform:translateY(-8px);

            box-shadow:
            0 15px 40px rgba(0,0,0,0.35);
        }

        .truck-card h2{

            margin-top:0;

            font-size:28px;

            color:#f59e0b;
        }

        .truck-card p{

            margin:12px 0;

            font-size:16px;

            color:#e5e7eb;
        }

        .status{

            display:inline-block;

            margin-top:15px;

            padding:8px 18px;

            border-radius:50px;

            background:#16a34a;

            color:white;

            font-weight:600;

            font-size:14px;
        }

        .no-truck{

            text-align:center;

            margin-top:80px;

            font-size:28px;

            color:#ff4d4d;

            font-weight:600;
        }

    </style>

</head>

<body>

<h1 class="page-title">
    Available Trucks
</h1>

<?php if (!empty($trucks)): ?>

    <div class="truck-container">

    <?php foreach($trucks as $truck): ?>

        <div class="truck-card">

            <h2>
                <?= htmlspecialchars($truck['model']) ?>
            </h2>

           <p>
    Fuel:
    <?= htmlspecialchars($truck['fuel_type']) ?>
</p>

<p>
    📍 Location:
    <?= htmlspecialchars($truck['current_location']) ?>
</p>

<p>
    ⏱ Updated:
    <?= htmlspecialchars($truck['last_updated']) ?>
</p>

<p>
    Status:
    <?= htmlspecialchars($truck['availability']) ?>
</p>
<a class="book-btn"
href="/UI/features/book_truck.php?truck_id=<?= $truck['id'] ?>">

Book Now

</a>
        </div>

    <?php endforeach; ?>

    </div>

<?php else: ?>

    <p style="
        text-align:center;
        color:red;
        margin-top:50px;
        font-size:20px;
    ">
        No trucks available right now.
    </p>

<?php endif; ?>


</body>
</html>