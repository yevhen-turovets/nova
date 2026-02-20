import { useMemo, useState } from "react";
import { useNavigate } from "react-router-dom";
import classNames from "classnames";

import { useAppDispatch, useAppSelector } from "@/store/hooks";
import { updateItem, removeItem } from "@/store/slices/cart/cart.slice";

import { Counter } from "../Counter/Counter";

import editIcon from "@/assets/editItem.svg";
import deleteIcon from "@/assets/deleteItem.svg";
import placeholderImage from "@/assets/defaultLogo.svg";

import styles from "./BigProductItem.module.css";
import { calculatePriceWithOptions } from "../CartOrderSummary/helpers/pricingUtils";
import { formatPrice } from "@/utils/formatPrice";

export const BigProductItem = ({product}: { product: TProductItem }) => {
    const [quantity, setQuantity] = useState(product.total);
    const {isModalOpen} = useAppSelector((state) => state.modal);
    const currency = useAppSelector((state) => state.currency);
    const navigate = useNavigate();
    const dispatch = useAppDispatch();
    const apiKey = localStorage.getItem("apiKey") || "";

    const productPriceWithOptions = useMemo(() => calculatePriceWithOptions(product), [product]);

    const totalPrice = useMemo(() => {
        return (productPriceWithOptions * quantity).toFixed(2);
    }, [productPriceWithOptions, quantity]);

    const decreaseQuantity = () => {
        if (quantity > 1) {
            setQuantity(quantity - 1);
            dispatch(updateItem({apiKey, item: {...product, total: quantity - 1}}));
        }
    };

    const increaseQuantity = () => {
        setQuantity(quantity + 1);
        dispatch(updateItem({apiKey, item: {...product, total: quantity + 1}}));
    };

    const handleEdit = (id: number) => {
        navigate(`/customization?productId=${id}&type=edit`);
    };

    const handleDelete = () => {
        dispatch(removeItem({apiKey, itemId: product.id}));
    };

    const customOptions = product.productOption && product.productOption.filter(option => option.price && option.price !== 0);
    const customAmount = product.productOption && product.productOption.filter(option => option.amount);

    return (
        <div className={styles.productCard}>
            <div
                className={classNames(styles.productImageBlock, {
                    [styles.productImageDefault]: product.icon === null,
                })}
            >
                <img
                    src={product.icon || placeholderImage}
                    alt={product.name}
                />
            </div>

            <div className={styles.productInfo}>
                <div className={styles.topRow}>
                    <span className={styles.productName}>{product.name}</span>
                    <span className={styles.productPrice}>{formatPrice(+totalPrice, currency)}</span>
                </div>
                {product.productOption && customOptions && (
                    <div className={styles.addOns}>
                        {customOptions.map((item) => (
                            <div
                                key={item.label}
                                className={styles.addOnsBlock}
                            >
                                <span className={styles.addOnsTitle}>
                                    {item.label}
                                    {product?.total &&
                                        product.total > 1 ? (
                                            <span> (×{product.total})</span>
                                        ) : null}
                                </span>
                                <span className={styles.addOnsPrice}>
                                    {item.price && item.price < 0 ? `- ${formatPrice(Math.abs(item.price), currency)}` : `+ ${formatPrice(item.price || 0, currency)}`}
                                </span>
                            </div>
                        ))}
                        {!!customAmount.length &&
                            customAmount.map((amount) => (
                                <div
                                key={amount.label}
                                className={styles.addOnsBlock}
                                >
                                    <span className={styles.addOnsTitle}>
                                        {amount.label}
                                        {product?.total &&
                                            product.total > 1 ? (
                                                <span> (×{product.total})</span>
                                            ) : null}
                                    </span>
                                    <span>
                                        {amount.amount}
                                    </span>
                                </div>
                            ))
                        }
                    </div>
                )}
                <div className={styles.bottomRow}>
                    <span className={styles.oldPrice}>
                        {formatPrice(+product.price, currency)}
                    </span>
                    {!!product.stock_status && (
                        <div className={styles.line}></div>
                    )}
                    <span
                        className={classNames(
                            styles.status,
                            styles[product.stock_status]
                        )}
                    >
                        In Stock
                    </span>
                </div>
                <div className={styles.actionsWrapper}>
                    <div className={styles.actionCounter}>
                        <Counter
                            limitPerOrder={product.limit_per_order}
                            quantity={quantity}
                            decreaseQuantity={decreaseQuantity}
                            increaseQuantity={increaseQuantity}
                        />
                        {product.limit_per_order && <span className={styles.orderLimit}>- limited to 1 per order</span>}
                    </div>
                    <div className={styles.actionBlock}>
                        {(product.login_form || product.customisation_form) &&
                            !isModalOpen && (
                                <div
                                    onClick={() => handleEdit(product.id)}
                                    className={styles.actionItem}
                                >
                                    <img alt="edit icon" src={editIcon}/>
                                    <span className={styles.actionText}>
                                        Edit
                                    </span>
                                </div>
                            )}
                        <div
                            onClick={handleDelete}
                            className={styles.actionItem}
                        >
                            <img alt="delete icon" src={deleteIcon}/>
                            <span className={styles.actionText}>Delete</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};
