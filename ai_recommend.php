<?php
/**
 * Movie Recommendation Software - AI-Powered Recommendations
 * BIT356CO – Project VI
 *
 * Collaborative Filtering Engine using Cosine Similarity.
 * Recommends movies by finding users with similar taste profiles
 * and suggesting films the current user hasn't rated yet.
 */

require_once 'config/db_config.php';

$conn = getDBConnection();

// ---------- AI Engine Functions ----------

/**
 * Get all ratings for a specific user as an associative array.
 * Returns [movie_id => rating] pairs.
 *
 * @param mysqli $conn   Database connection
 * @param int    $user_id  User ID
 * @return array  Associative array of movie_id => rating
 */
function getUserRatings($conn, $user_id) {
    $ratings = [];
    $stmt = $conn->prepare("SELECT movie_id, rating FROM ratings WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $ratings[(int)$row['movie_id']] = (float)$row['rating'];
    }
    $stmt->close();
    return $ratings;
}

/**
 * Calculate Cosine Similarity between two users' rating vectors.
 *
 * Formula: Similarity = (A . B) / (||A|| * ||B||)
 *
 * Only considers movies both users have rated (shared items).
 * Returns a value between 0 (no similarity) and 1 (identical taste).
 *
 * @param array $ratings1  First user's ratings [movie_id => rating]
 * @param array $ratings2  Second user's ratings [movie_id => rating]
 * @return float  Cosine similarity score (0.0 to 1.0)
 */
function cosineSimilarity($ratings1, $ratings2) {
    $dotProduct = 0;
    $normA = 0;
    $normB = 0;

    // Calculate dot product for shared movies and norm for user A
    foreach ($ratings1 as $movie => $rating) {
        if (isset($ratings2[$movie])) {
            $dotProduct += $rating * $ratings2[$movie];
        }
        $normA += pow($rating, 2);
    }

    // Calculate norm for user B
    foreach ($ratings2 as $rating) {
        $normB += pow($rating, 2);
    }

    // Avoid division by zero
    if ($normA == 0 || $normB == 0) return 0;

    return $dotProduct / (sqrt($normA) * sqrt($normB));
}

/**
 * Find the top N most similar users to the given user.
 *
 * @param mysqli $conn             Database connection
 * @param int    $current_user_id  The user to find matches for
 * @param array  $currentRatings   Current user's ratings
 * @param int    $topN             Number of similar users to return
 * @return array  Array of [user_id, similarity, name] sorted by similarity desc
 */
function findSimilarUsers($conn, $current_user_id, $currentRatings, $topN = 5) {
    $similarities = [];

    $stmt = $conn->prepare("SELECT id, name FROM users WHERE id != ?");
    $stmt->bind_param("i", $current_user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($user = $result->fetch_assoc()) {
        $otherRatings = getUserRatings($conn, $user['id']);
        $similarity = cosineSimilarity($currentRatings, $otherRatings);

        // Count shared movies for relevance
        $sharedMovies = count(array_intersect_key($currentRatings, $otherRatings));

        if ($similarity > 0 && $sharedMovies >= 2) {
            $similarities[] = [
                'user_id' => (int)$user['id'],
                'name' => $user['name'],
                'similarity' => round($similarity, 4),
                'shared_movies' => $sharedMovies
            ];
        }
    }
    $stmt->close();

    // Sort by similarity descending
    usort($similarities, function($a, $b) {
        return $b['similarity'] <=> $a['similarity'];
    });

    return array_slice($similarities, 0, $topN);
}

/**
 * Get AI-recommended movies based on similar users' preferences.
 * Finds movies highly rated by similar users that the current user hasn't seen.
 *
 * @param mysqli $conn              Database connection
 * @param int    $current_user_id   Current user ID
 * @param array  $similarUsers      Array of similar user data
 * @param array  $currentRatings    Current user's ratings
 * @param int    $limit             Max recommendations to return
 * @return array  Recommended movies with predicted scores
 */
function getRecommendedMovies($conn, $current_user_id, $similarUsers, $currentRatings, $limit = 10) {
    if (empty($similarUsers)) return [];

    // Collect weighted scores from similar users
    $movieScores = [];
    $movieWeights = [];

    foreach ($similarUsers as $simUser) {
        $userRatings = getUserRatings($conn, $simUser['user_id']);
        $weight = $simUser['similarity'];

        foreach ($userRatings as $movieId => $rating) {
            // Only recommend movies the current user hasn't rated
            if (!isset($currentRatings[$movieId])) {
                if (!isset($movieScores[$movieId])) {
                    $movieScores[$movieId] = 0;
                    $movieWeights[$movieId] = 0;
                }
                // Weighted rating: similarity * rating
                $movieScores[$movieId] += $weight * $rating;
                $movieWeights[$movieId] += $weight;
            }
        }
    }

    // Calculate predicted ratings
    $predictions = [];
    foreach ($movieScores as $movieId => $totalScore) {
        if ($movieWeights[$movieId] > 0) {
            $predictions[$movieId] = $totalScore / $movieWeights[$movieId];
        }
    }

    // Sort by predicted rating descending
    arsort($predictions);

    // Fetch movie details for top recommendations
    $recommendations = [];
    $count = 0;
    foreach ($predictions as $movieId => $predictedRating) {
        if ($count >= $limit) break;

        $stmt = $conn->prepare(
            "SELECT m.id, m.title, m.duration, m.imdb_rating, m.release_year, m.description, g.name AS genre
             FROM movies m
             JOIN genres g ON m.genre_id = g.id
             WHERE m.id = ?"
        );
        $stmt->bind_param("i", $movieId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($movie = $result->fetch_assoc()) {
            $movie['predicted_rating'] = round($predictedRating, 1);
            $movie['confidence'] = min(100, round(($movieWeights[$movieId] / count($similarUsers)) * 100));
            $recommendations[] = $movie;
            $count++;
        }
        $stmt->close();
    }

    return $recommendations;
}

// ---------- Main Logic ----------

// Fetch all users for the dropdown selector
$users = [];
$result = $conn->query("SELECT id, name, email, join_date FROM users ORDER BY name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $result->free();
}

// Process recommendation request
$selectedUser = null;
$currentRatings = [];
$similarUsers = [];
$recommendations = [];
$userMovieCount = 0;

if (isset($_GET['user_id']) && (int)$_GET['user_id'] > 0) {
    $current_user_id = (int)$_GET['user_id'];

    // Get selected user info
    $stmt = $conn->prepare("SELECT id, name, email, join_date FROM users WHERE id = ?");
    $stmt->bind_param("i", $current_user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $selectedUser = $result->fetch_assoc();
    $stmt->close();

    if ($selectedUser) {
        // Step 1: Get current user's ratings
        $currentRatings = getUserRatings($conn, $current_user_id);
        $userMovieCount = count($currentRatings);

        // Step 2: Find similar users using cosine similarity
        $similarUsers = findSimilarUsers($conn, $current_user_id, $currentRatings, 5);

        // Step 3: Get recommended movies
        $recommendations = getRecommendedMovies($conn, $current_user_id, $similarUsers, $currentRatings, 10);
    }
}

// Get total stats
$totalUsers = $conn->query("SELECT COUNT(*) as cnt FROM users")->fetch_assoc()['cnt'];
$totalRatings = $conn->query("SELECT COUNT(*) as cnt FROM ratings")->fetch_assoc()['cnt'];
$totalMovies = $conn->query("SELECT COUNT(*) as cnt FROM movies")->fetch_assoc()['cnt'];

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Recommendations - Movie Recommendation Software</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="index.php" class="logo">MovieRec</a>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="ai_recommend.php" class="active">AI Recommendations</a></li>
                    <li><a href="admin.php">Manage Movies</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <!-- AI Hero Section -->
        <section class="hero ai-hero">
            <div class="container">
                <h1>AI-Powered Recommendations</h1>
                <p>Our collaborative filtering engine analyzes rating patterns across <?php echo (int)$totalUsers; ?> users
                   and <?php echo number_format((int)$totalRatings); ?> ratings to find movies tailored to your taste.</p>
                <div class="ai-stats">
                    <div class="ai-stat">
                        <span class="ai-stat-number"><?php echo (int)$totalUsers; ?></span>
                        <span class="ai-stat-label">Users Analyzed</span>
                    </div>
                    <div class="ai-stat">
                        <span class="ai-stat-number"><?php echo number_format((int)$totalRatings); ?></span>
                        <span class="ai-stat-label">Ratings Collected</span>
                    </div>
                    <div class="ai-stat">
                        <span class="ai-stat-number"><?php echo (int)$totalMovies; ?></span>
                        <span class="ai-stat-label">Movies in Database</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- User Selection -->
        <section class="ai-user-section">
            <div class="container">
                <h2>Select Your Profile</h2>
                <p class="section-subtitle">Choose a user profile to see personalized AI recommendations based on collaborative filtering.</p>
                <form method="GET" action="ai_recommend.php" class="ai-user-form">
                    <div class="ai-user-select-wrapper">
                        <select name="user_id" id="aiUserSelect" class="ai-user-select">
                            <option value="">-- Choose a User Profile --</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?php echo (int)$user['id']; ?>"
                                    <?php echo ($selectedUser && $selectedUser['id'] == $user['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($user['name']); ?> (<?php echo htmlspecialchars($user['email']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn-ai-recommend" id="btnAiRecommend">
                            Generate AI Recommendations
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <?php if ($selectedUser): ?>
            <!-- Algorithm Explanation -->
            <section class="ai-algorithm-section">
                <div class="container">
                    <div class="ai-algorithm-card">
                        <h3>How It Works: Collaborative Filtering</h3>
                        <div class="ai-steps">
                            <div class="ai-step">
                                <div class="ai-step-number">1</div>
                                <div class="ai-step-content">
                                    <strong>Collect Ratings</strong>
                                    <p><?php echo htmlspecialchars($selectedUser['name']); ?> has rated <strong><?php echo $userMovieCount; ?></strong> movies.</p>
                                </div>
                            </div>
                            <div class="ai-step">
                                <div class="ai-step-number">2</div>
                                <div class="ai-step-content">
                                    <strong>Calculate Cosine Similarity</strong>
                                    <p>We compare rating vectors between users using the formula: Similarity = (A &middot; B) / (||A|| &times; ||B||)</p>
                                </div>
                            </div>
                            <div class="ai-step">
                                <div class="ai-step-number">3</div>
                                <div class="ai-step-content">
                                    <strong>Find Similar Users</strong>
                                    <p>Found <strong><?php echo count($similarUsers); ?></strong> users with similar taste profiles.</p>
                                </div>
                            </div>
                            <div class="ai-step">
                                <div class="ai-step-number">4</div>
                                <div class="ai-step-content">
                                    <strong>Weighted Predictions</strong>
                                    <p>Movies are scored using weighted averages from similar users' ratings.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Similar Users Section -->
            <?php if (!empty($similarUsers)): ?>
                <section class="ai-similar-section">
                    <div class="container">
                        <h2>Most Similar Users to <?php echo htmlspecialchars($selectedUser['name']); ?></h2>
                        <div class="similar-users-grid">
                            <?php foreach ($similarUsers as $index => $simUser): ?>
                                <div class="similar-user-card">
                                    <div class="similar-user-rank">#<?php echo $index + 1; ?></div>
                                    <div class="similar-user-info">
                                        <h4><?php echo htmlspecialchars($simUser['name']); ?></h4>
                                        <div class="similarity-bar-wrapper">
                                            <div class="similarity-bar">
                                                <div class="similarity-fill" style="width: <?php echo round($simUser['similarity'] * 100); ?>%"></div>
                                            </div>
                                            <span class="similarity-score"><?php echo round($simUser['similarity'] * 100, 1); ?>% match</span>
                                        </div>
                                        <span class="shared-movies"><?php echo $simUser['shared_movies']; ?> shared ratings</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <!-- AI Recommendations Results -->
            <section class="results-section ai-results">
                <div class="container">
                    <?php if (!empty($recommendations)): ?>
                        <div class="results-header" style="padding:0 0 20px;">
                            <h2>Recommended for <?php echo htmlspecialchars($selectedUser['name']); ?></h2>
                            <p class="section-subtitle">
                                Based on collaborative filtering analysis of similar users' preferences.
                            </p>
                            <div class="filter-summary" style="margin-top:12px;">
                                <span class="filter-tag result-count"><?php echo count($recommendations); ?> AI recommendations</span>
                                <span class="filter-tag">Algorithm: Cosine Similarity</span>
                                <span class="filter-tag">Based on <?php echo count($similarUsers); ?> similar users</span>
                            </div>
                        </div>
                        <div class="movie-grid">
                            <?php foreach ($recommendations as $movie): ?>
                                <div class="movie-card ai-movie-card">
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
                                        <div class="ai-prediction">
                                            <div class="predicted-rating">
                                                <span class="predicted-label">AI Predicted Rating</span>
                                                <span class="predicted-value"><?php echo number_format($movie['predicted_rating'], 1); ?>/5.0</span>
                                            </div>
                                            <div class="confidence-meter">
                                                <span class="confidence-label">Confidence</span>
                                                <div class="confidence-bar">
                                                    <div class="confidence-fill" style="width: <?php echo $movie['confidence']; ?>%"></div>
                                                </div>
                                                <span class="confidence-value"><?php echo $movie['confidence']; ?>%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-results">
                            <h2>No AI Recommendations Available</h2>
                            <p>We couldn't generate recommendations for this user. This may happen if:</p>
                            <ul>
                                <li>The user hasn't rated enough movies</li>
                                <li>No similar users were found in the database</li>
                                <li>The user has already rated all available movies</li>
                            </ul>
                            <a href="ai_recommend.php" class="btn-recommend">Try Another User</a>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <p>Movie Recommendation Software &copy; <?php echo date('Y'); ?> | BIT356CO – Project VI</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
