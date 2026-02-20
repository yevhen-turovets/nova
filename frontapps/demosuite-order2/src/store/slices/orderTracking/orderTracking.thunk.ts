import { createAsyncThunk } from "@reduxjs/toolkit";

import { CONFIRM_PAYMENT, GET_HASH, GET_ORDER_DETAILS, REQUEST_CANCELATION } from "./consts";
import api from "@/api/api";
import { TrackOrderInfo } from "./orderTracking.types";


export const getOrderHashThunk = createAsyncThunk(
  GET_HASH,
  async ({
    onError,
    onSuccess,
    email,
    orderId,
  }: IThunkApi & { email: string; orderId: string }) => {
    try {
      const response = await api.post("/order-tracking-hash", {
        email: email,
        readable_id: orderId,
      });

      const { hash } = response.data;

      onSuccess && onSuccess(hash);

      return hash;
    } catch (e) {
      onError && onError(e);
    }
  }
);

export const getTrackOrderDetails = createAsyncThunk(
  GET_ORDER_DETAILS,
  async ({
    onError,
    onSuccess,
    hash,
  }: IThunkApi & { hash: string }) => {
    try {
      const { data } = await api.get<TrackOrderInfo>("/order-tracking", {
        params: { hash },
      });

      onSuccess && onSuccess(data);
      return data;
    } catch (e) {
      onError && onError(e);
      console.log(`error while getTrackOrderDetails: ${e}`)
      throw e;
    }
  }
);

export const requestCancelation = createAsyncThunk(
  REQUEST_CANCELATION,
  async ({
    onError,
    onSuccess,
    hash,
  }: IThunkApi & { hash: string }, { rejectWithValue }) => {
    try {
      const { data } = await api.post("/order-cancellation", { hash: hash });
      onSuccess && onSuccess(data);

      return data;
    } catch (e) {
      onError && onError(e);
      return rejectWithValue(e);
    }
  }
);

export const confirmPayment = createAsyncThunk(
  CONFIRM_PAYMENT,
  async ({
    onError,
    onSuccess,
    hash,
  }: IThunkApi & { hash: string }) => {
    try {
      const { data } = await api.post("/confirm-order-payment", { hash });
      onSuccess && onSuccess(data);

      return data;
    } catch (e) {
      onError && onError(e);
    }
  }
);


