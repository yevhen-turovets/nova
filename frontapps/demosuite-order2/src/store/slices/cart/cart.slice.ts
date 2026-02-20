import { createSlice, PayloadAction } from "@reduxjs/toolkit";

export interface PromoData {
    id: number;
    name: string;
    influencer_name: string;
    influencer_cut: number;
    product_discount: number;
    status: string;
    created_at: string;
    updated_at: string;
    categories: Category[];
}

interface Category {
    id: number;
    pivot: Pivot;
}

interface Pivot {
    promo_code_id: number;
    category_id: number;
}

type CartState = {
    itemsByApiKey: Record<string, TProductItem[]>;
    taxPercentage: number;
    countryValue: string;
    countryId: string;
    promoData: PromoData | null;
};

const initialState: CartState = {
    itemsByApiKey: {},
    taxPercentage: 0,
    countryValue: "",
    countryId: "",
    promoData: null,
};

const cartSlice = createSlice({
    name: "cart",
    initialState,
    reducers: {
        addItem: (state, action: PayloadAction<{ apiKey: string; item: TProductItem }>) => {
            const { apiKey, item } = action.payload;

            if (!state.itemsByApiKey[apiKey]) {
                state.itemsByApiKey[apiKey] = [];
            }
            state.itemsByApiKey[apiKey].push(item);
        },
        removeItem: (state, action: PayloadAction<{ apiKey: string; itemId: number }>) => {
            const { apiKey, itemId } = action.payload;
            if (state.itemsByApiKey[apiKey]) {
                state.itemsByApiKey[apiKey] = state.itemsByApiKey[apiKey].filter((item) => item.id !== itemId);
            }
        },
        updateItem: (state, action: PayloadAction<{ apiKey: string; item: TProductItem }>) => {
            const { apiKey, item } = action.payload;
            if (state.itemsByApiKey[apiKey]) {
                const index = state.itemsByApiKey[apiKey].findIndex((cartItem) => cartItem.id === item.id);

                if (index !== -1) {
                    state.itemsByApiKey[apiKey][index] = item;
                }
            }
        },
        clearCart: (state, action: PayloadAction<string>) => {
            const apiKey = action.payload;
            if (state.itemsByApiKey[apiKey]) {
                state.itemsByApiKey[apiKey] = [];
            }
            state.promoData = null;
        },
        setPromoData: (state, action: PayloadAction<PromoData | null>) => {
            state.promoData = action.payload;
        },
        setTaxPercentage: (state, action: PayloadAction<number>) => {
            state.taxPercentage = action.payload;
        },
        setCountry: (state, action: PayloadAction<string>) => {
            state.countryValue = action.payload;
        },
        setCountryId: (state, action: PayloadAction<string>) => {
            state.countryId = action.payload;
        },
    },
});

export const {
    addItem,
    removeItem,
    updateItem,
    clearCart,
    setCountry,
    setCountryId,
    setTaxPercentage,
    setPromoData,
} = cartSlice.actions;
export default cartSlice.reducer;
