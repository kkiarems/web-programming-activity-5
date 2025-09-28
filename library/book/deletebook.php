<?php
header('Content-Type: application/json');

// ====== DATABASE CONNECTION ======
$conn = new mysqli("localhost", "root", "", "library");

if ($conn->connect_error) {
    echo json_encode(["success" => false, "error" => "Database connection failed: " . $conn->connect_error]);
    exit;
}

// ====== VALIDATE BOOK ID ======
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "error" => "Invalid request method."]);
    exit;
}

if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo json_encode(["success" => false, "error" => "No book ID provided."]);
    exit;
}

$book_id = intval($_POST['id']); // make sure it's an integer

// ====== DELETE QUERY ======
$sql = "DELETE FROM book WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["success" => false, "error" => "Prepare failed: " . $conn->error]);
    exit;
}

$stmt->bind_param("i", $book_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => "No record deleted. Book may not exist."]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Execute failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();
exit;
