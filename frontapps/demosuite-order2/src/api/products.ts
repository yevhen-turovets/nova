import api from "./api";

export const getProduct = (id: number) => {
  return api.get("/products/" + id);
};