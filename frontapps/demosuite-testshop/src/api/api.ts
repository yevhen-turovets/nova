import axios from "axios";

export const fetchCategories = async (page: number, apiKey: string, perPage: number) => {
  try {
    const response = await axios.get("/categories", {
      params: {
        per_page: perPage,
        page: page,
        sort_by: "created_at",
        sort_order: "desc",
      },
      headers: {
        "X-Api-Key": apiKey,
      },
    });
    return response.data;
  } catch (error) {
    console.error("Error fetching categories:", error);
    throw error;
  }
};

export const fetchProducts = async (page: number, categoryId: number, apiKey: string, perPage: number) => {
  try {
    const response = await axios.get("/products", {
      params: {
        per_page: perPage,
        page: page,
        sort_by: "created_at",
        sort_order: "desc",
        ...(categoryId ? { category_id: categoryId } : {}),
      },
      headers: {
        "X-Api-Key": apiKey,
      },
    });
    return response.data;
  } catch (error) {
    console.error("Error fetching products:", error);
    throw error;
  }
};
