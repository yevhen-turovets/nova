import Header from './components/Header.vue';
import Sidebar from './components/Sidebar.vue';
import {createApp} from 'vue';

Nova.booting((app, store, router) => {

    function searchAndModify(element) {
        const targetSentence = 'Click to upload or drag and drop';
        const targetPhrase = 'Click to upload';

        element?.childNodes?.forEach(child => {
            if (child.nodeType === Node.TEXT_NODE) {
                const textContent = child.textContent;
                if (textContent.includes(targetSentence)) {
                    const span = document.createElement('span');
                    span.textContent = targetPhrase;
                    span.classList.add('upload-label')

                    const span2 = document.createElement('span');

                    const remainingText = textContent.replace(targetPhrase, '');
                    span2.textContent = remainingText;
                    span2.classList.add('upload-label-default')
                    const p = document.createElement('p');

                    const parentElement = child.parentElement?.closest('.component-form-file-field')
                    const widthMatch = parentElement.className.match(/width-(\d+)/);
                    const heightMatch = parentElement.className.match(/height-(\d+)/);

                    const width = widthMatch ? widthMatch[1] : null;
                    const height = heightMatch ? heightMatch[1] : null;
                    let fileTypes = child.parentElement?.closest('.component-drop-zone')?.querySelector('input[type="file"]')?.getAttribute('accept') ?? null
                    if (fileTypes) {
                        fileTypes = fileTypes.split(',').map(item => item.replace('.', '').toUpperCase()).join(', ')
                        fileTypes = fileTypes.startsWith('IMAGE/*') ? null : fileTypes
                    }

                    const validationText = `${fileTypes ? fileTypes : ''} ${width && height ? `(max. ${width}x${height}px)` : ''}`
                    p.textContent = validationText
                    p.classList.add('upload-validation-rules')

                    const fragment = document.createDocumentFragment();
                    fragment.appendChild(span);
                    fragment.appendChild(span2);
                    fragment.appendChild(p);

                    child.parentNode.replaceChild(fragment, child);
                }
            } else {
                searchAndModify(child);
            }
        });

    }

    const mountComponents = () => {
        const topbar = document.querySelector('div[dusk="content"] .hidden.w-60.px-3.py-8');
        const sidebarMenu = document.querySelector('header');

        if (topbar && !document.querySelector('#dark-mode-toggle-container')) {
            const notificationDropdown = document.querySelector('button[dusk="notifications-dropdown"]');
            const topbar_2 = notificationDropdown.closest('.relative.z-50');
            topbar_2.style.display = 'flex';
            topbar_2.style.alignItems = 'center';
            topbar_2.style.gap = '10px';

            const iconContainer = document.createElement('div');
            iconContainer.id = 'settings-icon-container';
            iconContainer.innerHTML = `<svg ...></svg>`;
            iconContainer.style = "margin-left:10px;";
            topbar_2.append(iconContainer);

            const toggleContainer = document.createElement('div');
            toggleContainer.id = 'dark-mode-toggle-container';
            topbar.replaceChildren(toggleContainer);

            const darkModeApp = createApp(Sidebar);
            darkModeApp.mount('#dark-mode-toggle-container');
        }

        if (sidebarMenu && !document.querySelector('#mode-toggle-container')) {
            const toggleContainer_2 = document.createElement('div');
            toggleContainer_2.id = 'mode-toggle-container';
            sidebarMenu.replaceChildren(toggleContainer_2);

            const darkModeApp_2 = createApp(Header);
            darkModeApp_2.mount('#mode-toggle-container');
        }
    };


    const addIconsToInputLabels = () => {
        const discordField = document.querySelector('.discord-field > div')
        const telegramField = document.querySelector('.telegram-field > div')

        if (discordField && !discordField?.classList.contains('icon-added')) {
            const iconContainer = document.createElement('div');
            iconContainer.innerHTML = `<svg width="20.000000" height="20.000000" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"
                                           xmlns:xlink="http://www.w3.org/1999/xlink">
                <defs>
                    <clipPath id="clip749_11309">
                        <rect id="ic:baseline-discord" rx="0.000000" width="19.000000" height="19.000000"
                              transform="translate(0.500000 0.500000)" fill="white" fill-opacity="0"/>
                    </clipPath>
                </defs>
                <rect id="ic:baseline-discord" rx="0.000000" width="19.000000" height="19.000000"
                      transform="translate(0.500000 0.500000)" fill="#FFFFFF" fill-opacity="0"/>
                <g clip-path="url(#clip749_11309)">
                    <path id="Vector"
                          d="M16.05 4.44C14.95 3.92 13.75 3.54 12.5 3.33C12.47 3.33 12.45 3.34 12.44 3.35C12.29 3.63 12.11 3.99 12 4.26C10.67 4.06 9.32 4.06 8 4.26C7.88 3.98 7.7 3.63 7.55 3.35C7.54 3.34 7.51 3.33 7.49 3.33C6.24 3.54 5.05 3.92 3.93 4.44C3.92 4.44 3.91 4.44 3.9 4.45C1.64 7.84 1.01 11.15 1.32 14.41C1.32 14.43 1.33 14.45 1.35 14.45C2.85 15.55 4.29 16.22 5.71 16.66C5.74 16.67 5.76 16.66 5.77 16.65C6.1 16.19 6.4 15.7 6.66 15.2C6.68 15.16 6.66 15.13 6.63 15.12C6.15 14.94 5.7 14.72 5.26 14.47C5.23 14.45 5.23 14.4 5.25 14.38C5.35 14.31 5.44 14.24 5.53 14.17C5.55 14.15 5.57 14.15 5.59 14.16C8.45 15.47 11.55 15.47 14.38 14.16C14.4 14.15 14.42 14.15 14.44 14.17C14.53 14.25 14.62 14.31 14.71 14.39C14.75 14.41 14.75 14.46 14.7 14.48C14.27 14.74 13.81 14.95 13.34 15.13C13.3 15.14 13.3 15.18 13.3 15.2C13.57 15.71 13.87 16.2 14.2 16.65C14.22 16.66 14.25 16.67 14.27 16.66C15.7 16.22 17.15 15.55 18.65 14.45C18.66 14.45 18.67 14.43 18.67 14.41C19.04 10.64 18.06 7.36 16.09 4.45C16.08 4.44 16.07 4.44 16.05 4.44ZM7.1 12.42C6.24 12.42 5.52 11.63 5.52 10.65C5.52 9.68 6.22 8.89 7.1 8.89C7.98 8.89 8.68 9.69 8.67 10.65C8.67 11.63 7.97 12.42 7.1 12.42ZM12.9 12.42C12.05 12.42 11.33 11.63 11.33 10.65C11.33 9.68 12.03 8.89 12.9 8.89C13.79 8.89 14.49 9.69 14.48 10.65C14.48 11.63 13.79 12.42 12.9 12.42Z"
                          fill="currentColor" fill-opacity="1.000000" fill-rule="nonzero"/>
                </g>
            </svg>`


            discordField.prepend(iconContainer)
            discordField.classList.add('icon-added')
        }


        if (telegramField && !telegramField?.classList.contains('icon-added')) {
            const iconContainer = document.createElement('div');
            iconContainer.innerHTML = `<svg width="20.000000" height="20.000000" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"
     xmlns:xlink="http://www.w3.org/1999/xlink">
    <defs>
        <clipPath id="clip749_11311">
            <rect id="ic:baseline-telegram" rx="0.000000" width="19.000000" height="19.000000"
                  transform="translate(0.500000 0.500000)" fill="white" fill-opacity="0"/>
        </clipPath>
    </defs>
    <rect id="ic:baseline-telegram" rx="0.000000" width="19.000000" height="19.000000"
          transform="translate(0.500000 0.500000)" fill="#FFFFFF" fill-opacity="0"/>
    <g clip-path="url(#clip749_11311)">
        <path id="Vector"
              d="M10 1.66C5.4 1.66 1.66 5.4 1.66 10C1.66 14.6 5.4 18.33 10 18.33C14.6 18.33 18.33 14.6 18.33 10C18.33 5.4 14.6 1.66 10 1.66ZM13.86 7.33C13.74 8.65 13.2 11.85 12.92 13.32C12.8 13.95 12.57 14.15 12.35 14.18C11.87 14.22 11.5 13.86 11.04 13.55C10.3 13.07 9.89 12.77 9.18 12.3C8.35 11.76 8.89 11.46 9.36 10.98C9.49 10.85 11.62 8.91 11.66 8.74C11.67 8.71 11.67 8.68 11.66 8.66C11.65 8.63 11.64 8.61 11.62 8.59C11.57 8.55 11.5 8.56 11.45 8.57C11.37 8.59 10.2 9.36 7.93 10.9C7.6 11.12 7.3 11.24 7.03 11.23C6.73 11.22 6.16 11.06 5.74 10.92C5.21 10.75 4.8 10.66 4.84 10.37C4.85 10.22 5.06 10.07 5.45 9.91C7.89 8.85 9.5 8.15 10.31 7.82C12.63 6.85 13.1 6.69 13.42 6.69C13.49 6.69 13.65 6.7 13.75 6.79C13.83 6.85 13.85 6.95 13.86 7.01C13.85 7.06 13.87 7.21 13.86 7.33Z"
              fill="currentColor" fill-opacity="1.000000" fill-rule="nonzero"/>
    </g>
</svg>`

            telegramField.prepend(iconContainer)
            telegramField.classList.add('icon-added')
        }
    }

    const observer = new MutationObserver(() => {
        mountComponents();
        addIconsToInputLabels()
        if (!document.querySelector('.upload-label') && document.querySelector('.component-drop-zone')) {
            searchAndModify(document.querySelector('form'));
        }
    });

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

