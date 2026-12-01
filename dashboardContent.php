<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="CSS/dashboardContent.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<h1 hidden>Welcome</h1>
<body>
<div class="container">
    <div id="assetsBox" class="box">
        <div class="icon">📦</div>
        <div class="number" id="assetsCount">0</div>
        <div class="label">Assets</div>
    </div>
    <div id="locationsBox" class="box">
        <div class="icon">📍</div>
        <div class="number" id="locationsCount">0</div>
        <div class="label">Locations</div>
    </div>
    <div id="usersBox" class="box">
        <div class="icon">👥</div>
        <div class="number" id="usersCount">0</div>
        <div class="label">Users</div>
    </div>
</div>
<div class="container">
    <div id="pieChartContainer">
        <canvas id="pieChart"></canvas>
    </div>
    <div id="barChartContainer">
        <canvas id="barChart"></canvas>
    </div>
</div>
<script src="Javascript/dashboardContent.js"></script>
</body>
</html>