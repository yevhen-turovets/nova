import { useMemo } from "react";
import { calculateDiscountAmount, calculateFinalTotal, calculateSubtotal, calculateTax } from "./pricingUtils";
import { PromoData } from "@/store/slices/cart/cart.slice";

export const usePriceCalculations = (items: TProductItem[], promoData: PromoData | null, taxPercentage: number, shippingFee: number) => {
  const subtotal = useMemo(() => calculateSubtotal(items), [items]);
  const discountAmount = useMemo(() => calculateDiscountAmount(promoData, items), [promoData, items]);
  const taxAmount = useMemo(() => calculateTax(parseFloat(subtotal), discountAmount, taxPercentage), [subtotal, discountAmount, taxPercentage]);
  const finalTotal = useMemo(() => calculateFinalTotal(parseFloat(subtotal), discountAmount, taxAmount, shippingFee), [subtotal, discountAmount, taxAmount, shippingFee]);

  return { subtotal, discountAmount, taxAmount, finalTotal };
};