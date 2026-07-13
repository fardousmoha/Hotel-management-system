document.addEventListener('DOMContentLoaded', function () {
    const dropzone = document.getElementById('imageDropzone');
    const fileInput = document.getElementById('roomImages');
    const browseBtn = document.getElementById('browseImages');
    const preview = document.getElementById('imagePreview');

    if (!dropzone || !fileInput) return;

    browseBtn?.addEventListener('click', function () {
        fileInput.click();
    });

    dropzone.addEventListener('click', function (e) {
        if (e.target === browseBtn || browseBtn?.contains(e.target)) return;
        fileInput.click();
    });

    ['dragenter', 'dragover'].forEach(function (event) {
        dropzone.addEventListener(event, function (e) {
            e.preventDefault();
            dropzone.classList.add('dragover');
        });
    });

    ['dragleave', 'drop'].forEach(function (event) {
        dropzone.addEventListener(event, function (e) {
            e.preventDefault();
            dropzone.classList.remove('dragover');
        });
    });

    dropzone.addEventListener('drop', function (e) {
        fileInput.files = e.dataTransfer.files;
        showPreviews(fileInput.files);
    });

    fileInput.addEventListener('change', function () {
        showPreviews(this.files);
    });

    function showPreviews(files) {
        if (!preview) return;
        preview.innerHTML = '';

        Array.from(files).forEach(function (file) {
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                const col = document.createElement('div');
                col.className = 'col-4 col-md-3';
                col.innerHTML = '<div class="preview-thumb"><img src="' + e.target.result + '" alt="Preview"></div>';
                preview.appendChild(col);
            };
            reader.readAsDataURL(file);
        });
    }
});
