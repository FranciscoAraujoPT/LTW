document.addEventListener('DOMContentLoaded', function () {
    const ratingStarsContainer = document.getElementById('comment-rating-stars');
    const ratingInput = document.getElementById('rating-input');

    if (ratingStarsContainer && ratingInput) {
        const stars = ratingStarsContainer.querySelectorAll('.star');

        stars.forEach(star => {
            star.addEventListener('click', function () {
                const value = parseInt(this.dataset.value);
                ratingInput.value = value;
                updateStars(value);
            });

            star.addEventListener('mouseover', function () {
                const value = parseInt(this.dataset.value);
                highlightStars(value);
            });

            star.addEventListener('mouseout', function () {
                updateStars(parseInt(ratingInput.value));
            });
        });

        function updateStars(selectedValue) {
            stars.forEach(star => {
                const starValue = parseInt(star.dataset.value);
                if (starValue <= selectedValue) {
                    star.classList.add('selected');
                } else {
                    star.classList.remove('selected');
                }
            });
        }


        function highlightStars(hoveredValue) {
            stars.forEach(star => {
                const starValue = parseInt(star.dataset.value);
                if (starValue <= hoveredValue) {
                    star.style.color = 'gold';
                } else {
                    star.style.color = '#ccc';
                }
            });
        }


        updateStars(parseInt(ratingInput.value));
    }
});