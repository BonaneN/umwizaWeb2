<?php 
include 'backend/db.php';
include 'header.php';
?>

<main>
    <section class="products">
        <div class="container">
            <h2>Our Products 🛍️</h2>
            <div class="product-grid">
                <?php
                $sql = "SELECT id, name, price, description, image_url FROM products";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '<div class="product-card">';
                        echo '<img src="' . htmlspecialchars($row["image_url"]) . '" alt="' . htmlspecialchars($row["name"]) . '">';
                        echo '<h3>' . htmlspecialchars($row["name"]) . '</h3>';
                        echo '<p>' . htmlspecialchars($row["description"]) . '</p>';
                        echo '<p class="price">$' . htmlspecialchars($row["price"]) . '</p>';
                        echo '<a href="#" class="details-link">View Details</a>';
                        echo '</div>';
                    }
                } else {
                    echo "<p>No products found.</p>";
                }
                $conn->close();
                ?>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>