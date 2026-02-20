import { useContext, useEffect, useState } from "react";
import ThemeContext from "@/providers/ThemeProvider/ThemeProvider";
import { InvoiceDocument } from "@/components/ui/Icons/InvoiceDocument";
import { DARK_THEME } from "@/common/consts/theme.const";
import { useAppDispatch, useAppSelector } from "@/store/hooks";
import styles from "./OrderTracking.module.css";
import { useNavigate, useParams } from "react-router-dom";
import {
    confirmPayment,
    getTrackOrderDetails,
    requestCancelation,
} from "@/store/slices/orderTracking/orderTracking.thunk";
import { PaymentSuccess } from "../PaymentSuccess/PaymentSuccess";
import { Button } from "@/components/ui";
import { format } from "date-fns";
import { PageLoader } from "@/components/ui/PageLoader/PageLoader";
import { ChatContainer } from "@components/shared";
import { capitalize } from "lodash";
import { updateTrackOrderDetails } from "@store/slices/orderTracking/orderTracking.slice.ts";
import { toast } from "react-toastify";
import echo from "@/echo.ts";
import { NotFound } from "../NotFound/NotFound";
import { handleBrandSetup } from "@/utils/brandUtils";
import { formatPrice } from "@/utils/formatPrice";

export const OrderTracking = ({ isModal }: { isModal?: boolean }) => {
    const { theme } = useContext(ThemeContext);
    const { trackOrderDetails: orderDetails } = useAppSelector(
        (state) => state.orderTracking
    );

    const { currentBrand, brandApi } = useAppSelector((state) => state.brand);
    const currency = useAppSelector((state) => state.currency);
    const dispatch = useAppDispatch();
    const { hash } = useParams();
    const [error, setError] = useState("");
    const navigate = useNavigate();
    const [isChatOpen, setIsChatOpen] = useState(false);
    const [isMobile, setIsMobile] = useState(window.innerWidth <= 1024);
    const [preparedOptions, setPreparedOptions] = useState<TProductOptionWithItems[][]>([]);

    useEffect(() => {
        const handleResize = () => {
            setIsMobile(window.innerWidth <= 1024);
        };

        window.addEventListener("resize", handleResize);
        return () => {
            window.removeEventListener("resize", handleResize);
        };
    }, []);

    const justPlaced =
        new URLSearchParams(window.location.search).get("justPlaced") ===
        "true";

    const productIdHash = hash;

    const isoDate = orderDetails?.ordered_at;
    const formattedDate = isoDate
        ? format(new Date(isoDate), "MMMM d, yyyy")
        : "-";

    const isCustomBlock = orderDetails?.products.some(
        (product) => product.product_options
    );

    useEffect(() => {
        if (isCustomBlock) {
            setPreparedOptions(() => {
                const products = orderDetails?.products.filter(
                    (product) => !!product.product_options.length
                );
                return products?.map((prod) => prepareItems(prod.product_options)) || [];
            });
        }
    }, [orderDetails, isCustomBlock]);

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

    useEffect(() => {
        if (orderDetails) {
            const channel = echo
                .channel(`order-status.${orderDetails.id}`)
                .listen(
                    ".order-status.updated",
                    (res: {
                        status: string;
                        payment: any;
                        can_request_cancellation: boolean;
                    }) => {
                        const newPaymentStatus = capitalize(res.payment.status);
                        dispatch(
                            updateTrackOrderDetails({
                                status: res.status,
                                paymentStatus: newPaymentStatus,
                                can_request_cancellation:
                                    res.can_request_cancellation,
                            })
                        );

                        toast.info(`Order status changed to ${res.status}`);
                    }
                );
            return () => {
                channel.stopListening(`order-status.${orderDetails.id}`);
            };
        }
    }, []);

    useEffect(() => {
        if (productIdHash && justPlaced) {
            dispatch(confirmPayment({ hash: productIdHash }));
        }
    }, [justPlaced, productIdHash, dispatch]);

    useEffect(() => {
        if (productIdHash) {
            dispatch(
                getTrackOrderDetails({
                    hash: productIdHash,
                })
            )
                .unwrap()
                .catch(() =>
                    setError(
                        "We couldn't find an order with the specified hash. Please check the details and try again."
                    )
                );
        }
    }, [productIdHash, dispatch]);

    //setup currentBrand if it is missing
    useEffect(() => {
        if (!currentBrand) {
            handleBrandSetup(currentBrand, dispatch, brandApi);
        }
    }, []);

    const handleRequestCancellation = async () => {
        if (productIdHash) {
            dispatch(
                requestCancelation({
                    onSuccess: () => {},
                    onError: (e) => {
                        console.error("Error requesting cancellation:", e);
                        alert("Failed to request cancellation.");
                    },
                    hash: productIdHash,
                })
            );
        }
    };

    const isActionButtons =
        orderDetails?.invoice_id || orderDetails?.can_request_cancellation;

    if (error && isModal) {
        return null;
    }

    if (error) {
        const handleButton = () => navigate("/order-tracking");
        return (
            <NotFound
                title="Order not found"
                description={error}
                btnTitle="Try again"
                handleButton={handleButton}
            />
        );
    }

    if (!orderDetails) {
        if (isModal) {
            return null;
        } else {
            return <PageLoader />;
        }
    }

    if (!justPlaced && isModal) {
        return null;
    }

    if (justPlaced) {
        return <PaymentSuccess isModalOpen={isModal} />;
    }

    return (
        <div className={styles.container}>
            <div className={styles.firstBlock}>
                <div className={styles.mainBlock}>
                    <div className={styles.wrapper}>
                        <div className={styles.blockInfo}>
                            <h1 className={styles.blockTitle}>
                                Personal Information
                            </h1>
                            <div className={styles.generalData}>
                                <div className={styles.generalDataItem}>
                                    <p className={styles.dataTitle}>Name</p>
                                    <p
                                        className={`${styles.dataValue} ${styles.userName}`}
                                    >
                                        {orderDetails.customer.first_name}{" "}
                                        {orderDetails.customer.last_name}
                                    </p>
                                </div>
                                <div className={styles.generalDataItem}>
                                    <p className={styles.dataTitle}>
                                        E-mail address
                                    </p>
                                    <p className={styles.dataValue}>
                                        {orderDetails.customer.email}
                                    </p>
                                </div>
                                <div className={styles.generalDataItem}>
                                    <p className={styles.dataTitle}>Country</p>
                                    <p className={styles.dataValue}>
                                        {orderDetails.country.flag}{" "}
                                        {orderDetails.country.name}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div className={styles.line}></div>

                        <div className={styles.blockInfo}>
                            <h1 className={styles.blockTitle}>Order Summary</h1>
                            <div className={styles.generalData}>
                                <div className={styles.generalDataItem}>
                                    <p className={styles.dataTitle}>
                                        Order number
                                    </p>
                                    <p className={styles.dataValue}>
                                        {orderDetails.order_id}
                                    </p>
                                </div>
                                <div className={styles.generalDataItem}>
                                    <p className={styles.dataTitle}>Date</p>
                                    <p className={styles.dataValue}>
                                        {formattedDate}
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
                                <div className={styles.generalDataItem}>
                                    <p className={styles.dataTitle}>Total</p>
                                    <p className={styles.dataValue}>
                                        {formatPrice(orderDetails.total, currency)}
                                    </p>
                                </div>
                                <div className={styles.generalDataItem}>
                                    <p className={styles.dataTitle}>
                                        Payment Status
                                    </p>
                                    <span className={styles.orderStatus}>
                                        {orderDetails.paymentStatus}
                                    </span>
                                </div>
                                <div className={styles.generalDataItem}>
                                    <p className={styles.dataTitle}>
                                        Order status
                                    </p>
                                    <span className={styles.orderStatus}>
                                        {orderDetails.status}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {isCustomBlock && (
                            <>
                                <div className={styles.blockInfo}>
                                    <h1 className={styles.blockTitle}>
                                        Customization summary
                                    </h1>
                                    <div className={styles.addOns}>
                                        {!!preparedOptions.length && preparedOptions.map(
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
                            </>
                        )}

                        <div className={styles.line}></div>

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
                                                    {product.name}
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
                                    {+orderDetails.discount > 0 && (
                                        <tr>
                                            <td>
                                                {`${(
                                                    (orderDetails.discount /
                                                        orderDetails.subtotal) *
                                                    100
                                                ).toFixed(2)}%`}{" "}
                                                Discount:
                                            </td>
                                            <td className={styles.green}>
                                                - {formatPrice(+orderDetails.discount, currency)}
                                            </td>
                                        </tr>
                                    )}
                                    {orderDetails.tax != null && (
                                        <tr>
                                            <td>
                                                {orderDetails.country.code} (
                                                {orderDetails.country.tax}%)
                                                TAX:
                                            </td>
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
                                        <td>
                                            {orderDetails.eta}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Payment Method:</td>
                                        <td>
                                            {orderDetails.paymentMethod}
                                        </td>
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
                {isActionButtons && (
                    <div className={styles.actionButton}>
                        {orderDetails.invoice_id && (
                            <Button
                                className={styles.invoiceButton}
                            >
                                <a
                                    href={`${
                                        import.meta.env.VITE_API_BASE_URL
                                    }/invoices/${
                                        orderDetails.invoice_id
                                    }/download`}
                                >
                                    <InvoiceDocument
                                        color={
                                            theme === DARK_THEME
                                                ? "#9ea5ad"
                                                : "#ffffff"
                                        }
                                    />
                                    Download Invoice
                                </a>
                            </Button>
                        )}
                        {orderDetails.can_request_cancellation && (
                            <Button
                                className={styles.cancellationButton}
                                onClick={handleRequestCancellation}
                            >
                                Request Cancellation
                            </Button>
                        )}
                    </div>
                )}
            </div>
            {isMobile && !isChatOpen && (
                <button
                    onClick={() => setIsChatOpen((prev) => !prev)}
                    className={styles.chatButton}
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="32"
                        height="32"
                        viewBox="0 0 16 16"
                        className={styles.chatBtnIcon}
                    >
                        <path
                            fill="currentColor"
                            d="M16 2a2 2 0 0 0-2-2H2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h9.586a1 1 0 0 1 .707.293l2.853 2.853a.5.5 0 0 0 .854-.353zM5 6a1 1 0 1 1-2 0a1 1 0 0 1 2 0m4 0a1 1 0 1 1-2 0a1 1 0 0 1 2 0m3 1a1 1 0 1 1 0-2a1 1 0 0 1 0 2"
                        />
                    </svg>
                </button>
            )}

            {isMobile && isChatOpen && (
                <div className={styles.absoluteChat}>
                    <ChatContainer
                        orderDetails={orderDetails}
                        isMobile={true}
                        onClose={() => setIsChatOpen(false)}
                    />
                </div>
            )}

            {!isMobile && orderDetails?.id && (
                <ChatContainer orderDetails={orderDetails} />
            )}
        </div>
    );
};
