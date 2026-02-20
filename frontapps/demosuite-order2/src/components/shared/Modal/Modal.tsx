import ReactDOM from "react-dom";
import styles from "./Modal.module.css";
import { CustomizationModal } from "./components/CustomizationModal/CustomizationModal";
import { Cart, CheckoutOrders } from "@/pages";
import { OrderFailure } from "@/pages/OrderFailure/OrderFailure";
import { useEffect, useState } from "react";
import { useAppDispatch, useAppSelector } from "@/store/hooks";
import { openModalCustomization } from "@/store/slices/modal/modal.slice";
import { useModalHandlers } from "@/hooks/useModalHandlers";
import { handleBrandSetup } from "@/utils/brandUtils";

export const Modal = ({
    modalComponent,
}: {
    modalComponent: ModalComponent;
}) => {
    const dispatch = useAppDispatch();
    const {currentBrand, brandApi} = useAppSelector((state) => state.brand);
    const modalRoot = document.getElementById("modal-root");
    const [productId, setProductId] = useState<string>("");
    const { handleCloseModal } = useModalHandlers();

    const {
        isModalOpen,
        isModalCustomization,
        isModalCart,
        isModalCheckout,
        isModalOrderFailure,
    } = useAppSelector((state) => state.modal);

    modalComponent.openModal = (productId, apiKey) => {
        dispatch(openModalCustomization());
        setProductId(productId);

        if (apiKey) {
            localStorage.setItem("apiKey", apiKey);
        }

        handleBrandSetup(currentBrand, dispatch, brandApi);
    };

    //to load currend brand for payment success page after
    useEffect(() => {
        if (!currentBrand) {
            handleBrandSetup(currentBrand, dispatch, brandApi);
        }
    }, []);

    if (!modalRoot) return null;

    return ReactDOM.createPortal(
        isModalOpen && (
            <>
                {isModalCustomization ? (
                    <div className={styles.modalWrapperCustom}>
                        <CustomizationModal
                            closeModal={handleCloseModal}
                            productId={productId}
                        />
                    </div>
                ) : (
                    <div className={styles.modalWrapper}>
                        <div className={styles.modalContainer}>
                            {isModalCart && <Cart />}
                            {isModalCheckout && <CheckoutOrders />}
                            {isModalOrderFailure && <OrderFailure />}
                        </div>
                    </div>
                )}
            </>
        ),
        modalRoot
    );
};

export default Modal;
