export type TrackOrderInfo = {
    id: string;
    order_id: string;
    status: string;
    message: string | null;
    can_request_cancellation: boolean;
    customer: Customer;
    country: Country;
    products: Product[];
    subtotal: number;
    discount: number;
    tax: number;
    shippingFee: number;
    eta: string;
    paymentMethod: string;
    paymentStatus: string;
    payment_id: number;
    total: number;
    countryTax: string;
    invoice_id: string | null;
    ordered_at: string;
}

export type Product = {
    name: string;
    quantity: number;
    price: number;
    customization_form_content: TCustomizationData | null;
    login_form_content: object | null;
    product_options: TProductOption[];
};

type Customer = {
    id: number;
    first_name: string;
    last_name: string;
    email: string;
    country: string;
    city: string;
    post_code: string;
    customer_type: string;
    total_spent: number;
    readable_id: string;
    brand_id: number;
    phone_number: string | null;
    created_at: string;
    updated_at: string;
    province: string | null;
    billing_address_line1: string | null;
    billing_address_line2: string | null;
}

interface Country {
    id: number;
    name: string;
    code: string;
    flag: string;
    tax: number;
    created_at: string;
    updated_at: string;
}
