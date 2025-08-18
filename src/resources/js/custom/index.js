$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip({
        html: true,
        delay: { show: 100, hide: 300 }
    });

    Fancybox.bind("[data-fancybox]", {
        groupAll: false,
        Carousel: {
            infinite: false
        },
        Toolbar: {
            display: {
                left: [],
                middle: ['zoomIn', 'zoomOut', 'close'],
                right: []
            }
        },
        Thumbs: {
            autoStart: false
        }
    });
});
