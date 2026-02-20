import { createSlice } from "@reduxjs/toolkit";

import {
    ChekcoutOrderStateType,
    City,
    Country,
    StepData,
    StepType,
    TOrderDetails,
} from "./checkoutOrder.types";
import {
    getCitiesBySearchThunk,
    getCitiesThunk,
    getCountriesThunk,
} from "./checkoutOrder.thunk";

const initialState: ChekcoutOrderStateType = {
    activeStep: 1,
    steps: {
        1: null,
        2: null,
        3: null,
        4: null,
    },
    orderDetails: {
        products: [
            {
                name: "",
                quantity: 1,
                price: 1000,
                customizationData: null,
                loginFormData: null,
                productOption: []
            },
        ],
        subtotal: 1000,
        discount: 200,
        tax: 200,
        countryTax: "UAE (20%)",
        shippingFee: 9,
        eta: "1-2 Hours",
        paymentMethod: "Card",
        total: 609,
        orderId: "#301-20183-718465",
        status: "Processing",
        message:
            "Your order could not be processed, as 2-Step Verification is enabled on your account. Please check your email for more information.",
        fileUrl: "#10000054492/09/",
        date: "",
    },
    countries: [],
    citiesByCountry: [],
};

const chekcoutOrderSlice = createSlice({
    name: "chekcoutOrder",
    initialState,
    reducers: {
        setActiveStep: (state, {payload}: { payload: keyof StepData }) => {
            state.activeStep = payload;
        },
        setStepData: <T extends keyof StepData>(
            state: ChekcoutOrderStateType,
            {payload}: { payload: { step: T; data: StepType<T> } }
        ) => {
            state.steps[payload.step] = payload.data;
        },
        setOrderDetails: (
            state: ChekcoutOrderStateType,
            {payload}: { payload: TOrderDetails }
        ) => {
            state.orderDetails = payload;
        },
        setCitiesByCountry: (state, {payload}) => {
            state.citiesByCountry = payload;
        },
    },
    extraReducers: (builder) => {
        builder.addCase(
            getCountriesThunk.fulfilled,
            (state, {payload}: { payload: Country[] }) => {
                state.countries = payload;
            }
        );
        builder.addCase(
            getCitiesThunk.fulfilled,
            (state, {payload}: { payload: City[] }) => {
                state.citiesByCountry = payload;
            }
        );
        builder.addCase(
            getCitiesBySearchThunk.fulfilled,
            (state, {payload}: { payload: City[] }) => {
                state.citiesByCountry = payload;
            }
        );
    },
});

export const {
    setActiveStep,
    setStepData,
    setOrderDetails,
    setCitiesByCountry,
} = chekcoutOrderSlice.actions;

export default chekcoutOrderSlice.reducer;
