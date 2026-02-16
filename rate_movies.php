<?php
/**
 * Movie Recommendation Software - Rate Movies Page
 * BIT356CO – Project VI
 *
 * Allows users to rate movies, which feeds into the collaborative
 * filtering AI recommendation engine.
 */

session_start();
require_once 'config/db_config.php';

// Check if user is selected
if (!isset($_SESSION['user_id'])) {
    header('Location: user_select.php');
    exit;
}

$conn = getDBConnection();
$current_user_id = (int)$_SESSION['user_id'];
$message = '';
$message_type = '';

// Get current user info
$stmt = $conn->prepare("SELECT id, name FROM users WHERE id = ?");
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$currentUser = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$currentUser) {
    session_destroy();
    header('Location: user_select.php');
    exit;
}

// Handle rating submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['movie_id'], $_POST['rating'])) {
    $movie_id = (int)$_POST['movie_id'];
    $rating = (float)$_POST['rating'];

    if ($movie_id > 0 && $rating >= 1.0 && $rating <= 5.0) {
        // Upsert: insert or update rating
        $stmt = $conn->prepare(
            "INSERT INTO ratings (user_id, movie_id, rating)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE rating = VALUES(rating)"
        );
        $stmt->bind_param("iid", $current_user_id, $movie_id, $rating);

        if ($stmt->execute()) {
            $message = "Rating saved successfully!";
            $message_type = 'success';
        } else {
            $message = "Error saving rating.";
            $message_type = 'error';
        }
        $stmt->close();
    }
}

// Get filter
$filter_genre = isset($_GET['genre']) ? (int)$_GET['genre'] : 0;

// Fetch genres
$genres = [];
$result = $conn->query("SELECT id, name FROM genres ORDER BY name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $genres[] = $row;
    }
    $result->free();
}

// Fetch movies with user's existing ratings
$sql = "SELECT m.id, m.title, m.duration, m.imdb_rating, m.release_year,
               g.name AS genre, g.id AS genre_id,
               r.rating AS user_rating
        FROM movies m
        JOIN genres g ON m.genre_id = g.id
        LEFT JOIN ratings r ON m.id = r.movie_id AND r.user_id = ?
        WHERE 1=1";

$params = [$current_user_id];
$types = "i";

if ($filter_genre > 0) {
    $sql .= " AND m.genre_id = ?";
    $params[] = $filter_genre;
    $types .= "i";
}

$sql .= " ORDER BY g.name ASC, m.imdb_rating DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$movies = [];
while ($row = $result->fetch_assoc()) {
    $movies[] = $row;
}
$stmt->close();

// Count rated movies
$stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM ratings WHERE user_id = ?");
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$ratedCount = $stmt->get_result()->fetch_assoc()['cnt'];
$stmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rate Movies - Movie Recommendation Software</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="index.php" class="logo">MovieRec</a>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="ai_recommend.php">AI Picks</a></li>
                    <li><a href="rate_movies.php" class="active">Rate Movies</a></li>
                    <li><a href="admin.php">Manage Movies</a></li>
                    <li><a href="user_select.php?logout=1" class="nav-user"><?php echo htmlspecialchars($currentUser['name']); ?></a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <section class="rate-section">
            <div class="container">
                <div class="rate-header">
                    <h1>Rate Movies</h1>
                    <p>Rate movies to improve your AI recommendations. You've rated <strong><?php echo $ratedCount; ?></strong> movies so far.</p>
                </div>

                <?php if (!empty($message)): ?>
                    <div class="message message-<?php echo $message_type; ?>" style="max-width:600px;margin:0 auto 20px;text-align:center;">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <!-- Genre Filter -->
                <div class="rate-filter">
                    <a href="rate_movies.php" class="genre-btn <?php echo $filter_genre === 0 ? 'selected' : ''; ?>">All</a>
                    <?php foreach ($genres as $genre): ?>
                        <a href="rate_movies.php?genre=<?php echo (int)$genre['id']; ?>"
                           class="genre-btn <?php echo $filter_genre === (int)$genre['id'] ? 'selected' : ''; ?>">
                            <?php echo htmlspecialchars($genre['name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <!-- Movies to Rate -->
                <div class="rate-movie-list">
                    <?php foreach ($movies as $movie): ?>
                        <div class="rate-movie-item <?php echo $movie['user_rating'] ? 'rated' : ''; ?>">
                            <div class="rate-movie-info">
                                <div class="rate-movie-title">
                                    <?php echo htmlspecialchars($movie['title']); ?>
                                    <span class="rate-movie-year">(<?php echo (int)$movie['release_year']; ?>)</span>
                                </div>
                                <div class="rate-movie-meta">
                                    <span class="movie-genre-tag"><?php echo htmlspecialchars($movie['genre']); ?></span>
                                    <span>&#9733; <?php echo number_format($movie['imdb_rating'], 1); ?> IMDb</span>
                                    <span><?php echo (int)$movie['duration']; ?> min</span>
                                </div>
                            </div>
                            <div class="rate-movie-action">
                                <form method="POST" action="rate_movies.php<?php echo $filter_genre ? '?genre=' . $filter_genre : ''; ?>" class="rate-form">
                                    <input type="hidden" name="movie_id" value="<?php echo (int)$movie['id']; ?>">
                                    <div class="star-rating" data-movie-id="<?php echo (int)$movie['id']; ?>">
                                        <?php for ($i = 5; $i >= 1; $i--): ?>
                                            <input type="radio" name="rating" value="<?php echo $i; ?>.0"
                                                   id="star<?php echo $i; ?>_<?php echo $movie['id']; ?>"
                                                   <?php echo ($movie['user_rating'] && round($movie['user_rating']) == $i) ? 'checked' : ''; ?>>
                                            <label for="star<?php echo $i; ?>_<?php echo $movie['id']; ?>" title="<?php echo $i; ?> stars">&#9733;</label>
                                        <?php endfor; ?>
                                    </div>
                                    <button type="submit" class="btn-rate">
                                        <?php echo $movie['user_rating'] ? 'Update' : 'Rate'; ?>
                                    </button>
                                    <?php if ($movie['user_rating']): ?>
                                        <span class="current-rating"><?php echo number_format($movie['user_rating'], 1); ?></span>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="rate-cta">
                    <a href="ai_recommend.php" class="btn-recommend">View AI Recommendations</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>Movie Recommendation Software &copy; <?php echo date('Y'); ?> | BIT356CO – Project VI</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
