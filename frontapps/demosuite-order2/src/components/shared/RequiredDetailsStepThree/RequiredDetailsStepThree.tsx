import { useContext, useEffect, useState } from "react";

import { Button } from "@/components/ui";
// import { Button, InputField, Switch } from "@/components/ui";

import { useAppDispatch, useAppSelector } from "@/store/hooks";
import {
    setActiveStep,
    setStepData,
} from "@/store/slices/checkoutOrder/checkoutOrder.slice";

import ThemeContext from "@/providers/ThemeProvider/ThemeProvider";

import { ArrowForEditing } from "@/components/ui/Icons/ArrowForEditing";

import { DARK_THEME, LIGHT_THEME } from "@/common/consts/theme.const";

// import masterCard from "@/assets/masterCard.svg";
// import cardForInput from "@/assets/cardForInput.svg";
// import additionalInfo from "@/assets/additionalInfo.svg";
import iceNox from "@/assets/iceNox.png";

// import useFormValidationThirdStep from "./hooks/useValidateStepThree";

import styles from "./RequiredDetailsStepThree.module.css";
import {
    PaymentMethod,
} from "@/store/slices/checkoutOrder/checkoutOrder.types";
import { fetchPaymentMethods } from "@/api/paymentMethods";
import { Loader } from "@/components/ui/Loader/Loader";

export const RequiredDetailsStepThree = () => {
    const dispatch = useAppDispatch();
    const {theme} = useContext(ThemeContext);
    const {steps} = useAppSelector((state) => state.checkoutOrders);
    // const initialFormState = {
    //   cardNumber: "",
    //   nameOnCard: "",
    //   securityCode: "",
    //   expirationDate: "",
    // };
    const [selectedMethod, setSelectedMethod] = useState<PaymentMethod | null>(
        null
    );
    const [paymentMethods, setPaymentMethods] = useState<PaymentMethod[]>([]);
    const [errors, setErrors] = useState<string>("");
    const [isLoading, setIsLoading] = useState(true);
    // const [isSwitchOn, setIsSwitchOn] = useState(false);

    useEffect(() => {
        const loadPaymentMethods = async () => {
            setIsLoading(true);
            try {
                const methods = await fetchPaymentMethods();
                setPaymentMethods(methods);
                if (!selectedMethod && steps[3]?.paymentMethod) {
                    setSelectedMethod(steps[3].paymentMethod);
                } else if (!selectedMethod) {
                    setSelectedMethod(methods[0]);
                }
            } catch (error) {
                setErrors("Failed to load payment methods");
            } finally {
                setIsLoading(false);
            }
        };

        loadPaymentMethods();
    }, []);

    // const { formData, handleSubmit, handleSetFormData } =
    //   useFormValidationThirdStep(initialFormState);

    const handleSelectMethod = (method: PaymentMethod) => {
        setSelectedMethod(method);
    };

    // const handleSwitchChange = () => {
    //     setIsSwitchOn((prev) => !prev);
    // };

    const handleSave = (e: React.FormEvent) => {
        e.preventDefault();

        if (selectedMethod) {
            dispatch(
                setStepData({
                    step: 3,
                    data: {
                        // ...formData,
                        paymentMethod: selectedMethod,
                        // isfuturePurchases: isSwitchOn,
                    },
                })
            );
        }
        dispatch(setActiveStep(4));

        // if (handleSubmit()) {
        //   dispatch(
        //     setStepData({
        //       step: 3,
        //       data: {
        //         ...formData,
        //         paymentMethod: selectedMethod,
        //         isfuturePurchases: isSwitchOn,
        //       },
        //     })
        //   );
        //   dispatch(setActiveStep(4));
        // }
    };

    useEffect(() => {
        if (steps[3]) {
            // setIsSwitchOn(steps[3].isfuturePurchases);
            setSelectedMethod(steps[3].paymentMethod);
            // handleSetFormData(steps[3]);
        }
    }, [steps]);

    const root = document.documentElement;
    const accentColor = getComputedStyle(root).getPropertyValue('--accent-color').trim();

    if (isLoading) {
        return <Loader small/>
    }

    return (
        <form onSubmit={handleSave} className={styles.wrapper}>
            <div className={styles.paymentMethods}>
                {!errors && (
                    <>
                        <div className={styles.methods}>
                            {paymentMethods.map((method) => (
                                <div
                                    key={method.id}
                                    className={`${styles.methodCard} ${
                                        selectedMethod?.id === method.id
                                            ? styles.selected
                                            : ""
                                    }`}
                                    onClick={() => handleSelectMethod(method)}
                                >
                                    {method[theme === DARK_THEME ? 'dark_image_path' : 'light_image_path'] ? (
                                        <>
                                            <img
                                                className={styles.paymentMethodIcon}
                                                alt="payment method logo"
                                                src={theme === DARK_THEME ? method['dark_image_path'] as string : method['light_image_path'] as string}
                                            />
                                        </>
                                    ) : (
                                        <p>{method.name}</p>
                                    )}
                                </div>
                            ))}
                        </div>
                        {paymentMethods.length > 4 && (
                            <div className={styles.expandWrapper}>
                                <div className={styles.expandButton}>
                                    Expand{" "}
                                    <ArrowForEditing
                                        color={
                                            theme === LIGHT_THEME
                                                ? accentColor
                                                : "#9ea5ad"
                                        }
                                    />
                                </div>
                            </div>
                        )}
                    </>
                )}
                {errors && <div>{errors}</div>}
            </div>

            <div className={styles.formContainer}>
                {/* <InputField
          className={styles.cardNumber}
          label="Card number"
          value={formData.cardNumber}
          onChange={handleChange}
          placeholder="1234 1234 1234 1234"
          name="cardNumber"
          errorMessage={errors.cardNumber}
        >
          <div className={styles.masterCard}>
            <img src={masterCard} alt="master card" />
          </div>
          <div className={styles.cardIcon}>
            <img src={cardForInput} alt="card icon" />
          </div>
        </InputField>

        <InputField
          label="Name on Card"
          value={formData.nameOnCard}
          onChange={handleChange}
          placeholder="Your name on card"
          name="nameOnCard"
          errorMessage={errors.nameOnCard}
        />

        <div className={styles.flexBlock}>
          <InputField
            label="Expiration Date"
            value={formData.expirationDate}
            onChange={handleChange}
            placeholder="MM/YYYY"
            name="expirationDate"
            errorMessage={errors.expirationDate}
          />
          <InputField
            className={styles.additionalInfoInput}
            label="Security Code"
            value={formData.securityCode}
            onChange={handleChange}
            placeholder="Your security code"
            name="securityCode"
            errorMessage={errors.securityCode}
          >
            <div className={styles.additionalInfoIcon}>
              <img src={additionalInfo} alt="Security Code" />
            </div>
          </InputField>
        </div> */}

                <div className={styles.paymentBlock}>
                    <div className={styles.poweredBy}>
                        <img
                            src={iceNox}
                            alt="IceNox"
                            className={styles.iceNox}
                        />
                        <span>
                            Powered by <strong>IceNox Pay</strong>
                        </span>
                    </div>
                    {/* <div className={styles.saveForFuture}>
                        <span>Save for future purchases</span>
                        <Switch
                            checked={isSwitchOn}
                            onChange={handleSwitchChange}
                        />
                    </div> */}
                </div>
            </div>

            <div className={styles.wrapperButton}>
                <Button type="submit" className={styles.button}>
                    Save changes
                </Button>
            </div>
        </form>
    );
};
