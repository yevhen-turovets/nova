import { useState, useContext, useMemo, useEffect, forwardRef } from "react";
import { useNavigate } from "react-router-dom";
import { motion } from "framer-motion";

import { ClockIcon } from "@/components/ui/Icons/ClockIcon";
import { Close } from "@/components/ui/Icons/Close";
import {
    Button,
    CustomCheckbox,
    InputField,
    SelectField,
} from "@/components/ui";

import { DARK_THEME, LIGHT_THEME } from "@/common/consts/theme.const";

import {
    clearCart,
    PromoData,
    setCountry,
    setCountryId,
    setPromoData,
    setTaxPercentage,
} from "@/store/slices/cart/cart.slice";
import { confirmOrderThunk, getCountriesThunk } from "@/store/slices/checkoutOrder/checkoutOrder.thunk";

import { useAppDispatch, useAppSelector } from "@/store/hooks";

import ThemeContext from "@/providers/ThemeProvider/ThemeProvider";
import { continueShopping } from "@/utils/navigationUtils";

import coupon from "@/assets/coupon.svg";
import infoIcon from "@/assets/infoIcon.svg";

import { ProductItem } from "../ProductItem/ProductItem";

import styles from "./CartOrderSummary.module.css";
import { setOrderDetails } from "@/store/slices/checkoutOrder/checkoutOrder.slice";
import { OrderInfo } from "@/store/slices/checkoutOrder/checkoutOrder.types";
import { usePriceCalculations } from "./helpers/usePriceCalculations";
import {
    closeModal,
    openModalCheckout,
    openOrderFailure,
} from "@/store/slices/modal/modal.slice";
import { checkPromocodeThunk } from "@/store/slices/cart/cart.thunk";
import { useIsMobile } from "@/hooks";
import classNames from "classnames";
import AppMode from "@/common/enum/AppMode";
import { clearBrand } from "@/store/slices/brand/brand.slice";
import { getUpdatedCustomizationFormContent } from "@/utils/cartOrderUtils.ts/cartOrderUtils";
import { formatPrice } from "@/utils/formatPrice";

type Props = {
    isCheckout?: boolean;
    setLoader?: (value: boolean) => void;
    apiKey: string;
};

export const CartOrderSummary = forwardRef<HTMLDivElement, Props>(
    ({isCheckout = false, setLoader, apiKey}, ref) => {
        const {theme} = useContext(ThemeContext);
        const dispatch = useAppDispatch();
        const isMobile = useIsMobile(768);
        const appMode: AppMode = import.meta.env.VITE_REACT_APP_MODE as AppMode;

        const [couponCode, setCouponCode] = useState<string>("");
        const [isLoading, setIsLoading] = useState<boolean>(false);
        const [errorMessage, setErrorMessage] = useState<string>("");
        const [isCheckedPrivacy, setIsCheckedPrivacy] = useState(false);
        const {isModalOpen} = useAppSelector((state) => state.modal);
        const {steps, countries} = useAppSelector(
            (state) => state.checkoutOrders
        );
        const {taxPercentage, countryValue, promoData, countryId} =
            useAppSelector((state) => state.cart);
        const items = useAppSelector((state) => state.cart.itemsByApiKey[apiKey] || []);
        const {currentBrand} = useAppSelector((state) => state.brand);
        const currency = useAppSelector((state) => state.currency);

        const navigate = useNavigate();

        const itemVariants = {
            hidden: {opacity: 0, y: -50},
            visible: {opacity: 1, y: 0},
        };

        // if user has already filled data about his country in RequiredDetails we use it
        useEffect(() => {
            if (steps[1]) {
                if (countries && countries.length === 0) {
                    dispatch(getCountriesThunk());
                }

                const selectedCountry = countries.find((c) => {
                    return c.code === steps[1]?.country;
                });
                dispatch(setTaxPercentage(selectedCountry?.tax || 0));
                dispatch(setCountry(steps[1]?.country));
                dispatch(setCountryId(String(selectedCountry?.id || "")));
            }
        }, [countries, steps, dispatch]);

        const taxPrice = useMemo(() => {
            const selectedCountry = countries.find(
                (c) => c.code === countryValue
            );
            return selectedCountry;
        }, [countries, countryValue]);

        const handleSelectChange = (value: string) => {
            dispatch(setCountry(value));
            const selectedCountry = countries.find((c) => c.code === value);
            if (selectedCountry) {
                dispatch(setTaxPercentage(selectedCountry.tax));
            }
        };

        const handleCouponChange = (e: React.ChangeEvent<HTMLInputElement>) => {
            setErrorMessage("");
            const {value} = e.target;
            setCouponCode(value);
        };

        const addCoupon = () => {
            dispatch(
                checkPromocodeThunk({
                    code: couponCode,
                    onSuccess: (res: PromoData) => {
                        dispatch(setPromoData(res));
                    },
                    onError: () => {
                        setErrorMessage("Coupon code is invalid");
                    },
                })
            );
        };

        const handleRemoveDiscount = () => {
            setErrorMessage("");
            dispatch(setPromoData(null));
        };

        const handleCheckout = () => {
            if (!isModalOpen) {
                navigate("/checkout-orders");
            } else {
                dispatch(openModalCheckout());
            }
        };

        const handleConfirmOrder = async () => {
            if (!steps[1] || !steps[2] || !steps[3] || !isCheckedPrivacy)
                return;

            setIsLoading(true);

            const {
                firstName,
                lastName,
                email,
                country,
                address,
                city,
                postalCode,
            } = steps[1];

            const {paymentMethod} = steps[3];
            const orderData = {
                customer: {
                    first_name: firstName,
                    last_name: lastName,
                    email: email,
                    country: country,
                    country_id: countryId,
                    city: city,
                    post_code: postalCode,
                    billing_address: address,
                },
                products: items.map((product) => {
                    const updatedCustomizationFormContent = getUpdatedCustomizationFormContent(product);

                    return ({
                        product_id: product.id,
                        qty: product.total,
                        customization_form_content: {
                            ...updatedCustomizationFormContent,
                        },
                        login_form_content: product.loginFormData,
                        productOption: product.productOption.filter(item => item.price !== 0),
                    })
                }),
                delivery_method_id: steps[2]?.id,
                tax_country: country,
                promo_code: promoData?.name || "",
                payment_method_id: paymentMethod.id,
                application_type: appMode,
            };

            dispatch(
                confirmOrderThunk({
                    orderData,
                    onSuccess: (res: OrderInfo) => {
                        if (setLoader) {
                            setLoader(true);
                        }

                        const orderDetails = {
                            products: items.map((product) => {
                                const updatedCustomizationFormContent = getUpdatedCustomizationFormContent(product);

                                return ({
                                    name: product?.name,
                                    quantity: product?.total,
                                    price: +product.price,
                                    customizationData: {
                                        ...updatedCustomizationFormContent,
                                    },
                                    loginFormData: product?.loginFormData,
                                    productOption: product.productOption.filter(item => item.price !== 0),
                                })}),
                            subtotal: parseFloat(subtotal),
                            discount: discountAmount,
                            tax: taxAmount,
                            countryTax: `${taxPrice?.code} (${taxPrice?.tax}%)`,
                            shippingFee: steps[2]?.price || 0,
                            eta: steps[2]?.description || "-",
                            paymentMethod: steps[3]?.paymentMethod.name || "-",
                            total: finalTotal,
                            orderId: res.order_id,
                            date: res.date,
                        };

                        dispatch(setOrderDetails(orderDetails));

                        if (isModalOpen) {
                            dispatch(closeModal());
                        }

                        dispatch(clearCart(apiKey));
                        dispatch(clearBrand());
                    },
                    onError: (error) => {
                        if (!isModalOpen) {
                            navigate("/order-failure");
                            console.log(error);
                        } else {
                            dispatch(openOrderFailure());
                        }
                    },
                })
            ).finally(() => {
                setIsLoading(false);
                if (setLoader) {
                    setLoader(true);
                }
            });
        };

        const {subtotal, discountAmount, taxAmount, finalTotal} =
            usePriceCalculations(
                items,
                promoData || null,
                taxPercentage,
                steps[2]?.price || 0
            );

        useEffect(() => {
            if (promoData && discountAmount === 0) {
                setErrorMessage(
                    "This coupon does not affect these product categories"
                );
            }
        }, [promoData, discountAmount]);

        return (
            <motion.div
                ref={ref}
                className={styles.wrapper}
                variants={itemVariants}
            >
                <h1 className={styles.title}>Order Summary</h1>
                {!isCheckout ? (
                    <div className={styles.couponWrapper}>
                        {promoData ? (
                            <>
                                <div className={styles.couponInput}>
                                    <div className={styles.couponIcon}>
                                        <img src={coupon} alt="coupon"/>
                                        <span className={styles.couponText}>
                                            Coupon
                                        </span>
                                    </div>
                                    <div className={styles.couponIcon}>
                                        <span
                                            className={styles.couponCloseText}
                                        >
                                            {promoData.product_discount}% Off
                                        </span>
                                        <div onClick={handleRemoveDiscount}>
                                            <Close
                                                color={
                                                    theme === LIGHT_THEME
                                                        ? "#454C52"
                                                        : "#fff"
                                                }
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div className={styles.couponError}>
                                    {errorMessage}
                                </div>
                            </>
                        ) : (
                            <div className={styles.couponInputForm}>
                                <InputField
                                    label="Coupon code"
                                    value={couponCode}
                                    onChange={handleCouponChange}
                                    placeholder="Enter coupon code"
                                    name="couponCode"
                                    errorMessage={errorMessage}
                                />
                                <Button
                                    className={styles.addBtn}
                                    onClick={addCoupon}
                                >
                                    Add
                                </Button>
                            </div>
                        )}
                    </div>
                ) : (
                    <div className={styles.productList}>
                        {items.map((product) => (
                            <ProductItem key={product.id} product={product}/>
                        ))}
                    </div>
                )}

                <div className={styles.summary}>
                    <div className={styles.summaryRow}>
                        <span className={styles.subtotal}>Subtotal</span>
                        <span className={`${styles.subtotalValue} ${styles.green}`}>
                            {formatPrice(+subtotal, currency)}
                        </span>
                    </div>

                    {promoData && discountAmount !== 0 && (
                        <div className={styles.summaryRow}>
                            <span className={styles.subtotal}>
                                Discount{" "}
                                {isCheckout &&
                                    `-(${promoData.product_discount}%)`}
                            </span>
                            <span className={styles.subtotalValue}>
                                - {formatPrice(discountAmount, currency)}
                            </span>
                        </div>
                    )}

                    <div className={styles.summaryRow}>
                        <div className={styles.taxBlock}>
                            <span className={styles.subtotal}>TAX</span>
                            <img alt="info icon" src={infoIcon}/>
                            {isCheckout ? (
                                <span className={styles.subtotal}>
                                    {steps[1] &&
                                        `${steps[1]?.country} (${taxPercentage}%) `}
                                    {!steps[1] &&
                                        taxPrice &&
                                        `${taxPrice?.code} (${taxPrice?.tax}%) `}
                                </span>
                            ) : (
                                <SelectField
                                    className={styles.selectField}
                                    options={countries}
                                    placeholder="Select country"
                                    value={countryValue}
                                    searchable
                                    onChange={handleSelectChange}
                                    name="country"
                                    abbreviated={true}
                                    maxWidth="200px"
                                />
                            )}
                        </div>
                        <span className={`${styles.subtotalValue} ${styles.green}`}>
                            + {formatPrice(taxAmount, currency)}
                        </span>
                    </div>
                    {!!steps[2] && (
                        <>
                            <div className={styles.summaryRow}>
                                <span className={styles.subtotal}>
                                    Shipping Fee
                                </span>
                                <span
                                    className={`${styles.subtotalValue} ${styles.green}`}
                                >
                                    + {formatPrice(steps[2]?.price, currency)}
                                </span>
                            </div>
                            <div className={styles.summaryRow}>
                                <div className={styles.etaBlock}>
                                    <ClockIcon
                                        color={
                                            theme === DARK_THEME
                                                ? "#9EA5AD"
                                                : "#454C52"
                                        }
                                    />
                                    <span className={styles.subtotal}>ETA</span>
                                </div>
                                <span className={styles.subtotalValue}>
                                    {steps[2]?.description}
                                </span>
                            </div>
                        </>
                    )}
                </div>

                <div className={styles.total}>
                    <span className={styles.totalLabel}>Total</span>
                    <div className={styles.totalAmount}>
                        <span className={styles.currency}>{currency.code}</span>
                        <span>{formatPrice(finalTotal, currency)}</span>
                    </div>
                </div>

                {!isCheckout ? (
                    <>
                        <Button
                            className={styles.backButton}
                            onClick={continueShopping}
                        >
                            Continue Shopping
                        </Button>
                        <Button
                            onClick={handleCheckout}
                            className={classNames([styles.nextButton], {[styles.stickyBtn]: isMobile, [styles.stickyModalBtn]: isModalOpen && isMobile})}
                        >
                            Checkout
                        </Button>
                        {isMobile &&
                            <Button
                                className={styles.disabledBtn}
                            >
                                disabledBtn
                            </Button>
                        }
                    </>
                ) : (
                    <div
                        className={classNames({
                            [styles.stickyButtons]: isMobile,
                        })}
                    >
                        <Button
                            disabled={
                                !steps[1] ||
                                !steps[2] ||
                                !steps[3] ||
                                !isCheckedPrivacy
                            }
                            onClick={handleConfirmOrder}
                            isLoading={isLoading}
                        >
                            Confirm Order
                        </Button>

                        <div className={styles.terms}>
                            <CustomCheckbox
                                checked={isCheckedPrivacy}
                                onChange={() =>
                                    setIsCheckedPrivacy(!isCheckedPrivacy)
                                }
                                label=""
                            />
                            <span>
                                I have read and accept {''}
                                <a
                                    className={styles.link}
                                    href={currentBrand?.policy || "#"}
                                    target="_blank"
                                >
                                    Terms of Service & Refund Policy
                                </a>
                            </span>
                        </div>
                    </div>
                )}
            </motion.div>
        );
    }
);
