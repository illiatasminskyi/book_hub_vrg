// Constants
const SEARCH_DEBOUNCE_DELAY = 300;
const TOOLTIP_SHOW_DELAY = 100;
const TOOLTIP_HIDE_DELAY = 300;

/**
 * Initialize all UI components and event listeners
 */
$(document).ready(function() {
    // Initialize tooltips
    try {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl, {
                html: true,
                delay: { 
                    show: TOOLTIP_SHOW_DELAY, 
                    hide: TOOLTIP_HIDE_DELAY 
                }
            });
        });
    } catch (e) {
        console.error('Error initializing tooltips:', e);
    }

    if (typeof Fancybox !== 'undefined') {
        Fancybox.bind("[data-fancybox]", {
            Carousel: {
                infinite: false
            },
            Thumbs: {
                autoStart: true
            }
        });
    }

    try {
        $('.form-select[multiple]').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Select authors'
        });
    } catch (e) {
        console.error('Error initializing Select2:', e);
    }

    // Handle search and sort
    let searchTimer;
    $('#search, #sort').on('input change', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(refreshTable, SEARCH_DEBOUNCE_DELAY);
    });
});
