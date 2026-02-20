import { getCurrentBrandThunk, setBrandApi, setCurrentBrand } from "@/store/slices/brand/brand.slice";
import { setAccentColor } from "@/utils/setAccentColor";

export const handleBrandSetup = async (
    currentBrand: BrandInfo | null,
    dispatch: any,
    brandApi: string | null,
    setErrorMessage?: (message: string) => void
) => {
    const apiKey = localStorage.getItem("apiKey") || "";

    if (currentBrand && brandApi === apiKey) {
        console.log("setAccentColor from currentBrand");

        if (currentBrand.theme_color) {
            setAccentColor(currentBrand.theme_color as string);
        }
    } else {
        dispatch(
            getCurrentBrandThunk({
                onSuccess: (res: BrandInfo) => {
                    dispatch(setCurrentBrand(res));
                    dispatch(setBrandApi(apiKey));
                    if (res && res.theme_color) {
                        setAccentColor(res.theme_color);
                    } else {
                        console.warn("accentColor is null or undefined");
                    }
                },
                onError: () => {
                    if (setErrorMessage) {
                        setErrorMessage("Get current brand error");
                    } else {
                        console.warn("Get current brand error");
                    }
                },
            })
        );
    }
};
