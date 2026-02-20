import { useCallback, useContext, useEffect, useMemo, useState } from "react";

import defaultLogo from "@/assets/defaultLogo.svg";
import goBack from "@/assets/goBack.svg";

import ThemeContext from "@/providers/ThemeProvider/ThemeProvider";

import { DARK_THEME, LIGHT_THEME } from "@/common/consts/theme.const";

import { Toggler } from "@/components/ui";

import styles from "./Header.module.css";
import { useAppSelector } from "@store/hooks.ts";

export const Header = () => {
    const { toggleTheme, theme } = useContext(ThemeContext);

    const [currentTheme, setCurrentTheme] = useState(theme);

    const { currentBrand } = useAppSelector((state) => state.brand);

    const isLightTheme = useMemo(
        () => currentTheme === LIGHT_THEME,
        [currentTheme]
    );
    const isDarkTheme = useMemo(
        () => currentTheme === DARK_THEME,
        [currentTheme]
    );

    useEffect(() => {
        setCurrentTheme(theme);
    }, [theme]);

    const handleToggleTheme = useCallback(() => {
        toggleTheme(isLightTheme ? DARK_THEME : LIGHT_THEME);
    }, [toggleTheme, isLightTheme]);

    const handleGoBack = () => {
        const previousPage = localStorage.getItem("previousPage");

        if (previousPage) {
            window.location.href = previousPage;
            localStorage.removeItem("previousPage");
        } else {
            window.history.back();
        }
    };

    return (
        <header className={styles.header}>
            <div className={styles.headerInner}>
                <div className={styles.logoSection}>
                    <img
                        className={styles.goBack}
                        src={goBack}
                        alt="go back icon"
                        onClick={handleGoBack}
                    />{" "}
                    <div className={styles.logoWrapper}>
                        <img
                            src={currentBrand?.logo_small ?? defaultLogo}
                            className={styles.brandLogo}
                            alt="DemoPay Logo"
                        />
                        <p className={styles.logoText}>
                            {currentBrand?.business_name || "DemoCheckout"}
                        </p>
                    </div>
                </div>
                <div className={styles.themeBlock}>
                    <span className={styles.themeText}>
                        {theme === LIGHT_THEME ? "Light Mode" : "Dark Mode"}
                    </span>
                    <Toggler
                        name="theme-toggler"
                        isChecked={isDarkTheme}
                        callback={handleToggleTheme}
                        size="default"
                    />
                </div>
            </div>
        </header>
    );
};
