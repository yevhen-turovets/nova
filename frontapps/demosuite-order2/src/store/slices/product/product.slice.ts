import { createSlice } from "@reduxjs/toolkit";

type ProductState = {
  selectedProduct: TProductItem | null;
};

const initialState: ProductState = {
  selectedProduct: null,
};

const productSlice = createSlice({
  name: "product",
  initialState,
  reducers: {
    setSelectedProduct: (state, { payload }: { payload: TProductItem }) => {
      state.selectedProduct = payload;
    },
    resetSelectedProduct: (state) => {
      state.selectedProduct = null;
    },
  },
});

export const { setSelectedProduct, resetSelectedProduct } = productSlice.actions;

export default productSlice.reducer;
