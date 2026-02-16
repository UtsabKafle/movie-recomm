<?php
/**
 * Movie Recommendation Software - User Selection Page
 * BIT356CO – Project VI
 *
 * Allows users to select their profile to access AI-powered
 * collaborative filtering recommendations.
 */

session_start();
require_once 'config/db_config.php';

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: user_select.php');
    exit;
}

// Handle user selection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];
    if ($user_id > 0) {
        $_SESSION['user_id'] = $user_id;
        header('Location: ai_recommend.php');
        exit;
    }
}

$conn = getDBConnection();

// Fetch all users with their rating counts
$users = [];
$result = $conn->query(
    "SELECT u.id, u.name, u.email, u.avatar_url, u.joined_date,
            COUNT(r.id) as rating_count,
            COALESCE(AVG(r.rating), 0) as avg_rating
     FROM users u
     LEFT JOIN ratings r ON u.id = r.user_id
     GROUP BY u.id
     ORDER BY u.name ASC"
);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $result->free();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Profile - Movie Recommendation Software</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="index.php" class="logo">MovieRec</a>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="user_select.php" class="active">AI Picks</a></li>
                    <li><a href="admin.php">Manage Movies</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <section class="user-select-section">
            <div class="container">
                <div class="user-select-header">
                    <h1>Who's Watching?</h1>
                    <p>Select your profile to get AI-powered movie recommendations based on collaborative filtering.</p>
                </div>

                <div class="user-grid">
                    <?php foreach ($users as $user): ?>
                        <form method="POST" action="user_select.php" class="user-profile-form">
                            <input type="hidden" name="user_id" value="<?php echo (int)$user['id']; ?>">
                            <button type="submit" class="user-profile-card">
                                <div class="user-avatar">
                                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                </div>
                                <div class="user-profile-name"><?php echo htmlspecialchars($user['name']); ?></div>
                                <div class="user-profile-stats">
                                    <span><?php echo (int)$user['rating_count']; ?> ratings</span>
                                    <?php if ($user['avg_rating'] > 0): ?>
                                        <span>&#9733; <?php echo number_format($user['avg_rating'], 1); ?> avg</span>
                                    <?php endif; ?>
                                </div>
                            </button>
                        </form>
                    <?php endforeach; ?>
                </div>

                <div class="user-select-info">
                    <h3>About AI Recommendations</h3>
                    <p>Our system uses <strong>Collaborative Filtering</strong> with <strong>Cosine Similarity</strong>
                       to analyze rating patterns across users. By comparing your taste profile with others in our
                       scraped dataset, we predict which unseen movies you'll enjoy most.</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>Movie Recommendation Software &copy; <?php echo date('Y'); ?> | BIT356CO – Project VI</p>
        </div>
    </footer>
</body>
</html>
