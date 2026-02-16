<?php
/**
 * Movie Recommendation Software - Recommendation Engine
 * BIT356CO – Project VI
 *
 * This page processes user preferences and displays matching movies
 * from the MySQL database using PHP conditional logic and SQL filtering.
 */

require_once 'config/db_config.php';

$conn = getDBConnection();

// Sanitize and validate user inputs
$genre_id    = isset($_GET['genre']) ? (int)$_GET['genre'] : 0;
$min_rating  = isset($_GET['min_rating']) ? (float)$_GET['min_rating'] : 0.0;
$max_duration = isset($_GET['max_duration']) ? (int)$_GET['max_duration'] : 0;

// Clamp rating between 0 and 10
if ($min_rating < 0) $min_rating = 0;
if ($min_rating > 10) $min_rating = 10;

// Fetch the genre name for display
$genre_name = 'All Genres';
if ($genre_id > 0) {
    $stmt = $conn->prepare("SELECT name FROM genres WHERE id = ?");
    $stmt->bind_param("i", $genre_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $genre_name = $row['name'];
    }
    $stmt->close();
}

// Build the recommendation query using conditional logic
$sql = "SELECT m.id, m.title, m.duration, m.imdb_rating, m.release_year, m.description, g.name AS genre
        FROM movies m
        JOIN genres g ON m.genre_id = g.id
        WHERE 1=1";

$params = [];
$types  = "";

// Condition: Filter by genre if specified
if ($genre_id > 0) {
    $sql .= " AND m.genre_id = ?";
    $params[] = $genre_id;
    $types   .= "i";
}

// Condition: Filter by minimum rating (rating >= user-specified rating)
if ($min_rating > 0) {
    $sql .= " AND m.imdb_rating >= ?";
    $params[] = $min_rating;
    $types   .= "d";
}

// Condition: Filter by maximum duration if user specified a preference
if ($max_duration > 0) {
    $sql .= " AND m.duration <= ?";
    $params[] = $max_duration;
    $types   .= "i";
}

$sql .= " ORDER BY m.imdb_rating DESC, m.title ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$movies = [];
while ($row = $result->fetch_assoc()) {
    $movies[] = $row;
}
$stmt->close();

// Fetch all genres for the sidebar / quick filter
$genres = [];
$genre_result = $conn->query("SELECT id, name FROM genres ORDER BY name ASC");
if ($genre_result) {
    while ($row = $genre_result->fetch_assoc()) {
        $genres[] = $row;
    }
    $genre_result->free();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recommendations - Movie Recommendation Software</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="index.php" class="logo">MovieRec</a>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="ai_recommend.php">AI Recommendations</a></li>
                    <li><a href="admin.php">Manage Movies</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <!-- Results Header -->
        <section class="results-header">
            <div class="container">
                <h1>Recommended Movies</h1>
                <div class="filter-summary">
                    <span class="filter-tag">Genre: <?php echo htmlspecialchars($genre_name); ?></span>
                    <span class="filter-tag">Min Rating: <?php echo number_format($min_rating, 1); ?></span>
                    <?php if ($max_duration > 0): ?>
                        <span class="filter-tag">Max Duration: <?php echo $max_duration; ?> min</span>
                    <?php else: ?>
                        <span class="filter-tag">Duration: Any</span>
                    <?php endif; ?>
                    <span class="filter-tag result-count"><?php echo count($movies); ?> movie(s) found</span>
                </div>
                <a href="index.php" class="btn-back">New Search</a>
            </div>
        </section>

        <!-- Movie Results -->
        <section class="results-section">
            <div class="container">
                <?php if (count($movies) > 0): ?>
                    <div class="movie-grid">
                        <?php foreach ($movies as $movie): ?>
                            <div class="movie-card">
                                <div class="movie-card-header">
                                    <span class="movie-genre"><?php echo htmlspecialchars($movie['genre']); ?></span>
                                    <span class="movie-rating">
                                        <span class="star">&#9733;</span>
                                        <?php echo number_format($movie['imdb_rating'], 1); ?>
                                    </span>
                                </div>
                                <div class="movie-card-body">
                                    <h3 class="movie-title"><?php echo htmlspecialchars($movie['title']); ?></h3>
                                    <div class="movie-meta">
                                        <?php if ($movie['release_year']): ?>
                                            <span class="movie-year"><?php echo (int)$movie['release_year']; ?></span>
                                        <?php endif; ?>
                                        <span class="movie-duration"><?php echo (int)$movie['duration']; ?> min</span>
                                    </div>
                                    <?php if ($movie['description']): ?>
                                        <p class="movie-description"><?php echo htmlspecialchars($movie['description']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-results">
                        <h2>No Movies Found</h2>
                        <p>No movies match your selected criteria. Try adjusting your filters:</p>
                        <ul>
                            <li>Lower the minimum IMDb rating</li>
                            <li>Increase the maximum duration</li>
                            <li>Try a different genre</li>
                        </ul>
                        <a href="index.php" class="btn-recommend">Try Again</a>
                    </div>
                <?php endif; ?>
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
