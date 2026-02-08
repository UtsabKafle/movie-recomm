/**
 * Movie Recommendation Software - Client-side JavaScript
 * BIT356CO – Project VI
 *
 * Handles genre selection, rating slider updates, and form validation.
 */

document.addEventListener('DOMContentLoaded', function () {

    // ---------- Genre Button Selection ----------
    const genreButtons = document.querySelectorAll('.genre-btn');
    const selectedGenreInput = document.getElementById('selectedGenre');
    const btnRecommend = document.getElementById('btnRecommend');

    if (genreButtons.length > 0) {
        genreButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                // Remove 'selected' class from all buttons
                genreButtons.forEach(function (b) {
                    b.classList.remove('selected');
                });

                // Add 'selected' class to clicked button
                this.classList.add('selected');

                // Set the hidden input value
                var genreId = this.getAttribute('data-genre-id');
                selectedGenreInput.value = genreId;

                // Enable the recommend button
                btnRecommend.disabled = false;
            });
        });
    }

    // ---------- Rating Slider ----------
    var ratingSlider = document.getElementById('minRating');
    var ratingDisplay = document.getElementById('ratingValue');

    if (ratingSlider && ratingDisplay) {
        ratingSlider.addEventListener('input', function () {
            ratingDisplay.textContent = parseFloat(this.value).toFixed(1);
        });
    }

    // ---------- Form Validation ----------
    var recommendForm = document.getElementById('recommendForm');

    if (recommendForm) {
        recommendForm.addEventListener('submit', function (e) {
            if (!selectedGenreInput.value || selectedGenreInput.value === '') {
                e.preventDefault();
                alert('Please select a genre before getting recommendations.');
                return false;
            }
        });
    }

    // ---------- Delete Confirmation (Admin) ----------
    var deleteButtons = document.querySelectorAll('.btn-delete');

    deleteButtons.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Are you sure you want to delete this movie?')) {
                e.preventDefault();
            }
        });
    });
});
