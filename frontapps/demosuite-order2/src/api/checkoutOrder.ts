import api from "./api";

import { TOrderData } from "@/store/slices/checkoutOrder/checkoutOrder.types";

export const confirmOrder = (orderData: TOrderData) => {
    return api.post("/orders", { ...orderData });
};

export const getCountries = () => {
    return api.get("/countries?per_page=250");
};

export const getCities = (countryCode: string, query?: string) => {
    if (query) {
        const search = `search=${query}`;
        return api.get(`/cities?${search}&country_code=${countryCode}`);
    } else {
        return api.get(`/cities?country_code=${countryCode}`);
    }
};
