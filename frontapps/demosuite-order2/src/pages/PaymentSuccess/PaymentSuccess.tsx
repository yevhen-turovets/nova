import successful from "@/assets/successful.svg";
import { Button } from "@/components/ui";
import { continueShopping } from "@/utils/navigationUtils";
import styles from "./PaymentSuccess.module.css";
import { useAppSelector } from "@/store/hooks";
import classNames from "classnames";
import { PageLoader } from "@/components/ui/PageLoader/PageLoader";
import PaymentSuccessWrapper from "./components/PaymentSuccessWrapper/PaymentSuccessWrapper";
import { useEffect, useState } from "react";
import { formatPrice } from "@/utils/formatPrice";

export const PaymentSuccess = ({ isModalOpen }: { isModalOpen?: boolean }) => {
    const { orderDetails } = useAppSelector((state) => state.checkoutOrders);
    const [preparedOptions, setPreparedOptions] = useState<TProductOptionWithItems[][]>([]);
    const currency = useAppSelector((state) => state.currency);

    const isCustomBlock = orderDetails?.products.some(
        (product) => product.productOption
    );

    useEffect(() => {
        if (isCustomBlock) {
            setPreparedOptions(() => {
                const products = orderDetails?.products.filter(
                    (product) => !!product.productOption.length
                );
                return products.map((prod) => prepareItems(prod.productOption));
            });
        }
    }, [isCustomBlock, orderDetails]);

    const prepareItems = (arr: TProductOption[]) => {
        const outputArray: TProductOptionWithItems[] = [];

        if (!arr || arr.length === 0) return outputArray;

        for (const item of arr) {
            if (item.field && outputArray.some((i) => i.field === item.field)) {
                continue;
            }

            if (
                item.field &&
                arr.filter((i) => i.field === item.field).length > 1
            ) {
                const newObject = {
                    field: item.field,
                    items: arr
                        .filter((i) => i.field === item.field)
                        .map((i) => ({ label: i.label, price: i.price || 0 })),
                };
                outputArray.push(newObject);
            } else {
                outputArray.push(item);
            }
        }

        return outputArray;
    };

    const today = new Date().toLocaleDateString("en-US", {
        year: "numeric",
        month: "long",
        day: "numeric",
    });

    if (!orderDetails) {
        return <PageLoader />;
    }

    return (
        <PaymentSuccessWrapper isModalOpen={isModalOpen}>
            <div
                className={classNames(styles.wrapper, {
                    [styles.wrapperModal]: isModalOpen,
                })}
            >
                <div className={styles.container}>
                    <div className={styles.successContainer}>
                        <img
                            className={styles.successImg}
                            src={successful}
                            alt="successful payment"
                        />
                        <h1 className={styles.title}>
                            Thank You for Your Order!
                        </h1>
                        <p className={styles.sutTitle}>
                            Thank you. Your order has been received
                        </p>
                        <Button
                            onClick={continueShopping}
                            className={styles.continueBtn}
                        >
                            Continue Shopping
                        </Button>
                    </div>

                    <div className={styles.line}></div>

                    <div className={styles.blockInfo}>
                        <h1 className={styles.blockTitle}>Order Summary</h1>
                        <div className={styles.generalData}>
                            <div className={styles.generalColomn}>
                                <div className={styles.generalDataItem}>
                                    <p className={styles.dataTitle}>
                                        Order number
                                    </p>
                                    <p className={styles.dataValue}>
                                        {orderDetails.orderId}
                                    </p>
                                </div>
                                <div className={styles.generalDataItem}>
                                    <p className={styles.dataTitle}>
                                        Payment method
                                    </p>
                                    <p className={styles.dataValue}>
                                        {orderDetails.paymentMethod}
                                    </p>
                                </div>
                            </div>

                            <div className={styles.generalColomn}>
                                <div className={styles.generalDataItem}>
                                    <p className={styles.dataTitle}>Date</p>
                                    <p className={styles.dataValue}>
                                        {orderDetails.date || today}
                                    </p>
                                </div>

                                <div className={styles.generalDataItem}>
                                    <p className={styles.dataTitle}>Total</p>
                                    <p className={styles.dataValue}>
                                        {formatPrice(orderDetails.total, currency)}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className={styles.line}></div>

                    {isCustomBlock && (
                        <>
                            <div className={styles.blockInfo}>
                                <h1 className={styles.blockTitle}>
                                    Customization summary
                                </h1>
                                <div className={styles.addOns}>
                                    {!!preparedOptions.length &&
                                        preparedOptions.map(
                                            (productOptions, i) => (
                                                <div
                                                    key={i}
                                                    className={styles.addOnsBlock}
                                                >
                                                    {productOptions.map(
                                                        (option, j) => (
                                                            <div key={j} className={styles.addOnsField}>
                                                                <div>
                                                                    {option?.field}:
                                                                </div>
                                                                <div className={styles.addOnsItems}>
                                                                    {option?.items ? (
                                                                        option.items.map((item) => (
                                                                            <div key={item.label} className={styles.addOnsInfo}>
                                                                                <div className={styles.addOnsOptions}>
                                                                                    {item?.label}
                                                                                </div>
                                                                                <div className={`${styles.addOnsPrice} ${styles.green}`}>
                                                                                    {item.amount
                                                                                    ? `(x)${item.amount}`
                                                                                    : item.price !== undefined
                                                                                    && (item.price < 0 ? `- ${formatPrice(Math.abs(+item.price), currency)}` : `+ ${formatPrice(item.price, currency)}`)}
                                                                                </div>
                                                                            </div>
                                                                        ))
                                                                    ) : (
                                                                        <div className={styles.addOnsInfo}>
                                                                            <div className={styles.addOnsOptions}>
                                                                                {option?.label}
                                                                            </div>
                                                                            <div className={`${styles.addOnsPrice} ${styles.green}`}>
                                                                                {option.amount
                                                                                ? `(x)${option.amount}`
                                                                                : option.price !== undefined
                                                                                && (option.price <0 ? `- ${formatPrice(Math.abs(+option.price), currency)}` : `+ ${formatPrice(option.price, currency)}`)}
                                                                            </div>
                                                                        </div>
                                                                    )}
                                                                </div>
                                                            </div>
                                                        )
                                                    )}
                                                </div>
                                            )
                                        )}
                                </div>
                            </div>

                            <div className={styles.line}></div>
                        </>
                    )}

                    <div className={styles.blockInfo}>
                        <h1 className={styles.blockTitle}>Order Details</h1>
                        <table className={styles.orderTable}>
                            <tbody>
                                {orderDetails?.products?.map(
                                    (
                                        product: {
                                            quantity: number;
                                            name: string;
                                            price: number;
                                        },
                                        index: number
                                    ) => (
                                        <tr key={index}>
                                            <td>
                                                x{product.quantity}{" "}
                                                <a href="#">{product.name}</a>
                                            </td>
                                            <td className={styles.green}>
                                                {formatPrice((product.price * product.quantity), currency)}
                                            </td>
                                        </tr>
                                    )
                                )}
                                <tr>
                                    <td>Subtotal:</td>
                                    <td className={styles.green}>
                                        {formatPrice(orderDetails.subtotal, currency)}
                                    </td>
                                </tr>
                                {!!orderDetails.discount && (
                                    <tr>
                                        <td>
                                            {`${
                                                (orderDetails.discount /
                                                    orderDetails.subtotal) *
                                                100
                                            }%`}{" "}
                                            Discount:
                                        </td>
                                        <td className={styles.green}>
                                            - {formatPrice(orderDetails.discount, currency)}
                                        </td>
                                    </tr>
                                )}
                                {orderDetails.tax != null && (
                                    <tr>
                                        <td>{orderDetails.countryTax} TAX:</td>
                                        <td className={styles.green}>
                                            {orderDetails.tax.toFixed(2) ===
                                            "0.00"
                                                ? `${formatPrice(orderDetails.tax, currency)}`
                                                : `+ ${formatPrice(orderDetails.tax, currency)}`}
                                        </td>
                                    </tr>
                                )}
                                <tr>
                                    <td>Shipping Fee:</td>
                                    <td className={styles.green}>
                                        + {formatPrice(orderDetails.shippingFee, currency)}
                                    </td>
                                </tr>
                                <tr>
                                    <td>ETA:</td>
                                    <td>{orderDetails.eta}</td>
                                </tr>
                                <tr>
                                    <td>Payment Method:</td>
                                    <td>{orderDetails.paymentMethod}</td>
                                </tr>
                                <tr>
                                    <td className={styles.totalTitle}>
                                        Total:
                                    </td>
                                    <td>
                                        <div className={styles.total}>
                                            <p className={styles.totalCurrency}>
                                                {currency.code}
                                            </p>
                                            <p className={styles.totalAmount}>
                                                {formatPrice(orderDetails.total, currency)}
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </PaymentSuccessWrapper>
    );
};
