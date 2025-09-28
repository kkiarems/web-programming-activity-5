<?php
require_once "../classes/book.php";
$bookObj = new Book();

$book = ["title"=>"", "author"=>"", "genre"=>"", "publication_year"=>""];
$errors = ["title"=>"", "author"=>"", "genre"=>"", "publication_year"=>"", "duplicate"=>""];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $book["title"] = trim(htmlspecialchars($_POST["title"]));
    $book["author"] = trim(htmlspecialchars($_POST["author"]));
    $book["genre"] = trim(htmlspecialchars($_POST["genre"]));
    $book["publication_year"] = trim(htmlspecialchars($_POST["publication_year"]));

    // basic validation
    
    if(empty($book["title"])){
        $errors["title"] = "Book Title is required";
    } elseif(strlen($book["title"]) < 2){
        $errors["title"] = "Book Title must be at least 2 characters";
    }

    if(empty($book["author"])){
        $errors["author"] = "Please enter author's name";
    } elseif(strlen($book["author"]) < 3){
        $errors["author"] = "Author name must be at least 3 characters";
    }

    if(empty($book["genre"])){
        $errors["genre"] = "Please select a Genre";
    }

    if(empty($book["publication_year"])){
        $errors["publication_year"] = "Publication Year is required";
    } elseif(!preg_match("/^[0-9]{4}$/", $book["publication_year"])){
        $errors["publication_year"] = "Publication Year must be a 4-digit number";
    } elseif($book["publication_year"] > date("Y")){
        $errors["publication_year"] = "Publication Year must not be in the future";
    }

    // duplicate validation
    if(empty(array_filter($errors))){
        if($bookObj->isBookExist($book["title"], $book["author"], $book["genre"], $book["publication_year"])){
            $errors["duplicate"] = "This book already exists in the library!";
        }
    }

    // save if no errors
    if(empty(array_filter($errors))){
        $bookObj->title = $book["title"];
        $bookObj->author = $book["author"];
        $bookObj->genre = $book["genre"];
        $bookObj->publication_year = $book["publication_year"];

        if($bookObj->addBook()){
            header("Location: viewbook.php");
            exit;
        } else {
            echo "Failed to save book.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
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
        background: #FFF0F5; /* subtle pinkish input background */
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
        <h1>Add Book</h1>

        <?php if(!empty($errors["duplicate"])): ?>
            <p class="duplicate"><?= $errors["duplicate"]; ?></p>
        <?php endif; ?>

        <form action="" method="post">
            <label for="title">Book Name <span>*</span></label>
            <input type="text" name="title" id="title" value="<?= $book["title"]; ?>">
            <p class="error"><?= $errors["title"]; ?></p>

            <label for="author">Book Author <span>*</span></label>
            <input type="text" name="author" id="author" value="<?= $book["author"]; ?>">
            <p class="error"><?= $errors["author"]; ?></p>

            <label for="genre">Book Genre <span>*</span></label>
            <select name="genre" id="genre">
                <option value="">--Select Category--</option>
                <option value="horror" <?= ($book["genre"] =="horror")? "selected":"" ?>>Horror</option>
                <option value="action" <?= ($book["genre"] =="action")? "selected":"" ?>>Action</option>
                <option value="thriller" <?= ($book["genre"] =="thriller")? "selected":"" ?>>Thriller</option>
                <option value="sci-fi" <?= ($book["genre"] =="sci-fi")? "selected":"" ?>>Sci-Fi</option>
                <option value="historical_fiction" <?= ($book["genre"] =="historical_fiction")? "selected":"" ?>>Historical Fiction</option>
            </select>
            <p class="error"><?= $errors["genre"]; ?></p>

            <label for="publication_year">Publication Year <span>*</span></label>
            <input type="text" name="publication_year" id="publication_year" value="<?= $book["publication_year"]; ?>">
            <p class="error"><?= $errors["publication_year"]; ?></p>

            <input type="submit" value="Save Book">
        </form>
    </div>
</body>
</html>
