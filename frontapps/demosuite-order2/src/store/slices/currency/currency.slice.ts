import { createAsyncThunk, createSlice } from "@reduxjs/toolkit";
import { GET_CURRENCY } from "./consts";
import { fetchCurrency } from "@/api/getCurrency";

export const getCurrencyThunk = createAsyncThunk<{
    currency: string;
    symbol: string;
  }, void>(
    GET_CURRENCY,
    async () => {
        try {
            const { data } = await fetchCurrency();
            return data;
        } catch (e) {
          console.error(e);
          throw e;
        }
    }
);

const initialState = {
    code: "",
    symbol: "",
};

const currencySlice = createSlice({
  name: "currency",
  initialState,
  reducers: {},
  extraReducers: (builder) => {
    builder.addCase(getCurrencyThunk.fulfilled, (state, { payload }) => {
        state.code = payload.currency;
        state.symbol = payload.symbol;
    });
  },
});

export default currencySlice.reducer;
