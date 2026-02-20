export const getFileIcon = (fileName: string, size = 24) => {
    const ext = fileName?.split(".")?.pop()?.toLowerCase();

    switch (ext) {
        case "jpg":
        case "jpeg":
        case "png":
        case "gif":
            return (
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width={size}
                    height={size}
                    viewBox="0 0 16 16"
                >
                    <path
                        fill="currentColor"
                        fill-rule="evenodd"
                        d="M5 3a2 2 0 1 0-.001 4.001A2 2 0 0 0 5 3M4 5a1 1 0 1 1 2 0a1 1 0 0 1-2 0"
                        clip-rule="evenodd"
                    />
                    <path
                        fill="currentColor"
                        fill-rule="evenodd"
                        d="M3.5 1A2.5 2.5 0 0 0 1 3.5v9A2.5 2.5 0 0 0 3.5 15h9a2.5 2.5 0 0 0 2.5-2.5v-9A2.5 2.5 0 0 0 12.5 1zM14 3.5v6.79l-3.15-3.15a.5.5 0 0 0-.707 0l-6.84 6.84a1.505 1.505 0 0 1-1.31-1.49v-9a1.5 1.5 0 0 1 1.5-1.5h9a1.5 1.5 0 0 1 1.5 1.5zM12.5 14H4.71l5.79-5.79l3.5 3.5v.793a1.5 1.5 0 0 1-1.5 1.5z"
                        clip-rule="evenodd"
                    />
                </svg>
            );
        case "pdf":
            return (
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width={size}
                    height={size}
                    viewBox="0 0 15 15"
                >
                    <path
                        fill="currentColor"
                        d="M2.5 6.5V6H2v.5zm4 0V6H6v.5zm0 4H6v.5h.5zm7-7h.5v-.207l-.146-.147zm-3-3l.354-.354L10.707 0H10.5zM2.5 7h1V6h-1zm.5 4V8.5H2V11zm0-2.5v-2H2v2zm.5-.5h-1v1h1zm.5-.5a.5.5 0 0 1-.5.5v1A1.5 1.5 0 0 0 5 7.5zM3.5 7a.5.5 0 0 1 .5.5h1A1.5 1.5 0 0 0 3.5 6zM6 6.5v4h1v-4zm.5 4.5h1v-1h-1zM9 9.5v-2H8v2zM7.5 6h-1v1h1zM9 7.5A1.5 1.5 0 0 0 7.5 6v1a.5.5 0 0 1 .5.5zM7.5 11A1.5 1.5 0 0 0 9 9.5H8a.5.5 0 0 1-.5.5zM10 6v5h1V6zm.5 1H13V6h-2.5zm0 2H12V8h-1.5zM2 5V1.5H1V5zm11-1.5V5h1V3.5zM2.5 1h8V0h-8zm7.646-.146l3 3l.708-.708l-3-3zM2 1.5a.5.5 0 0 1 .5-.5V0A1.5 1.5 0 0 0 1 1.5zM1 12v1.5h1V12zm1.5 3h10v-1h-10zM14 13.5V12h-1v1.5zM12.5 15a1.5 1.5 0 0 0 1.5-1.5h-1a.5.5 0 0 1-.5.5zM1 13.5A1.5 1.5 0 0 0 2.5 15v-1a.5.5 0 0 1-.5-.5z"
                    />
                </svg>
            );
        case "doc":
        case "docx":
            return (
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width={size}
                    height={size}
                    viewBox="0 0 15 15"
                >
                    <path
                        fill="currentColor"
                        d="M2.5 6.5V6H2v.5zm0 4H2v.5h.5zm10-4h.5V6h-.5zm0 4v.5h.5v-.5zm1-7h.5v-.207l-.146-.147zm-3-3l.354-.354L10.707 0H10.5zM2 6.5v4h1v-4zm.5 4.5h1v-1h-1zM5 9.5v-2H4v2zM3.5 6h-1v1h1zM5 7.5A1.5 1.5 0 0 0 3.5 6v1a.5.5 0 0 1 .5.5zM3.5 11A1.5 1.5 0 0 0 5 9.5H4a.5.5 0 0 1-.5.5zM6 7.5v2h1v-2zm3 2v-2H8v2zm0-2A1.5 1.5 0 0 0 7.5 6v1a.5.5 0 0 1 .5.5zM7.5 11A1.5 1.5 0 0 0 9 9.5H8a.5.5 0 0 1-.5.5zM6 9.5A1.5 1.5 0 0 0 7.5 11v-1a.5.5 0 0 1-.5-.5zm1-2a.5.5 0 0 1 .5-.5V6A1.5 1.5 0 0 0 6 7.5zM10 6v5h1V6zm.5 1h2V6h-2zm1.5-.5V8h1V6.5zM10.5 11h2v-1h-2zm2.5-.5V9h-1v1.5zM2 5V1.5H1V5zm11-1.5V5h1V3.5zM2.5 1h8V0h-8zm7.646-.146l3 3l.708-.708l-3-3zM2 1.5a.5.5 0 0 1 .5-.5V0A1.5 1.5 0 0 0 1 1.5zM1 12v1.5h1V12zm1.5 3h10v-1h-10zM14 13.5V12h-1v1.5zM12.5 15a1.5 1.5 0 0 0 1.5-1.5h-1a.5.5 0 0 1-.5.5zM1 13.5A1.5 1.5 0 0 0 2.5 15v-1a.5.5 0 0 1-.5-.5z"
                    />
                </svg>
            );
        case "txt":
            return (
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width={size}
                    height={size}
                    viewBox="0 0 48 48"
                >
                    <defs>
                        <mask id="ipSFileTxt0">
                            <g fill="none" stroke-width="4">
                                <path
                                    fill="#fff"
                                    stroke="#fff"
                                    stroke-linejoin="round"
                                    d="M10 4h20l10 10v28a2 2 0 0 1-2 2H10a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"
                                />
                                <path
                                    stroke="#000"
                                    stroke-linecap="round"
                                    d="M18 18.008h12m-5.992 0V34"
                                />
                            </g>
                        </mask>
                    </defs>
                    <path
                        fill="currentColor"
                        d="M0 0h48v48H0z"
                        mask="url(#ipSFileTxt0)"
                    />
                </svg>
            );
        default:
            return (
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width={size}
                    height={size}
                    viewBox="0 0 24 24"
                >
                    <g fill="currentColor">
                        <path
                            d="m12 2l.117.007a1 1 0 0 1 .876.876L13 3v4l.005.15a2 2 0 0 0 1.838 1.844L15 9h4l.117.007a1 1 0 0 1 .876.876L20 10v9a3 3 0 0 1-2.824 2.995L17 22H7a3 3 0 0 1-2.995-2.824L4 19V5a3 3 0 0 1 2.824-2.995L7 2z"/>
                        <path d="M19 7h-4l-.001-4.001z"/>
                    </g>
                </svg>
            );
    }
};
