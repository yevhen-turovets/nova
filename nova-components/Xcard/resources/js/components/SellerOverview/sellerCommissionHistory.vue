<script setup>
import {ref, computed, watch, onMounted, nextTick} from 'vue';
import axios from 'axios';
import Pagination from '../Pagination.vue';

const activeTab = ref('All');
const searchQuery = ref('');
const currentPage = ref(1);
const itemsPerPage = 5;
const isSeller = ref(false);
const currency = ref(null)

const magicLineLeft = ref(0);
const magicLineWidth = ref(0);

const tabs = [
    {name: 'All'},
    {name: 'Credits'},
    {name: 'Payouts'},
];

const updateMagicLine = () => {
    nextTick(() => {
        const activeTabElement = document.querySelector('.table-nav .table-tab.active');
        if (activeTabElement) {
            magicLineLeft.value = activeTabElement.offsetLeft;
            magicLineWidth.value = activeTabElement.offsetWidth;
        }
    });
};

const allTransactions = ref([]);

const fetchTransactions = async () => {
    try {
        const response = await axios.get('/api/seller-transaction');
        const responseCurrency = await axios.get('/api/currency');
        currency.value = responseCurrency.data
        allTransactions.value = response.data;
    } catch (error) {
        console.error('Failed to fetch transactions:', error);
    }
};

const filteredTransactions = computed(() => {
    return allTransactions.value.filter((transaction) => {

        const matchesTab = activeTab.value === 'All' ? true : activeTab.value === 'Payouts' ? transaction.type.display_name === 'Payout'
            : activeTab.value === 'Credits' ? transaction.type.display_name === 'Credit' : transaction.type.display_name === activeTab.value;

        const matchesSearch = searchQuery.value === '' || Object.values(transaction).some(value =>
            String(value).toLowerCase().includes(searchQuery.value.toLowerCase())
        );
        return matchesTab && matchesSearch;
    });
});

const paginatedTransactions = computed(() => {
    const start = (currentPage.value - 1) * itemsPerPage;
    const end = start + itemsPerPage;
    return filteredTransactions.value.slice(start, end);
});

const totalPages = computed(() => Math.ceil(filteredTransactions.value.length / itemsPerPage));

const handleTabClick = (tabName) => {
    activeTab.value = tabName;
    currentPage.value = 1;
};

const getStatusColor = (status) => {
    switch (status.toLowerCase()) {
        case 'waiting for approval':
            return 'status-approval';
        case 'done':
            return 'status-approved';
        case 'pending':
            return 'status-implemented';
        case 'canceled':
            return 'status-canceled';
        default:
            return 'text-gray-500 dark:text-gray-400';
    }
};

const exportToExcel = async () => {
    try {
        const response = await fetch('/api/export-excel', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({data: allTransactions.value}),
        });

        if (!response.ok) {
            throw new Error('Error');
        }

        const blob = await response.blob();
        const url = window.URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', 'export.xlsx');
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    } catch (error) {
        console.error('Error:', error);
    }
};

watch(activeTab, () => {
    updateMagicLine();
});

onMounted(() => {
    fetchTransactions();

    const customData = Nova.config('customData');
    const roles = customData.currentUser.roles;
    isSeller.value = roles.some(item => item.name === 'seller');
    updateMagicLine();
});
</script>

<template>
    <div class="seller-table">
        <div :class="{ 'isSeller' : isSeller }" class="w-full !important">
            <div class="flex justify-between items-center mb-6 px-4">
                <h2 class="break-words text-xl font-semibold dark:text-white">Commission History</h2>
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
                                   class="btn-shadow darkInput w-full h-11 pl-10 pr-4 text-base placeholder-gray-400 bg-white !important dark:text-white border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:border-gray-200 dark:focus:border-gray-500"
                                   placeholder="Search"
                                   type="text"/>
                        </div>
                    </div>

                    <button
                        class="darkInput btn-shadow h-11 flex items-center gap-2 px-4 py-2 bg-white !important dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 !important"
                        @click="exportToExcel">
                        <svg class="w-4 h-4 dark:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"
                                stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"/>
                        </svg>
                        <span class="text-sm font-semibold dark:text-white">Export</span>
                    </button>

                    <button class="text-gray-400  hover:bg-gray-50 !important rounded-lg">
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
                <nav class="px-4 flex gap-4 table-nav">
                    <button v-for="tab in tabs" :key="tab.name"
                            :class="['table-tab px-4 -mb-px font-medium text-sm relative', activeTab === tab.name ? 'active text-pink-500 dark:text-pink-400' : 'text-gray-dark hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-[#4a5568] !important']"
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
                    <tr class="text-left text-sm text-gray-dark">
                        <th class="font-medium text-xs">Amount</th>
                        <th class="font-medium text-xs">Reference</th>
                        <th class="font-medium text-xs">Date</th>
                        <th class="font-medium text-xs">Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="transaction in paginatedTransactions" :key="transaction.id"
                        class="border-t !important hover:bg-gray-50 !important">
                        <td :class="transaction.type.display_name === 'Payout' ? 'text_F34141 font-bold' : 'text_53B483 font-bold'"
                            class="py-6 px-6 truncate dark:text-gray-300">
                            {{
                                transaction.type.display_name === 'Payout' ? `- ${Number(transaction.amount).toFixed(2)}` : `+ ${Number(transaction.amount).toFixed(2)}`
                            }} <span :class="transaction.amount > 0 ? 'font-medium' : 'font-bold'">{{
                                transaction.currency
                            }}</span>
                        </td>
                        <td class="py-6 px-6 font-semibold truncate dark:text-gray-300">{{ transaction.id }}</td>
                        <td class="py-6 px-6 truncate dark:text-gray-300">{{ transaction.actual_transaction_date }}</td>
                        <td class="py-6 px-6">
                <span :class="['inline-flex items-center status', getStatusColor(transaction.status.display_name)]">
                  <span class="w-2 h-2 rounded-full mr-2 status-mark"></span>
                  {{ transaction.status.display_name }}
                </span>
                        </td>
                    </tr>
                    <tr v-if="paginatedTransactions.length === 0">
                        <td class="py-8 text-center text-gray-500 text-gray-dark" colspan="6">No transactions found for
                            the selected criteria
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="pt-6 seller-pagination">
            <Pagination :currentPage="currentPage" :isSeller="isSeller" :totalPages="totalPages"
                        @update:currentPage="currentPage = $event"/>
        </div>
    </div>
</template>


<style scoped>
.font-medium {
    font-weight: 600;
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

.sellerTable thead th {
    padding: 25px 24px 13px 24px;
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

.btn-view {
    background: #0c52e9;
    border-radius: 8px;
    padding: 8px;
    font-size: 12px;
}

.seller-table {
    position: relative;
}

.seller-pagination {
    position: absolute;
    bottom: -77px;
    left: 0;
    right: 0;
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
    background-color: #596066;
    margin-right: 6px;
}

.status-canceled {
    background-color: #FEF3F2;
    color: #B42318;
}

.status-approved {
    background-color: #ECFDF3;
    color: #027A48;
}

.status-approval {
    background-color: #FFF6ED;
    color: #C4320A;
}

.status-implemented {
    background-color: #EFF8FF;
    color: #175CD3;
}

.status-canceled .status-mark {
    background-color: #F04438;
}

.status-approved .status-mark {
    background-color: #12B76A;
}

.status-approval .status-mark {
    background-color: #FB6514;
}

.status-implemented .status-mark {
    background-color: #2E90FA;
}

.table-nav {
    color: #9EA5AD;
}

.dark .status {
    background-color: #454C52;
    color: #fafafa;
}

.dark .status-mark {
    background-color: #fafafa;
}

.dark .status-canceled {
    background-color: #B42318;
    color: #FEF3F2;
}

.dark .status-approved {
    background-color: #027A48;
    color: #ECFDF3;
}

.dark .status-approval {
    background-color: #C4320A;
    color: #FFF6ED;
}

.dark .status-implemented {
    background-color: #175CD3;
    color: #EFF8FF;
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
