import { createSlice, PayloadAction, createAsyncThunk } from "@reduxjs/toolkit";
import { getBrandInfo } from "@/api/getShopAndPolicy.ts";
import { GET_CURRENT_BRAND } from "./consts";

type BrandState = {
    currentBrand: BrandInfo | null;
    brandApi: string | null;
};

const initialState: BrandState = {
    currentBrand: null,
    brandApi: null,
};

export const getCurrentBrandThunk = createAsyncThunk(
    GET_CURRENT_BRAND,
    async ({
               onError,
               onSuccess,
           }: IThunkApi) => {
        try {
            const { data } = await getBrandInfo();

            onSuccess && onSuccess(data);

            return data as BrandInfo;
        } catch (e) {
            onError && onError(e);
        }
    }
);

const brandSlice = createSlice({
    name: "brand",
    initialState,
    reducers: {
        setCurrentBrand: (state, action: PayloadAction<BrandInfo | null>) => {
            state.currentBrand = action.payload;
        },
        clearBrand: (state) => {
            state.currentBrand = null;
            state.brandApi = null;
        },
        setBrandApi: (state, action: PayloadAction<string | null>) => {
            state.brandApi = action.payload;
        }
    },
    extraReducers: (builder) => {
        builder.addCase(getCurrentBrandThunk.fulfilled, (state, { payload }: { payload: any }) => {
            state.currentBrand = payload;
        });
    },
});

export const { setCurrentBrand, clearBrand, setBrandApi } = brandSlice.actions;
export default brandSlice.reducer;
