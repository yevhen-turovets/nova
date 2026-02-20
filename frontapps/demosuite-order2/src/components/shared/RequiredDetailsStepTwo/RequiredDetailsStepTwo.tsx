import { useEffect, useState } from "react";

import { Button } from "@/components/ui";

import {
    setActiveStep,
    setStepData,
} from "@/store/slices/checkoutOrder/checkoutOrder.slice";
import { StepTwoData } from "@/store/slices/checkoutOrder/checkoutOrder.types";

import { useAppDispatch, useAppSelector } from "@/store/hooks";

import styles from "./RequiredDetailsStepTwo.module.css";
import { fetchDeliveryMethods } from "@/api/deliveryMethods";
import { Loader } from "@/components/ui/Loader/Loader";
import { formatPrice } from "@/utils/formatPrice";

export const RequiredDetailsStepTwo = () => {
    const { steps } = useAppSelector((state) => state.checkoutOrders);
    const currency = useAppSelector((state) => state.currency);

    const [deliveryMethods, setDeliveryMethods] = useState<StepTwoData[]>([]);
    const [selectedMethod, setSelectedMethod] = useState<StepTwoData | null>(
        null
    );
    const [errors, setErrors] = useState<string>("");
    const [isLoading, setIsLoading] = useState(true);
    const dispatch = useAppDispatch();

    useEffect(() => {
        const loadDeliveryMethods = async () => {
            setIsLoading(true);
            try {
                const methods = await fetchDeliveryMethods();
                setDeliveryMethods(methods);

                if (!selectedMethod && steps[2]) {
                    setSelectedMethod(steps[2]);
                } else if (!selectedMethod) {
                    setSelectedMethod(methods[0]);
                }
            } catch (error) {
                setErrors("Failed to load delivery methods");
            } finally {
                setIsLoading(false);
            }
        };

        loadDeliveryMethods();
    }, []);

    const handleSelectMethod = (data: StepTwoData) => {
        setSelectedMethod(data);
    };

    const checkStepsAndNavigate = () => {
        if (!steps[3]) {
            dispatch(setActiveStep(3));
        } else {
            dispatch(setActiveStep(4));
        }
    };

    const handleSave = () => {
        if (selectedMethod) {
            const selectedDelivery = deliveryMethods.find(
                (method) => method.id === selectedMethod.id
            );
            if (selectedDelivery) {
                checkStepsAndNavigate();
                dispatch(
                    setStepData({ step: 2, data: { ...selectedDelivery } })
                );
            }
        } else {
            console.error("Selected method is null");
        }
    };

    useEffect(() => {
        if (steps[2]) {
            setSelectedMethod(steps[2]);
        }
    }, [steps]);

    if (isLoading) {
        return <Loader small />;
    }

    return (
        <div className={styles.wrapper}>
            <div className={styles.deliveryMethods}>
                {!errors &&
                    deliveryMethods.map((method) => (
                        <div
                            key={method.id}
                            className={`${styles.deliveryMethodCard} ${
                                selectedMethod &&
                                selectedMethod.id === method.id
                                    ? styles.selected
                                    : ""
                            }`}
                            onClick={() => handleSelectMethod(method)}
                        >
                            <div className={styles.methodInfo}>
                                <span className={styles.methodTitle}>
                                    {method.title}
                                </span>
                                <p className={styles.methodTimes}>
                                    {method.description}
                                </p>
                            </div>
                            <div className={styles.methodPrice}>
                                {formatPrice(method.price, currency)}
                            </div>
                            {selectedMethod &&
                                selectedMethod.id === method.id && (
                                    <span
                                        className={styles.radioSelected}
                                    ></span>
                                )}
                        </div>
                    ))}
                {errors && <div>{errors}</div>}
            </div>
            <div className={styles.wrapperButton}>
                <Button
                    onClick={handleSave}
                    type="submit"
                    className={styles.button}
                >
                    Save changes
                </Button>
            </div>
        </div>
    );
};
