import { createContext, useCallback, useEffect, useState } from "react";

type Environment = {
    selectEnv: string;
    apiKey: string;
    apiEndpoint: string;
    checkoutUrl: string;
    handleEnvChange: (env: { label: string; apiKey: string; apiEndpoint: string; checkoutUrl: string }) => void;
    handleFieldChange: (field: keyof Environment, value: string) => void;
};

const initialState: Environment = {
    selectEnv: "",
    apiKey: "",
    apiEndpoint: "",
    checkoutUrl: "",
    handleEnvChange: () => {},
    handleFieldChange: () => {},
};

const EnvContext = createContext<Environment>(initialState);

export default EnvContext;

export const EnvProvider = ({ children }: { children: React.ReactNode }) => {
    const [envState, setEnvState] = useState<Environment>(() => {
        const storedEnv = localStorage.getItem("envState");
        return storedEnv
            ? JSON.parse(storedEnv)
            : {
                  selectEnv: "default",
                  apiKey: "",
                  apiEndpoint: "",
                  checkoutUrl: "",
                  handleEnvChange: () => {},
                  handleFieldChange: () => {},
              };
    });

    useEffect(() => {
        localStorage.setItem("envState", JSON.stringify(envState));
    }, [envState]);

    const handleEnvChange = useCallback(
        (env: { label: string; apiKey: string; apiEndpoint: string; checkoutUrl: string }) => {
            setEnvState((prevState) => ({
                ...prevState,
                selectEnv: env.label,
                apiKey: env.apiKey,
                apiEndpoint: env.apiEndpoint,
                checkoutUrl: env.checkoutUrl,
            }));
        },
        []
    );

    const handleFieldChange = useCallback(
        (field: keyof Environment, value: string) => {
            setEnvState((prevState) => ({
                ...prevState,
                [field]: value,
            }));
        },
        []
    );
    return (
        <EnvContext.Provider
            value={{
                ...envState,
                handleEnvChange,
                handleFieldChange,
            }}
        >
            {children}
        </EnvContext.Provider>
    );
};
