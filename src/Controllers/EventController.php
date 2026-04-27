<?php

namespace App\Controllers;

use App\Support\Response;

class EventController
{
    public function index(array $events): void
    {
    $location = $_GET['location'] ?? null;
    $date = $_GET['date'] ?? null;
    $sort = $_GET['sort'] ?? null;

    // Pagination
    $page = (int) ($_GET['page'] ?? 1);
    $limit = (int) ($_GET['limit'] ?? 5);
    $offset = ($page - 1) * $limit;

    // Filter
    $filtered = array_filter($events, function ($event) use ($location, $date) {
        if ($location && strtolower($event['location']) !== strtolower($location)) {
            return false;
        }
        if ($date && $event['date'] !== $date) {
            return false;
        }
        return true;
    });

    // Sort
    if ($sort === 'price_asc') {
        usort($filtered, fn($a, $b) => $a['price'] <=> $b['price']);
    } elseif ($sort === 'price_desc') {
        usort($filtered, fn($a, $b) => $b['price'] <=> $a['price']);
    }

    $total = count($filtered);
    foreach ($filtered as &$event) {
    $event['status'] = $event['available_seats'] > 0 ? 'Open' : 'Full';
    }

    // Pagination slice
    $paginated = array_slice(array_values($filtered), $offset, $limit);

    Response::json(200, [
        'message' => 'Event list',
        'total' => $total,
        'page' => $page,
        'limit' => $limit,
        'data' => $paginated
    ]);
    }
    public function show(array $events, int $id): void
    {
    foreach ($events as $event) {
        if ($event['id'] === $id) {
            Response::json(200, $event);
        }
    }

    Response::json(404, [
        'error' => 'Not Found',
        'message' => 'Event not found'
    ]);
    }
    public function head(): void
    {
        header('Content-Type: application/json');
            http_response_code(200);
    exit;
    }
}