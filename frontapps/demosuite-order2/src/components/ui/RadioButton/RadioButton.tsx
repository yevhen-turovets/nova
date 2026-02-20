import React from "react";
import styles from "./RadioButton.module.css";

interface RadioButtonProps {
  id: string;
  label: string;
  checked: boolean;
  price: string;
  onChange: (id: string) => void;
}

export const RadioButton: React.FC<RadioButtonProps> = ({
  id,
  label,
  price,
  checked,
  onChange,
}) => {
  return (
    <label className={styles.radioLabel}>
      <input
        type="radio"
        name="discountBundle"
        checked={checked}
        onChange={() => onChange(id)}
        className={styles.radioInput}
      />
      <span className={styles.customRadio}></span>
      <span className={styles.radioTextWrapper}>
        <span className={styles.radioText}>{label}</span>
        <span className={styles.radioPrice}>{price}</span>
      </span>
    </label>
  );
};
