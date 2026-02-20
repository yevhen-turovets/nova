export type ChekcoutOrderStateType = {
    activeStep: keyof StepData;
    steps: StepData;
    orderDetails: TOrderDetails;
    countries: Country[];
    citiesByCountry: City[];
};

export type City = {
    id: number;
    name: string;
    country_code: string;
    created_at: string;
    updated_at?: string;
    flag: string;
};

export type Country = {
    id: number;
    name: string;
    code: string;
    flag: string;
    tax: number;
    created_at: string;
};

export type TOrderDetails = {
    products: TProductInfo[];
    subtotal: number;
    discount: number;
    tax: number;
    shippingFee: number;
    eta: string;
    paymentMethod: string;
    total: number;
    orderId: string;
    status?: string;
    countryTax: string;
    message?: string;
    fileUrl?: string;
    date: string;
};

export interface OrderInfo {
    order_id: string;
    hash: string;
    date: string;
    products: TProductInfo[];
    subtotal: number;
    discount: number;
    tax: number;
    countryTax: string;
    shippingFee: number;
    eta: string;
    paymentMethod: string;
    total: number;
}

export type StepOneData = {
    firstName: string;
    lastName: string;
    email: string;
    country: string;
    address: string;
    postalCode: string;
    city: string;
};

export type StepTwoData = {
    id: number;
    title: string;
    description: string;
    price: number;
    created_at: string;
    updated_at: string;
};

export type PaymentMethod = {
    id: number;
    name: string;
    is_enabled: number;
    payment_provider_id: number;
    dark_image_path: string | null;
    light_image_path: string | null;
    created_at: string;
    updated_at: string;
}

export type StepThreeData = {
    // cardNumber: string;
    // nameOnCard: string;
    // securityCode: string;
    // expirationDate: string;
    paymentMethod: PaymentMethod;
    // paymentMethod: PaymentMethod;
    // isfuturePurchases: boolean;
};

export interface StepData {
    1: StepOneData | null;
    2: StepTwoData | null;
    3: StepThreeData | null;
    4: null;
}

export type StepType<T extends keyof StepData> = StepData[T];

export type TOrderData = {
    customer: {
        first_name: string;
        last_name: string;
        email: string;
        country: string;
        country_id: string;
        city: string;
        post_code: string;
        billing_address: string;
    };
    products: {
        product_id: number;
        qty: number;
        customization_form_content: string | null | object;
        login_form_content: string | null | object;
    }[];
    delivery_method_id: number;
    tax_country: string;
    promo_code: string;
    payment_method_id: number;
    application_type: string;
};
