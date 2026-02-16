<?php
/**
 * Movie Recommendation Software - Main Page
 * BIT356CO – Project VI
 *
 * This page provides the user interface for selecting movie preferences
 * including genre, minimum IMDb rating, and preferred duration.
 */

require_once 'config/db_config.php';

$conn = getDBConnection();

// Fetch all genres from the database
$genres = [];
$result = $conn->query("SELECT id, name FROM genres ORDER BY name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $genres[] = $row;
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
    <title>Movie Recommendation Software</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="index.php" class="logo">MovieRec</a>
                <ul class="nav-links">
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="ai_recommend.php">AI Recommendations</a></li>
                    <li><a href="admin.php">Manage Movies</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <h1>What type of movie do you want to watch?</h1>
                <p>Select your preferences below and we'll recommend the perfect movie for you.</p>
            </div>
        </section>

        <!-- Genre Selection -->
        <section class="genre-section">
            <div class="container">
                <h2>Select a Genre</h2>
                <div class="genre-buttons" id="genreButtons">
                    <?php foreach ($genres as $genre): ?>
                        <button
                            type="button"
                            class="genre-btn"
                            data-genre-id="<?php echo (int)$genre['id']; ?>"
                        >
                            <?php echo htmlspecialchars($genre['name']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Filters Section -->
        <section class="filters-section">
            <div class="container">
                <h2>Refine Your Preferences</h2>
                <form id="recommendForm" action="recommend.php" method="GET">
                    <input type="hidden" name="genre" id="selectedGenre" value="">

                    <div class="filter-group">
                        <div class="filter-item">
                            <label for="minRating">Minimum IMDb Rating</label>
                            <div class="range-wrapper">
                                <input
                                    type="range"
                                    id="minRating"
                                    name="min_rating"
                                    min="0"
                                    max="10"
                                    step="0.5"
                                    value="5.0"
                                >
                                <span class="range-value" id="ratingValue">5.0</span>
                            </div>
                        </div>

                        <div class="filter-item">
                            <label for="maxDuration">Maximum Duration (minutes)</label>
                            <select id="maxDuration" name="max_duration">
                                <option value="0">Any Duration</option>
                                <option value="90">Up to 90 min (Short)</option>
                                <option value="120">Up to 120 min (Medium)</option>
                                <option value="150">Up to 150 min (Standard)</option>
                                <option value="180">Up to 180 min (Long)</option>
                                <option value="240">Up to 240 min (Very Long)</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn-recommend" id="btnRecommend" disabled>
                        Get Recommendations
                    </button>
                </form>
            </div>
        </section>

        <!-- Results Section (populated via page navigation to recommend.php) -->
    </main>

    <footer>
        <div class="container">
            <p>Movie Recommendation Software &copy; <?php echo date('Y'); ?> | BIT356CO – Project VI</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
