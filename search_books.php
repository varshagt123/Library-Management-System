
<?php

include 'db.php';

header('Content-Type: application/json; charset=utf-8');

$search = trim($_GET['q'] ?? '');

$keyword = "%" . $search . "%";

$sql = "SELECT book_id, title, author, genre,
        total_copies, available_copies
        FROM books
        WHERE title LIKE ?
        OR author LIKE ?
        OR genre LIKE ?
        ORDER BY book_id DESC";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Search query failed']);
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    'sss',
    $keyword,
    $keyword,
    $keyword
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$books = [];

while ($row = mysqli_fetch_assoc($result)) {
    $books[] = $row;
}

echo json_encode($books);

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>
