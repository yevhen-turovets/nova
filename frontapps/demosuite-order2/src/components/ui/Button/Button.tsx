import React from "react";

import styles from "./Button.module.css";
import classNames from "classnames";
import { Loader } from "../Loader/Loader";

interface ButtonProps {
  children: React.ReactNode;
  onClick?: () => void;
  type?: "button" | "submit" | "reset";
  className?: string;
  disabled?: boolean;
  sticky?: boolean;
  isLoading?: boolean;
}

export const Button: React.FC<ButtonProps> = ({
  children,
  onClick,
  type = "button",
  className,
  disabled,
  sticky,
  isLoading = false,
}) => {
  return (
    <button
      disabled={disabled}
      type={type}
      className={classNames(styles.button, className, { [styles.sticky] : sticky, [styles.isLoading]: isLoading})}
      onClick={onClick}
    >
      {isLoading && <Loader xs />}
      {!isLoading && children}
    </button>
  );
};
