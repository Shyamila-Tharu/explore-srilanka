<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "explore_srilanka_db";
$port = 3307; // MySQL Port

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

// 1. සියලුම ස්ථාන ලබා ගැනීම (Fetch)
if ($action == 'fetch') {
    $sql = "SELECT * FROM destinations ORDER BY id DESC";
    $result = $conn->query($sql);
    $destinations = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $destinations[] = [
                "id" => (int)$row['id'],
                "name" => $row['name'],
                "category" => $row['category'],
                "location" => $row['location'],
                "desc" => $row['description'],
                "image" => $row['image']
            ];
        }
    }
    echo json_encode(["success" => true, "data" => $destinations]);
}

// 2. අලුත් ස්ථානයක් එකතු කිරීම (Add)
elseif ($action == 'add') {
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? '';
    $location = $_POST['location'] ?? '';
    $desc = $_POST['desc'] ?? '';
    $image = "images/sigiriya.jpg";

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

    $stmt = $conn->prepare("INSERT INTO destinations (name, category, location, description, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $category, $location, $desc, $image);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Destination added successfully!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to add destination."]);
    }
    $stmt->close();
}

// 3. යාවත්කාලීන කිරීම (Update)
elseif ($action == 'update') {
    $id = (int)($_POST['id'] ?? 0);
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? '';
    $location = $_POST['location'] ?? '';
    $desc = $_POST['desc'] ?? '';

    $img_stmt = $conn->prepare("SELECT image FROM destinations WHERE id = ?");
    $img_stmt->bind_param("i", $id);
    $img_stmt->execute();
    $res = $img_stmt->get_result()->fetch_assoc();
    $image = $res['image'] ?? 'images/sigiriya.jpg';
    $img_stmt->close();

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../images/";
        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $filename)) {
            $image = "images/" . $filename;
        }
    } elseif (!empty($_POST['image'])) {
        $image = $_POST['image'];
    }

    $stmt = $conn->prepare("UPDATE destinations SET name=?, category=?, location=?, description=?, image=? WHERE id=?");
    $stmt->bind_param("sssssi", $name, $category, $location, $desc, $image, $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Destination updated successfully!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update destination."]);
    }
    $stmt->close();
}

// 4. මකා දැමීම (Delete)
elseif ($action == 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM destinations WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Destination deleted successfully!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to delete destination."]);
    }
    $stmt->close();
}

$conn->close();
?>