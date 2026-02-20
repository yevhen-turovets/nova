import ReactDOM from "react-dom";
import React, { useRef, useState } from "react";
import styles from "./PaymentSuccessWrapper.module.css";
import { useClickOutside } from "@/hooks";

export const PaymentSuccessWrapper = ({
    isModalOpen,
    children,
}: {
    isModalOpen?: boolean | undefined;
    children: React.ReactNode;
}) => {
    const [isOpen, setIsOpen] = useState(isModalOpen);
    const modalRef = useRef(null);
    const previousPage = localStorage.getItem("previousPage");

    useClickOutside(modalRef, () => {
        setIsOpen(false);
        if (previousPage) {
            history.pushState(null, "", previousPage);
            localStorage.removeItem("previousPage");
        } else {
            window.location.href = "/";
        }
    });

    const modalRoot = document.getElementById("modal-root");

    if (isModalOpen === undefined) {
        return <>{children}</>;
    }

    if (isModalOpen === false) {
        return null;
    }

    if (isOpen && modalRoot) {
        return ReactDOM.createPortal(
            <div className={styles.modalWrapper}>
                <div ref={modalRef} className={styles.modalContainer}>
                    {children}
                </div>
            </div>,
            modalRoot
        );
    }
};

export default PaymentSuccessWrapper;
