import { configureStore } from "@reduxjs/toolkit";
import {
  persistStore,
  persistReducer,
  FLUSH,
  REHYDRATE,
  PAUSE,
  PERSIST,
  PURGE,
  REGISTER,
} from "redux-persist";
import storage from "redux-persist/lib/storage";
import sessionStorage from "redux-persist/lib/storage/session";
import { combineReducers } from "redux";

import checkoutOrdersSlice from "./slices/checkoutOrder/checkoutOrder.slice";
import cartSlice from "./slices/cart/cart.slice";
import brandSlice from "./slices/brand/brand.slice";
import productSlice from "./slices/product/product.slice";
import orderTrackingSlice from "./slices/orderTracking/orderTracking.slice";
import modalSlice from "./slices/modal/modal.slice";
import currencySlice from "./slices/currency/currency.slice";

const cartPersistConfig = {
  key: "cart",
  storage,
};

const checkoutOrdersPersistConfig = {
    key: "checkoutOrders",
    storage: sessionStorage,
    blacklist: ['countries', 'citiesByCountry'],
  };

const brandPersistConfig = {
  key: "brand",
  storage: sessionStorage,
};

const rootReducer = combineReducers({
  checkoutOrders: persistReducer(
    checkoutOrdersPersistConfig,
    checkoutOrdersSlice
  ),
  cart: persistReducer(cartPersistConfig, cartSlice),
  brand: persistReducer(brandPersistConfig, brandSlice),
  product: productSlice,
  orderTracking: orderTrackingSlice,
  modal: modalSlice,
  currency: currencySlice,
});

export const store = configureStore({
  reducer: rootReducer,
  middleware: (getDefaultMiddleware) =>
    getDefaultMiddleware({
      serializableCheck: {
        ignoredActions: [FLUSH, REHYDRATE, PAUSE, PERSIST, PURGE, REGISTER],
      },
    }),
});

export type RootState = ReturnType<typeof store.getState>;
export type AppDispatch = typeof store.dispatch;

export const persistor = persistStore(store);
