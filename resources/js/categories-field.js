document.addEventListener("DOMContentLoaded", function () {
    const observer = new MutationObserver((mutations) => {

        const categoriesInput = document.querySelector('.field-categories.resource-products input');

        if (categoriesInput) {
            if (document.querySelector('div[dusk="categories-selected-tags"]')) {
                categoriesInput.classList.remove('form-control-bordered-error')

                if (document.querySelector('.field-categories.resource-products .help-text-error')) {
                    document.querySelector('.field-categories.resource-products .help-text-error').style.display = 'none';
                }
            } else {
                categoriesInput.classList.add('form-control-bordered-error')

                if (document.querySelector('.field-categories.resource-products .help-text-error')) {
                    document.querySelector('.field-categories.resource-products .help-text-error').style.display = 'block';
                }
            }
        }
    });

    observer.observe(document.body, {childList: true, subtree: true});
});
