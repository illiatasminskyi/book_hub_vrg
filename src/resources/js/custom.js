document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    Fancybox.bind("[data-fancybox]", {
        Carousel: {
            infinite: false
        },
        Thumbs: {
            autoStart: true
        }
    });
});
