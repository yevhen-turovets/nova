import { ProductStatus } from "@/common/enum/productStatus";

export const getStatus = (status: ProductStatus) => {
  switch (status) {
    case ProductStatus.in_stock:
      return "In Stock";
    case ProductStatus.limited_stock:
      return "Limited Stock";
    default:
      return "";
  }
};
