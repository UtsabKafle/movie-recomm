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

    // ---------- AI Recommendation Page ----------
    var aiUserSelect = document.getElementById('aiUserSelect');
    var btnAiRecommend = document.getElementById('btnAiRecommend');

    if (aiUserSelect && btnAiRecommend) {
        // Validate user selection before submission
        aiUserSelect.closest('form').addEventListener('submit', function (e) {
            if (!aiUserSelect.value || aiUserSelect.value === '') {
                e.preventDefault();
                alert('Please select a user profile to generate AI recommendations.');
                return false;
            }
        });
    }

    // Animate similarity bars on scroll into view
    var similarityBars = document.querySelectorAll('.similarity-fill');
    if (similarityBars.length > 0) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.style.transition = 'width 0.8s ease-out';
                    var targetWidth = entry.target.style.width;
                    entry.target.style.width = '0%';
                    setTimeout(function () {
                        entry.target.style.width = targetWidth;
                    }, 100);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });

        similarityBars.forEach(function (bar) {
            observer.observe(bar);
        });
    }
});
