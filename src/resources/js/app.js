import './bootstrap';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import './custom/modal-handlers';
import './custom/edit-handlers';

// Initialize when document is ready
$(document).ready(function() {
    // Initialize Select2 for multiple selects
    $('.form-select[multiple]').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Select authors'
    });

    // Initialize AJAX form submissions
    if ($('#createBookForm').length) {
        handleAjaxSubmit($('#createBookForm'), refreshTable);
    }

    if ($('#createAuthorForm').length) {
        handleAjaxSubmit($('#createAuthorForm'), refreshTable);
    }

    // Delete confirmation
    $(document).on('click', '.delete-book, .delete-author', function(e) {
        e.preventDefault();
        if (confirm('Are you sure you want to delete this item?')) {
            const form = $(this).closest('form');
            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                success: function() {
                    showSuccessToast('Item deleted successfully');
                    refreshTable();
                },
                error: function() {
                    showErrorToast('An error occurred while deleting the item');
                }
            });
        }
    });
});
