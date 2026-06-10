document.addEventListener('DOMContentLoaded', () => {

    /* ==========================================================================
       1. SIDEBAR TOGGLE
       ========================================================================== */
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const adminSidebar = document.getElementById('admin-sidebar');

    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', () => {
            adminSidebar.classList.toggle('active');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 768) {
                if (!adminSidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    adminSidebar.classList.remove('active');
                }
            }
        });
    }


    /* ==========================================================================
       2. IMAGE UPLOAD PREVIEW
       ========================================================================== */
    const uploadArea = document.getElementById('upload-area');
    const imageInput = document.getElementById('image-input');
    const uploadPlaceholder = document.getElementById('upload-placeholder');
    const uploadPreview = document.getElementById('upload-preview');
    const previewImg = document.getElementById('preview-img');
    const removePreview = document.getElementById('remove-preview');

    if (imageInput && uploadPlaceholder && uploadPreview && previewImg) {
        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    uploadPlaceholder.style.display = 'none';
                    uploadPreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

        if (removePreview) {
            removePreview.addEventListener('click', (e) => {
                e.preventDefault();
                imageInput.value = '';
                previewImg.src = '';
                uploadPreview.style.display = 'none';
                uploadPlaceholder.style.display = 'flex';
            });
        }
    }


    /* ==========================================================================
       3. STATUS TOGGLE (AJAX FETCH)
       ========================================================================== */
    const statusToggles = document.querySelectorAll('.status-toggle');

    statusToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const url = this.getAttribute('data-url');
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const token = csrfMeta ? csrfMeta.getAttribute('content') : '';

            // Disable button during request
            this.disabled = true;

            fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('Status toggle request failed.');
                return res.json();
            })
            .then(data => {
                this.disabled = false;
                if (data.success) {
                    if (data.is_active) {
                        this.classList.add('active');
                        this.setAttribute('title', 'Klik untuk nonaktifkan');
                    } else {
                        this.classList.remove('active');
                        this.setAttribute('title', 'Klik untuk aktifkan');
                    }
                }
            })
            .catch(err => {
                this.disabled = false;
                console.error(err);
                alert('Gagal memperbarui status portfolio.');
            });
        });
    });


    /* ==========================================================================
       4. DELETE CONFIRMATION MODAL
       ========================================================================== */
    const deleteForms = document.querySelectorAll('.delete-form');
    const deleteModal = document.getElementById('delete-modal');
    const deleteNameSpan = document.getElementById('delete-name');
    const cancelDeleteBtn = document.getElementById('cancel-delete');
    const confirmDeleteBtn = document.getElementById('confirm-delete');
    let formToSubmit = null;

    if (deleteForms.length > 0 && deleteModal && cancelDeleteBtn && confirmDeleteBtn) {
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                formToSubmit = this;
                const name = this.getAttribute('data-name');
                if (deleteNameSpan) deleteNameSpan.textContent = name;
                deleteModal.classList.add('active');
            });
        });

        const closeDeleteModal = () => {
            deleteModal.classList.remove('active');
            formToSubmit = null;
        };

        cancelDeleteBtn.addEventListener('click', closeDeleteModal);

        // Close when clicking backdrop
        deleteModal.addEventListener('click', (e) => {
            if (e.target === deleteModal) {
                closeDeleteModal();
            }
        });

        confirmDeleteBtn.addEventListener('click', () => {
            if (formToSubmit) {
                formToSubmit.submit();
            }
        });
    }


    /* ==========================================================================
       5. AUTO-CLOSE ALERT
       ========================================================================== */
    const successAlert = document.getElementById('success-alert');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.opacity = '0';
            successAlert.style.transform = 'translateY(-20px)';
            successAlert.style.transition = 'all 0.5s ease';
            setTimeout(() => successAlert.remove(), 500);
        }, 4000);
    }
});
