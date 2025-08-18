$(document).ready(function() {
    $(document).on('click', '.edit-book', function() {
        const book = $(this).data('book');
        const selectedAuthors = $(this).data('authors');
        const modal = $('#editBookModal');

        modal.find('[name="title"]').val(book.title);
        modal.find('[name="description"]').val(book.description);
        modal.find('[name="published_at"]').val(ModalHandlers.formatDateForInput(book.published_at));

        const authorsSelect = modal.find('[name="authors[]"]');
        authorsSelect.val(selectedAuthors).trigger('change');

        if (book.image) {
            modal.find('#current_image').html(
                `<img src="/storage/books/${book.image}" alt="${book.title}" class="img-thumbnail" style="max-height: 100px">`
            );
        } else {
            modal.find('#current_image').empty();
        }

        modal.find('form').attr('action', `/books/${book.id}`);

        modal.modal('show');
    });

    $(document).on('click', '.edit-author', function() {
        const author = $(this).data('author');
        const modal = $('#editAuthorModal');

        modal.find('[name="last_name"]').val(author.last_name);
        modal.find('[name="first_name"]').val(author.first_name);
        modal.find('[name="middle_name"]').val(author.middle_name || '');

        modal.find('form').attr('action', `/authors/${author.id}`);

        modal.modal('show');
    });

    $('#editBookForm, #editAuthorForm').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        
        // Prevent double submission
        if (form.data('submitting')) {
            return false;
        }
        form.data('submitting', true);
        
        const formData = new FormData(this);
        formData.append('_method', 'PUT');

        // Reset previous errors
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').empty();

        // Show loading state
        UIHandlers.showLoading(form);

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                const modal = form.closest('.modal');
                modal.modal('hide');
                showSuccessToast('Item updated successfully');
                refreshTable();
                ModalHandlers.resetForm(form);
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach(field => {
                        const input = form.find(`[name="${field}"]`);
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(errors[field][0]);
                    });
                } else {
                    showErrorToast('An error occurred while updating the item');
                }
            },
            complete: function() {
                form.data('submitting', false);
                UIHandlers.hideLoading(form);
            }
        });
    });

    $('#editBookModal, #editAuthorModal').on('hidden.bs.modal', function() {
        const form = $(this).find('form');
        ModalHandlers.resetForm(form);
        $(this).find('#current_image').empty();
    });
});
