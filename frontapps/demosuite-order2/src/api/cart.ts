import { PromoData } from "@/store/slices/cart/cart.slice";
import api from "./api";

export const checkPromocode = (code: string) => {
  return api.post<PromoData>("/check-promo-code", { code });
};
