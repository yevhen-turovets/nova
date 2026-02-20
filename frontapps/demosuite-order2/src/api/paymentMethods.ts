import api from "./api";

export const fetchPaymentMethods = async () => {
  try {
    const response = await api.get("/payment-methods");
    return response.data;
  } catch (error) {
    console.error("Error fetching payment methods:", error);
    throw error;
  }
};
