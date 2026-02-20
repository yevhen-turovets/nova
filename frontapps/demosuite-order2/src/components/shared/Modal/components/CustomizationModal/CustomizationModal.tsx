import { useContext, useEffect, useMemo, useRef, useState } from "react";

import iconForModal from "@assets/editIconForModal.svg";
import darkIconForModalDark from "@assets/editIconForModal-Dark.svg";
import product from "@/assets/product-1.png";

import { Button } from "@/components/ui";

import { ProductCard } from "../../../ProductCard/ProductCard";

import styles from "./CustomizationModal.module.css";
import { useNavigate } from "react-router-dom";
import { useAppDispatch, useAppSelector } from "@/store/hooks";
import { resetSelectedProduct, setSelectedProduct } from "@/store/slices/product/product.slice";
import { getProductThunk } from "@/store/slices/product/product.thunk";
import { addItem, updateItem } from "@/store/slices/cart/cart.slice";
import { Form } from "@formio/react";
import ThemeContext from "@/providers/ThemeProvider/ThemeProvider";
import { LIGHT_THEME } from "@/common/consts/theme.const";
import { addExtraProducts } from "@/utils/helpers/addExtraProducts";
import { calculateTotal } from "../utils/calculateTotal";
import { CUSTOM_STEPS } from "@/common/consts/customization.const";
import {
    Step,
    StepProgressModal,
} from "../StepProgressModal/StepProgressModal";
import { openModalCart } from "@/store/slices/modal/modal.slice";
import NotificationAlert from "../NotificationAlert/NotificationAlert";
import { useClickOutsideModal } from "@/hooks/useClickOutside";
import { Formio } from 'formiojs';

import CustomNumberComponent from '../../../CustomComponent/CustomNumberComponent';
import CustomRangeComponent from "@/components/shared/CustomComponent/CustomRangeComponent";
import { shallowEqual } from "react-redux";
import { formatPrice } from "@/utils/formatPrice";

type Props = {
    closeModal: () => void;
    productId: string;
};

export const CustomizationModal: React.FC<Props> = ({
    closeModal,
    productId,
}) => {
        useEffect(() => {
            Formio.registerComponent('customnumber', CustomNumberComponent);
            Formio.registerComponent('customrange', CustomRangeComponent);
        }, []);
    const { theme } = useContext(ThemeContext);
    const navigate = useNavigate();
    const dispatch = useAppDispatch();
    const customizationFormInstance = useRef<any>(null);
    const loginFormInstance = useRef<any>(null);
    const [isCustomizationFormValid, setIsCustomizationFormValid] =
        useState<boolean>(false);
    const [isLoginFormValid, setIsLoginFormValid] = useState<boolean>(false);

    const { selectedProduct } = useAppSelector((state) => state.product, shallowEqual);
    const currency = useAppSelector((state) => state.currency);
    const apiKey = localStorage.getItem("apiKey") || "";
    const items = useAppSelector(
        (state) => state.cart.itemsByApiKey[apiKey] || [],
        shallowEqual
      );

    const [customizationFormData, setCustomizationFormData] =
        useState<TCustomizationData | null>(null);
    const [loginFormData, setLoginFormData] = useState<object | null>(null);
    const [productOption, setProductOption] = useState<TProductOption[]>([]);
    const [activeStep, setActiveStep] = useState<number>(1);

    const handleCloseModal = () => {
        closeModal();
        dispatch(resetSelectedProduct());
    }

    const handleCustomizationFormReady = (instance: any) => {
        customizationFormInstance.current = instance;
    };

    const handleLoginFormReady = (instance: any) => {
        loginFormInstance.current = instance;
    };

    const foundItem = items.find((item) => item.id === Number(productId));

    const steps: Step[] = useMemo(() => {
        return CUSTOM_STEPS.filter((_, index) => {
            if (index === 0) return !!selectedProduct?.customisation_form?.json;
            if (index === 1) return !!selectedProduct?.login_form?.json;
            return false;
        });
    }, [selectedProduct]);

    const handleCustomizationFormChange = (schema: {
        data: TCustomizationData | null;
    }) => {
        if (!customizationFormInstance.current) {
            // Our form isn't quite ready yet.
            return;
        }

        setCustomizationFormData(schema.data);
        const products = addExtraProducts(schema.data, JSON.parse(selectedProduct?.customisation_form?.json || '{}'));

        setProductOption(products);

        const customizationFormValid =
            customizationFormInstance.current.checkValidity();
        setIsCustomizationFormValid(customizationFormValid);
    };

    const handleLoginFormChange = (schema: { data: object }) => {
        if (!loginFormInstance.current) {
            // Our form isn't quite ready yet.
            return;
        }
        setLoginFormData(schema.data);

        const loginFormValid = loginFormInstance.current.checkValidity();
        setIsLoginFormValid(loginFormValid);
    };

    useEffect(() => {
        const handleProductData = (
            product: TProductItem,
            productInCart: boolean
        ) => {
            dispatch(setSelectedProduct(product));

            setCustomizationFormData(product.customizationFormData || null);
            setLoginFormData(product.loginFormData || null);

            if (!product.customisation_form && !product.login_form) {
                if (!productInCart) {
                    dispatch(
                        addItem({
                            apiKey,
                            item: {
                                ...product,
                                total: 1,
                                loginFormData: null,
                                customizationFormData: null,
                                productOption: [],
                            },
                        })
                    );
                } else {
                    dispatch(
                        updateItem({apiKey, item: product})
                    )
                }

                if (!localStorage.getItem("previousPage")) {
                    localStorage.setItem("previousPage", window.location.href);
                }

                dispatch(openModalCart());
                return;
            }

            if (!localStorage.getItem("previousPage")) {
                localStorage.setItem("previousPage", window.location.href);
            }

            setActiveStep(product.customisation_form ? 1 : 2);
        };

        if (foundItem) {
            handleProductData(foundItem, true);
            setProductOption(foundItem.productOption || []);
        } else {
            dispatch(
                getProductThunk({
                    id: Number(productId),
                    onSuccess: (data: any) => {
                        handleProductData(data, false);
                    },
                })
            );
        }
    }, [productId, dispatch, navigate, foundItem, apiKey]);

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
        setCustomizationFormData(null);
        setProductOption([]);

        dispatch(openModalCart());
        dispatch(resetSelectedProduct());
    };

    const totalProductPrice = useMemo(() => {
        return calculateTotal(selectedProduct, productOption);
    }, [selectedProduct, productOption]);

    const modalRef = useRef(null);
    const ignoredClass = "choices__item";

    useClickOutsideModal(
        [modalRef],
        () => {
            handleCloseModal();
        },
        ignoredClass
    );

    if (selectedProduct) {
        return (
            <div ref={modalRef} className={styles.modalContainer}>
                <div className={styles.headerModal}>
                    <img
                        src={
                            theme === LIGHT_THEME
                                ? iconForModal
                                : darkIconForModalDark
                        }
                        alt="edit icon for modal"
                    />
                    <h1 className={styles.titleModal}>
                        {activeStep === 1
                            ? "Cutomize your product"
                            : "Fill in your account details"}
                    </h1>
                </div>
                <ProductCard
                    image={product}
                    name={selectedProduct.name}
                    price={+selectedProduct.price}
                    total={1}
                    status="In Stock"
                />
                <StepProgressModal steps={steps} activeStep={activeStep} />
                {activeStep === 1 && (
                    <div className={styles.customizationWrapper}>
                        <Form
                            formReady={handleCustomizationFormReady}
                            submission={{ data: customizationFormData }}
                            form={JSON.parse(
                                selectedProduct?.customisation_form?.json ||
                                    "{}"
                            )}
                            onChange={handleCustomizationFormChange}
                        />
                    </div>
                )}
                {activeStep === 2 && (
                    <div
                        className={`${styles.customizationWrapper} ${styles.loginWrapper}`}
                    >
                        <h1>Account Details</h1>
                        <NotificationAlert />
                        <Form
                            formReady={handleLoginFormReady}
                            form={JSON.parse(
                                selectedProduct?.login_form?.json || "{}"
                            )}
                            onChange={handleLoginFormChange}
                            submission={{ data: loginFormData }}
                        />
                    </div>
                )}

                <div className={styles.total}>
                    <span className={styles.totalLabel}>Total</span>
                    <div className={styles.totalAmount}>
                        <span className={styles.currency}>{currency.code}</span>
                        <span>{formatPrice(totalProductPrice, currency)}</span>
                    </div>
                </div>
                <div className={styles.modalFooter}>
                    <button
                        className={styles.buttonCancel}
                        onClick={handleCloseModal}
                    >
                        Cancel
                    </button>
                    {activeStep === 1 && (
                        <div className={styles.buttonActions}>
                            {steps.length > 1 ? (
                                <Button
                                    onClick={() => setActiveStep(2)}
                                    className={styles.buttonNext}
                                    disabled={!isCustomizationFormValid}
                                >
                                    Next
                                </Button>
                            ) : (
                                <Button
                                    onClick={handleAddToCart}
                                    className={styles.buttonNext}
                                    disabled={!isCustomizationFormValid}
                                >
                                    Add to cart
                                </Button>
                            )}
                        </div>
                    )}
                    {activeStep === 2 && (
                        <div className={styles.buttonActions}>
                            {steps.length > 1 && (
                                <div className={styles.buttonPrevBlock}>
                                    <Button
                                        onClick={() => setActiveStep(1)}
                                        className={
                                            styles.buttonPrevCustomization
                                        }
                                    >
                                        Previous
                                    </Button>
                                </div>
                            )}
                            <Button
                                onClick={handleAddToCart}
                                className={styles.buttonNext}
                                disabled={!isLoginFormValid}
                            >
                                Add to cart
                            </Button>
                        </div>
                    )}
                </div>
            </div>
        );
    }
};
