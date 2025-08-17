$(document).ready(function() {
    // Edit Book handling
    $(document).on('click', '.edit-book', function() {
        const book = $(this).data('book');
        const selectedAuthors = $(this).data('authors');
        const modal = $('#editBookModal');
        
        // Fill form fields
        modal.find('[name="title"]').val(book.title);
        modal.find('[name="description"]').val(book.description);
        modal.find('[name="published_at"]').val(ModalHandlers.formatDateForInput(book.published_at));
        
        // Set selected authors
        const authorsSelect = modal.find('[name="authors[]"]');
        authorsSelect.val(selectedAuthors).trigger('change');
        
        // Show current image if exists
        if (book.image) {
            modal.find('#current_image').html(
                `<img src="/storage/books/${book.image}" alt="${book.title}" class="img-thumbnail" style="max-height: 100px">`
            );
        } else {
            modal.find('#current_image').empty();
        }
        
        // Set form action URL
        modal.find('form').attr('action', `/books/${book.id}`);
        
        // Show modal
        modal.modal('show');
    });

    // Edit Author handling
    $(document).on('click', '.edit-author', function() {
        const author = $(this).data('author');
        const modal = $('#editAuthorModal');
        
        // Fill form fields
        modal.find('[name="last_name"]').val(author.last_name);
        modal.find('[name="first_name"]').val(author.first_name);
        modal.find('[name="middle_name"]').val(author.middle_name || '');
        
        // Set form action URL
        modal.find('form').attr('action', `/authors/${author.id}`);
        
        // Show modal
        modal.modal('show');
    });

    // Handle edit form submissions
    $('#editBookForm, #editAuthorForm').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formData = new FormData(this);
        formData.append('_method', 'PUT'); // Laravel method spoofing for PUT requests
        
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    // Close modal
                    form.closest('.modal').modal('hide');
                    
                    // Show success message
                    ModalHandlers.showSuccessToast('Item updated successfully');
                    
                    // Refresh the table
                    if (typeof refreshTable === 'function') {
                        refreshTable();
                    }
                    
                    // Reset form
                    ModalHandlers.resetForm(form);
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Validation errors
                    ModalHandlers.handleErrors(xhr.responseJSON.errors, form);
                } else {
                    ModalHandlers.showErrorToast('An error occurred while updating the item');
                }
            }
        });
    });

    // Reset form and clear errors when modal is closed
    $('#editBookModal, #editAuthorModal').on('hidden.bs.modal', function() {
        const form = $(this).find('form');
        ModalHandlers.resetForm(form);
        $(this).find('#current_image').empty();
    });
});
