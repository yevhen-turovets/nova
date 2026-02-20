import { motion } from "framer-motion";
import { useAppSelector } from "@/store/hooks";
import { BigProductItem } from "../BigProductItem/BigProductItem";

import styles from "./CartList.module.css";
import { forwardRef } from "react";

export type TProduct = {
  id: number;
  price: string;
  title: string;
  status: string;
  total: number;
  productImage: string;
  oldPrice: string;
  description: string;
};

export const CartList = forwardRef<HTMLDivElement, { apiKey: string }>(({ apiKey }, ref) => {
  const items = useAppSelector((state) => state.cart.itemsByApiKey[apiKey] || []);

  const itemVariants = {
    hidden: { opacity: 0, y: -50 },
    visible: { opacity: 1, y: 0 },
  };

  return (
    <motion.div ref={ref} className={styles.wrapper} variants={itemVariants}>
      <h1>Cart</h1>
      <div className={styles.productList}>
        {items.map((el) => (
          <div className={styles.productItem} key={el.id}>
            <BigProductItem product={el} />
          </div>
        ))}
      </div>
    </motion.div>
  );
});
