<?php
declare(strict_types=1);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

/**
 * ITCS333 A5 starter — implement the products CRUD API per README contract.
 * Use db() from src/db.php and PREPARED STATEMENTS for all queries.
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../../src/db.php';

$pdo = db();
$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"), true);

function get_id(int $id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, name, price, stock FROM products WHERE id = ?;");
    $stmt->execute([$id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        echo json_encode($result);
        return true;
    }
    http_response_code(404);
    echo json_encode(["error" => "not found"]);
    return false;
}

function get() {
    global $pdo;
    if (!isset($_GET["id"])) {
        $users = $pdo->query("SELECT id, name, price, stock FROM products;")->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($users);
        return;
    }
    get_id(intval($_GET["id"]));
}

function verify_post() {
    global $data;
    $errors = [];
    foreach (["name", "price", "stock"] as $e) {
        if (!isset($data[$e]) || trim((string)$data[$e]) === "") {
            $errors[$e] = "should not be empty";
        }
    }
    if ($errors !== []) {
        http_response_code(422);
        echo json_encode(["error" => "validation", "fields" => $errors]);
        return false;
    }
    return true;
}

function post() {
    global $pdo;
    global $data;
    if (!verify_post()) {
        return;
    }

    $stmt = $pdo->prepare("INSERT INTO products (name, price, stock) VALUES (?, ?, ?);");
    $values = [
        htmlspecialchars((string)$data["name"]),
        htmlspecialchars((string)$data["price"]),
        htmlspecialchars((string)$data["stock"])
    ];
    $result = $stmt->execute($values);
    http_response_code(201);
    echo json_encode(["id" => $pdo->lastInsertId()]);
}

function put() {
    global $pdo;
    global $data;
    if (!verify_post()) {
        return;
    }

    $id = intval($_GET["id"]);
    $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, stock = ? WHERE id = ?;");
    $values = [
        htmlspecialchars((string)$data["name"]),
        htmlspecialchars((string)$data["price"]),
        htmlspecialchars((string)$data["stock"]),
        $id
    ];
    $result = $stmt->execute($values);
    if (!$result) {
        http_response_code(404);
        echo json_encode(["error" => "not found"]);
        return;
    }
    get_id($id);
}

function method_delete() {
    global $pdo;
    $id = intval($_GET["id"]);

    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?;");
    $stmt->execute([$id]);
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(["error" => "not found"]);
        return;
    }
    echo json_encode(["deleted" => true]);
}

if ($method === "GET") {
    get();
} elseif ($method === "POST") {
    post();
} elseif ($method === "PUT") {
    put();
} elseif ($method === "DELETE") {
    method_delete();
}
