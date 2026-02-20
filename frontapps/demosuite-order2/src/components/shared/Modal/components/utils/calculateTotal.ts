export const calculateTotal = (selectedProduct: TProductItem | null, productOption: TProductOption[]) => {
  if (!selectedProduct) return 0;
  const basePrice = parseFloat(selectedProduct.price) || 0;
  const optionAmount = productOption?.find(item => item.amount);

  const optionsTotal = productOption?.reduce((acc, option) => acc + (option.price || 0), 0) || 0;

  if (optionAmount) {
      return ((optionsTotal) * (optionAmount?.amount || 1) * (optionAmount?.mod || 1) + basePrice );
  }

  const quantity = selectedProduct.total || 1;
  return (basePrice + optionsTotal) * quantity;
};
