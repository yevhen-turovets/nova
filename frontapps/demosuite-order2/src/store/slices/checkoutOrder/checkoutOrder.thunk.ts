import { createAsyncThunk } from "@reduxjs/toolkit";

import { confirmOrder, getCities, getCountries } from "@/api/checkoutOrder";

import { CONFIRM_ORDER, GET_CITIES, GET_CITIES_BY_SEARCH, GET_COUNTRIES } from "./const";
import { TOrderData } from "./checkoutOrder.types";
import { initiatePayment } from "@/api/payment";

export const confirmOrderThunk = createAsyncThunk(
    CONFIRM_ORDER,
    async ({
               onError,
               onSuccess,
               orderData,
           }: IThunkApi & { orderData: TOrderData }) => {
        try {
            // throw new Error('Simulated error for testing');

            const {data} = await confirmOrder(orderData);

            // Initiate payment after order confirmation
            const paymentResponse = await initiatePayment(data.hash, data.paymentMethod);

            // Redirect to payment URL
            if (paymentResponse.data.payment_url) {
                window.location.href = paymentResponse.data.payment_url;
            }

            onSuccess && onSuccess(data);

            return data;
        } catch (e) {
            onError && onError(e);
            console.log(e);
        }
    }
);

export const getCountriesThunk = createAsyncThunk(
    GET_COUNTRIES,
    async () => {
        try {
            const {data} = await getCountries();

            return data.data;
        } catch (e) {
            console.error(e);
        }
    }
);

export const getCitiesThunk = createAsyncThunk(
    GET_CITIES,
    async ({
               onError,
               onSuccess,
               countryCode,
           }: IThunkApi & { countryCode: string }) => {
        try {
            const {data} = await getCities(countryCode);
            onSuccess && onSuccess(data.data);

            return data.data;
        } catch (e) {
            onError && onError(e);
        }
    }
);

export const getCitiesBySearchThunk = createAsyncThunk(
    GET_CITIES_BY_SEARCH,
    async ({
               onError,
               onSuccess,
               countryCode,
               query,
           }: IThunkApi & { countryCode: string; query: string }) => {
        try {
            const {data} = await getCities(countryCode, query);
            onSuccess && onSuccess(data.data);

            return data.data;
        } catch (e) {
            onError && onError(e);
        }
    }
);

