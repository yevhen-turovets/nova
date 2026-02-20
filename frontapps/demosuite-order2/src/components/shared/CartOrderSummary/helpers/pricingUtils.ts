import { PromoData } from "@/store/slices/cart/cart.slice";

export const calculatePriceWithOptions = (product: TProductItem) => {
  const basePrice = parseFloat(product.price) || 0;
  const optionAmount = product.productOption?.find(item => item.amount);

  const optionsTotal = product.productOption?.reduce((acc, option) => acc + (option.price || 0), 0) || 0;

  if (optionAmount) {
      return ((optionsTotal) * (optionAmount?.amount || 1) * (optionAmount?.mod || 1) + basePrice );
  }

  return basePrice + optionsTotal;
};

export const calculateSubtotal = (items: TProductItem[]) => {
  return items
    .reduce(
      (acc, product) =>
        acc + calculatePriceWithOptions(product) * product.total,
      0
    )
    .toFixed(2);
};

export const calculateDiscountAmount = (
  promoData: PromoData | null,
  items: TProductItem[],
) => {
  if (!promoData || promoData.categories.length === 0) {
    return 0;
  }

  const applicableCategories = promoData.categories.map(
    (category) => category.id
  );

  const applicableSubtotal = items
    .filter((item) =>
      item.categories.some((category) =>
        applicableCategories.includes(category.id)
      )
    )
    .reduce(
      (acc, item) => acc + calculatePriceWithOptions(item) * item.total,
      0
    );

  return (
    parseFloat(applicableSubtotal.toFixed(2)) *
    (promoData.product_discount / 100)
  );
};

export const calculateTax = (
  subtotal: number,
  discountAmount: number,
  taxPercentage: number
) => {
  const subtotalAfterDiscount = subtotal - discountAmount;
  return taxPercentage ? subtotalAfterDiscount * (taxPercentage / 100) : 0;
};

export const calculateFinalTotal = (
  subtotal: number,
  discountAmount: number,
  taxAmount: number,
  shippingFee: number
) => {
  const subtotalAfterDiscount = subtotal - discountAmount;
  const totalAfterTax = subtotalAfterDiscount + taxAmount;

  return totalAfterTax + shippingFee;
};
