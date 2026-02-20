import { useState } from "react";

import { StepOneData } from "@/store/slices/checkoutOrder/checkoutOrder.types";
import { useAppDispatch } from "@/store/hooks";
import { setCitiesByCountry } from "@/store/slices/checkoutOrder/checkoutOrder.slice";
import { postcodeValidator, postcodeValidatorExistsForCountry } from 'postcode-validator';

export type TFormDataFirstStep = StepOneData;

interface FormErrors {
    firstName?: string;
    lastName?: string;
    email?: string;
    country?: string;
    address?: string;
    postalCode?: string;
    city?: string;
}

const useFormValidation = (initialState: TFormDataFirstStep) => {
    const [formData, setFormData] = useState<TFormDataFirstStep>(initialState);
    const [errors, setErrors] = useState<FormErrors>({});
    const [isSubmitted, setIsSubmitted] = useState(false);
    const dispatch = useAppDispatch();

    const validateEmail = (email: string) => {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    };

    const validatePostalCode = (
        postalCode: string,
        countryCode: string
    ): string | null => {
        if (!postalCode) {
            return "Postal code is required";
        }

        const postalCodeRegex = /^[A-Za-z0-9\s-]{5,10}$/;


        if (!postalCodeRegex.test(postalCode)) {
            return "Postal code is not valid";
        }

        if (postcodeValidatorExistsForCountry(countryCode) && !postcodeValidator(postalCode, countryCode)) {
            return "Invalid postal code for the selected country";
        }

        return null
    };

    const validateFieldSynchronously = (
        name: string,
        value: string
    ): string => {
        let error = "";

        switch (name) {
            case "firstName":
                if (!value) error = "First name is required";
                break;
            case "lastName":
                if (!value) error = "Last name is required";
                break;
            case "email":
                if (!value) {
                    error = "Email is required";
                } else if (!validateEmail(value)) {
                    error = "Email is not valid";
                }
                break;
            case "country":
                if (!value) error = "Country is required";
                break;
            case "address":
                if (!value) error = "Address is required";
                break;
            case "city":
                if (!value) error = "City is required";
                break;
            default:
                break;
        }

        return error;
    };

    const validateField = async (name: string, value: string) => {
        let error = "";

        switch (name) {
            case "postalCode":
                if (!formData.country) {
                    error = "Please select a country first";
                } else {
                    error =
                        (await validatePostalCode(value, formData.country)) ??
                        "";
                }
                break;
            default:
                error = validateFieldSynchronously(name, value);
                break;
        }

        setErrors((prevErrors) => ({
            ...prevErrors,
            [name]: error,
        }));

        return error;
    };

    const handleChange = async (e: React.ChangeEvent<HTMLInputElement>) => {
        const {name, value} = e.target;

        setFormData((prevData) => ({
            ...prevData,
            [name]: value,
        }));

        if (isSubmitted) {
            const fieldError = await validateField(name, value);
            setErrors((prevErrors) => ({
                ...prevErrors,
                [name]: fieldError,
            }));
        }
    };

    const handleSelectChange = async (value: string | number, name: string) => {
        if (name === "country") {
            dispatch(setCitiesByCountry([]));
        }

        setFormData((prevData) => ({
            ...prevData,
            [name]: value.toString(),
        }));

        if (isSubmitted) {
            const fieldError = await validateField(name, value.toString());
            setErrors((prevErrors) => ({
                ...prevErrors,
                [name]: fieldError,
            }));
        }
    };

    const handleSetFormData = (data: TFormDataFirstStep) => {
        setFormData(data);
    };

    const handleSubmit = async () => {
        setIsSubmitted(true);

        const newErrors: FormErrors = {};

        for (const key in formData) {
            const error = await validateField(
                key,
                formData[key as keyof TFormDataFirstStep]
            );
            if (error) newErrors[key as keyof FormErrors] = error;
        }

        setErrors(newErrors);
        return Object.keys(newErrors).length === 0;
    };

    return {
        formData,
        errors,
        handleChange,
        handleSelectChange,
        handleSubmit,
        handleSetFormData,
    };
};

export default useFormValidation;
