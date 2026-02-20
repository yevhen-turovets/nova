import api from "./api";

type ZipCodeData = {
    country_code: string,
    zip_code: string
}

export const validateZip = (zipCodeData: ZipCodeData) => {
    return api.post("/validate/zip-code", { ...zipCodeData });
  };
