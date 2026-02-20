import { ChangeEvent, forwardRef, ReactNode } from "react";

import errorIcon from "@assets/errorInfo.svg";

import styles from "./InputField.module.css";

interface InputFieldProps {
    label?: string;
    type?: string;
    value: string;
    onChange: (event: ChangeEvent<HTMLInputElement>) => void;
    placeholder?: string;
    required?: boolean;
    errorMessage?: string;
    name: string;
    className?: string;
    children?: ReactNode;
}

export const InputField = forwardRef<HTMLInputElement, InputFieldProps>(
    (
        {
            label = "",
            type = "text",
            value,
            onChange,
            placeholder = "",
            required = false,
            errorMessage = "",
            name,
            className,
            children,
        },
        ref
    ) => {
        return (
            <div className={styles.inputField}>
                {!!label && (
                    <label className={styles.label}>
                        {label}{" "}
                        {required && <span className={styles.required}>*</span>}
                    </label>
                )}
                <div className={styles.inputWrapper}>
                    {children}
                    <input
                        ref={ref}
                        name={name}
                        type={type}
                        value={value}
                        autoComplete="off"
                        onChange={onChange}
                        placeholder={placeholder}
                        className={`${styles.input} ${className} ${
                            errorMessage ? styles.errorInput : ""
                        }`}
                    />
                </div>
                {errorMessage && (
                    <span className={styles.errorBlock}>
                        <img src={errorIcon} alt="error icon" />
                        <span className={styles.error}>{errorMessage}</span>
                    </span>
                )}
            </div>
        );
    }
);
