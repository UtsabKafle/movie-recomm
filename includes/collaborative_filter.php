<?php
/**
 * Collaborative Filtering Engine
 * AI-based Movie Recommendation using Cosine Similarity
 *
 * This module implements user-based collaborative filtering to recommend
 * movies based on similar user taste patterns. The similarity between
 * users is calculated using the Cosine Similarity formula:
 *
 *   Similarity = (A · B) / (||A|| × ||B||)
 *
 * Data source: User rating patterns collected from MovieLens-style dataset
 */

/**
 * Get all ratings for a specific user as an associative array
 * [movie_id => rating]
 *
 * @param mysqli $conn Database connection
 * @param int $user_id The user ID
 * @return array Associative array of movie_id => rating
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
 * Only considers movies that both users have rated (intersection).
 * Returns a value between 0 (no similarity) and 1 (identical taste).
 *
 * @param array $ratings1 First user's ratings [movie_id => rating]
 * @param array $ratings2 Second user's ratings [movie_id => rating]
 * @return float Similarity score between 0 and 1
 */
function cosineSimilarity($ratings1, $ratings2) {
    $dotProduct = 0;
    $normA = 0;
    $normB = 0;

    // Calculate dot product for common movies and norm for user A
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
 * Find the most similar users to a given user
 *
 * Compares the current user's ratings against all other users
 * and returns the top N most similar users ranked by cosine similarity.
 *
 * @param mysqli $conn Database connection
 * @param int $current_user_id The current user's ID
 * @param int $top_n Number of similar users to return (default 5)
 * @return array Array of [user_id, similarity, name] sorted by similarity DESC
 */
function findSimilarUsers($conn, $current_user_id, $top_n = 5) {
    $currentUserRatings = getUserRatings($conn, $current_user_id);

    if (empty($currentUserRatings)) {
        return [];
    }

    $similarities = [];

    $stmt = $conn->prepare("SELECT id, name FROM users WHERE id != ?");
    $stmt->bind_param("i", $current_user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($user = $result->fetch_assoc()) {
        $otherRatings = getUserRatings($conn, $user['id']);

        // Need at least 2 common ratings to compute meaningful similarity
        $commonMovies = count(array_intersect_key($currentUserRatings, $otherRatings));
        if ($commonMovies < 2) continue;

        $similarity = cosineSimilarity($currentUserRatings, $otherRatings);

        if ($similarity > 0) {
            $similarities[] = [
                'user_id'    => (int)$user['id'],
                'name'       => $user['name'],
                'similarity' => round($similarity, 4),
                'common'     => $commonMovies
            ];
        }
    }
    $stmt->close();

    // Sort by similarity descending
    usort($similarities, function($a, $b) {
        return $b['similarity'] <=> $a['similarity'];
    });

    return array_slice($similarities, 0, $top_n);
}

/**
 * Get AI-powered movie recommendations for a user
 *
 * Uses collaborative filtering to find movies that similar users enjoyed
 * but the current user hasn't seen yet. Recommendations are scored using
 * a weighted average based on similarity scores.
 *
 * @param mysqli $conn Database connection
 * @param int $current_user_id The current user's ID
 * @param int $limit Maximum number of recommendations (default 6)
 * @return array Array with 'recommendations' and 'similar_users'
 */
function getAIRecommendations($conn, $current_user_id, $limit = 6) {
    $currentUserRatings = getUserRatings($conn, $current_user_id);
    $similarUsers = findSimilarUsers($conn, $current_user_id, 5);

    if (empty($similarUsers) || empty($currentUserRatings)) {
        return [
            'recommendations' => [],
            'similar_users'   => [],
            'method'          => 'collaborative_filtering',
            'message'         => 'Not enough rating data to generate recommendations. Please rate more movies.'
        ];
    }

    // Calculate weighted scores for unseen movies
    $movieScores = [];

    foreach ($similarUsers as $simUser) {
        $simRatings = getUserRatings($conn, $simUser['user_id']);

        foreach ($simRatings as $movieId => $rating) {
            // Only recommend movies the current user hasn't rated
            if (!isset($currentUserRatings[$movieId])) {
                if (!isset($movieScores[$movieId])) {
                    $movieScores[$movieId] = [
                        'weighted_sum'   => 0,
                        'similarity_sum' => 0
                    ];
                }
                $movieScores[$movieId]['weighted_sum'] += $simUser['similarity'] * $rating;
                $movieScores[$movieId]['similarity_sum'] += $simUser['similarity'];
            }
        }
    }

    // Calculate predicted ratings
    $predictions = [];
    foreach ($movieScores as $movieId => $scores) {
        if ($scores['similarity_sum'] > 0) {
            $predictions[$movieId] = $scores['weighted_sum'] / $scores['similarity_sum'];
        }
    }

    // Sort by predicted rating descending
    arsort($predictions);

    // Fetch movie details for top recommendations
    $recommendations = [];
    $topMovieIds = array_slice(array_keys($predictions), 0, $limit);

    if (!empty($topMovieIds)) {
        $placeholders = implode(',', array_fill(0, count($topMovieIds), '?'));
        $types = str_repeat('i', count($topMovieIds));

        $sql = "SELECT m.id, m.title, m.duration, m.imdb_rating, m.release_year,
                       m.description, g.name AS genre
                FROM movies m
                JOIN genres g ON m.genre_id = g.id
                WHERE m.id IN ($placeholders)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$topMovieIds);
        $stmt->execute();
        $result = $stmt->get_result();

        $movieDetails = [];
        while ($row = $result->fetch_assoc()) {
            $movieDetails[(int)$row['id']] = $row;
        }
        $stmt->close();

        // Maintain the sorted order
        foreach ($topMovieIds as $movieId) {
            if (isset($movieDetails[$movieId])) {
                $movie = $movieDetails[$movieId];
                $movie['predicted_rating'] = round($predictions[$movieId], 1);
                $movie['confidence'] = min(100, round(($movieScores[$movieId]['similarity_sum'] / count($similarUsers)) * 100));
                $recommendations[] = $movie;
            }
        }
    }

    return [
        'recommendations' => $recommendations,
        'similar_users'   => $similarUsers,
        'method'          => 'collaborative_filtering',
        'message'         => count($recommendations) > 0
            ? 'Recommendations generated using Cosine Similarity collaborative filtering.'
            : 'No new recommendations found. You may have already seen most movies that similar users enjoyed.'
    ];
}

/**
 * Get a user's rating statistics
 *
 * @param mysqli $conn Database connection
 * @param int $user_id The user ID
 * @return array Stats including count, average, and genre breakdown
 */
function getUserStats($conn, $user_id) {
    $stats = [
        'total_ratings' => 0,
        'avg_rating'    => 0,
        'genres'        => []
    ];

    // Total ratings and average
    $stmt = $conn->prepare("SELECT COUNT(*) as cnt, AVG(rating) as avg_r FROM ratings WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stats['total_ratings'] = (int)$row['cnt'];
    $stats['avg_rating'] = $row['avg_r'] ? round((float)$row['avg_r'], 1) : 0;
    $stmt->close();

    // Genre breakdown
    $stmt = $conn->prepare(
        "SELECT g.name, COUNT(*) as cnt, AVG(r.rating) as avg_r
         FROM ratings r
         JOIN movies m ON r.movie_id = m.id
         JOIN genres g ON m.genre_id = g.id
         WHERE r.user_id = ?
         GROUP BY g.name
         ORDER BY avg_r DESC"
    );
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $stats['genres'][] = [
            'name'  => $row['name'],
            'count' => (int)$row['cnt'],
            'avg'   => round((float)$row['avg_r'], 1)
        ];
    }
    $stmt->close();

    return $stats;
}
