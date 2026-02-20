const savePreviousPage = () => {
    if (!localStorage.getItem("previousPage")) {
        const referrer = document.referrer;
        localStorage.setItem("previousPage", referrer);
    }
};

export default savePreviousPage;
