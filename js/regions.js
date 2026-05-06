/**
 * Regions Gallery JavaScript
 * Handles: Category filtering, Search, Gallery count updates
 */

document.addEventListener('DOMContentLoaded', function () {
    initFiltering();
    initSearch();
});

/* ===== Category Filtering ===== */

function initFiltering() {
    var filterBar = document.getElementById('filterBar');
    if (!filterBar) return;

    var filterButtons = filterBar.querySelectorAll('.filter-btn');
    var cards = document.querySelectorAll('.region-card');

    for (var i = 0; i < filterButtons.length; i++) {
        filterButtons[i].addEventListener('click', function () {
            // Update active button
            for (var j = 0; j < filterButtons.length; j++) {
                filterButtons[j].classList.remove('active');
            }
            this.classList.add('active');

            var filter = this.getAttribute('data-filter');
            var visibleCount = 0;

            for (var k = 0; k < cards.length; k++) {
                var card = cards[k];
                var category = card.getAttribute('data-category');

                if (filter === 'all' || category === filter) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            }

            updateGalleryCount(visibleCount);
            toggleNoResults(visibleCount === 0);
        });
    }
}

/* ===== Search ===== */

function initSearch() {
    var searchInput = document.getElementById('searchInput');
    if (!searchInput) return;

    var cards = document.querySelectorAll('.region-card');

    searchInput.addEventListener('input', function () {
        var query = this.value.trim().toLowerCase();
        var visibleCount = 0;

        // Reset filter buttons when searching
        var filterButtons = document.querySelectorAll('.filter-btn');
        for (var i = 0; i < filterButtons.length; i++) {
            filterButtons[i].classList.remove('active');
        }
        if (filterButtons.length > 0) {
            filterButtons[0].classList.add('active');
        }

        for (var j = 0; j < cards.length; j++) {
            var card = cards[j];
            var name = card.getAttribute('data-name').toLowerCase();
            var category = card.getAttribute('data-category').toLowerCase();
            var text = card.querySelector('.card-text').textContent.toLowerCase();

            if (query === '' || name.indexOf(query) !== -1 || category.indexOf(query) !== -1 || text.indexOf(query) !== -1) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        }

        updateGalleryCount(visibleCount);
        toggleNoResults(visibleCount === 0);
    });
}

/* ===== Helper Functions ===== */

function updateGalleryCount(count) {
    var countEl = document.getElementById('galleryCount');
    if (countEl) {
        countEl.innerHTML = 'عرض <span>' + count + '</span> منطقة';
    }
}

function toggleNoResults(show) {
    var noResults = document.getElementById('noResults');
    if (noResults) {
        noResults.classList.toggle('visible', show);
    }
}
