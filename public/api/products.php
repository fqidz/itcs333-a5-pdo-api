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

if ($method === "GET") {
    if (isset($_GET) && isset($_GET["id"])) {
        $reqId = intval($_GET["id"]);
        $stmt = $pdo->prepare("SELECT id, name, price, stock FROM products WHERE id=?");
        $stmt->execute([$reqId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            echo json_encode($result);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "not found"]);
        }
    } else {
        $users = $pdo->query("SELECT id, name, price, stock FROM products")->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($users);
    }
} elseif ($method === "POST") {
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$data["username"], $data["email"], password_hash($data["password"], PASSWORD_DEFAULT)]);
    echo json_encode(["id" => $pdo->lastInsertId()]);
} elseif ($method === "PUT") {
    $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
    $stmt->execute([$data["username"], $data["email"], $data["id"]]);
    echo json_encode(["updated" => $stmt->rowCount()]);
} elseif ($method === "DELETE") {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$data["id"]]);
    echo json_encode(["deleted" => $stmt->rowCount()]);
}
