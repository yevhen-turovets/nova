export {};

declare global {
    interface Window {
      loadModal: (rootId: string) => {
        openModal: (id: number, apiKey: string) => void;
      };
      modalComponent?: {
        openModal: (id: number, apiKey: string) => void;
      };
    }
  }
