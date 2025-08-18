import './bootstrap';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import { 
    handleAjaxSubmit, 
    showSuccessToast, 
    showErrorToast,
    refreshTable 
} from './custom/form-handlers';
import './custom/modal-handlers';
import './custom/edit-handlers';
import './custom/create-handlers';
import './custom/ui-handlers';
import './custom';

// Make functions globally available
window.handleAjaxSubmit = handleAjaxSubmit;
window.showSuccessToast = showSuccessToast;
window.showErrorToast = showErrorToast;
window.refreshTable = refreshTable;

// Initialize Select2 for a specific element
/**
 * Initialize Select2 on an element
 * @param {HTMLElement} element - The select element to initialize
 */
function initSelect2(element) {
    const $element = $(element);
    const $modal = $element.closest('.modal');
    
    const options = {
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Select authors'
    };

    if ($modal.length) {
        options.dropdownParent = $modal;
    }

    $element.select2(options);
}

$(document).ready(function() {
    // Initialize Select2 for existing elements
    $('select.form-select[multiple]').each(function() {
        initSelect2(this);
    });

    // Initialize Select2 when modal is shown
    $('.modal').on('shown.bs.modal', function() {
        $(this).find('select.form-select[multiple]').each(function() {
            initSelect2(this);
        });
    });

    // Cleanup Select2 when modal is hidden
    $('.modal').on('hidden.bs.modal', function() {
        $(this).find('select.form-select[multiple]').select2('destroy');
    });

    // Initialize form handlers for create forms only
    $('#createBookForm').each(function() {
        handleAjaxSubmit($(this), refreshTable);
    });

    // Handle delete actions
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
