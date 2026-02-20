import { motion } from "framer-motion";

import { CartList, CartOrderSummary } from "@/components/shared";

import styles from "./Cart.module.css";
import classNames from "classnames";
import { useAppDispatch, useAppSelector } from "@/store/hooks";
import { useEffect, useRef } from "react";
import { getCountriesThunk } from "@/store/slices/checkoutOrder/checkoutOrder.thunk";
import { useModalHandlers } from "@/hooks/useModalHandlers";
import { useClickOutsideModal } from "@/hooks/useClickOutside";

export const Cart = () => {
    const { isModalOpen } = useAppSelector((state) => state.modal);
    const apiKey = localStorage.getItem("apiKey");

    const { handleCloseModal } = useModalHandlers();
    const cartListRef = useRef<HTMLDivElement | null>(null);
    const cartOrderRef = useRef<HTMLDivElement | null>(null);
    const { countries } = useAppSelector((state) => state.checkoutOrders);
    const dispatch = useAppDispatch();
    const containerVariants = {
        hidden: { opacity: 0 },
        visible: {
            opacity: 1,
            transition: {
                staggerChildren: 0.3,
            },
        },
    };

    useEffect(() => {
        if (countries && countries.length === 0) {
            dispatch(getCountriesThunk());
        }
    }, [countries, dispatch]);

    useClickOutsideModal([cartListRef, cartOrderRef], () => {
        handleCloseModal();
    });

    if (!apiKey) {
        return <div>No api key</div>;
    }

    return (
        <motion.div
            className={classNames(styles.wrapper, {
                [styles.paddings]: !isModalOpen,
            })}
            variants={containerVariants}
            initial="hidden"
            animate="visible"
        >
            <CartList apiKey={apiKey} ref={cartListRef} />
            <CartOrderSummary apiKey={apiKey} ref={cartOrderRef} />
        </motion.div>
    );
};
