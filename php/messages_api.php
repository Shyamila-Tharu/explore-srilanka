<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$host = "127.0.0.1";  // Changed from "localhost" to "127.0.0.1"
$user = "root";
$pass = "";
$dbname = "explore_srilanka_db";
$port = 3307;

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "success" => false, 
        "message" => "Database connection failed: " . $conn->connect_error,
        "error_code" => $conn->connect_errno
    ]);
    exit();
}

$action = $_GET['action'] ?? '';

// 1. වෙබ් එකෙන් එන මැසේජ් එක Save කිරීම
if ($action == 'send') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? 'No Subject';
    $message = $_POST['message'] ?? '';

    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(["success" => false, "message" => "Please fill all required fields."]);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Message sent successfully!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to send message."]);
    }
    $stmt->close();
}

// 2. Admin හට මැසේජ් ටික ලබා දීම (Fetch)
elseif ($action == 'fetch') {
    $sql = "SELECT id, name, email, subject, message, status, DATE(created_at) as date FROM contact_messages ORDER BY id DESC";
    $result = $conn->query($sql);
    $messages = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }
    }
    echo json_encode(["success" => true, "data" => $messages]);
}

// 3. මැසේජ් එකක් Read කලා කියා මාර්ක් කිරීම (Toggle Read)
elseif ($action == 'mark_read') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $conn->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Message marked as read."]);
    } else {
        echo json_encode(["success" => false, "message" => "Update failed."]);
    }
    $stmt->close();
}

// 4. මැසේජ් එකක් මැකීම (Delete)
elseif ($action == 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Message deleted."]);
    } else {
        echo json_encode(["success" => false, "message" => "Delete failed."]);
    }
    $stmt->close();
}

$conn->close();
?>