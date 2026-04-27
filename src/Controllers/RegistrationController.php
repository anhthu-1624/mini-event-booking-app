<?php

namespace App\Controllers;

use App\Support\Response;

class RegistrationController
{
    public function store(array $events, array $config): void
    {
        // 1. Kiểm tra Content-Type
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $contentType = $headers['Content-Type'] ?? $headers['content-type'] ?? ($_SERVER['CONTENT_TYPE'] ?? '');

        if (!str_contains(strtolower($contentType), 'application/json')) {
            Response::json(415, [
                'error' => 'Unsupported Media Type',
                'message' => 'Content-Type must be application/json'
            ]);
        }

        // 2. Đọc body JSON
        $raw = file_get_contents('php://input');
        $payload = json_decode($raw, true);

        if (!is_array($payload)) {
            Response::json(400, [
                'error' => 'Bad Request',
                'message' => 'Invalid JSON body'
            ]);
        }

        // 3. Lấy dữ liệu
        $eventId = $payload['event_id'] ?? null;
        $customerName = trim($payload['customer_name'] ?? '');
        $email = trim($payload['email'] ?? '');
        $quantity = (int) ($payload['quantity'] ?? 0);

        // 4. Validate input cơ bản
        if (!$eventId || $customerName === '' || $email === '' || $quantity <= 0) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'event_id, customer_name, email, quantity are required and must be valid'
            ]);
        }

        // 5. Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'Invalid email format'
            ]);
        }

        if (!is_numeric($payload['quantity'] ?? null)) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'Quantity must be a number'
         ]);
        }

        // 6. Check limit theo config
        if ($quantity > $config['app']['max_registrations_per_request']) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'Quantity exceeds allowed registration limit per request'
            ]);
        }

        // 7. Tìm event (dùng reference để update ghế)
        $selectedEvent = null;

        foreach ($events as &$event) {
            if ($event['id'] === (int) $eventId) {
                $selectedEvent = &$event;
                break;
            }
        }

        // 8. Event không tồn tại
        if (!$selectedEvent) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'Selected event does not exist'
            ]);
        }

        // 9. Check số ghế
        if ($selectedEvent['available_seats'] < $quantity) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'Not enough seats available'
            ]);
        }

        // 10. Trừ ghế (business logic)
        $selectedEvent['available_seats'] -= $quantity;

        // 11. Tạo registration (fake id - đủ cho lab)
        $registrationId = time();

        // 12. Response
        Response::json(201, [
            'message' => 'Registration created successfully',
            'data' => [
                'registration_id' => $registrationId,
                'customer_name' => $customerName,
                'email' => $email,
                'event_id' => (int) $eventId,
                'quantity' => $quantity,
                'remaining_seats' => $selectedEvent['available_seats']
            ]
        ], [
            'Location' => '/registrations/' . $registrationId
        ]);
    }

    public function options(): void
    {
        http_response_code(204);
        header('Allow: POST, OPTIONS');
        exit;
    }
}