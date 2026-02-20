export const setAccentColor = (accentColor: string) => {
    document.documentElement.style.setProperty('--accent-color', accentColor);

    const match = accentColor.match(/\w\w/g);
    if (match) {
        const [r, g, b] = match.map((x) => parseInt(x, 16));
        document.documentElement.style.setProperty('--accent-color-20', `rgba(${r}, ${g}, ${b}, 0.2)`);
        document.documentElement.style.setProperty('--accent-color-50', `rgba(${r}, ${g}, ${b}, 0.5)`);
        document.documentElement.style.setProperty('--accent-color-80', `rgba(${r}, ${g}, ${b}, 0.8)`);
    } else {
        console.warn("Invalid HEX color format in accentColor");
    }
};
