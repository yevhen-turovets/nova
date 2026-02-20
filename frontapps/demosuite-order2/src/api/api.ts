import AppMode from "@/common/enum/AppMode";
import axios from "axios";

const isStandalone = import.meta.env.VITE_REACT_APP_MODE === AppMode.Standalone;

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL,
  headers: {
    "Content-Type": "application/json",
  },
});

api.interceptors.request.use((config) => {
    if (!isStandalone) {
        const envState = JSON.parse(localStorage.getItem("envState") || "{}");
        if (envState.apiEndpoint?.trim()) {
          config.baseURL = envState.apiEndpoint;
        }
    }

    const apiKey = localStorage.getItem("apiKey");
    if (apiKey) {
      config.headers["X-Api-Key"] = apiKey;
    }

    return config;
  });

export default api;
