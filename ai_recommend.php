<?php
/**
 * Movie Recommendation Software - AI Recommendations Page
 * BIT356CO – Project VI
 *
 * Uses collaborative filtering (Cosine Similarity) to recommend movies
 * based on similar user taste patterns from our scraped dataset.
 */

session_start();
require_once 'config/db_config.php';
require_once 'includes/collaborative_filter.php';

// Check if user is selected
if (!isset($_SESSION['user_id'])) {
    header('Location: user_select.php');
    exit;
}

$conn = getDBConnection();
$current_user_id = (int)$_SESSION['user_id'];

// Get current user info
$stmt = $conn->prepare("SELECT id, name, email, avatar_url FROM users WHERE id = ?");
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$currentUser = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$currentUser) {
    session_destroy();
    header('Location: user_select.php');
    exit;
}

// Get AI recommendations
$aiResult = getAIRecommendations($conn, $current_user_id, 6);
$recommendations = $aiResult['recommendations'];
$similarUsers = $aiResult['similar_users'];

// Get user stats
$userStats = getUserStats($conn, $current_user_id);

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
                    <li><a href="ai_recommend.php" class="active">AI Picks</a></li>
                    <li><a href="rate_movies.php">Rate Movies</a></li>
                    <li><a href="admin.php">Manage Movies</a></li>
                    <li><a href="user_select.php?logout=1" class="nav-user"><?php echo htmlspecialchars($currentUser['name']); ?></a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <!-- AI Hero Section -->
        <section class="ai-hero">
            <div class="container">
                <div class="ai-hero-badge">Powered by Collaborative Filtering</div>
                <h1>AI-Powered Recommendations</h1>
                <p>Personalized picks for <strong><?php echo htmlspecialchars($currentUser['name']); ?></strong> based on
                   users with similar taste patterns using Cosine Similarity analysis.</p>
            </div>
        </section>

        <!-- User Profile Stats -->
        <section class="ai-stats-section">
            <div class="container">
                <div class="ai-stats-grid">
                    <div class="ai-stat-card">
                        <div class="ai-stat-number"><?php echo $userStats['total_ratings']; ?></div>
                        <div class="ai-stat-label">Movies Rated</div>
                    </div>
                    <div class="ai-stat-card">
                        <div class="ai-stat-number"><?php echo $userStats['avg_rating']; ?></div>
                        <div class="ai-stat-label">Avg Rating</div>
                    </div>
                    <div class="ai-stat-card">
                        <div class="ai-stat-number"><?php echo count($similarUsers); ?></div>
                        <div class="ai-stat-label">Similar Users Found</div>
                    </div>
                    <div class="ai-stat-card">
                        <div class="ai-stat-number"><?php echo count($recommendations); ?></div>
                        <div class="ai-stat-label">New Picks</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Similar Users -->
        <?php if (!empty($similarUsers)): ?>
        <section class="similar-users-section">
            <div class="container">
                <h2>Users With Similar Taste</h2>
                <p class="section-subtitle">Found via Cosine Similarity on rating vectors</p>
                <div class="similar-users-grid">
                    <?php foreach ($similarUsers as $simUser): ?>
                        <div class="similar-user-card">
                            <div class="similar-user-avatar">
                                <?php echo strtoupper(substr($simUser['name'], 0, 1)); ?>
                            </div>
                            <div class="similar-user-info">
                                <div class="similar-user-name"><?php echo htmlspecialchars($simUser['name']); ?></div>
                                <div class="similar-user-match">
                                    <div class="match-bar">
                                        <div class="match-fill" style="width: <?php echo round($simUser['similarity'] * 100); ?>%"></div>
                                    </div>
                                    <span class="match-percent"><?php echo round($simUser['similarity'] * 100); ?>% match</span>
                                </div>
                                <div class="similar-user-common"><?php echo $simUser['common']; ?> movies in common</div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- AI Recommendations -->
        <section class="ai-results-section">
            <div class="container">
                <h2>Recommended For You</h2>
                <p class="section-subtitle"><?php echo htmlspecialchars($aiResult['message']); ?></p>

                <?php if (count($recommendations) > 0): ?>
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
                                        <div class="ai-prediction-score">
                                            <span class="ai-score-value"><?php echo $movie['predicted_rating']; ?></span>
                                            <span class="ai-score-max">/5.0</span>
                                        </div>
                                        <div class="ai-confidence">
                                            <div class="confidence-bar">
                                                <div class="confidence-fill" style="width: <?php echo $movie['confidence']; ?>%"></div>
                                            </div>
                                            <span class="confidence-text"><?php echo $movie['confidence']; ?>% confidence</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-results">
                        <h2>No AI Recommendations Yet</h2>
                        <p>We need more data to generate personalized recommendations.</p>
                        <ul>
                            <li>Rate more movies to improve accuracy</li>
                            <li>Try rating movies from different genres</li>
                            <li>The more you rate, the smarter the AI gets</li>
                        </ul>
                        <a href="rate_movies.php" class="btn-recommend">Rate Movies Now</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Genre Preferences -->
        <?php if (!empty($userStats['genres'])): ?>
        <section class="genre-prefs-section">
            <div class="container">
                <h2>Your Genre Preferences</h2>
                <p class="section-subtitle">Based on your rating history</p>
                <div class="genre-prefs-grid">
                    <?php foreach ($userStats['genres'] as $genre): ?>
                        <div class="genre-pref-card">
                            <div class="genre-pref-name"><?php echo htmlspecialchars($genre['name']); ?></div>
                            <div class="genre-pref-stats">
                                <span class="genre-pref-avg"><?php echo $genre['avg']; ?> avg</span>
                                <span class="genre-pref-count"><?php echo $genre['count']; ?> rated</span>
                            </div>
                            <div class="genre-pref-bar">
                                <div class="genre-pref-fill" style="width: <?php echo ($genre['avg'] / 5) * 100; ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- How It Works -->
        <section class="ai-how-section">
            <div class="container">
                <h2>How Our AI Works</h2>
                <div class="ai-how-grid">
                    <div class="ai-how-card">
                        <div class="ai-how-step">1</div>
                        <h3>Collect Ratings</h3>
                        <p>We analyze your movie ratings to build your unique taste profile from our scraped dataset.</p>
                    </div>
                    <div class="ai-how-card">
                        <div class="ai-how-step">2</div>
                        <h3>Find Similar Users</h3>
                        <p>Using Cosine Similarity, we compare your rating vector against all other users to find taste matches.</p>
                    </div>
                    <div class="ai-how-card">
                        <div class="ai-how-step">3</div>
                        <h3>Predict & Recommend</h3>
                        <p>Movies loved by your taste twins that you haven't seen yet are ranked by weighted predicted ratings.</p>
                    </div>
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
