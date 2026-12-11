document.documentElement.classList.add('js');

document.querySelectorAll('[data-photo-input]').forEach((input) => {
    const preview = input.parentElement.querySelector('[data-photo-preview]');
    const image = preview.querySelector('img');
    let previewUrl = null;

    input.addEventListener('change', () => {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        const file = input.files && input.files[0];
        if (!file) {
            preview.hidden = true;
            image.removeAttribute('src');
            return;
        }

        previewUrl = URL.createObjectURL(file);
        image.src = previewUrl;
        preview.hidden = false;
    });
});
