import { useState, useEffect } from "react";
import classNames from "classnames";

import styles from "./Counter.module.css";

export const Counter = ({
  limitPerOrder = false,
  quantity,
  decreaseQuantity,
  increaseQuantity,
}: {
  limitPerOrder?: boolean;
  quantity: number;
  decreaseQuantity: () => void;
  increaseQuantity: () => void;
}) => {
  const [animationClass, setAnimationClass] = useState("");

  useEffect(() => {
    if (animationClass) {
      const timeout = setTimeout(() => setAnimationClass(""), 300);
      return () => clearTimeout(timeout);
    }
  }, [animationClass]);

  const handleIncrease = () => {
    setAnimationClass(styles.increasing);
    increaseQuantity();
  };

  const handleDecrease = () => {
    if (quantity > 1) {
      setAnimationClass(styles.decreasing);
      decreaseQuantity();
    }
  };

  return (
    <div className={styles.quantitySelector}>
      <button
        className={classNames(styles.button, styles.rightBorder, {
          [styles.disabled]: quantity <= 1,
        })}
        onClick={handleDecrease}
        disabled={quantity <= 1}
      >
        &ndash;
      </button>
      <span className={classNames(styles.quantity, animationClass)}>
        {quantity}
      </span>
      <button
        className={classNames(styles.button, styles.leftBorder, {
          [styles.disabled]: limitPerOrder,
        })}
        onClick={handleIncrease}
        disabled={limitPerOrder}
      >
        +
      </button>
    </div>
  );
};
