export enum PaymentStatus {
    Pending = "pending",
    Completed = 'completed',
    Failed = 'failed',
    Expired = 'expired',
    Canceled = 'canceled',
    Refunded = 'refunded',
    PartiallyRefunded = 'partially_refunded'
}

export default PaymentStatus

