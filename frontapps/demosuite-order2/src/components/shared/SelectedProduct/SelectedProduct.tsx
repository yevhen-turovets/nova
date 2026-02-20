import { useNavigate, useSearchParams } from "react-router-dom";

import { useAppDispatch, useAppSelector } from "@/store/hooks";
import { addItem, updateItem } from "@/store/slices/cart/cart.slice";
import { Button } from "@/components/ui";
import { getStatus } from "@/utils/helpers/getStatus";

import { ProductCard } from "../ProductCard/ProductCard";

import styles from "./SelectedProduct.module.css";
import { useIsMobile } from "@/hooks";
import { useContext, useMemo } from "react";
import ThemeContext from "@/providers/ThemeProvider/ThemeProvider";
import { DARK_THEME } from "@/common/consts/theme.const";
import { shallowEqual } from "react-redux";
import { formatPrice } from "@/utils/formatPrice";

export const SelectedProduct = ({
    activeStep,
    setActiveStep,
    customizationFormData,
    loginFormData,
    productOption,
    isFormValid,
}: {
    customizationFormData: TCustomizationData | null;
    loginFormData: object | null;
    activeStep: number;
    setActiveStep: (step: number) => void;
    productOption: TProductOption[];
    isFormValid: boolean;
}) => {
    const navigate = useNavigate();
    const dispatch = useAppDispatch();
    const isMobile = useIsMobile(560);
    const { theme } = useContext(ThemeContext);

    const { selectedProduct } = useAppSelector((state) => state.product);
    const currency = useAppSelector((state) => state.currency);

    const apiKey = localStorage.getItem("apiKey") || '';
    const items = useAppSelector(
        (state) => state.cart.itemsByApiKey[apiKey] || [],
        shallowEqual
      );

    const [searchParams] = useSearchParams();
    const productId = searchParams.get("productId");

    const foundItem = items.find((item) => item.id === Number(productId));

    const totalPrice = useMemo(() => {
        if (!selectedProduct) return 0;
        const productPrice = parseFloat(selectedProduct.price) || 0;
        const optionAmount = productOption?.find(item => item.amount);

        const optionsTotal = productOption.reduce((acc, option) => acc + (option.price || 0), 0);

        const quantity = selectedProduct.total || 1;

        if (optionAmount) {
            return ((optionsTotal) * (optionAmount?.amount || 1) * (optionAmount?.mod || 1) + productPrice ) * quantity;
        }

        return (productPrice + optionsTotal) * quantity;
    }, [selectedProduct, productOption]);

    const customOptions = productOption && productOption.filter(option => option.price !== 0);

    const handleAddToCart = () => {
        if (!selectedProduct) {
            return;
        }

        if (foundItem) {
            dispatch(
                updateItem({
                    apiKey,
                    item: {
                        ...selectedProduct,
                        loginFormData: loginFormData,
                        customizationFormData: customizationFormData,
                        productOption,
                    },
                })
            );
        } else {
            dispatch(
                addItem({
                    apiKey,
                    item: {
                        ...selectedProduct,
                        total: 1,
                        loginFormData: loginFormData,
                        customizationFormData: customizationFormData,
                        productOption,
                    },
                })
            );
        }

        navigate("/cart");
    };

    return (
        <div
            className={styles.wrapper}
            style={
                isMobile && theme === DARK_THEME ? { boxShadow: "none" } : {}
            }
        >
            <h1 className={styles.title}>Selected Product</h1>
            {selectedProduct && (
                <ProductCard
                    total={selectedProduct.total}
                    image={selectedProduct.icon}
                    name={selectedProduct.name}
                    price={+selectedProduct.price}
                    status={getStatus(selectedProduct.stock_status)}
                />
            )}
            {!!customOptions.length && (
                <div className={styles.addOnsContainer}>
                    <p className={styles.addOnsTitle}>Add-Ons Added:</p>
                    <ul className={styles.addOnsList}>
                        {customOptions.map((item) => (
                            <li key={item.label} className={styles.addOnItem}>
                                <span className={styles.addOnName}>
                                    {item.label}
                                    {selectedProduct?.total &&
                                    selectedProduct.total > 1 ? (
                                        <span> (×{selectedProduct.total})</span>
                                    ) : null}
                                </span>
                                <span className={item.amount ? styles.addOnAmount : styles.addOnPrice}>
                                    {item.amount
                                    ? `${item.amount}`
                                    : item.price && item.price < 0
                                    ? `- ${formatPrice(Math.abs(item.price || 0), currency)}`
                                    : `+ ${formatPrice(item.price || 0, currency)}`}
                                </span>
                            </li>
                        ))}
                    </ul>
                </div>
            )}
            <div className={styles.total}>
                <span className={styles.totalLabel}>Total</span>
                <div className={styles.totalAmount}>
                    <span className={styles.currency}>{currency.code}</span>
                    <span>{formatPrice(totalPrice, currency)}</span>
                </div>
            </div>
            <div className={styles.buttonContainer}>
                {!isMobile && activeStep === 1 && (
                    <>
                        {!selectedProduct?.login_form?.json ? (
                            <Button
                                onClick={handleAddToCart}
                                className={styles.nextButton}
                                disabled={!isFormValid}
                                sticky={isMobile}
                            >
                                {foundItem ? "Save" : "Add to cart"}
                            </Button>
                        ) : (
                            <Button
                                onClick={() => setActiveStep(2)}
                                className={styles.nextButton}
                                disabled={!isFormValid}
                                sticky={isMobile}
                            >
                                Next
                            </Button>
                        )}
                    </>
                )}
                {!isMobile && activeStep === 2 && (
                    <>
                        {selectedProduct?.customisation_form?.json &&
                            <Button
                                onClick={() => setActiveStep(1)}
                                className={styles.backButton}
                                sticky={isMobile}
                            >
                                Previous
                            </Button>
                        }
                        <Button
                            onClick={handleAddToCart}
                            className={styles.nextButton}
                            disabled={!isFormValid}
                            sticky={isMobile}
                        >
                            {foundItem ? "Save" : "Add to cart"}
                        </Button>
                    </>
                )}
            </div>
        </div>
    );
};
