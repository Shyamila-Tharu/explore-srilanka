<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

// ඩේටාබේස් සම්බන්ධතාවය (Database Connection)
if (!file_exists(__DIR__ . '/config.php')) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "config.php file එක හමු නොවීය."]);
    exit();
}
require __DIR__ . '/config.php';

if (!isset($conn) || $conn->connect_error) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Database connection failed: " . ($conn->connect_error ?? "Connection object not initialized")]);
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

// 1. සියලුම Events ලබා ගැනීම (Fetch)
if ($action == 'fetch') {
    $sql = "SELECT * FROM cultural_events ORDER BY id DESC";
    $result = $conn->query($sql);
    $events = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $events[] = [
                "id" => (int)$row['id'],
                "name" => $row['name'],
                "category" => $row['category'],
                "status" => $row['status'],
                "day" => (int)$row['day'],
                "month" => $row['month'],
                "duration" => $row['duration'],
                "location" => $row['location'],
                "desc" => $row['description'],
                "image" => $row['image']
            ];
        }
    }
    echo json_encode(["success" => true, "data" => $events]);
}

// 2. අලුත් Event එකක් එකතු කිරීම (Add)
elseif ($action == 'add') {
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? '';
    $status = $_POST['status'] ?? 'upcoming';
    $day = (int)($_POST['day'] ?? 1);
    $month = $_POST['month'] ?? 'Jan';
    $duration = $_POST['duration'] ?? 'TBD';
    $location = $_POST['location'] ?? '';
    $desc = $_POST['desc'] ?? '';
    $image = "images/maligawa.jpg"; // Default Image

    // Image එකක් Upload කර ඇත්නම් එය සේව් කිරීම
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../images/";
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $filename)) {
            $image = "images/" . $filename;
        }
    } elseif (!empty($_POST['image'])) {
        $image = $_POST['image'];
    }

    $stmt = $conn->prepare("INSERT INTO cultural_events (name, category, status, day, month, duration, location, description, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssisssss", $name, $category, $status, $day, $month, $duration, $location, $desc, $image);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Cultural event added successfully!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Database error: Failed to add event."]);
    }
    $stmt->close();
}

// 3. පවතින Event එකක් යාවත්කාලීන කිරීම (Update/Edit)
elseif ($action == 'update') {
    $id = (int)($_POST['id'] ?? 0);
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? '';
    $status = $_POST['status'] ?? 'upcoming';
    $day = (int)($_POST['day'] ?? 1);
    $month = $_POST['month'] ?? 'Jan';
    $duration = $_POST['duration'] ?? 'TBD';
    $location = $_POST['location'] ?? '';
    $desc = $_POST['desc'] ?? '';

    // කලින් තිබූ Image එක සොයා ගැනීම
    $img_stmt = $conn->prepare("SELECT image FROM cultural_events WHERE id = ?");
    $img_stmt->bind_param("i", $id);
    $img_stmt->execute();
    $res = $img_stmt->get_result()->fetch_assoc();
    $image = $res['image'] ?? 'images/maligawa.jpg';
    $img_stmt->close();

    // අලුත් Image එකක් ආවොත් පමණක් වෙනස් කරයි
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../images/";
        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $filename)) {
            $image = "images/" . $filename;
        }
    } elseif (!empty($_POST['image'])) {
        $image = $_POST['image'];
    }

    $stmt = $conn->prepare("UPDATE cultural_events SET name=?, category=?, status=?, day=?, month=?, duration=?, location=?, description=?, image=? WHERE id=?");
    $stmt->bind_param("sssisssssi", $name, $category, $status, $day, $month, $duration, $location, $desc, $image, $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Cultural event updated successfully!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update event."]);
    }
    $stmt->close();
}

// 4. Event එකක් මකා දැමීම (Delete)
elseif ($action == 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM cultural_events WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Event deleted successfully!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to delete event."]);
    }
    $stmt->close();
}

$conn->close();
?>