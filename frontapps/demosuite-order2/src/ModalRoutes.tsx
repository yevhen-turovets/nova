import { Routes, Route } from "react-router-dom";
import { OrderTracking } from "./pages";

const ModalRoutes = () => (
    <Routes>
        <Route path="/order-tracking/:hash" element={<OrderTracking isModal={true} />} />
    </Routes>
);

export default ModalRoutes;
