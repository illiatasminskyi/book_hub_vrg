import './bootstrap';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import Select2 from 'select2';
import './custom/modal-handlers';
import './custom/edit-handlers';
import './custom';

if (window.jQuery) {
    window.jQuery.fn.select2 = Select2;
}

$(document).ready(function() {
    $('.form-select[multiple]').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Select authors'
    });

    if ($('#createBookForm').length) {
        handleAjaxSubmit($('#createBookForm'), refreshTable);
    }

    if ($('#createAuthorForm').length) {
        handleAjaxSubmit($('#createAuthorForm'), refreshTable);
    }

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
