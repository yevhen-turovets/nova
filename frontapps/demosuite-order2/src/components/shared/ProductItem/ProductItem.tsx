import { useMemo, useState } from "react";

import { useAppDispatch, useAppSelector } from "@/store/hooks";
import { updateItem } from "@/store/slices/cart/cart.slice";

import defaultIcon from "@/assets/defaultLogo.svg";

import { Counter } from "../Counter/Counter";

import styles from "./ProductItem.module.css";
import classNames from "classnames";
import { calculatePriceWithOptions } from "../CartOrderSummary/helpers/pricingUtils";
import { formatPrice } from "@/utils/formatPrice";

export const ProductItem = ({ product }: { product: TProductItem }) => {
  const [quantity, setQuantity] = useState(product.total);
  const dispatch = useAppDispatch();
  const apiKey = localStorage.getItem("apiKey") || "";
  const currency = useAppSelector((state) => state.currency);

  const decreaseQuantity = () => {
    if (quantity > 1) {
      setQuantity(quantity - 1);
      dispatch(updateItem({ apiKey, item: {...product, total: quantity - 1} }));
    }
  };

  const increaseQuantity = () => {
    setQuantity(quantity + 1);
    dispatch(updateItem({ apiKey, item: {...product, total: quantity + 1} }));
  };

  const productPriceWithOptions = useMemo(() => calculatePriceWithOptions(product), [product]);

  const totalPrice = useMemo(() => {
    return (productPriceWithOptions * quantity).toFixed(2);
}, [productPriceWithOptions, quantity]);

  return (
    <div className={styles.product}>
      <div className={styles.productInfo}>
        <div className={classNames(styles.productImageBlock, { [styles.productImageDefault]: product.icon === null })}>
          <img className={styles.productImage} src={product.icon || defaultIcon} alt={product.name} />
          <div className={styles.counter}>{quantity}</div>
        </div>
        <div className={styles.productDetails}>
          <span className={styles.productName}>{product.name}</span>
          <p className={styles.productDescription}>
            {product.short_description}
          </p>
        </div>
      </div>
      <div className={styles.counterBlock}>
        <div className={styles.productPrice}>
          {formatPrice(+totalPrice, currency)}
        </div>
        <Counter
          limitPerOrder={product.limit_per_order}
          quantity={quantity}
          decreaseQuantity={decreaseQuantity}
          increaseQuantity={increaseQuantity}
        />
      </div>
    </div>
  );
};
