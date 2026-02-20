import { checkPromocode } from "@/api/cart";

import { createAsyncThunk } from "@reduxjs/toolkit";
import { CHECK_PROMO } from "./consts";

export const checkPromocodeThunk = createAsyncThunk(
    CHECK_PROMO,
    async ({
               onError,
               onSuccess,
               code,
           }: IThunkApi & { code: string }) => {
        try {
            const {data} = await checkPromocode(code);

            onSuccess && onSuccess(data);

            return data;
        } catch (e) {
            onError && onError(e);
        }
    }
);
