<template>
    <card
        class="bg-white carddark text-default shadow-sm rounded-lg overflow-hidden"
    >
        <div class="pt-4 rounded-lg">
            <div class="flex justify-between items-center mb-4 px-4">
                <h3 class="text-xl font-semibold dark:text-gray-100 ff">
                    Recent Orders
                </h3>
                <div class="flex space-x-2">
                    <CustomDropdown v-model="selectedPeriod"/>
                </div>
            </div>

            <div class="overflow-hidden w-full rounded-lg">
                <div class="overflow-x-auto tableContainer">
                    <table class="w-full">
                        <thead>
                        <tr
                            class="text-left text-xs font-medium dark:text-gray-400 tracking-wider bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700"
                        >
                            <th class="pl-4 p-3 w-8">
                                <label
                                    class="flex items-center gap-2 cursor-pointer"
                                >
                                    <input
                                        class="checkbox-input"
                                        type="checkbox"
                                    />
                                    <span class="checkmark"></span>
                                </label>
                            </th>
                            <th
                                v-for="column in columns"
                                :key="column.key"
                                class="p-3"
                            >
                                <div
                                    class="flex items-center space-x-1 cursor-pointer"
                                >
                                    <span>{{ column.name }}</span>
                                    <div
                                        v-if="column.isSortable"
                                        @click="handleClickSortIcon(column.key)"
                                    >
                                        <component
                                            :is="getSortIcon(column.key)"
                                            class="w-5 h-5"
                                        />
                                    </div>
                                </div>
                            </th>
                        </tr>
                        </thead>
                        <tbody
                            class="rev"
                        >
                        <tr
                            v-for="(order, index) in filteredOrders"
                            :key="order.orderId"
                            :class="{
                                'odd-tr dark:bg-gray-750': index % 2 === 0,
                                'dark:bg-gray-800': index % 2 !== 0,
                            }"
                            @dblclick="openOrder(order.id)"
                        >
                            <td class="p-3 w-8 ff">
                                <label
                                    class="flex items-center gap-2 cursor-pointer"
                                >
                                    <input
                                        class="checkbox-input"
                                        type="checkbox"
                                    />
                                    <span class="checkmark"></span>
                                </label>
                            </td>
                            <td
                                class="p-3 text-sm font-bold dark:text-gray-100 ff"
                            >
                                {{ order.amount }}
                            </td>
                            <td
                                class="p-3 text-sm font-semibold dark:text-gray-400 ff"
                            >
                                {{ order.orderId }}
                            </td>
                            <td class="p-3 text-sm dark:text-gray-400 ff">
                                {{ formatDate(order.date) }}
                            </td>
                            <td class="p-3">
                                <div
                                    :class="[getStatusClass(order.status)]"
                                    class="relative px-2 pl-5 py-0.5 rounded-full text-xs font-semibold status-wrapper"
                                >
                                    <span>
                                        <span
                                            class="block absolute content-[''] rounded-lg status-mark"
                                        ></span>
                                        {{ order.status }}
                                    </span>
                                </div>
                            </td>
                            <td class="p-3">
                                <div class="flex items-center space-x-3">
                                    <img
                                        :alt="order.paymentMethod"
                                        :src="
                                            getPaymentIcon(order.paymentMethod)
                                        "
                                        class="w-11 h-8 p-1 pay-icon bg-white border border-gray-100 rounded-md"
                                    />
                                    <span
                                        class="text-sm font-semibold dark:text-gray-400 ff"
                                    >{{ order.paymentMethod }}</span
                                    >
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </card>
</template>

<script>
import {
    ArrowDownIcon,
    ArrowUpIcon,
    ArrowsUpDownIcon,
} from "@heroicons/vue/24/outline";
import CustomDropdown from "./CustomDropdown.vue";

import {orderBy} from "lodash";

export default {
    props: ["card"],
    components: {
        CustomDropdown,
    },

    data() {
        return {
            selectedPeriod: "this_year",
            selectedNamedStatus: "unnamed",
            sortKey: null,
            sortOrder: null,
            columns: [
                {
                    name: "Amount",
                    key: "amount",
                    isSortable: true,
                },
                {
                    name: "Order ID",
                    key: "order_id",
                    isSortable: false,
                },
                {
                    name: "Date",
                    key: "date",
                    isSortable: true,
                },
                {
                    name: "Status",
                    key: "status",
                    isSortable: false,
                },
                {
                    name: "Payment method",
                    key: "payment_method",
                    isSortable: false,
                },
            ],
        };
    },

    mounted() {
        console.log("Orders:", this.orders);
    },

    computed: {
        orders() {
            return this.card.recentOrders[this.selectedPeriod] || [];
        },
        filteredOrders() {
            if (this.sortKey && this.sortOrder) {
                return orderBy(
                    this.orders,
                    [(item) => this.getSortKey(item)],
                    [this.sortOrder]
                );
            }
            return this.orders;
        },
    },

    methods: {
        getSortKey(item) {
            if (this.sortKey === "date") {
                return new Date(item[this.sortKey]);
            }

            if (this.sortKey === "amount" && !isNaN(item[this.sortKey])) {
                return parseFloat(item[this.sortKey]);
            }

            return item[this.sortKey];
        },
        handleClickSortIcon(columnKey) {
            if (this.sortOrder === "asc" && this.sortKey === columnKey) {
                this.sortKey = null;
                this.sortOrder = null;
            } else {
                this.sortKey = columnKey;
                this.sortOrder = this.sortOrder === "desc" ? "asc" : "desc";
            }
        },
        getSortIcon(columnKey) {
            if (this.sortKey === columnKey && this.sortOrder === "desc") {
                return ArrowDownIcon;
            } else if (this.sortKey === columnKey && this.sortOrder === "asc") {
                return ArrowUpIcon;
            }

            return ArrowsUpDownIcon;
        },
        formatDate(date) {
            return new Date(date).toLocaleString("en-US", {
                month: "short",
                day: "numeric",
                hour: "numeric",
                minute: "numeric",
                hour12: true,
            });
        },

        getStatusClass(status) {
            console.log("status: ", status);
            const classes = {
                Complete: "green-custom",
                "Payment In Progress": "blue-custom",
                "Processing": "blue-custom",
                "Needs Customer Input": "yellow-custom",
                Open: "yellow-custom",
                "Payment Not Initiated": "bg-red-100 red-custom",
                "Canceled by Store": "bg-gray-100 red-custom",
                "Canceled by Customer": "bg-gray-100  red-custom",
            };
            return (
                classes[status] || "gray-custom"
            );
        },

        getPaymentIcon(method) {
            const methodKey = method.toLowerCase().replace(" ", "_");
            const icons = {
                visa: "/icons/visa.svg",
                ideal: "/icons/ideal.svg",
                google_pay: "/icons/google-pay.svg",
                amazon_pay: "/icons/amazon.svg",
                giro_pay: "/icons/giropay.svg",
                apple_pay: "/icons/apple-pay.svg",
                mastercard: "/icons/mastercard.svg",
                paypal: "/icons/paypal.svg",
            };
            return icons[methodKey] || "/icons/code.svg";
        },
        openOrder(orderId) {
            window.open(`/admin/manage-order?orderId=${orderId}`, '_blank');
        }
    },
};
</script>

<style scoped>
.odd-tr {
    background-color: #f9fafb;
}

table th span {
    text-transform: initial !important;
    line-height: 18px;
    font-size: 12px;
    font-weight: 600;
    color: #596066;
}

table tr:hover td {
    background-color: #f9fafb;
}

thead th:last-child,
tbody td:last-child {
    padding-right: 16px;
}

thead th:first-child,
tbody td:first-child {
    padding-left: 16px;
}

.text-default {
    color: #454c52;
}

.form-checkbox:checked {
    background-color: currentColor;
}

.form-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23454c52' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 12px center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding: 8px 36px 8px 12px;
    border-radius: 8px;
    background-color: #f6f7f9;
}


.status-mark {
    width: 6px;
    height: 6px;
    top: 50%;
    left: 8px;
    background-color: #676e76;
    transform: translateY(-50%);
}

.status-wrapper {
    width: fit-content;
}

.green-custom {
    background-color: #F6FEF9;
    color: #2f9461;
}

.red-custom {
    background-color: #FFFBFA;
    color: #CD3636;
}

.yellow-custom {
    background-color: #FAFAFA;
    color: #c8811a;
}

.blue-custom {
    background-color: #EFF8FF;
    color: #175CD3;
}

.red-custom .status-mark {
    background-color: #f37373;
}

.green-custom .status-mark {
    background-color: #6ad09d;
}

.yellow-custom .status-mark {
    background-color: #fbbc55;
}

.blue-custom .status-mark {
    background-color: #2E90FA;
}

.checkbox-input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
    height: 0;
    width: 0;
}

.checkmark {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 1px solid #d0d5dd;
    align-self: start;
    border-radius: 6px;
    position: relative;
    background-color: white;
    cursor: pointer;
}

.checkbox-input:checked + .checkmark {
    border: 1px solid #0c52e9;
}

.checkbox-input:checked + .checkmark::after {
    content: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxNCIgaGVpZ2h0PSIxNCIgdmlld0JveD0iMCAwIDI0IDI0Ij48cGF0aCBmaWxsPSJub25lIiBzdHJva2U9IiMwQzUyRTkiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIgc3Ryb2tlLXdpZHRoPSIzLjIiIGQ9Im01IDEybDUgNUwyMCA3Ii8+PC9zdmc+");
    position: absolute;
    bottom: 4px;
    right: 4px;
    width: 12px;
    height: 12px;
}

.rev td {
    height: 75px;
    border-color: #e5e7ea;
    border-top-width: 1px;
}

/* Dark mode styles */

.dark .rev td {
    border-color: #383F45;
}

.dark th,
.dark th span {
    color: #9EA5AD;
}

.dark table tr:hover td {
    background-color: inherit;
}

.dark .rev tr {
    background-color: #24292e;
}

.dark .carddark {
    background-color: #24292e;
}

.dark tr {
    background-color: #24292e;
}

.dark .status-mark {
    background-color: #e5e7ea;
}

.dark .status-wrapper {
    color: white;
}

.dark .green-custom {
    background-color: #2f9461;
}

.dark .blue-custom {
    background-color: #175CD3;
}

.dark .yellow-custom {
    background-color: #c8811a;
}

.dark .red-custom {
    background-color: #cd3636;
}

.dark .gray-custom {
    background-color: #454c52;
    color: white;
}

.dark .pay-icon {
    background-color: white;
    border-radius: 5px;
}

.dark .form-select {
    color: #fafafa;
    background-color: #383f45;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23fafafa' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
}


@media (max-width: 768px) {
    .tableContainer {
        overflow-x: scroll;
        /* width: calc(100% - 64px); */
        width: calc(100vw - 64px);
    }

    .table-nav {
        width: calc(100vw - 64px);
    }

    .tableContainer table {
        min-width: 850px;
    }
}

@media (max-width: 374px) {
    .tableContainer,
    .table-nav {
        width: calc(374px - 64px);
    }
}
</style>
