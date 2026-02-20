<script setup>
import {ref, computed, onMounted, onUnmounted, watch, nextTick} from 'vue';
import axios from 'axios';
import Pagination from '../Pagination.vue';
import {EyeIcon} from '@heroicons/vue/24/solid';
import {Image} from 'lucide-vue-next';
import * as Ably from 'ably';

const activeTab = ref('Claimed');
const searchQuery = ref('');
const currentPage = ref(1);
const itemsPerPage = 5;

const isSeller = ref(false);

const magicLineLeft = ref(0);
const magicLineWidth = ref(0);

const currency = ref(null)

const tabs = [
    {name: 'Claimed'},
    {name: 'Unclaimed'},
    {name: 'Awaiting Input'},
    {name: 'Completed'}
];

const allOrders = ref([]);

const ably = ref(false)

const customData = Nova.config('customData');
const authToken = Nova.config('sToken');
const channel = ref(null)
const ablyKey = Nova.config('ably_key')
const initializeAbly = () => {
    ably.value = new Ably.Realtime({
        key: ablyKey,
        clientId: String(customData.currentUser.id),
        authUrl: `/api/broadcasting/auth`,
        authHeaders: {
            'Authorization': `Bearer ${authToken}`
        }
    });

    // Handle connection state changes
    ably.value.connection.on('connected', () => {
        console.log('Connected to Ably!');
    });

    ably.value.connection.on('failed', () => {
        console.error('Failed to connect to Ably');
    });
};

const updateMagicLine = () => {
    nextTick(() => {
        const activeTabElement = document.querySelector('.table-nav .table-tab.active');
        if (activeTabElement) {
            magicLineLeft.value = activeTabElement.offsetLeft;
            magicLineWidth.value = activeTabElement.offsetWidth;
        }
    });
};

const fetchOrders = async () => {
    try {
        const response = await axios.get('/api/orders');
        const responseCurrency = await axios.get('/api/currency');
        currency.value = responseCurrency.data
        allOrders.value = response.data;
    } catch (error) {
        console.error('Failed to fetch orders:', error);
    }
};

const filteredOrders = computed(() => {
    return allOrders.value.filter((order) => {
        const matchesTab = activeTab.value === 'Claimed'
            ? (order.claimStatus.startsWith('Claimed') || order.claimStatus === 'In Process')
            : order.claimStatus === activeTab.value;
        const matchesSearch = searchQuery.value === '' || Object.values(order).some(value =>
            String(value).toLowerCase().includes(searchQuery.value.toLowerCase())
        );
        return matchesTab && matchesSearch;
    });
});

const paginatedOrders = computed(() => {
    const start = (currentPage.value - 1) * itemsPerPage;
    const end = start + itemsPerPage;
    return filteredOrders.value.slice(start, end);
});

const totalPages = computed(() => Math.ceil(filteredOrders.value.length / itemsPerPage));

const productImageUrl = (order) => {
    if (!order || !order.productImage) {
        return null;
    }

    if (typeof order.productImage === "string" && order.productImage.startsWith("http")) {
        return order.productImage;
    }

    return order.productImage ? `/storage/${order.productImage}` : null
};

const handleTabClick = (tabName) => {
    activeTab.value = tabName;
    currentPage.value = 1;
};

const getStatusColor = (status) => {
    switch (true) {
        case status.toLowerCase() === 'in process':
            return 'text-orange-500 dark:text-orange-400 status-unclaimed';

        case status.toLowerCase().startsWith('claimed'):
            return 'text-blue-500 dark:text-blue-400 status-claimed';

        case status.toLowerCase() === 'awaiting input':
            return 'text-red-500 dark:text-red-400 status-awaiting';
        case status.toLowerCase() === 'completed':
            return 'text-green-500 dark:text-green-400 status-completed';
        default:
            return 'text-gray-500 dark:text-gray-400';
    }
};

watch(activeTab, () => {
    updateMagicLine();
});

onMounted(() => {
    fetchOrders();

    const customData = Nova.config('customData');
    const roles = customData.currentUser.roles;
    isSeller.value = roles.some(item => item.name === 'seller');

    initializeAbly()
    channel.value = ably.value.channels.get('seller');

    channel.value.subscribe('UpdateSellerOrdersList', async (message) => {
        const type = message.data.type
        const order = message.data.order
        if (type === 'push') {
            allOrders.value.unshift(order)
        }
        if (type === 'update') {
            const index = allOrders.value.findIndex(item => item.id === order.id)
            if (index !== -1) {
                allOrders.value[index] = {
                    ...allOrders.value[index],
                    ...order
                }
            }
        }
    })

    updateMagicLine();
});

onUnmounted(() => {
    if (channel.value) {
        channel.value.unsubscribe()
    }

    if (ably.value) {
        ably.value.close();
    }
})
</script>

<template>
    <div :class="{ 'isSeller' : isSeller }" class="w-full !important seller-table">
        <div class="flex justify-between items-center mb-6 px-4">
            <h2 class="break-words text-xl font-semibold dark:text-white">Recent Orders</h2>
            <div class="flex items-start gap-3">
                <div class="relative w-[320px]">
                    <div class="relative flex items-center">
                        <svg class="absolute left-3 w-5 h-5 dark:text-gray-400" fill="none" stroke="currentColor"
                             style="    position: relative;
    left: 32px;" viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"/>
                        </svg>
                        <input v-model="searchQuery"
                               class="darkInput btn-shadow w-full h-11 pl-10 pr-4 text-base placeholder-gray-400 bg-white !important dark:text-white border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:border-gray-200 dark:focus:border-gray-500"
                               placeholder="Search"
                               type="text"/>
                    </div>
                </div>

                <button
                    class="darkInput btn-shadow h-11 flex items-center gap-2 px-4 py-2 bg-white !important dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 !important">
                    <svg class="w-4 h-4 dark:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"
                            stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"/>
                    </svg>
                    <span class="text-sm font-semibold dark:text-white">Export</span>
                </button>

                <button class="text-gray-400 hover:bg-gray-50 !important rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"
                            stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="relative border-b !important">
            <nav class="table-nav px-4 flex gap-4">
                <button v-for="tab in tabs" :key="tab.name"
                        :class="['table-tab px-4 -mb-px font-medium text-sm relative truncate', activeTab === tab.name ? 'text-pink-500 dark:text-pink-400 active' : 'text-gray-dark hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-[#4a5568] !important']"
                        @click="handleTabClick(tab.name)">
                    {{ tab.name }}
                </button>
            </nav>
            <div
                id="magic-line"
                :style="{
                    width: magicLineWidth + 'px',
                    left: magicLineLeft + 'px',
                    transition: 'left 0.3s ease, width 0.3s ease'
                }"
            ></div>
        </div>

        <div class="w-full overflow-x-auto tableContainer">
            <table class="w-full table-fixed sellerTable">
                <thead>
                <tr class="text-left text-gray-dark">
                    <th class="w-1/6 p-4 text-xs font-medium">Commission</th>
                    <th class="w-1/6 p-4 text-xs font-medium">Order ID</th>
                    <th class="w-1/6 p-4 text-xs font-medium">Due Date</th>
                    <th class="w-1/6 p-4 text-xs font-medium">Status</th>
                    <th class="w-1/4 p-4 text-xs font-medium">Product Name</th>
                    <th class="w-1/12 p-4 text-xs font-medium"></th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="order in paginatedOrders" :key="order.readable_id"
                    class="border-t !important hover:bg-gray-50 !important">
                    <td :class="order.amount > 0 ? 'text_53B483 font-bold' : 'text_454C52 font-bold'"
                        class="py-6 px-6 truncate dark:text-gray-300">
                        {{ order.commission ? Number(order.commission).toFixed(2) : '0.00' }} <span>{{
                            currency?.symbol
                        }}</span>
                    </td>
                    <td :title="`${order.readable_id} (+${order.total_products})`"
                        class="px-6 py-4 font-semibold truncate dark:text-gray-300">{{ order.readable_id }}
                        (+{{ order.total_products }})
                    </td>
                    <td class="px-6 py-4 truncate dark:text-gray-300">{{ order.dueDate }}</td>
                    <td class="px-6 py-4">
                <span :class="['inline-flex items-center status', getStatusColor(order.claimStatus)]">
                  <span class="rounded-full status-mark"></span>
                  {{ order.claimStatus }}
                </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-9 h-9 min-w-9 rounded-full overflow-hidden flex-shrink-0 product-img flex justify-center items-center">
                                <img v-if="productImageUrl(order)" :alt="order.productName"
                                     :src="productImageUrl(order)"
                                     class="w-full h-full object-cover object-center"/>
                                <Image v-else size="16"/>
                            </div>
                            <span class="truncate font-medium dark:text-gray-300">{{ order.productName }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center">
                            <a :href="`/admin/manage-order?orderId=${order.id}`"
                               class="flex items-center space-x-2 btn btn-view">
                                <component :is="EyeIcon" class="view-icon darkicon"/>
                                <span class="font-medium">View Order</span>
                            </a>
                        </div>
                    </td>
                </tr>
                <tr v-if="paginatedOrders.length === 0">
                    <td class="py-8 text-center text-gray-500 text-gray-dark" colspan="6">No orders found for the
                        selected criteria
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="seller-pagination">
            <Pagination :currentPage="currentPage" :isSeller="isSeller" :totalPages="totalPages"
                        @update:currentPage="currentPage = $event"/>
        </div>
    </div>
</template>


<style scoped>
.sellerTable thead th {
    padding: 25px 24px 13px 24px;
}

.border-gray-300 {
    border-color: #CED2D6;
}

.break-words {
    word-break: break-word;
}

.btn-shadow {
    box-shadow: 0 1px 2px 0 rgba(16, 24, 40, 0.05);
}

tbody tr:nth-child(odd) td {
    background-color: #F6F7F9;
}

tbody tr:last-child td:first-child {
    border-radius: 0 0 0 8px;
}

tbody tr:last-child td:last-child {
    border-radius: 0 0 8px 0;
}

tbody tr:last-child td {
    border-bottom: 0 solid #383F45 !important;
}

.dark tbody tr:nth-child(odd) td {
    background-color: #383F45;
}

.font-medium {
    font-weight: 600;
}

.border-b-2 {
    border-bottom-width: 2px;
    border-color: #0c52e9;
}

.isSeller .border-b-2 {
    border-bottom-width: 2px;
    border-color: #D41F79;
}

.table-tab {
    position: relative;
    padding-block: 14px;
}

.table-tab.active {
    color: #D41F79;
}

/* .table-tab.active:after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  height: 2px;
  width: 100%;
  border-top-left-radius: 12px;
  border-top-right-radius: 12px;
  background-color: #0C52E9;
}

.isSeller .table-tab.active:after {
  background-color: #D41F79;
} */

.product-img {
    background-color: #E5E7EA;
}

.dark .product-img {
    background-color: #454C52;
}

.view-icon {
    width: 10px;
    height: 10px;
}

.pt-6 {
    padding-top: 24px;
}

.isSeller .table-nav button:hover {
    color: #D41F79;
}

.dark {
    background-color: #24292E !important;
    color: #e2e8f0;
}

.dark .border-b {
    border-color: #2d3748 !important;
}

.dark .sellerTable th {
    border-bottom: 1px solid #383F45;
}

.dark .sellerTable td {
    border-bottom: 1px solid #383F45;
}

.dark .hover\:bg-gray-50:hover {
    background-color: #383F45 !important;
}

.dark .text-gray-300 {
    color: #e2e8f0;
}

.placeholder-gray-400::placeholder {
    color: #9EA5AD
}

.dark .text-gray-dark,
.dark .placeholder-gray-400::placeholder {
    color: #9EA5AD;
}

html.dark .darkInput {
    background-color: #383F45;
    border-color: #383F45;
}

.status {
    padding: 2px 8px;
    border-radius: 16px;
    background-color: #E5E7EA;
    color: #596066;
    font-size: 12px;
    line-height: 18px;
    font-weight: 600;
}

.status-mark {
    width: 6px;
    height: 6px;
    background-color: #596066;
    margin-right: 6px;
}

.status-claimed {
    color: #175CD3;
    background-color: #EFF8FF;
}

.status-claimed .status-mark {
    background-color: #2E90FA;
}

.status-completed {
    color: #027A48;
    background-color: #ECFDF3;
}

.status-completed .status-mark {
    background-color: #12B76A;
}

.status-awaiting {
    color: #B42318;
    background-color: #FEF3F2;
}

.status-awaiting .status-mark {
    background-color: #F04438;
}

.dark .status {
    background-color: #454C52;
    color: #fafafa;
}

.dark .status-mark {
    background-color: #fafafa;
}

.dark .status-claimed {
    color: #EFF8FF;
    background-color: #175CD3;
}

.dark .status-completed {
    color: #ECFDF3;
    background-color: #027A48;
}

.dark .status-awaiting {
    color: #FEF3F2;
    background-color: #B42318;
}

.seller-table {
    position: relative;
}

.seller-pagination {
    padding-top: 32px;
    position: absolute;
    left: 0;
    right: 0;
}

.table-nav {
    color: #9EA5AD;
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

    .sellerTable {
        min-width: 850px;
    }
}

@media (max-width: 374px) {
    .tableContainer,
    .table-nav {
        width: calc(374px - 64px);
    }
}

#magic-line {
    position: absolute;
    bottom: 0;
    height: 2px;
    background-color: #D41F79;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    transition: left 0.3s ease, width 0.3s ease;
    z-index: 1;
}
</style>
