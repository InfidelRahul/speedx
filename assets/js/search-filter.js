/**
 * Search & Filter Frontend Handler
 *
 * @package SpeedX
 * @since 1.0.0
 */

(function() {
    'use strict';

    const searchForm = document.querySelector('.speedx-search-form');
    const filterContainer = document.getElementById('speedx-search-filters');
    const resetButton = document.getElementById('filter-reset');
    const resultsContainer = document.getElementById('speedx-search-results');

    // Debounce function for live search
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Perform AJAX Search
    async function performSearch(event) {
        if (event) event.preventDefault();

        const searchTerm = document.querySelector('#search-field')?.value || '';
        const postType = document.querySelector('#filter-post-type')?.value || 'all';
        const category = document.querySelector('#filter-category')?.value || '';
        const dateRange = document.querySelector('#filter-date')?.value || '';
        const nonce = document.querySelector('[name="speedx_search_nonce"]')?.value || '';

        if (!searchTerm && !filterContainer) return;

        // Show loading state
        if (resultsContainer) {
            resultsContainer.innerHTML = '<div class="search-loading"><span class="spinner"></span> Searching...</div>';
        }

        try {
            const formData = new FormData();
            formData.append('action', 'speedx_ajax_search');
            formData.append('s', searchTerm);
            formData.append('post_type', postType);
            formData.append('category', category);
            formData.append('nonce', nonce);

            const response = await fetch('/wp-admin/admin-ajax.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                renderResults(data.data);
                updateUrlParams(searchTerm, postType, category, dateRange);
            } else {
                if (resultsContainer) {
                    resultsContainer.innerHTML = `<div class="search-error">${data.data.message || 'Search failed.'}</div>`;
                }
            }
        } catch (error) {
            console.error('Search error:', error);
            if (resultsContainer) {
                resultsContainer.innerHTML = '<div class="search-error">An error occurred. Please try again.</div>';
            }
        }
    }

    // Render Search Results
    function renderResults(data) {
        if (!resultsContainer) return;

        if (data.results.length === 0) {
            resultsContainer.innerHTML = `<div class="search-no-results">${data.message || 'No results found.'}</div>`;
            return;
        }

        let html = `<div class="search-results-info">Found ${data.found_posts} results</div><div class="search-results-grid">`;
        
        data.results.forEach(item => {
            html += `
                <article class="search-result-item">
                    ${item.thumbnail ? `<div class="result-thumbnail"><img src="${item.thumbnail}" alt=""></div>` : ''}
                    <div class="result-content">
                        <h3 class="result-title"><a href="${item.url}">${item.title}</a></h3>
                        <div class="result-excerpt">${item.excerpt}</div>
                        <span class="result-type">${item.type}</span>
                    </div>
                </article>
            `;
        });

        html += '</div>';
        
        // Pagination could be added here based on data.max_pages
        
        resultsContainer.innerHTML = html;
    }

    // Update URL Parameters for Bookmarkable Filters
    function updateUrlParams(s, postType, category, dateRange) {
        const url = new URL(window.location);
        if (s) url.searchParams.set('s', s);
        if (postType && postType !== 'all') url.searchParams.set('speedx_post_type', postType);
        if (category) url.searchParams.set('speedx_category', category);
        if (dateRange) url.searchParams.set('speedx_date_range', dateRange);
        window.history.pushState({}, '', url);
    }

    // Reset Filters
    function resetFilters() {
        const selects = filterContainer?.querySelectorAll('select');
        selects?.forEach(select => select.selectedIndex = 0);
        performSearch();
    }

    // Event Listeners
    if (searchForm) {
        searchForm.addEventListener('submit', performSearch);
    }

    // Live Search with Debounce
    const searchInput = document.querySelector('#search-field');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(performSearch, 500));
    }

    // Filter Change Events
    if (filterContainer) {
        filterContainer.addEventListener('change', (e) => {
            if (e.target.tagName === 'SELECT') {
                performSearch();
            }
        });
    }

    // Reset Button
    if (resetButton) {
        resetButton.addEventListener('click', resetFilters);
    }

    // Initial Load from URL Params
    window.addEventListener('DOMContentLoaded', () => {
        const params = new URLSearchParams(window.location.search);
        if (params.has('s')) {
            performSearch();
        }
    });

})();
