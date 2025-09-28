<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "library");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$errors = [
    "title" => "",
    "author" => "",
    "genre" => "",
    "publication_year" => "",
    "duplicate" => ""
];

$book = [
    "title" => "",
    "author" => "",
    "genre" => "",
    "publication_year" => ""
];

// Get book ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("No book ID provided!");
}

$book_id = intval($_GET['id']);

// Fetch current book data
$sql = "SELECT * FROM book WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Book not found!");
}

$book = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $genre = trim($_POST['genre']);
    $publication_year = trim($_POST['publication_year']);

    // Validate inputs
    if (empty($title)) {
        $errors['title'] = "Book title is required.";
    }
    if (empty($author)) {
        $errors['author'] = "Author name is required.";
    }
    if (empty($genre)) {
        $errors['genre'] = "Please select a genre.";
    }
    if (empty($publication_year)) {
        $errors['publication_year'] = "Publication year is required.";
    } elseif (!preg_match("/^[0-9]{4}$/", $publication_year)) {
        $errors['publication_year'] = "Enter a valid 4-digit year.";
    }

    // Check for duplicate title by another book
    $check_sql = "SELECT id FROM book WHERE title = ? AND id != ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("si", $title, $book_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $errors['duplicate'] = "A book with this title already exists.";
    }
    $check_stmt->close();

    // If no errors, update the record
    if (!array_filter($errors)) {
        $update_sql = "UPDATE book 
                       SET title = ?, author = ?, genre = ?, publication_year = ? 
                       WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ssssi", $title, $author, $genre, $publication_year, $book_id);

        if ($update_stmt->execute()) {
            echo "<p style='color: green; text-align: center;'>Book updated successfully!</p>";
            // Refresh book data
            $book['title'] = $title;
            $book['author'] = $author;
            $book['genre'] = $genre;
            $book['publication_year'] = $publication_year;
        } else {
            echo "<p style='color: red; text-align: center;'>Error updating book: " . $update_stmt->error . "</p>";
        }

        $update_stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0; padding: 0;
            background: linear-gradient(135deg, #6B3F69, #A376A2);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .form-container {
            background: #DDC3C3;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 6px 20px rgba(107, 63, 105, 0.3);
            width: 400px;
        }

        h1 {
            text-align: center;
            margin-bottom: 15px;
            color: #6B3F69;
            font-size: 24px;
        }

        label {
            font-weight: bold;
            margin-top: 12px;
            display: block;
            color: #6B3F69;
        }

        span { color: red; }

        input[type="text"], select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #8D5F8C;
            border-radius: 8px;
            font-size: 14px;
            background: #FFF0F5;
            color: #6B3F69;
            transition: border 0.3s ease, box-shadow 0.3s ease;
        }

        input[type="text"]:focus, select:focus {
            border: 2px solid #6B3F69;
            box-shadow: 0 0 5px rgba(107, 63, 105, 0.5);
            outline: none;
        }

        #title,
        #author,
        #publication_year {
            width: 95%;
        }

        .error {
            color: red;
            font-size: 13px;
            margin: 2px 0 10px 0;
        }

        .duplicate {
            color: #8D5F8C;
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #6B3F69;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 15px;
            transition: transform 0.3s ease, background 0.3s ease;
        }

        input[type="submit"]:hover {
            background: #8D5F8C;
            transform: scale(1.05);
        }

        .note {
            font-size: 13px;
            color: #6B3F69;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Edit Book</h1>

        <?php if(!empty($errors["duplicate"])): ?>
            <p class="duplicate"><?= $errors["duplicate"]; ?></p>
        <?php endif; ?>

        <form action="" method="post">
            <label for="title">Book Name <span>*</span></label>
            <input type="text" name="title" id="title" value="<?= htmlspecialchars($book["title"]); ?>">
            <p class="error"><?= $errors["title"]; ?></p>

            <label for="author">Book Author <span>*</span></label>
            <input type="text" name="author" id="author" value="<?= htmlspecialchars($book["author"]); ?>">
            <p class="error"><?= $errors["author"]; ?></p>

            <label for="genre">Book Genre <span>*</span></label>
            <select name="genre" id="genre">
                <option value="">--Select Category--</option>
                <option value="horror" <?= ($book["genre"] == "horror") ? "selected" : "" ?>>Horror</option>
                <option value="action" <?= ($book["genre"] == "action") ? "selected" : "" ?>>Action</option>
                <option value="thriller" <?= ($book["genre"] == "thriller") ? "selected" : "" ?>>Thriller</option>
                <option value="sci-fi" <?= ($book["genre"] == "sci-fi") ? "selected" : "" ?>>Sci-Fi</option>
                <option value="historical_fiction" <?= ($book["genre"] == "historical_fiction") ? "selected" : "" ?>>Historical Fiction</option>
            </select>
            <p class="error"><?= $errors["genre"]; ?></p>

            <label for="publication_year">Publication Year <span>*</span></label>
            <input type="text" name="publication_year" id="publication_year" value="<?= htmlspecialchars($book["publication_year"]); ?>">
            <p class="error"><?= $errors["publication_year"]; ?></p>

            <input type="submit" value="Save Book">
        </form>
    </div>
</body>
</html>
