<?php
session_start();

// PHP errors HTML ලෙස output වෙන එක block කරන්න
ini_set('display_errors', 0);
error_reporting(0);

// errors JSON ලෙස catch කිරීම
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'message' => "PHP Error ($errno): $errstr in $errfile line $errline"
    ]);
    exit();
});

header('Content-Type: application/json; charset=utf-8');

// config.php — hotels_api.php හා එකම php/ folder ඇතුළේ
if (!file_exists(__DIR__ . '/config.php')) {
    echo json_encode(['success' => false, 'message' => 'config.php file එක හමු නොවීය. Path: ' . __DIR__ . '/config.php']);
    exit();
}
require __DIR__ . '/config.php';

// $conn check
if (!isset($conn) || $conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . ($conn->connect_error ?? 'Connection object not initialized')]);
    exit();
}

$action = $_GET['action'] ?? '';

// ─────────────────────────────────────────────────────────────────
// 1. FETCH: සියලුම හෝටල් ලබාගැනීම
// ─────────────────────────────────────────────────────────────────
if ($action === 'fetch') {
    $result = $conn->query("SELECT * FROM hotels ORDER BY id DESC");
    $hotels = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $hotels[] = $row;
        }
    }
    echo json_encode(['success' => true, 'data' => $hotels]);
    exit();
}

// ─────────────────────────────────────────────────────────────────
// 2. ADD: අලුත් හෝටලයක් ඇතුළත් කිරීම
// ─────────────────────────────────────────────────────────────────
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    $name        = $conn->real_escape_string($input['name']        ?? $_POST['name']        ?? '');
    $location    = $conn->real_escape_string($input['location']    ?? $_POST['location']    ?? '');
    $price       = $conn->real_escape_string($input['price']       ?? $_POST['price']       ?? '0');
    $description = $conn->real_escape_string($input['description'] ?? $_POST['description'] ?? '');
    $image_url   = $conn->real_escape_string($input['image_url']   ?? $_POST['image_url']   ?? '');

    if (empty($name) || empty($location) || empty($price)) {
        echo json_encode(['success' => false, 'message' => 'Name, Location, Price අත්‍යවශ්‍යයි.']);
        exit();
    }

    $sql = "INSERT INTO hotels (name, location, price, description, image_url)
            VALUES ('$name', '$location', '$price', '$description', '$image_url')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'Hotel added successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'DB Error: ' . $conn->error]);
    }
    exit();
}

// ─────────────────────────────────────────────────────────────────
// 3. UPDATE: හෝටලයක් යාවත්කාලීන කිරීම
// ─────────────────────────────────────────────────────────────────
if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    $id          = intval($input['id']          ?? $_POST['id']          ?? 0);
    $name        = $conn->real_escape_string($input['name']        ?? $_POST['name']        ?? '');
    $location    = $conn->real_escape_string($input['location']    ?? $_POST['location']    ?? '');
    $price       = $conn->real_escape_string($input['price']       ?? $_POST['price']       ?? '');
    $description = $conn->real_escape_string($input['description'] ?? $_POST['description'] ?? '');
    $image_url   = $conn->real_escape_string($input['image_url']   ?? $_POST['image_url']   ?? '');
    $status      = $conn->real_escape_string($input['status']      ?? $_POST['status']      ?? '');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid Hotel ID.']);
        exit();
    }

    $setParts = ["description = '$description'", "image_url = '$image_url'"];
    if (!empty($name))     $setParts[] = "name = '$name'";
    if (!empty($location)) $setParts[] = "location = '$location'";
    if (!empty($price))    $setParts[] = "price = '$price'";
    if (!empty($status))   $setParts[] = "status = '$status'";

    $sql = "UPDATE hotels SET " . implode(', ', $setParts) . " WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'හෝටල් විස්තර සාර්ථකව යාවත්කාලීන කරන ලදී!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed: ' . $conn->error]);
    }
    exit();
}

// ─────────────────────────────────────────────────────────────────
// 4. DELETE: හෝටලයක් මකා දැමීම
// ─────────────────────────────────────────────────────────────────
if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
    $id    = intval($input['id'] ?? $_POST['id'] ?? 0);

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid Hotel ID.']);
        exit();
    }

    if ($conn->query("DELETE FROM hotels WHERE id = $id") === TRUE) {
        echo json_encode(['success' => true, 'message' => 'Hotel deleted successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Delete failed: ' . $conn->error]);
    }
    exit();
}

echo json_encode(['success' => false, 'message' => 'Invalid action: ' . htmlspecialchars($action)]);
$conn->close();
?>