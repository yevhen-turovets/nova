import { useEffect } from "react";

import { Button, InputField, SelectField } from "@/components/ui";

import {
    setActiveStep,
    setCitiesByCountry,
    setStepData,
} from "@/store/slices/checkoutOrder/checkoutOrder.slice";
import { StepOneData } from "@/store/slices/checkoutOrder/checkoutOrder.types";

import { useAppDispatch, useAppSelector } from "@/store/hooks";

import useFormValidation from "./hooks/useFormValidation";

import styles from "./RequiredDetailsStepOne.module.css";
import {
    getCitiesBySearchThunk,
    getCitiesThunk,
    getCountriesThunk,
} from "@/store/slices/checkoutOrder/checkoutOrder.thunk";
import { useIsMobile } from "@/hooks";

export const RequiredDetailsStepOne = () => {
    const { steps, countries, citiesByCountry } = useAppSelector(
        (state) => state.checkoutOrders
    );
    const { countryValue } = useAppSelector(
        (state) => state.cart
    );
    const isMobile = useIsMobile(768);

    const dispatch = useAppDispatch();

    const initialState: StepOneData = {
        firstName: "",
        lastName: "",
        email: "",
        country: "",
        address: "",
        postalCode: "",
        city: "",
    };

    const {
        formData,
        errors,
        handleChange,
        handleSelectChange,
        handleSubmit,
        handleSetFormData,
    } = useFormValidation(initialState);

    useEffect(() => {
        if (countries && countries.length === 0) {
            dispatch(getCountriesThunk());
        }
    }, [countries, dispatch]);

    useEffect(() => {
        if (countryValue) {
            handleSelectChange(countryValue, "country");
        }
    }, []);

    useEffect(() => {
        if (formData.country === "") {
            dispatch(setCitiesByCountry([]));
        }
    }, [formData.country, dispatch]);

    useEffect(() => {
        if (formData.country) {
            dispatch(
                getCitiesThunk({
                    countryCode: formData.country,
                })
            );
        }
    }, [formData.country, dispatch]);

    const handleSearchCity = (query: string) => {
        if (formData.country) {
            dispatch(
                getCitiesBySearchThunk({
                    countryCode: formData.country,
                    query: query,
                })
            );
        }
    };

    const checkStepsAndNavigate = () => {
        if (!steps[2]) {
            dispatch(setActiveStep(2));
        } else if (!steps[3]) {
            dispatch(setActiveStep(3));
        } else {
            dispatch(setActiveStep(4));
        }
    };

    const onSubmit = async (e: React.FormEvent) => {
        e.preventDefault();

        const isValid = await handleSubmit();

        if (isValid) {
            dispatch(setStepData({ step: 1, data: { ...formData } }));
            checkStepsAndNavigate();
        }
    };

    useEffect(() => {
        if (steps[1] && !formData.firstName) {
            handleSetFormData(steps[1]);
        }
    }, [steps, handleSetFormData, formData.firstName]);

    return (
        <form onSubmit={onSubmit} className={styles.form}>
            <InputField
                label="E-Mail Address"
                value={formData.email}
                onChange={handleChange}
                placeholder="Your e-mail address"
                name="email"
                errorMessage={errors.email}
            />
            <div className={styles.flexBlock}>
                <InputField
                    label="First name"
                    value={formData.firstName}
                    onChange={handleChange}
                    placeholder="Your first name"
                    name="firstName"
                    errorMessage={errors.firstName}
                />
                <InputField
                    label="Last name"
                    value={formData.lastName}
                    onChange={handleChange}
                    placeholder="Your last name"
                    name="lastName"
                    errorMessage={errors.lastName}
                />
            </div>
            <SelectField
                label="Country or region"
                options={countries}
                placeholder="Select your country or region"
                value={formData.country}
                onChange={handleSelectChange}
                className={styles.selectField}
                name="country"
                searchable
                errorMessage={errors.country}
            />
            <InputField
                label="Address"
                value={formData.address}
                onChange={handleChange}
                placeholder="Your address"
                name="address"
                errorMessage={errors.address}
            />
            <div className={styles.flexBlock}>
                <InputField
                    label="Post Code"
                    value={formData.postalCode}
                    onChange={handleChange}
                    placeholder="Your post code"
                    name="postalCode"
                    errorMessage={errors.postalCode}
                />
                <SelectField
                    name="city"
                    label="City"
                    options={citiesByCountry}
                    placeholder="Select your city"
                    value={formData.city}
                    onChange={handleSelectChange}
                    className={styles.selectField}
                    errorMessage={errors.city}
                    searchable
                    handleSearchCity={handleSearchCity}
                />
            </div>
            <Button type="submit" className={styles.button} sticky={isMobile}>
                Save changes
            </Button>
        </form>
    );
};
