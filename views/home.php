<?php /** @var array $data */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($data['title']) ?></title>
</head>
<body>
    <h1><?= htmlspecialchars($data['title']) ?></h1>

    <ul>
        <?php if (isset($data['app_debug']) && $data['app_debug'] === true): ?>
            <li>APP_NAME: <?= htmlspecialchars($data['app_name']) ?></li>
            <li>ORGANIZER: <?= htmlspecialchars($data['organizer']) ?></li>
            <li>APP_ENV: <?= htmlspecialchars($data['app_env']) ?></li>
            <li>APP_DEBUG: <?= htmlspecialchars((string)$data['app_debug']) ?></li>
        <?php endif; ?>
    </ul>
    
    <h2>Event List</h2>
    <?php foreach ($data['events'] as $event): ?>
        <div style="margin-bottom: 16px; padding: 12px; border: 1px solid #ccc;">
            <p><strong>Title:</strong> <?= htmlspecialchars($event['title']) ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($event['date']) ?></p>
            <p><strong>Organizer:</strong> <?= htmlspecialchars($event['organizer']) ?></p>
            <p><strong>Location:</strong> <?= htmlspecialchars($event['location']) ?></p>
            <p><strong>Seats Available:</strong> <?= htmlspecialchars((string)$event['available_seats']) ?></p>
            <p><strong>Price:</strong> <?= htmlspecialchars(number_format($event['price'], 0, '.', ',')) ?> VND</p>
            <p><strong>Status:</strong> <?= $event['available_seats'] > 0 ? 'Open' : 'Full' ?></p>
        </div>
    <?php endforeach; ?>

    <?php if (isset($data['app_debug']) && $data['app_debug'] === true): ?>       
        <h2>API Endpoints</h2>
        <ul>
            <li>GET /events</li>
            <li>HEAD /events</li>
            <li>POST /registrations</li>
            <li>OPTIONS /registrations</li>
        </ul>
    <?php endif; ?>

</body>
</html>