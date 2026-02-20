import { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";

import { Button, InputField } from "@/components/ui";

import styles from "./OrderTrackingForm.module.css";
import { useAppDispatch, useAppSelector } from "@/store/hooks";
import { getOrderHashThunk } from "@/store/slices/orderTracking/orderTracking.thunk";
import { setOrderId } from "@/store/slices/orderTracking/orderTracking.slice";
import { handleBrandSetup } from "@/utils/brandUtils";

export const OrderTrackingForm = () => {
    const navigate = useNavigate();
    const dispatch = useAppDispatch();
    const { currentBrand, brandApi } = useAppSelector((state) => state.brand);

    //load the currentBrand if it is missing
    useEffect(() => {
        handleBrandSetup(currentBrand, dispatch, brandApi);
    }, []);

    const [formData, setFormData] = useState({
        orderID: "",
        email: "",
    });
    const [errors, setErrors] = useState({
        orderID: "",
        email: "",
    });

    const handleChange = (e: React.ChangeEvent<HTMLInputElement>) => {
        const { name, value } = e.target;
        setFormData((prevData) => ({
            ...prevData,
            [name]: value,
        }));
        if (name === "orderID" && value.trim()) {
            setErrors((prevErrors) => ({
                ...prevErrors,
                orderID: "",
            }));
        }
        if (name === "email") {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailRegex.test(value)) {
                setErrors((prevErrors) => ({
                    ...prevErrors,
                    email: "",
                }));
            }
        }
    };

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        const validationErrors = { orderID: "", email: "" };
        let hasErrors = false;

        if (!formData.orderID.trim()) {
            validationErrors.orderID = "Order ID is required";
            hasErrors = true;
        }
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!formData.email.trim()) {
            validationErrors.email = "Email is required";
            hasErrors = true;
        } else if (!emailRegex.test(formData.email)) {
            validationErrors.email = "Please enter a valid email address";
            hasErrors = true;
        }
        setErrors(validationErrors);

        if (!hasErrors) {
            dispatch(
                getOrderHashThunk({
                    onSuccess: (res) => {
                        dispatch(setOrderId(formData.orderID));
                        navigate(`/order-tracking/${res}`);
                    },
                    onError: (error) => {
                        console.error(
                            "Error fetching order tracking hash:",
                            error
                        );
                        setErrors((prevErrors) => ({
                            ...prevErrors,
                            orderID: "Failed to retrieve order tracking hash",
                        }));
                    },
                    email: formData.email,
                    orderId: formData.orderID,
                })
            );
        }
    };

    return (
        <div className={styles.wrapper}>
            <form className={styles.form} onSubmit={handleSubmit}>
                <h2 className={styles.title}>Order Tracking</h2>
                <p className={styles.description}>
                    To track your order, please enter your Order ID in the box
                    below and press the "Track" button.
                </p>
                <div className={styles.formContainer}>
                    <InputField
                        label="Order ID"
                        name="orderID"
                        value={formData.orderID}
                        onChange={handleChange}
                        placeholder="Find in your invoice"
                        errorMessage={errors.orderID}
                    />

                    <InputField
                        label="Billing Email"
                        name="email"
                        value={formData.email}
                        onChange={handleChange}
                        placeholder="you@examplebrand.com"
                        errorMessage={errors.email}
                    />
                    <Button type="submit">Track</Button>
                </div>
            </form>
        </div>
    );
};
