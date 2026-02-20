import { motion } from "framer-motion";

import { CartOrderSummary, RequiredDetails } from "@/components/shared";
import { useAppSelector } from "@/store/hooks";
import { useIsMobile } from "@/hooks";

import styles from "./CheckoutOrders.module.css";
import classNames from "classnames";
import { useRef, useState } from "react";
import { PageLoader } from "@/components/ui/PageLoader/PageLoader";
import { useModalHandlers } from "@/hooks/useModalHandlers";
import { useClickOutsideModal } from "@/hooks/useClickOutside";

export const CheckoutOrders = () => {
    const isMobile = useIsMobile();
    const { activeStep } = useAppSelector((state) => state.checkoutOrders);
    const { isModalOpen } = useAppSelector((state) => state.modal);
    const { handleCloseModal } = useModalHandlers();
    const reqDetailRef = useRef<HTMLDivElement | null>(null);
    const cartOrderRef = useRef<HTMLDivElement | null>(null);
    const [isLoading, setIsLoading] = useState<boolean>(false);
    const apiKey = localStorage.getItem("apiKey") || "";

    const handleLoading = (value: boolean) => {
        setIsLoading(value);
    };

    const containerVariants = {
        hidden: { opacity: 0 },
        visible: {
            opacity: 1,
            transition: {
                staggerChildren: 0.3,
            },
        },
    };

    useClickOutsideModal([reqDetailRef, cartOrderRef], () => {
        if (isModalOpen) {
            handleCloseModal();
        }
    });

    if (isLoading) {
        return <PageLoader />;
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
            {isMobile ? (
                activeStep !== (4 as number) ? (
                    <RequiredDetails ref={reqDetailRef}/>
                ) : (
                    <CartOrderSummary
                        apiKey={apiKey}
                        ref={cartOrderRef}
                        isCheckout
                        setLoader={handleLoading}
                    />
                )
            ) : (
                <>
                    <RequiredDetails ref={reqDetailRef}/>
                    <CartOrderSummary
                        apiKey={apiKey}
                        ref={cartOrderRef}
                        isCheckout
                        setLoader={handleLoading}
                    />
                </>
            )}
        </motion.div>
    );
};
