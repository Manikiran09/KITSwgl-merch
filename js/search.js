// ============================================
// Campus Mart - Search & Filter JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // ---- Filter Controls ----
    var categoryFilter = document.getElementById('categoryFilter');
    var sortFilter = document.getElementById('sortFilter');

    if (categoryFilter) {
        categoryFilter.addEventListener('change', function () {
            applyFilters();
        });
    }

    if (sortFilter) {
        sortFilter.addEventListener('change', function () {
            applyFilters();
        });
    }

    // ---- Live Search (on products page) ----
    var searchInput = document.getElementById('liveSearch');
    var searchTimeout;

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function () {
                applyFilters();
            }, 500); // Debounce 500ms
        });
    }
});

/**
 * Apply filters and redirect with query params
 */
function applyFilters() {
    var params = new URLSearchParams();

    var categoryFilter = document.getElementById('categoryFilter');
    var sortFilter = document.getElementById('sortFilter');
    var searchInput = document.getElementById('liveSearch');

    if (categoryFilter && categoryFilter.value) {
        params.set('category', categoryFilter.value);
    }

    if (sortFilter && sortFilter.value) {
        params.set('sort', sortFilter.value);
    }

    if (searchInput && searchInput.value.trim()) {
        params.set('search', searchInput.value.trim());
    }

    // Redirect with new params
    var url = window.location.pathname;
    var queryString = params.toString();
    if (queryString) {
        url += '?' + queryString;
    }

    window.location.href = url;
}
