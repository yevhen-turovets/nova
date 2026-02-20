document.addEventListener("DOMContentLoaded", function () {
    const observer = new MutationObserver((mutations) => {
        const saveButton = document.querySelector('.component-update.resource-customisation-forms [dusk="update-button"]');

        const cancelButton = document.querySelector('.component-update.resource-customisation-forms [dusk="cancel-update-button"]');

        if (saveButton && !saveButton.dataset.listenerAdded) {
            saveButton.dataset.listenerAdded = "true";
            saveButton.addEventListener("click", async function (event) {
                event.preventDefault();

                window.dispatchEvent(new Event("nova-save-clicked"));

                setTimeout(() => {
                    saveButton.closest("form").requestSubmit();
                }, 5000);
            });
        }

    
        if (cancelButton && !cancelButton.dataset.listenerAdded) {
            const newButton = cancelButton.cloneNode(true);
            cancelButton.parentNode.replaceChild(newButton, cancelButton);

            newButton.dataset.listenerAdded = "true";
            newButton.addEventListener('click', () => {
                const currentUrl = window.location.pathname;
                const baseRoute = currentUrl.replace(/\/\d+\/(edit|new)$/, '')
                    .replace(/\/\d+$/, '')
                    .replace(/\/new$/, '')

                window.location.href = baseRoute
            })
        }
    });

    observer.observe(document.body, {childList: true, subtree: true});
});
