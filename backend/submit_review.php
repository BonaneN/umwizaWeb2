<?php
// backend/submit_review.php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $rating = (int)$_POST['rating'];
    $comment = $conn->real_escape_string($_POST['comment']);

    $sql = "INSERT INTO reviews (name, rating, comment) VALUES ('$name', $rating, '$comment')";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../reviews.php?status=success");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>