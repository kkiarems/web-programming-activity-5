<?php
require_once "../classes/book.php";
$bookObj = new Book();

// default values
$keyword = "";
$genre = "";

if (isset($_GET['btnSearch'])) {
    $keyword = $_GET['search'] ?? "";
}

if (isset($_GET['btnGenre'])) {
    $genre = $_GET['genre'] ?? "";
}

$books = $bookObj->viewBook($keyword, $genre);
?>


<!DOCTYPE html>
<html lang="en">
<script>
function editBook(id) {
  if (!id) return;
  const searchVal = document.getElementById('search')?.value ?? '';
  const genreVal = document.getElementById('genre')?.value ?? '';
  const returnUrl = window.location.pathname + window.location.search;

  const url = 'editbook.php'
    + '?id=' + encodeURIComponent(id)
    + '&return=' + encodeURIComponent(returnUrl)
    + '&search=' + encodeURIComponent(searchVal)
    + '&genre=' + encodeURIComponent(genreVal);

  window.location.href = url;
}

async function deleteBook(id) {
  if (!id) return;
  if (!confirm('Are you sure you want to delete this book? This action cannot be undone.')) return;

  const btn = document.querySelector(`button[onclick="deleteBook(${id})"]`);
  if (btn) {
    btn.disabled = true;
    btn.textContent = 'Deleting...';
  }

  try {
    const body = new URLSearchParams({ id: String(id) });

    const response = await fetch('deletebook.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: body.toString()
    });

    let data = null;
    try {
      data = await response.json();
    } catch (err) {
    }

    if (response.ok && data && data.success) {
      const row = btn ? btn.closest('tr') : null;
      if (row) {
        row.remove();
        const hasRows = document.querySelectorAll('table tr').length > 1;
        if (!hasRows) location.reload();
      } else {
        location.reload();
      }
      alert('Book deleted successfully.');
    } else {
      const errMsg = data && data.error ? data.error : `Failed to delete book. ${response.status} ${response.statusText}`;
      alert(errMsg);
      if (btn) {
        btn.disabled = false;
        btn.textContent = 'Delete';
      }
    }
  } catch (err) {
    alert('Network error. Please try again.');
    if (btn) {
      btn.disabled = false;
      btn.textContent = 'Delete';
    }
  }
}
</script>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Books</title>
<style>
  body {
    font-family: Arial, Helvetica, sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(1deg,rgb(9, 6, 9),rgb(15, 12, 12));
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.container {
    width: 80%;
    max-width: 1000px;
    background:rgb(255, 251, 138);
    border-radius: 16px;
    box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.15);
    padding: 30px;
    border: 2px solidrgb(255, 255, 192);
    position: relative;
    overflow: hidden;
}

.container::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    height: 6px;
    width: 100%;
    background: linear-gradient(to right,rgb(222, 8, 8),rgb(245, 27, 27),rgb(255, 67, 67));
    border-top-left-radius: 16px;
    border-top-right-radius: 16px;
}

h1 {
    font-size: 36px;
    text-align: center;
    margin-bottom: 20px;
    color: #6B3F69;
    font-weight: bold;
}

form {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: flex-end; /* align inputs to the right */
    margin-bottom: 20px;
}

input[type="search"], select {
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #8D5F8C;
    max-width: 200px;
    background: #fff;
    color: #333;
}

input[type="submit"] {
    padding: 8px 15px;
    border: none;
    background: #6B3F69;
    color: #fff;
    border-radius: 6px;
    cursor: pointer;
    transition: transform 0.2s ease, background 0.3s ease;
}

input[type="submit"]:hover {
    background: #8D5F8C;
    transform: scale(1.05);
}

.btnAdd {
    text-align: center;
    margin-top: 30px;
    margin-bottom: 30px;
}

.btnAdd a {
    display: inline-block;
    background: #6B3F69;
    color: white;
    text-decoration: none;
    padding: 8px 15px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: bold;
    transition: transform 0.3s ease, background 0.3s ease;
}

.btnAdd a:hover {
    background: #8D5F8C;
    transform: scale(1.08); 
}

table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0px 3px 12px rgba(0, 0, 0, 0.1);
    background: #fff;
}

th {
    background: #6B3F69;
    color: #fff;
    padding: 12px 15px;
    font-size: 14px;
    text-align: left;
}

td {
    padding: 12px 15px;
    font-size: 13px;
    color: #333;
    border-bottom: 1px solid #DDC3C3;
}

tr:nth-child(even) {
    background: #F5EAEA;
}

tr:nth-child(odd) {
    background: #fff;
}

.pill {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    display: inline-block;
}

.horror { background: #DDC3C3; color: #6B3F69; }
.action { background: #8D5F8C; color: #3f2b3f; }
.thriller { background: #DDC3C3; color: #3b1e3b; }
.sci-fi { background: #A376A2; color: #2b3a2b; }
.historical_fiction { background: #8D5F8C; color: #4f2137; }
.default { background: #ECEFF1; color: #37474f; }
</style>



</head>
<body>
  <div class="container">
    <h1>List of Books</h1>

    <form action="" method="get">
      <!-- search bar -->
      <input type="search" name="search" id="search" placeholder="Search title..." value="<?= htmlspecialchars($keyword) ?>">
      <input type="submit" name="btnSearch" value="Search">

      <!-- genre filter -->
      <select name="genre" id="genre">
        <option value="">All</option>
        <option value="horror" <?= $genre=="horror" ? "selected" : "" ?>>horror</option>
        <option value="action" <?= $genre=="action" ? "selected" : "" ?>>Action</option>
        <option value="thriller" <?= $genre=="thriller" ? "selected" : "" ?>>Thriller</option>
        <option value="sci-fi" <?= $genre=="sci-fi" ? "selected" : "" ?>>Sci-Fi</option>
        <option value="historical_fiction" <?= $genre=="historical_fiction" ? "selected" : "" ?>>historical_fiction</option>
      </select>
      <input type="submit" name="btnGenre" value="Filter">
    </form>

    <table>
      <tr>
        <th>No.</th>
        <th>Book Title</th>
        <th>Author</th>
        <th>Genre</th>
        <th>Publication Year</th>
        <th>Action</th>
      </tr>

      <?php 
      $no = 1;
      if (!empty($books)) {
        foreach($books as $book) { 
          $genreClass = strtolower($book["genre"]);
          if(!in_array($genreClass, ["horror","action","thriller","sci-fi","historical_fiction"])) {
            $genreClass = "default";
          }
      ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($book["title"]) ?></td>
          <td><?= htmlspecialchars($book["author"]) ?></td>
          <td><span class="pill <?= $genreClass ?>"><?= htmlspecialchars($book["genre"]) ?></span></td>
          <td><?= htmlspecialchars($book["publication_year"]) ?></td>
          <td>
            <button type="button" onclick="editBook(<?= (int)$book['id'] ?>)">Edit</button>
            <button type="button" onclick="deleteBook(<?= (int)$book['id'] ?>)">Delete</button>
          </td>
        </tr>
      <?php 
        } // end foreach
      } else { 
      ?>
        <tr>
          <td colspan="6" style="text-align:center;">No books found</td>
        </tr>
      <?php } ?>
    </table>

    <div class="btnAdd">
      <a href="addbook.php">+ Add Book</a>
    </div>

  </div>
</body>
</html>
