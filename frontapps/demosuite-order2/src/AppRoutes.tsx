import { Routes, Route, Navigate } from "react-router-dom";
import {
    CheckoutOrders,
    Cart,
    Customization,
    PaymentSuccess,
    NotFound,
    OrderTracking,
    OrderTrackingForm,
} from "./pages";
import { OrderFailure } from "./pages/OrderFailure/OrderFailure";

const AppRoutes = () => (
    <Routes>
        <Route path="/" element={<Navigate to="/cart" replace/>}/>
        <Route path="/checkout-orders" element={<CheckoutOrders/>}/>
        <Route path="/cart" element={<Cart/>}/>
        <Route path="/customization" element={<Customization/>}/>
        <Route path="/payment-success" element={<PaymentSuccess/>}/>
        <Route path="/order-failure" element={<OrderFailure/>}/>
        <Route path="/order-tracking" element={<OrderTrackingForm/>}/>
        <Route path="/order-tracking/:hash" element={<OrderTracking/>}/>
        <Route path="*" element={<NotFound/>}/>
    </Routes>
);

export default AppRoutes;
