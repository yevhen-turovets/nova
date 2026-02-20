import api from "./api";

export const fetchCurrency = async () => {
    try {
        const response = await api.get("/currency");
        return response;
    } catch (error) {
        console.error("Error while fetchCurrency:", error);
        throw error;
    }
};
