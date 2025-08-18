$(document).ready(function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            html: true,
            delay: { show: 100, hide: 300 }
        });
    });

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

    let searchTimer;
    
    $('#search, #sort').on('input change', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(refreshTable, 300);
    });
});

function refreshTable() {
    const search = $('#search').val();
    const [sort, direction] = $('#sort').val().split(',');
    const path = window.location.pathname;
    
    $.get(path, {
        search: search,
        sort: sort,
        direction: direction
    }, function(data) {
        const tableId = path.includes('books') ? '#books-table' : '#authors-table';
        $(tableId).html(data);
    });
}
