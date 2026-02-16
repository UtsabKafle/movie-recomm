<?php
/**
 * Movie Recommendation Software - Admin Page
 * BIT356CO – Project VI
 *
 * This page allows administrators to add new movies to the database
 * and view/delete existing movie records.
 */

require_once 'config/db_config.php';

$conn = getDBConnection();
$message = '';
$message_type = '';

// ---------- Handle Add Movie ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] === 'add') {
        $title       = trim($_POST['title'] ?? '');
        $genre_id    = (int)($_POST['genre_id'] ?? 0);
        $duration    = (int)($_POST['duration'] ?? 0);
        $imdb_rating = (float)($_POST['imdb_rating'] ?? 0);
        $release_year = (int)($_POST['release_year'] ?? 0);
        $description = trim($_POST['description'] ?? '');

        // Validate inputs
        $errors = [];
        if (empty($title)) {
            $errors[] = "Movie title is required.";
        }
        if ($genre_id <= 0) {
            $errors[] = "Please select a valid genre.";
        }
        if ($duration <= 0 || $duration > 600) {
            $errors[] = "Duration must be between 1 and 600 minutes.";
        }
        if ($imdb_rating < 0 || $imdb_rating > 10) {
            $errors[] = "IMDb rating must be between 0.0 and 10.0.";
        }
        if ($release_year > 0 && ($release_year < 1888 || $release_year > (int)date('Y') + 5)) {
            $errors[] = "Please enter a valid release year.";
        }

        if (empty($errors)) {
            $stmt = $conn->prepare(
                "INSERT INTO movies (title, genre_id, duration, imdb_rating, release_year, description)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("siidis", $title, $genre_id, $duration, $imdb_rating, $release_year, $description);

            if ($stmt->execute()) {
                $message = "Movie \"" . htmlspecialchars($title) . "\" has been added successfully!";
                $message_type = 'success';
            } else {
                $message = "Error adding movie: " . htmlspecialchars($stmt->error);
                $message_type = 'error';
            }
            $stmt->close();
        } else {
            $message = implode("<br>", $errors);
            $message_type = 'error';
        }
    }

    // ---------- Handle Delete Movie ----------
    if ($_POST['action'] === 'delete') {
        $movie_id = (int)($_POST['movie_id'] ?? 0);
        if ($movie_id > 0) {
            $stmt = $conn->prepare("DELETE FROM movies WHERE id = ?");
            $stmt->bind_param("i", $movie_id);
            if ($stmt->execute() && $stmt->affected_rows > 0) {
                $message = "Movie deleted successfully.";
                $message_type = 'success';
            } else {
                $message = "Error deleting movie or movie not found.";
                $message_type = 'error';
            }
            $stmt->close();
        }
    }
}

// ---------- Fetch Genres ----------
$genres = [];
$result = $conn->query("SELECT id, name FROM genres ORDER BY name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $genres[] = $row;
    }
    $result->free();
}

// ---------- Fetch All Movies ----------
$movies = [];
$result = $conn->query(
    "SELECT m.id, m.title, g.name AS genre, m.duration, m.imdb_rating, m.release_year
     FROM movies m
     JOIN genres g ON m.genre_id = g.id
     ORDER BY m.title ASC"
);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $movies[] = $row;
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
    <title>Manage Movies - Movie Recommendation Software</title>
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
                    <li><a href="admin.php" class="active">Manage Movies</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <section class="admin-section">
            <div class="container">
                <h1>Manage Movies</h1>

                <?php if (!empty($message)): ?>
                    <div class="message message-<?php echo $message_type; ?>" style="max-width:600px;margin:0 auto 20px;">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- Add Movie Form -->
                <div class="admin-form-wrapper">
                    <h2>Add New Movie</h2>
                    <form method="POST" action="admin.php">
                        <input type="hidden" name="action" value="add">

                        <div class="form-group">
                            <label for="title">Movie Title *</label>
                            <input type="text" id="title" name="title" required maxlength="255"
                                   placeholder="Enter movie title">
                        </div>

                        <div class="form-group">
                            <label for="genre_id">Genre *</label>
                            <select id="genre_id" name="genre_id" required>
                                <option value="">-- Select Genre --</option>
                                <?php foreach ($genres as $genre): ?>
                                    <option value="<?php echo (int)$genre['id']; ?>">
                                        <?php echo htmlspecialchars($genre['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="duration">Duration (minutes) *</label>
                            <input type="number" id="duration" name="duration" required
                                   min="1" max="600" placeholder="e.g. 120">
                        </div>

                        <div class="form-group">
                            <label for="imdb_rating">IMDb Rating (0.0 - 10.0) *</label>
                            <input type="number" id="imdb_rating" name="imdb_rating" required
                                   min="0" max="10" step="0.1" placeholder="e.g. 7.5">
                        </div>

                        <div class="form-group">
                            <label for="release_year">Release Year</label>
                            <input type="number" id="release_year" name="release_year"
                                   min="1888" max="2030" placeholder="e.g. 2023">
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" rows="3"
                                      placeholder="Brief movie description..."></textarea>
                        </div>

                        <button type="submit" class="btn-submit">Add Movie</button>
                    </form>
                </div>

                <!-- Existing Movies Table -->
                <h2 style="text-align:center;margin-bottom:20px;">All Movies (<?php echo count($movies); ?>)</h2>
                <div class="movie-table-wrapper">
                    <table class="movie-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Genre</th>
                                <th>Duration</th>
                                <th>Rating</th>
                                <th>Year</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($movies) > 0): ?>
                                <?php foreach ($movies as $movie): ?>
                                    <tr>
                                        <td><?php echo (int)$movie['id']; ?></td>
                                        <td><?php echo htmlspecialchars($movie['title']); ?></td>
                                        <td><?php echo htmlspecialchars($movie['genre']); ?></td>
                                        <td><?php echo (int)$movie['duration']; ?> min</td>
                                        <td><?php echo number_format($movie['imdb_rating'], 1); ?></td>
                                        <td><?php echo $movie['release_year'] ? (int)$movie['release_year'] : '-'; ?></td>
                                        <td>
                                            <form method="POST" action="admin.php" style="display:inline;">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="movie_id" value="<?php echo (int)$movie['id']; ?>">
                                                <button type="submit" class="btn-delete">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align:center;padding:20px;">No movies in the database.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
