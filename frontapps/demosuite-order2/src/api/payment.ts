import api from "./api";

export const initiatePayment = (hash: string, paymentMethodId: number) => {
  return api.post("/initiate-payment", {
      hash,
      payment_method_id: paymentMethodId
  });
};
