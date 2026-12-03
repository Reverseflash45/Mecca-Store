export type CustomerAddress = {
    id: number;
    label: string;
    recipient_name: string;
    phone: string;
    address_line: string;
    district: string | null;
    city: string;
    province: string;
    postal_code: string;
    is_default: boolean;
};

export type AgentApplication = {
    id: number;
    name?: string;
    email?: string;
    business_name: string;
    phone: string;
    city: string;
    sales_channel: string | null;
    status: 'pending' | 'active' | 'suspended' | 'rejected';
    status_label: string;
    allowed_next: { value: string; label: string }[];
    level: string | null;
    min_order_qty: number | null;
    effective_from: string | null;
    status_reason: string | null;
    applied_at_display: string;
};

export type AgentLevel = {
    code: string;
    label: string;
    discount_bps: number;
    min_order_qty: number;
    stock_visibility: string;
};
