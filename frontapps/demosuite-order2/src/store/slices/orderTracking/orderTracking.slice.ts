import { createSlice, PayloadAction } from "@reduxjs/toolkit";
import { getOrderHashThunk, getTrackOrderDetails, requestCancelation } from "./orderTracking.thunk";
import { TrackOrderInfo } from "./orderTracking.types";


type orderTrackingState = {
    hash: string;
    orderId: string;
    trackOrderDetails: TrackOrderInfo | null;
};

const initialState: orderTrackingState = {
    hash: "",
    orderId: "",
    trackOrderDetails: null,
};

const orderTrackingSlice = createSlice({
    name: "orderTracking",
    initialState,
    reducers: {
        setOrderId: (state, {payload}: { payload: string }) => {
            state.orderId = payload;
        },
        updateTrackOrderDetails: (state, {payload}: { payload: any }) => {
            state.trackOrderDetails = {
                ...state.trackOrderDetails,
                ...payload
            }
        },
    },
    extraReducers: (builder) => {
        builder
            .addCase(getOrderHashThunk.fulfilled, (state, {payload}) => {
                state.hash = payload;
            })
            .addCase(
                getTrackOrderDetails.fulfilled,
                (state, action: PayloadAction<TrackOrderInfo | undefined>) => {
                    if (action.payload) {
                        state.trackOrderDetails = action.payload;
                    } else {
                        state.trackOrderDetails = null;
                    }
                }
            )
            .addCase(getTrackOrderDetails.rejected, (_, action) => {
                console.error(`Error: ${action.error.message}`);
            })
            .addCase(
                requestCancelation.fulfilled,
                (state) => {
                    if (state.trackOrderDetails) {
                        state.trackOrderDetails.status = "Canceled by Customer";
                        state.trackOrderDetails.can_request_cancellation = false;
                    }
                }
            )
            .addCase(requestCancelation.rejected, (_, action) => {
                console.error("Request cancellation failed:", action.payload);
            });
    },
});

export const {setOrderId, updateTrackOrderDetails} = orderTrackingSlice.actions;
export default orderTrackingSlice.reducer;
