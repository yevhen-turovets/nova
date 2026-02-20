import React from "react";

import placeholderImage from "@/assets/defaultLogo.svg";

import styles from "./ProductCard.module.css";
import classNames from "classnames";
import { useAppSelector } from "@/store/hooks";
import { formatPrice } from "@/utils/formatPrice";

interface ProductCardProps {
  image: string | null;
  name: string;
  price: number;
  status: string;
  total: number;
}

export const ProductCard: React.FC<ProductCardProps> = ({
  image,
  name,
  price,
  total = 1,
  status,
}) => {
  const currency = useAppSelector((state) => state.currency);

  return (
    <div className={styles.productCard}>
      <div className={classNames(styles.productImageBlock, {[styles.productImageGradient]: !image})}>
        <img
          src={image || placeholderImage}
          alt={name}
          className={styles.productImage}
        />
        {total > 1 && <div className={styles.counter}>{total}</div>}
      </div>
      <div className={styles.productInfo}>
        <div className={styles.topRow}>
          <span className={styles.productName}>{name}</span>
          <span className={styles.productPrice}>
            {formatPrice((price * total), currency)}
          </span>
        </div>
        <div className={styles.bottomRow}>
          <span className={styles.oldPrice}>{formatPrice(price, currency)}</span>
          {!!status && <div className={styles.line}></div>}
          <span className={styles.status}>{status}</span>
        </div>
      </div>
    </div>
  );
};
