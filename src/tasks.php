<?php
header('Content-Type: application/json');

// Простейшая "база данных" в виде массива (можно заменить на реальный DB)
$tasks = [
    1 => ["id" => 1, "text" => "Do daily meditation", "status" => "pending"],
    2 => ["id" => 2, "text" => "Write 3 things you're grateful for", "status" => "completed"]
];

// Определяем метод запроса
$method = $_SERVER['REQUEST_METHOD'];

// Получаем id задачи (если передан)
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
var_dump($method, "MMMMMMMMMM");

switch($method) {
    case 'GET':
        if($id && isset($tasks[$id])) {
            echo json_encode($tasks[$id]);
        } else {
            echo json_encode(array_values($tasks));
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        $new_id = max(array_keys($tasks)) + 1;
        $tasks[$new_id] = ["id" => $new_id, "text" => $input['text'], "status" => "pending"];
        echo json_encode($tasks[$new_id]);
        break;

    case 'PUT':
        if($id && isset($tasks[$id])) {
            $input = json_decode(file_get_contents('php://input'), true);
            if(isset($input['text'])) $tasks[$id]['text'] = $input['text'];
            if(isset($input['status'])) $tasks[$id]['status'] = $input['status'];
            echo json_encode($tasks[$id]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Task not found"]);
        }
        break;

    case 'DELETE':
        if($id && isset($tasks[$id])) {
            unset($tasks[$id]);
            echo json_encode(["message" => "Task deleted"]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Task not found"]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
}

