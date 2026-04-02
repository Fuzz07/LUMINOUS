/**
 * Real-time Search Utilities for LUMINOUSS
 * Client-side filtering without page reloads
 */

class RealtimeSearch {
  constructor() {
    this.debounceTimer = null;
    this.debouncedSearch = this.debouncedSearch.bind(this);
  }

  /**
   * Debounced search (300ms delay)
   */
  debouncedSearch(input, items, getSearchText, container) {
    clearTimeout(this.debounceTimer);
    this.debounceTimer = setTimeout(() => {
      this.performSearch(input, items, getSearchText, container);
    }, 300);
  }

  /**
   * Core search logic
   */
  performSearch(input, items, getSearchText, container) {
    const term = input.value.trim().toLowerCase();
    let visibleCount = 0;

    items.forEach((item, index) => {
      const searchText = getSearchText(item).toLowerCase();
      const isVisible = term === '' || searchText.includes(term);

      item.style.display = isVisible ? '' : 'none';
      if (isVisible) visibleCount++;

      // ARIA live update
      if (container && container.getAttribute('aria-live') !== 'polite') {
        container.setAttribute('aria-live', 'polite');
      }
    });

    // Update live region
    const liveRegion = container.querySelector('[aria-live="true"]') || container;
    liveRegion.setAttribute('aria-label', `${visibleCount} results found`);
  }

  /**
   * Product grid search (e.g. products.php)
   * @param {string} inputSelector - CSS selector for input
   * @param {string} containerSelector - CSS selector for .product-grid
   */
  initProductSearch(inputSelector, containerSelector) {
    const input = document.querySelector(inputSelector);
    const container = document.querySelector(containerSelector);
    if (!input || !container) return;

    const items = Array.from(container.querySelectorAll('.product-card'));
    
    const getSearchText = (card) => {
      return (card.dataset.name || '') + ' ' + (card.dataset.desc || '') + ' ' + 
             card.textContent || '';
    };

    input.addEventListener('input', () => {
      this.debouncedSearch(input, items, getSearchText, container);
    });

    // Preserve server-side submit
    input.form.addEventListener('submit', (e) => {
      if (input.value.trim() === '') {
        e.preventDefault();
        return false;
      }
    });

    console.log(`✅ Product search initialized: ${items.length} items`);
  }

  /**
   * Table search (e.g. admin/customers.php)
   * @param {string} inputSelector 
   * @param {string} tableSelector 
   */
  initTableSearch(inputSelector, tableSelector) {
    const input = document.querySelector(inputSelector);
    const table = document.querySelector(tableSelector);
    if (!input || !table) return;

    const tbody = table.querySelector('tbody');
    if (!tbody) return;

    const rows = Array.from(tbody.querySelectorAll('tr'));

    const getSearchText = (row) => {
      return Array.from(row.querySelectorAll('td')).map(td => 
        (td.textContent || td.innerText || '').trim()
      ).join(' ').replace(/\s+/g, ' ');
    };

    input.addEventListener('input', () => {
      this.debouncedSearch(input, rows, getSearchText, table);
    });

    console.log(`✅ Table search initialized: ${rows.length} rows`);
  }

  /**
   * Generic container search (e.g. gallery)
   * @param {string} inputSelector 
   * @param {string} containerSelector 
   * @param {string} itemSelector - default '.gallery-item'
   */
  initGenericSearch(inputSelector, containerSelector, itemSelector = '.gallery-item, .item') {
    const input = document.querySelector(inputSelector);
    const container = document.querySelector(containerSelector);
    if (!input || !container) return;

    const items = Array.from(container.querySelectorAll(itemSelector));

    const getSearchText = (item) => item.textContent || item.dataset.title || '';

    input.addEventListener('input', () => {
      this.debouncedSearch(input, items, getSearchText, container);
    });

    console.log(`✅ Generic search initialized: ${items.length} items`);
  }
}

// Global initializer
const realtimeSearch = new RealtimeSearch();

// Auto-init common patterns on DOM ready
document.addEventListener('DOMContentLoaded', () => {
  // Auto-init products.php
  if (document.querySelector('.product-grid')) {
    realtimeSearch.initProductSearch('.product-search input[type="text"]', '.product-grid');
  }

  // Auto-init admin customers
  if (document.querySelector('#customersTable')) {
    realtimeSearch.initTableSearch('#memberSearch', '#customersTable');
  }
});

// Export for manual init
window.RealtimeSearch = RealtimeSearch;
