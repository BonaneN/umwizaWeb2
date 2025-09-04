<?php 
include 'backend/db.php';
include 'header.php';
?>

<main>
    <section class="reviews">
        <div class="container">
            <h2>Customer Reviews 💖</h2>
            <div class="review-grid">
                <?php
                $sql = "SELECT name, rating, comment, created_at FROM reviews ORDER BY created_at DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '<div class="review-card">';
                        echo '<h4>' . htmlspecialchars($row["name"]) . '</h4>';
                        echo '<div class="star-rating">';
                        for ($i = 0; $i < $row["rating"]; $i++) {
                            echo '⭐';
                        }
                        echo '</div>';
                        echo '<p>"' . htmlspecialchars($row["comment"]) . '"</p>';
                        echo '<small>Reviewed on ' . date("F j, Y", strtotime($row["created_at"])) . '</small>';
                        echo '</div>';
                    }
                } else {
                    echo "<p>No reviews yet. Be the first to leave one!</p>";
                }
                ?>
            </div>
            
            <h2 style="margin-top: 3rem;">Leave a Review</h2>
            <form action="backend/submit_review.php" method="post">
                <div class="form-group">
                    <label for="name">Your Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="rating">Rating (1-5):</label>
                    <select id="rating" name="rating" required>
                        <option value="5">5 - Excellent</option>
                        <option value="4">4 - Very Good</option>
                        <option value="3">3 - Good</option>
                        <option value="2">2 - Fair</option>
                        <option value="1">1 - Poor</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="comment">Comment:</label>
                    <textarea id="comment" name="comment" rows="4" required></textarea>
                </div>
                <button type="submit">Submit Review</button>
            </form>
        </div>
    </section>
</main>

<?php 
$conn->close();
include 'footer.php'; 
?>