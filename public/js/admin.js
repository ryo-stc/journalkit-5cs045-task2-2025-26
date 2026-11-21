// Ask for confirmation before deleting an entry
document.querySelectorAll('form.delete-form').forEach(form => {
    form.addEventListener('submit', event => {
        if (!confirm('Are you sure to delete "' + form.dataset.title + '"?')) {
            event.preventDefault();
        }
    });
});