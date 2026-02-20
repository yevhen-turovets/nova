import { createAsyncThunk } from "@reduxjs/toolkit";

import { getProduct } from "@/api/products";

import { GET_PRODUCT } from "./consts";

export const getProductThunk = createAsyncThunk(
  GET_PRODUCT,
  async ({ onError, onSuccess, id }: IThunkApi & { id: number }) => {
    try {
      const { data } = await getProduct(id);
      onSuccess && onSuccess(data);

      return data;
    } catch (e) {
      onError && onError(e);
    }
  }
);
