import { createSlice } from "@reduxjs/toolkit";

type ModalState = {
  isModalOpen: boolean;
  isModalCustomization: boolean;
  isModalCart: boolean;
  isModalCheckout: boolean;
  isModalPaymentSuccess: boolean;
  isModalOrderFailure: boolean;
  isModalTracking: boolean;
  isModalTrackingForm: boolean;
  [key: string]: boolean;
};

const initialState: ModalState = {
  isModalOpen: false,
  isModalCustomization: false,
  isModalCart: false,
  isModalCheckout: false,
  isModalPaymentSuccess: false,
  isModalOrderFailure: false,
  isModalTracking: false,
  isModalTrackingForm: false,
};

const modalSlice = createSlice({
  name: "modal",
  initialState,
  reducers: {
    openModal: (state) => {
      state.isModalOpen = true;
    },
    closeModal: (state) => {
      for (const key in state) {
        if (state[key] === true) {
          state[key] = false;
        }
      }
    },
    openModalCustomization: (state) => {
      state.isModalOpen = true;
      state.isModalCustomization = true;
    },
    openModalCart: (state) => {
      state.isModalCustomization = false;
      state.isModalCart = true;
    },
    openModalCheckout: (state) => {
      state.isModalCart = false;
      state.isModalCheckout = true;
    },
    openPaymentSuccess: (state) => {
      state.isModalCheckout = false;
      state.isModalPaymentSuccess = true;
    },
    openOrderFailure: (state) => {
      state.isModalCheckout = false;
      state.isModalOrderFailure = true;
    },
    openTrackingForm: (state) => {
      state.isModalOpen = true;
      state.isModalTrackingForm = true;
    },
    openTracking: (state) => {
      state.isModalTrackingForm = false;
      state.isModalTrackingForm = true;
    },
    closeOrderFailure: (state) => {
      state.isModalOrderFailure = false;
      state.isModalCheckout = true;
    },
  },
});

export const {
  openModal,
  closeModal,
  openModalCustomization,
  openModalCart,
  openModalCheckout,
  openPaymentSuccess,
  openOrderFailure,
  openTrackingForm,
  openTracking,
  closeOrderFailure,
} = modalSlice.actions;
export default modalSlice.reducer;
