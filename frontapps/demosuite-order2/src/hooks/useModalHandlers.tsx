import { useCallback } from "react";
import { useAppDispatch } from "@/store/hooks";
import { closeModal } from "@/store/slices/modal/modal.slice";
import { clearBrand } from "@/store/slices/brand/brand.slice";

export const useModalHandlers = () => {
    const dispatch = useAppDispatch();

    const handleCloseModal = useCallback(() => {
        dispatch(closeModal());
        dispatch(clearBrand());
        window.history.replaceState(null, "", window.location.pathname);
    }, [dispatch]);

    return { handleCloseModal };
};
