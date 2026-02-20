import api from "./api";

export const fetchDeliveryMethods = async () => {
  try {
    const response = await api.get("/shipping-methods");
    return response.data;
  } catch (error) {
    console.error("Error fetching delivery methods:", error);
    throw error;
  }
};