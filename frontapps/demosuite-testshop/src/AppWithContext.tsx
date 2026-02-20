
import App from "./App";
import { EnvProvider } from "./context/EnvContext";

export const AppWithContext = () => {
    return (
        <EnvProvider>
            <App/>
        </EnvProvider>
    );
}

export default AppWithContext;
