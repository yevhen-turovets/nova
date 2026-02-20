import { useContext } from "react";
import styles from "./EnvSettings.module.css";
import EnvContext from "../../context/EnvContext";

type Environment = {
    label: string;
    apiKey: string;
    apiEndpoint: string;
    checkoutUrl: string;
};

export const EnvironmentSettings = () => {
    const {
        selectEnv,
        apiKey,
        apiEndpoint,
        checkoutUrl,
        handleEnvChange,
        handleFieldChange,
    } = useContext(EnvContext);

    
    const environments: Environment[] = import.meta.env.VITE_APP_ENV === 'local' ?
        [
            {
                label: "Local",
                apiKey: "DEVTIME",
                apiEndpoint: "http://localhost:8000/api",
                checkoutUrl: "http://localhost:5173",
            }
        ] : [
            {
                label: "Staging",
                apiKey: "DEVTIME",
                apiEndpoint: "https://dev.example.com/api",
                checkoutUrl: "https://demo-order.example.com",
            },
            {
                label: "Production",
                apiKey: "DEVTIME",
                apiEndpoint: "https://api.example.com/api",
                checkoutUrl: "https://checkout.example.com",
            },
        ];

    return (
        <div className={styles.wrapper}>
            <label>
                <span>Select Environment:</span>
                <select
                    onChange={(e) =>
                        handleEnvChange(
                            environments[e.target.selectedIndex - 1]
                        )
                    }
                    value={selectEnv}
                >
                    <option value="default" disabled>
                        Choose your env
                    </option>
                    {environments.map((env, index) => (
                        <option key={index} value={env.label}>
                            {env.label}
                        </option>
                    ))}
                </select>
            </label>

            <label>
                <span>API Key:</span>
                <input
                    type="text"
                    value={apiKey}
                    onChange={(e) =>
                        handleFieldChange("apiKey", e.target.value)
                    }
                    placeholder="Enter API Key"
                />
            </label>

            <label>
                <span>API Endpoint URL:</span>
                <input
                    type="text"
                    value={apiEndpoint}
                    onChange={(e) =>
                        handleFieldChange("apiEndpoint", e.target.value)
                    }
                    placeholder="Enter API Endpoint URL"
                />
            </label>

            <label>
                <span>Checkout URL:</span>
                <input
                    type="text"
                    value={checkoutUrl}
                    onChange={(e) =>
                        handleFieldChange("checkoutUrl", e.target.value)
                    }
                    placeholder="Enter Checkout URL"
                />
            </label>
        </div>
    );
};

export default EnvironmentSettings;
