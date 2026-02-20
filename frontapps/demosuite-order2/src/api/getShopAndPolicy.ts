import api from "./api";

export const getBrandInfo = async () => {
    try {
        const response = await api.get<BrandInfo>("/current-brand");
        return response
    } catch (error) {
        console.error("Error while getShop:", error);
        throw error;
    }
};
