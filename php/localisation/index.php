<?php
include_once __DIR__ . '/service/PositionService.php';
$service = new PositionService();
$positions = $service->getAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Historique des Positions</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        tr:nth-child(even) { background-color: #f2 f2 f2; }
        th { background-color: #4CAF50; color: white; }
    </style>
</head>
<body>

<h2>Liste des positions reçues</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Latitude</th>
        <th>Longitude</th>
        <th>Date Position</th>
        <th>IMEI / ID</th>
    </tr>
    <?php foreach ($positions as $p): ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= $p['latitude'] ?></td>
        <td><?= $p['longitude'] ?></td>
        <td><?= $p['date_position'] ?></td>
        <td><?= $p['imei'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
