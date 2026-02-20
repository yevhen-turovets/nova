Nova.booting((Vue, router, store) => {
    setTimeout(() => {
        const resource = document.querySelector(".component-update.resource-sellers");
        const customData = Nova.config('customData');

        if (!customData || !customData.currentUser || !customData.currentUser.roles) {
            console.warn("Custom data or roles not found");
            return;
        }

        const roles = customData.currentUser.roles.map(role => role.name);
        const isSeller = roles.includes("seller");

        if (resource && isSeller) {
            resource.classList.add("isSeller");
        } else {
            console.log("Element not found or user is not a seller");
        }
    }, 800);
});

const observer = new MutationObserver(() => {
    let path = window.location.pathname;

    document.body.classList.remove('show-dropdown');

    if (path.includes('/admin/resources/products') || path.includes('/admin/resources/categories')) {
        document.body.classList.add('show-dropdown');
    }
});

observer.observe(document.body, { childList: true, subtree: true });
