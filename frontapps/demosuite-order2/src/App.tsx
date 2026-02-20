import { BrowserRouter } from "react-router-dom";

import ThemeContext, {
    ThemeProvider,
} from "./providers/ThemeProvider/ThemeProvider";
import { Header } from "./components/shared";
import AppRoutes from "./AppRoutes";
import Modal from "./components/shared/Modal/Modal";
import { ToastContainer } from "react-toastify";
import { useContext, useEffect } from "react";
import ModalRoutes from "./ModalRoutes";
import AppMode from "./common/enum/AppMode";
import * as Ably from 'ably';
import { AblyProvider } from 'ably/react';
import { getCurrencyThunk } from "./store/slices/currency/currency.slice";
import { useAppDispatch } from "./store/hooks";

const App = ({modalComponent}: { modalComponent: ModalComponent }) => {
    const isStandalone = import.meta.env.VITE_REACT_APP_MODE === AppMode.Standalone;

    const client = new Ably.Realtime({key: import.meta.env.VITE_ABLY_PUBLIC_KEY as string, clientId: 'anonymous'});

    const dispatch = useAppDispatch();

    useEffect(() => {
        dispatch(getCurrencyThunk());
    }, []);

    return (
        <AblyProvider client={client as Ably.Types.RealtimePromise}>
            <ThemeProvider>
                <BrowserRouter>
                    {!isStandalone && (
                        <>
                            <Modal modalComponent={modalComponent}/>
                            <ModalRoutes/>
                        </>
                    )}
                    {isStandalone && <ThemedApp/>}
                </BrowserRouter>
            </ThemeProvider>
        </AblyProvider>
    );
};

const ThemedApp = () => {
    const {theme} = useContext(ThemeContext);

    return (
        <>
            <ToastContainer
                position="top-right"
                autoClose={5000}
                hideProgressBar={false}
                closeOnClick
                pauseOnHover
                theme={theme}
            />
            <Header/>
            <AppRoutes/>
        </>
    );
};

export default App;
