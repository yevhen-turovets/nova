import ReactDOM from "react-dom/client";
import { PersistGate } from "redux-persist/integration/react";
import { Provider } from "react-redux";

import { persistor, store } from "./store/store";
import 'react-toastify/dist/ReactToastify.css';
import "./index.css";
import App from "./App";
import AppMode from "./common/enum/AppMode";

const isStandalone = import.meta.env.VITE_REACT_APP_MODE === AppMode.Standalone;

window.loadModal = (rootId) => {
    const root = ReactDOM.createRoot(document.getElementById(rootId) as HTMLElement);
    const modalComponent: ModalComponent = {};

    root.render(
        <Provider store={store}>
        <PersistGate loading={null} persistor={persistor}>
          <App modalComponent={modalComponent}/>
        </PersistGate>
      </Provider>
    )

    return modalComponent;
}

if (isStandalone) {
    window.codeBuilder = window.loadModal("root");
  }

// if (!isStandalone) {
//     window.codeBuilder = window.loadModal("modal-root");
//   }

// if (process.env.NODE_ENV !== "production") {
//     window.codeBuilder = window.loadModal("root");
//   }
