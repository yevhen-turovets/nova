import { useAppSelector } from "@/store/hooks";
import { useEffect } from "react";

export function useClickOutsideModal(
    refs: React.RefObject<HTMLElement>[],
    callback: () => void,
    ignoredClass?: string,
    ignoredRef?: React.RefObject<HTMLElement>
) {
    const { isModalOpen } = useAppSelector((state) => state.modal);

    useEffect(() => {
        if (isModalOpen) {
            const handleClickOutside = (event: MouseEvent) => {
                const target = event.target as Node;

                if (
                    ignoredClass &&
                    (event.target as HTMLElement)?.classList?.contains(
                        ignoredClass
                    )
                ) {
                    return;
                }

                if (ignoredRef && ignoredRef?.current?.contains(target)) {
                    return;
                }

                if (refs.every((ref) => !ref.current?.contains(target))) {
                    callback();
                }
            };

            document.addEventListener("mousedown", handleClickOutside);
            return () => {
                document.removeEventListener("mousedown", handleClickOutside);
            };
        } else {
            return;
        }
    }, [refs, callback, ignoredRef, ignoredClass, isModalOpen]);
}

export const useClickOutside = (
    ref: React.RefObject<HTMLElement>,
    callback: () => void,
    ignoredRef?: React.RefObject<HTMLElement>
) => {
    useEffect(() => {
        const handleClickOutside = (event: MouseEvent) => {
            if (ignoredRef && ignoredRef?.current?.contains(event.target as Node)) {
                return;
            }

            if (ref.current && !ref.current.contains(event.target as Node)) {
                callback();
            }
        };

        document.addEventListener("mousedown", handleClickOutside);
        return () => {
            document.removeEventListener("mousedown", handleClickOutside);
        };
    }, [ref, callback, ignoredRef]);
};
