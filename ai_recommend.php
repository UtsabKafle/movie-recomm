<?php
/**
 * Movie Recommendation Software - AI Collaborative Filtering Engine
 * BIT356CO – Project VI
 *
 * This page implements a collaborative filtering recommendation system
 * using Cosine Similarity to find users with similar taste profiles
 * and recommend movies they haven't seen yet.
 *
 * Algorithm: User-Based Collaborative Filtering
 * Similarity Metric: Cosine Similarity
 * Formula: Similarity = (A . B) / (||A|| x ||B||)
 */

require_once 'config/db_config.php';

$conn = getDBConnection();

// ============================================================
// AI Engine Functions
// ============================================================

/**
 * Get all ratings for a specific user as an associative array
 * @param mysqli $conn Database connection
 * @param int $user_id User ID
 * @return array [movie_id => rating]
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
 * Calculate Cosine Similarity between two users' rating vectors
 *
 * Cosine Similarity measures the angle between two vectors in
 * multi-dimensional space. Values range from 0 (no similarity)
 * to 1 (identical taste).
 *
 * @param array $ratings1 First user's ratings [movie_id => rating]
 * @param array $ratings2 Second user's ratings [movie_id => rating]
 * @return float Similarity score between 0 and 1
 */
function cosineSimilarity($ratings1, $ratings2) {
    $dotProduct = 0;
    $normA = 0;
    $normB = 0;

    // Calculate dot product for co-rated movies and norm for user A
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
 * Find the top N most similar users to the given user
 *
 * @param mysqli $conn Database connection
 * @param int $current_user_id Current user ID
 * @param array $currentUserRatings Current user's ratings
 * @param int $topN Number of similar users to return
 * @return array Array of [user_id, similarity, name] sorted by similarity DESC
 */
function findSimilarUsers($conn, $current_user_id, $currentUserRatings, $topN = 5) {
    $similarities = [];

    $stmt = $conn->prepare("SELECT id, name FROM users WHERE id != ?");
    $stmt->bind_param("i", $current_user_id);
    $stmt->execute();
    $usersResult = $stmt->get_result();

    while ($user = $usersResult->fetch_assoc()) {
        $otherRatings = getUserRatings($conn, $user['id']);
        $similarity = cosineSimilarity($currentUserRatings, $otherRatings);

        // Only include users with meaningful similarity (> 0)
        if ($similarity > 0) {
            $similarities[] = [
                'user_id'    => $user['id'],
                'name'       => $user['name'],
                'similarity' => $similarity
            ];
        }
    }
    $stmt->close();

    // Sort by similarity descending
    usort($similarities, function ($a, $b) {
        return $b['similarity'] <=> $a['similarity'];
    });

    return array_slice($similarities, 0, $topN);
}

/**
 * Generate movie recommendations based on similar users' preferences
 *
 * Uses a weighted scoring approach: each candidate movie's score is
 * the sum of (similarity * rating) from similar users who rated it,
 * giving more weight to recommendations from more similar users.
 *
 * @param mysqli $conn Database connection
 * @param array $similarUsers Array of similar users with similarity scores
 * @param array $currentUserRatings Movies the current user has already rated
 * @param int $limit Maximum number of recommendations
 * @return array Recommended movies with weighted scores
 */
function getRecommendations($conn, $similarUsers, $currentUserRatings, $limit = 10) {
    $candidateScores = [];

    foreach ($similarUsers as $simUser) {
        $simRatings = getUserRatings($conn, $simUser['user_id']);

        foreach ($simRatings as $movieId => $rating) {
            // Skip movies the current user has already rated
            if (isset($currentUserRatings[$movieId])) continue;

            // Weighted score: similarity * rating
            if (!isset($candidateScores[$movieId])) {
                $candidateScores[$movieId] = [
                    'score'       => 0,
                    'total_sim'   => 0,
                    'raters'      => 0
                ];
            }
            $candidateScores[$movieId]['score']     += $simUser['similarity'] * $rating;
            $candidateScores[$movieId]['total_sim']  += $simUser['similarity'];
            $candidateScores[$movieId]['raters']++;
        }
    }

    // Normalize scores by total similarity weight
    foreach ($candidateScores as $movieId => &$data) {
        $data['weighted_score'] = $data['total_sim'] > 0
            ? $data['score'] / $data['total_sim']
            : 0;
    }
    unset($data);

    // Sort by weighted score descending
    uasort($candidateScores, function ($a, $b) {
        return $b['weighted_score'] <=> $a['weighted_score'];
    });

    // Fetch movie details for top candidates
    $recommendations = [];
    $count = 0;
    foreach ($candidateScores as $movieId => $scoreData) {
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
            $movie['predicted_rating'] = round($scoreData['weighted_score'], 1);
            $movie['confidence'] = $scoreData['raters'];
            $recommendations[] = $movie;
        }
        $stmt->close();
        $count++;
    }

    return $recommendations;
}

// ============================================================
// Page Logic
// ============================================================

// Fetch all users for the selector
$users = [];
$result = $conn->query("SELECT id, name FROM users ORDER BY name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $result->free();
}

// Process AI recommendation request
$selected_user_id   = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
$selected_user_name = '';
$recommendations    = [];
$similarUsers       = [];
$currentUserRatings = [];
$totalRatings       = 0;

if ($selected_user_id > 0) {
    // Get the selected user's name
    $stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
    $stmt->bind_param("i", $selected_user_id);
    $stmt->execute();
    $nameResult = $stmt->get_result();
    if ($row = $nameResult->fetch_assoc()) {
        $selected_user_name = $row['name'];
    }
    $stmt->close();

    // Run the collaborative filtering algorithm
    $currentUserRatings = getUserRatings($conn, $selected_user_id);
    $totalRatings = count($currentUserRatings);

    if ($totalRatings > 0) {
        $similarUsers    = findSimilarUsers($conn, $selected_user_id, $currentUserRatings, 5);
        $recommendations = getRecommendations($conn, $similarUsers, $currentUserRatings, 10);
    }
}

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
                <p>Our collaborative filtering engine analyzes rating patterns across users to find people with similar taste, then recommends movies you haven't seen yet.</p>
                <div class="ai-badge">Powered by Cosine Similarity Algorithm</div>
            </div>
        </section>

        <!-- User Selection -->
        <section class="ai-user-section">
            <div class="container">
                <h2>Select Your Profile</h2>
                <p class="section-subtitle">Choose a user profile to generate personalized AI recommendations</p>
                <form method="GET" action="ai_recommend.php" class="ai-user-form">
                    <div class="user-select-wrapper">
                        <select name="user_id" id="aiUserSelect" required>
                            <option value="">-- Choose a User Profile --</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?php echo (int)$user['id']; ?>"
                                    <?php echo ($selected_user_id === (int)$user['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($user['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn-recommend btn-ai" id="btnAiRecommend">
                            Generate AI Recommendations
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <?php if ($selected_user_id > 0 && !empty($selected_user_name)): ?>

        <!-- Algorithm Stats -->
        <section class="ai-stats-section">
            <div class="container">
                <h2>AI Analysis for <?php echo htmlspecialchars($selected_user_name); ?></h2>
                <div class="ai-stats-grid">
                    <div class="ai-stat-card">
                        <div class="ai-stat-number"><?php echo $totalRatings; ?></div>
                        <div class="ai-stat-label">Movies Rated</div>
                    </div>
                    <div class="ai-stat-card">
                        <div class="ai-stat-number"><?php echo count($similarUsers); ?></div>
                        <div class="ai-stat-label">Similar Users Found</div>
                    </div>
                    <div class="ai-stat-card">
                        <div class="ai-stat-number"><?php echo count($recommendations); ?></div>
                        <div class="ai-stat-label">Recommendations</div>
                    </div>
                    <div class="ai-stat-card">
                        <div class="ai-stat-number">
                            <?php echo !empty($similarUsers) ? number_format($similarUsers[0]['similarity'] * 100, 0) . '%' : 'N/A'; ?>
                        </div>
                        <div class="ai-stat-label">Best Match Score</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Similar Users -->
        <?php if (!empty($similarUsers)): ?>
        <section class="ai-similar-section">
            <div class="container">
                <h2>Most Similar Users</h2>
                <p class="section-subtitle">Users with the most similar rating patterns (Cosine Similarity)</p>
                <div class="similar-users-grid">
                    <?php foreach ($similarUsers as $index => $simUser): ?>
                        <div class="similar-user-card">
                            <div class="similar-user-rank">#<?php echo $index + 1; ?></div>
                            <div class="similar-user-avatar"><?php echo strtoupper(substr($simUser['name'], 0, 1)); ?></div>
                            <div class="similar-user-name"><?php echo htmlspecialchars($simUser['name']); ?></div>
                            <div class="similar-user-score">
                                <div class="similarity-bar">
                                    <div class="similarity-fill" style="width: <?php echo number_format($simUser['similarity'] * 100, 0); ?>%"></div>
                                </div>
                                <span class="similarity-value"><?php echo number_format($simUser['similarity'] * 100, 1); ?>% match</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- Recommended Movies -->
        <section class="results-section">
            <div class="container">
                <?php if (!empty($recommendations)): ?>
                    <div class="results-header" style="padding: 20px 0;">
                        <h2>Recommended For You</h2>
                        <p class="section-subtitle">Based on collaborative filtering analysis of similar users' preferences</p>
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
                                        <div class="ai-prediction-label">AI Predicted Rating</div>
                                        <div class="ai-prediction-stars">
                                            <?php
                                            $predicted = $movie['predicted_rating'];
                                            for ($i = 1; $i <= 5; $i++) {
                                                if ($i <= floor($predicted)) {
                                                    echo '<span class="pred-star filled">&#9733;</span>';
                                                } elseif ($i - $predicted < 1 && $i - $predicted > 0) {
                                                    echo '<span class="pred-star half">&#9733;</span>';
                                                } else {
                                                    echo '<span class="pred-star">&#9733;</span>';
                                                }
                                            }
                                            ?>
                                            <span class="pred-score"><?php echo number_format($predicted, 1); ?>/5.0</span>
                                        </div>
                                        <div class="ai-confidence">
                                            Based on <?php echo (int)$movie['confidence']; ?> similar user<?php echo $movie['confidence'] > 1 ? 's' : ''; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php elseif ($totalRatings === 0): ?>
                    <div class="no-results">
                        <h2>No Ratings Found</h2>
                        <p>This user hasn't rated any movies yet. The AI engine needs rating data to generate personalized recommendations.</p>
                        <a href="ai_recommend.php" class="btn-recommend">Try Another User</a>
                    </div>
                <?php else: ?>
                    <div class="no-results">
                        <h2>No New Recommendations</h2>
                        <p>This user has already seen most of the movies that similar users enjoy. Try selecting a different profile.</p>
                        <a href="ai_recommend.php" class="btn-recommend">Try Another User</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- How It Works Section -->
        <section class="ai-howit-section">
            <div class="container">
                <h2>How The AI Engine Works</h2>
                <div class="ai-steps-grid">
                    <div class="ai-step-card">
                        <div class="ai-step-number">1</div>
                        <h3>Collect Ratings</h3>
                        <p>The system gathers movie ratings from all users, building a user-movie rating matrix from aggregated review data.</p>
                    </div>
                    <div class="ai-step-card">
                        <div class="ai-step-number">2</div>
                        <h3>Compute Similarity</h3>
                        <p>Using Cosine Similarity, the engine calculates how closely each user's rating pattern matches yours across shared movies.</p>
                    </div>
                    <div class="ai-step-card">
                        <div class="ai-step-number">3</div>
                        <h3>Find Similar Users</h3>
                        <p>The algorithm identifies the top 5 users whose tastes most closely align with yours based on their similarity scores.</p>
                    </div>
                    <div class="ai-step-card">
                        <div class="ai-step-number">4</div>
                        <h3>Generate Predictions</h3>
                        <p>Movies rated highly by similar users (but unseen by you) are scored using weighted averages and ranked for recommendation.</p>
                    </div>
                </div>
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
