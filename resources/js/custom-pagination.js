Nova.booting((app, store, router) => {

    const observer = new MutationObserver(() => {
        if (!document.querySelector('.component-pagination-links')?.classList.contains('custom')) {

            const previousButton = document.querySelector('.component-pagination-links button[dusk="previous"][rel="prev"]');
            const nextButton = document.querySelector('.component-pagination-links button[dusk="next"][rel="next"]');


            const prevSvg = `<svg width="13.500000" height="11.506104" viewBox="0 0 13.5 11.5061" fill="none" xmlns="http://www.w3.org/2000/svg"
     xmlns:xlink="http://www.w3.org/1999/xlink">
    <path id="Vector" d="M5.75 10.75L0.75 5.75L5.75 0.75M12.75 5.75L0.75 5.75" stroke="currentColor"
          stroke-opacity="1.000000" stroke-width="1.500000" stroke-linejoin="round" stroke-linecap="round"/>
</svg>`;
            const nextSvg = `<svg width="13.500000" height="11.506104" viewBox="0 0 13.5 11.5061" fill="none" xmlns="http://www.w3.org/2000/svg"
     xmlns:xlink="http://www.w3.org/1999/xlink">
    <path id="Vector" d="M7.75 0.75L12.75 5.75L7.75 10.75M0.75 5.75L12.75 5.75" stroke="currentColor"
          stroke-opacity="1.000000" stroke-width="1.500000" stroke-linejoin="round" stroke-linecap="round"/>
</svg>
`;

            if (previousButton) {
                previousButton.innerHTML = prevSvg + ' ' + `<span class="pagination-prev">Previous</span>`;
            }

            if (nextButton) {
                nextButton.innerHTML = `<span class="pagination-next">Next</span>` + ' ' + nextSvg;
            }

            document.querySelector('.component-pagination-links')?.classList.add('custom')
        }

    });

    //    const actionButtonsObserver = new MutationObserver(() => {
    //        if (document.querySelector('div[dusk="content"]') && !document.querySelector('a[dusk$="edit-button"]')?.classList.contains('custom')) {
    //            const editButtons = document.querySelectorAll('a[dusk$="edit-button"] span > span');
    //
    //            editButtons?.forEach(editButton => {
    //                editButton.innerHTML = `<svg width="16.121094" height="16.120605" viewBox="0 0 16.1211 16.1206" fill="none" xmlns="http://www.w3.org/2000/svg"
    //      xmlns:xlink="http://www.w3.org/1999/xlink">
    //     <path id="Union"
    //           d="M4.69 8.88L3.43 12.03C3.27 12.44 3.67 12.85 4.08 12.68L7.23 11.42C7.74 11.22 8.19 10.92 8.58 10.54L15.49 3.62C16.32 2.79 16.32 1.44 15.49 0.62C14.67 -0.21 13.32 -0.21 12.49 0.62L5.58 7.54C5.19 7.92 4.89 8.37 4.69 8.88ZM2.75 2.62C2.05 2.62 1.5 3.18 1.5 3.87L1.5 13.37C1.5 14.06 2.05 14.62 2.75 14.62L12.25 14.62C12.94 14.62 13.5 14.06 13.5 13.37L13.5 8.12C13.5 7.7 13.83 7.37 14.25 7.37C14.66 7.37 15 7.7 15 8.12L15 13.37C15 14.88 13.76 16.12 12.25 16.12L2.75 16.12C1.23 16.12 0 14.88 0 13.37L0 3.87C0 2.35 1.23 1.12 2.75 1.12L8 1.12C8.41 1.12 8.75 1.45 8.75 1.87C8.75 2.28 8.41 2.62 8 2.62L2.75 2.62Z"
    //           fill="currentColor" fill-opacity="1.000000" fill-rule="evenodd"/>
    // </svg>`
    //                editButton.classList.add('custom')
    //            })
    //
    //        }
    //    })


    // actionButtonsObserver.observe(document.body, {
    //     childList: true,
    //     subtree: true,
    // });


    observer.observe(document.body, {
        childList: true,
        subtree: true,
        attributes: true, // Track attribute changes as well
    });

    // Ensure observer re-runs on history navigation events (back/forward)
    window.addEventListener('popstate', () => {
        observer.observe(document.body, {childList: true, subtree: true, attributes: true});
    });


});
