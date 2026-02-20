import { Link, useNavigate } from "react-router-dom";
import React, { useContext } from "react";

import { NotFoundPageIcon } from "@/components/ui/Icons/NotFoundPageIcon";
import { Button } from "@/components/ui";

import ThemeContext from "@/providers/ThemeProvider/ThemeProvider";
import { DARK_THEME } from "@/common/consts/theme.const";

import styles from "./NotFound.module.css";

type Props = {
    title?: string;
    description?: string;
    hasBtnBack?: boolean;
    btnTitle?: string;
    handleButton?: () => void;
};

export const NotFound: React.FC<Props> = ({
    title,
    description,
    btnTitle,
    hasBtnBack = true,
    handleButton,
}) => {
    const { theme } = useContext(ThemeContext);
    const navigate = useNavigate();

    const handleGoBack = () => {
        if (handleButton) {
            handleButton();
        } else {
            navigate(-1);
        }
    };

    return (
        <div className={styles.notFound}>
            {!title && (
                <div className={styles.icon}>
                    <NotFoundPageIcon
                        fill={theme === DARK_THEME ? "#fff" : "#454C52"}
                    />
                </div>
            )}
            <h1>{title || "404 - Page Not Found"}</h1>
            <p>
                {description || "The page you are looking for does not exist."}
            </p>
            {hasBtnBack && (
                <Button onClick={handleGoBack} className={styles.button}>
                    {btnTitle || "Go back"}
                </Button>
            )}
            <Link to="/cart"></Link>
        </div>
    );
};
