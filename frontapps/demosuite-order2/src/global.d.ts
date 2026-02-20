import { customizationFormData } from "./components/shared/Variations/Variations";
import { ProductStatus } from "./common/enum/productStatus";
import { format } from "date-fns/index";

export {};
declare global {
    interface Window {
        loadModal: (rootId: string) => void;
        referrerUrl: string | null;
        Ably: any;
        Echo: any;
        codeBuilder?: any;
    }

    type IThunkApi = {
        onSuccess?: (data: any) => void;
        onError?: (e: ApiError) => void;
    };

    interface ModalComponent {
        openModal?: (productId: string, apiKey: string) => void;
    }

    type TCategory = {
        id: number;
        name: string;
        slug: string;
        description: string;
        thumbnail: string | null;
        is_enabled: boolean;
        display_order: number;
        parent_id: number | null;
        sort_index: number;
        depth: number;
        brand_id: number;
        full_name: string;
        notes: string | null;
        created_at: string;
        updated_at: string;
        deleted_at: string | null;
        parent?: TCategory | null;
        pivot?: {
            product_id: number;
            category_id: number;
        };
    };

    type TJsonForm = {
        id: number;
        title: string;
        json: string;
    };

    type TCustomizationData = {
        [key: string]: any;
    };

    type TProductInfo = {
        name: string;
        quantity: number;
        price: number;
        customizationData: TCustomizationData | null;
        loginFormData: object | null;
        productOption: TProductOption[];
    };

    type TProductOption = {
        field: string;
        label: string;
        price?: number;
        amount?: number;
        mod?: number;
        api: string;
        commission?: string;
    };

    type TProductOptionWithItems = {
        field?: string;
        label?: string;
        price?: number;
        items?: OptionType[];
        amount?: number;
        commission?: string;
    };

    type TCustomizationComponent = {
        key: string;
        label: string;
        data?: {
            values?: {
                label: string;
                value: string;
            }[];
        };
        values?: {
            label: string;
            value: string;
        }[];
        components?: TCustomizationComponent[];
    };

    type TCustomizationForm = {
        components: TCustomizationComponent[];
    };

    type TProductItem = {
        id: number;
        name: string;
        price: string;
        brand_id: number;
        long_description: string;
        short_description: string;
        icon: string | null;
        is_taxable: boolean;
        tax_class: string | null;
        sku: string;
        stock_status: ProductStatus;
        limit_per_order: boolean;
        link: string;
        created_at: string;
        updated_at: string;
        deleted_at: string | null;
        tax_class_id: number | null;
        customisation_form_id: number | null;
        login_form_id: number | null;
        categories: TCategory[];
        customisation_form: TJsonForm | null;
        login_form: TJsonForm | null;
        total: number;
        loginFormData: object | null;
        customizationFormData: TCustomizationData | null;
        productOption: TProductOption[];
    };

    type BrandInfo = {
        id: number;
        contact_number: string;
        company_name: string;
        company_address: string;
        business_name?: string;
        business_website: string;
        logo: string | null;
        logo_small: string | null;
        policy: string | null;
        theme_color?: string;
    };

    type OrderMessageItem = {
        brand: any;
        id: number;
        readable_id: string;
        ordered_at: string;
        total_amount: string;
        discount: string;
        customer: any;
        status: any;
        seller: any;
        order_items: any[];
        last_message: {
            content: string;
            time: string;
        };
        messages: Message[];
    };

    type Message = {
        id: number;
        brand_id: number;
        brand: any;
        content: string;
        type: "text" | "file";
        file_name: string | null;
        file_path: string | null;
        file_size: string | null;
        created_at: string;
        seller: any;
        customer: any;
        seller_data: any;
        seller_id: number;
        customer_id: number;
        sent_from_id: number;
        sent_from_user: any;
    };

    type Chat = {
        id: number;
        user_id?: number;
        brand: any;
        customer: any;
        seller: any;
        name: string;
        lastMessage: string;
        lastMessageTime: string;
        timestamp: string;
        avatar: string;
        online: boolean;
        messages: any[];
    };

    type FileAttachment = {
        name: string;
        path: string;
        size: string;
    };
}
