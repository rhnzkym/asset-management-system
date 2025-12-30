/**
 * Column Filter System
 * Handles interactive column-level filtering for admin tables
 */

class ColumnFilterManager {
    constructor() {
        this.activeFilters = {};
        this.currentDropdown = null;
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadActiveFilters();
    }

    bindEvents() {
        // Filter icon click events
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('filter-icon')) {
                e.preventDefault();
                e.stopPropagation();
                this.toggleFilterDropdown(e.target);
            }
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.column-filter')) {
                this.closeAllDropdowns();
            }
        });

        // Filter action buttons
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('filter-btn-apply')) {
                e.preventDefault();
                this.applyFilter(e.target);
            } else if (e.target.classList.contains('filter-btn-cancel')) {
                e.preventDefault();
                this.cancelFilter(e.target);
            } else if (e.target.classList.contains('filter-btn-clear')) {
                e.preventDefault();
                this.clearFilter(e.target);
            } else if (e.target.classList.contains('sort-icon')) {
                e.preventDefault();
                e.stopPropagation();
                this.handleSortClick(e.target);
            }
        });

        // Search input events
        document.addEventListener('input', (e) => {
            if (e.target.classList.contains('filter-search')) {
                this.handleSearchInput(e.target);
            }
        });

        // Checkbox and radio events
        document.addEventListener('change', (e) => {
            if (e.target.type === 'checkbox' && e.target.closest('.filter-options')) {
                this.handleCheckboxChange(e.target);
            } else if (e.target.type === 'radio' && e.target.closest('.sort-options')) {
                this.handleSortRadioChange(e.target);
            }
        });
    }

    toggleFilterDropdown(icon) {
        const dropdown = icon.nextElementSibling;
        
        // Close other dropdowns
        this.closeAllDropdowns();
        
        if (dropdown && dropdown.classList.contains('filter-dropdown')) {
            dropdown.classList.toggle('show');
            this.currentDropdown = dropdown.classList.contains('show') ? dropdown : null;
            
            // Focus on search input if available
            const searchInput = dropdown.querySelector('.filter-search');
            if (searchInput) {
                setTimeout(() => searchInput.focus(), 100);
            }
        }
    }

    closeAllDropdowns() {
        document.querySelectorAll('.filter-dropdown.show').forEach(dropdown => {
            dropdown.classList.remove('show');
        });
        this.currentDropdown = null;
    }

    applyFilter(button) {
        const dropdown = button.closest('.filter-dropdown');
        const columnName = dropdown.dataset.column;
        const filterData = this.collectFilterData(dropdown);
        
        // Update active filters
        if (this.hasActiveFilterData(filterData)) {
            this.activeFilters[columnName] = filterData;
        } else {
            delete this.activeFilters[columnName];
        }
        
        // Update UI
        this.updateFilterIcon(dropdown);
        this.closeAllDropdowns();
        
        // Apply filters to table
        this.applyFiltersToTable();
    }

    cancelFilter(button) {
        const dropdown = button.closest('.filter-dropdown');
        this.resetFilterDropdown(dropdown);
        this.closeAllDropdowns();
    }

    clearFilter(button) {
        const dropdown = button.closest('.filter-dropdown');
        const columnName = dropdown.dataset.column;
        
        // Clear from active filters
        delete this.activeFilters[columnName];
        
        // Reset dropdown
        this.resetFilterDropdown(dropdown);
        
        // Update UI
        this.updateFilterIcon(dropdown);
        this.closeAllDropdowns();
        
        // Apply filters to table
        this.applyFiltersToTable();
    }

    collectFilterData(dropdown) {
        const data = {};
        
        // Collect search input
        const searchInput = dropdown.querySelector('.filter-search');
        if (searchInput && searchInput.value.trim()) {
            data.search = searchInput.value.trim();
        }
        
        // Collect checkbox selections
        const checkboxes = dropdown.querySelectorAll('input[type="checkbox"]:checked');
        if (checkboxes.length > 0) {
            data.options = Array.from(checkboxes).map(cb => cb.value);
        }
        
        // Collect date range
        const startDate = dropdown.querySelector('input[name="start_date"]');
        const endDate = dropdown.querySelector('input[name="end_date"]');
        if (startDate && startDate.value) {
            data.startDate = startDate.value;
        }
        if (endDate && endDate.value) {
            data.endDate = endDate.value;
        }

        // Collect sort selection
        const sortRadio = dropdown.querySelector('input[type="radio"]:checked');
        if (sortRadio) {
            data.sort = sortRadio.value;
        }

        // Collect quantity range
        const qtyMin = dropdown.querySelector('input[name="qty_min"]');
        const qtyMax = dropdown.querySelector('input[name="qty_max"]');
        if (qtyMin && qtyMin.value) {
            data.qtyMin = qtyMin.value;
        }
        if (qtyMax && qtyMax.value) {
            data.qtyMax = qtyMax.value;
        }

        return data;
    }

    hasActiveFilterData(data) {
        return data.search ||
               (data.options && data.options.length > 0) ||
               data.startDate ||
               data.endDate ||
               data.sort ||
               data.qtyMin ||
               data.qtyMax;
    }

    resetFilterDropdown(dropdown) {
        // Clear search input
        const searchInput = dropdown.querySelector('.filter-search');
        if (searchInput) {
            searchInput.value = '';
        }
        
        // Uncheck all checkboxes
        const checkboxes = dropdown.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach(cb => cb.checked = false);
        
        // Clear date inputs
        const dateInputs = dropdown.querySelectorAll('input[type="date"]');
        dateInputs.forEach(input => input.value = '');

        // Clear sort radio buttons
        const sortRadios = dropdown.querySelectorAll('input[type="radio"]');
        sortRadios.forEach(radio => radio.checked = false);

        // Clear quantity inputs
        const qtyInputs = dropdown.querySelectorAll('input[name="qty_min"], input[name="qty_max"]');
        qtyInputs.forEach(input => input.value = '');
    }

    updateFilterIcon(dropdown) {
        const icon = dropdown.previousElementSibling;
        const columnName = dropdown.dataset.column;
        
        if (this.activeFilters[columnName]) {
            icon.classList.add('has-active-filter');
        } else {
            icon.classList.remove('has-active-filter');
        }
    }

    handleSearchInput(input) {
        // Debounce search input
        clearTimeout(input.searchTimeout);
        input.searchTimeout = setTimeout(() => {
            // Could implement live search here if needed
        }, 300);
    }

    handleCheckboxChange(checkbox) {
        // Handle "Select All" functionality
        if (checkbox.value === 'all') {
            const container = checkbox.closest('.filter-options');
            const otherCheckboxes = container.querySelectorAll('input[type="checkbox"]:not([value="all"])');

            otherCheckboxes.forEach(cb => {
                cb.checked = checkbox.checked;
            });
        } else if (['today', 'week', 'month'].includes(checkbox.value)) {
            // Handle quick date options
            this.handleQuickDateOption(checkbox);
        } else {
            // If any individual checkbox is unchecked, uncheck "Select All"
            const container = checkbox.closest('.filter-options');
            const selectAllCheckbox = container.querySelector('input[value="all"]');

            if (selectAllCheckbox && !checkbox.checked) {
                selectAllCheckbox.checked = false;
            }
        }
    }

    handleQuickDateOption(checkbox) {
        const dropdown = checkbox.closest('.filter-dropdown');
        const startDateInput = dropdown.querySelector('input[name="start_date"]');
        const endDateInput = dropdown.querySelector('input[name="end_date"]');

        if (!startDateInput || !endDateInput) return;

        const today = new Date();
        let startDate, endDate;

        if (checkbox.checked) {
            // Uncheck other quick options
            const quickOptions = dropdown.querySelectorAll('input[value="today"], input[value="week"], input[value="month"]');
            quickOptions.forEach(option => {
                if (option !== checkbox) option.checked = false;
            });

            switch (checkbox.value) {
                case 'today':
                    startDate = endDate = today;
                    break;
                case 'week':
                    startDate = new Date(today);
                    startDate.setDate(today.getDate() - today.getDay()); // Start of week (Sunday)
                    endDate = new Date(startDate);
                    endDate.setDate(startDate.getDate() + 6); // End of week (Saturday)
                    break;
                case 'month':
                    startDate = new Date(today.getFullYear(), today.getMonth(), 1); // Start of month
                    endDate = new Date(today.getFullYear(), today.getMonth() + 1, 0); // End of month
                    break;
            }

            startDateInput.value = this.formatDate(startDate);
            endDateInput.value = this.formatDate(endDate);
        } else {
            // Clear dates when unchecking
            startDateInput.value = '';
            endDateInput.value = '';
        }
    }

    formatDate(date) {
        return date.toISOString().split('T')[0];
    }

    handleSortClick(sortIcon) {
        const column = sortIcon.dataset.column;
        const direction = sortIcon.dataset.direction;

        // Clear other sort icons
        document.querySelectorAll('.sort-icon.active').forEach(icon => {
            icon.classList.remove('active');
        });

        // Activate clicked sort icon
        sortIcon.classList.add('active');

        // Apply sorting
        this.applySorting(column, direction);
    }

    handleSortRadioChange(radio) {
        if (radio.checked) {
            const sortValue = radio.value;
            this.applySortingFromRadio(sortValue);
        }
    }

    applySorting(column, direction) {
        // Build sort parameter based on column and direction
        let sortValue;

        if (column === 'borrow_date') {
            sortValue = direction === 'desc' ? 'borrow_newest' : 'borrow_oldest';
        } else if (column === 'return_date') {
            sortValue = direction === 'desc' ? 'return_newest' : 'return_oldest';
        } else {
            sortValue = direction === 'desc' ? 'newest' : 'oldest';
        }

        this.applySortingFromRadio(sortValue);
    }

    applySortingFromRadio(sortValue) {
        // Show loading state
        document.body.classList.add('filter-loading');

        // Build query parameters
        const params = new URLSearchParams(window.location.search);

        // Set sort parameter
        params.set('sort', sortValue);

        // Reset to first page when applying new sort
        params.delete('page');

        // Redirect with new parameters
        window.location.href = `${window.location.pathname}?${params.toString()}`;
    }

    applyFiltersToTable() {
        // Show loading state
        document.body.classList.add('filter-loading');
        
        // Build query parameters
        const params = new URLSearchParams(window.location.search);
        
        // Clear existing filter params
        ['user_search', 'item_search', 'status_filter', 'category_filter', 'location_filter', 'room_filter', 'start_date', 'end_date', 'sort', 'qty_min', 'qty_max'].forEach(param => {
            params.delete(param);
        });
        
        // Add active filters to params
        Object.entries(this.activeFilters).forEach(([column, data]) => {
            if (data.search) {
                params.set(`${column}_search`, data.search);
            }
            if (data.options && data.options.length > 0) {
                params.set(`${column}_filter`, data.options.join(','));
            }
            if (data.startDate) {
                params.set('start_date', data.startDate);
            }
            if (data.endDate) {
                params.set('end_date', data.endDate);
            }
            if (data.sort) {
                params.set('sort', data.sort);
            }
            if (data.qtyMin) {
                params.set('qty_min', data.qtyMin);
            }
            if (data.qtyMax) {
                params.set('qty_max', data.qtyMax);
            }
        });
        
        // Reset to first page when applying filters
        params.delete('page');
        
        // Redirect with new parameters
        window.location.href = `${window.location.pathname}?${params.toString()}`;
    }

    loadActiveFilters() {
        // Load active filters from URL parameters
        const params = new URLSearchParams(window.location.search);
        
        // Check for existing filter parameters and update UI accordingly
        document.querySelectorAll('.filter-dropdown').forEach(dropdown => {
            const columnName = dropdown.dataset.column;
            const icon = dropdown.previousElementSibling;
            
            let hasActiveFilter = false;
            
            // Check for search parameter
            const searchParam = params.get(`${columnName}_search`);
            if (searchParam) {
                const searchInput = dropdown.querySelector('.filter-search');
                if (searchInput) {
                    searchInput.value = searchParam;
                    hasActiveFilter = true;
                }
            }
            
            // Check for filter options
            const filterParam = params.get(`${columnName}_filter`);
            if (filterParam) {
                const options = filterParam.split(',');
                options.forEach(option => {
                    const checkbox = dropdown.querySelector(`input[value="${option}"]`);
                    if (checkbox) {
                        checkbox.checked = true;
                        hasActiveFilter = true;
                    }
                });
            }
            
            // Check for date parameters
            const startDate = params.get('start_date');
            const endDate = params.get('end_date');
            if (startDate || endDate) {
                const startInput = dropdown.querySelector('input[name="start_date"]');
                const endInput = dropdown.querySelector('input[name="end_date"]');
                if (startInput && startDate) {
                    startInput.value = startDate;
                    hasActiveFilter = true;
                }
                if (endInput && endDate) {
                    endInput.value = endDate;
                    hasActiveFilter = true;
                }
            }

            // Check for sort parameter
            const sortParam = params.get('sort');
            if (sortParam) {
                const sortRadio = dropdown.querySelector(`input[type="radio"][value="${sortParam}"]`);
                if (sortRadio) {
                    sortRadio.checked = true;
                    hasActiveFilter = true;
                }

                // Update sort icons
                this.updateSortIcons(sortParam);
            }

            // Check for quantity parameters
            const qtyMin = params.get('qty_min');
            const qtyMax = params.get('qty_max');
            if (qtyMin || qtyMax) {
                const qtyMinInput = dropdown.querySelector('input[name="qty_min"]');
                const qtyMaxInput = dropdown.querySelector('input[name="qty_max"]');
                if (qtyMinInput && qtyMin) {
                    qtyMinInput.value = qtyMin;
                    hasActiveFilter = true;
                }
                if (qtyMaxInput && qtyMax) {
                    qtyMaxInput.value = qtyMax;
                    hasActiveFilter = true;
                }
            }

            // Update icon state
            if (hasActiveFilter) {
                icon.classList.add('has-active-filter');
                this.activeFilters[columnName] = this.collectFilterData(dropdown);
            }
        });
    }

    updateSortIcons(sortValue) {
        // Clear all active sort icons
        document.querySelectorAll('.sort-icon.active').forEach(icon => {
            icon.classList.remove('active');
        });

        // Activate the appropriate sort icon based on sort value
        let targetIcon = null;

        switch (sortValue) {
            case 'borrow_newest':
            case 'newest':
                targetIcon = document.querySelector('.sort-icon[data-column="borrow_date"][data-direction="desc"]');
                break;
            case 'borrow_oldest':
            case 'oldest':
                targetIcon = document.querySelector('.sort-icon[data-column="borrow_date"][data-direction="asc"]');
                break;
            case 'return_newest':
                targetIcon = document.querySelector('.sort-icon[data-column="return_date"][data-direction="desc"]');
                break;
            case 'return_oldest':
                targetIcon = document.querySelector('.sort-icon[data-column="return_date"][data-direction="asc"]');
                break;
        }

        if (targetIcon) {
            targetIcon.classList.add('active');
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new ColumnFilterManager();
});

// Export for use in other scripts
window.ColumnFilterManager = ColumnFilterManager;
