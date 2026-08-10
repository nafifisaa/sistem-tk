window.confirmDelete = function (id) {
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');

    deleteModal.style.display = 'flex';
    deleteForm.action = '/admin/galeri/' + id;
};

window.closeModal = function () {
    document.getElementById('deleteModal').style.display = 'none';
};