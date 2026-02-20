declare module 'formiojs' {
    export const Formio: any;  
    export interface Formio {
      registerComponent(name: string, component: any): void;
    }
  }
