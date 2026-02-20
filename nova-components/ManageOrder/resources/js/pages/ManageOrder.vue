<template>
    <div :class="{ 'isSeller': isSeller }" class="manage-container flex flex-row gap-8">
        <div>

            <Head title="Manage Order"/>
            <Heading class="mb-6 font-semibold text-gray-700 main-title dark:text-white mr-3">Manage Order
                #{{ orderInfo.orderId }}
                <label v-if="isSeller"
                       :class="['inline-flex items-center align-middle status', getStatusColor(orderInfo.display_name)]">
                    <span class="rounded-full status-mark"></span> {{ orderInfo.display_name }}
                </label>
                <div v-if="!isSeller" ref="dropdownRef" class="status-dropdown align-middle">
                    <button :class="getStatusColor(orderInfo.display_name)" class="status flex items-center"
                            @click="toggleDropdown">
                        <span class="w-2 h-2 rounded-full status-mark"></span>
                        {{ selectedStatus?.label }}
                        <svg fill="currentColor" height="18" viewBox="0 0 24 24" width="18"
                             xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-8.4 8.4a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32l8.4-8.4Z"/>
                            <path
                                d="M5.25 5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3V13.5a.75.75 0 0 0-1.5 0v5.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V8.25a1.5 1.5 0 0 1 1.5-1.5h5.25a.75.75 0 0 0 0-1.5H5.25Z"/>
                        </svg>
                    </button>
                    <transition name="fade-dropdown">
                        <ul v-if="dropdownOpen" class="dropdown-menu absolute bg-white rounded-lg z-10 ">
                            <li v-for="status in statuses" :key="status.value" @click="changeStatus(status)">
                                <span class="w-2 h-2 rounded-full shrink-0 status-mark"></span>
                                {{ status?.label }}
                            </li>
                        </ul>
                    </transition>
                </div>
            </Heading>
            <span class="block mt-3 subtitle">Change the status for this specific order</span>
            <div class="content">
                <h1 class="text-gray-700 font-semibold heading_454C52 title-h1 ff dark:text-white mt-8">Update Order
                    Status</h1>
                <div class="flex items-center gap-6 mt-8">
                    <a v-if="!isSeller" :href="`/admin/resources/orders/${orderId}/edit`"
                       class="action-btn flex justify-center items-center gap-2 edit-order">
                        <svg fill="currentColor" height="18" viewBox="0 0 24 24" width="18"
                             xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-8.4 8.4a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32l8.4-8.4Z"/>
                            <path
                                d="M5.25 5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3V13.5a.75.75 0 0 0-1.5 0v5.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V8.25a1.5 1.5 0 0 1 1.5-1.5h5.25a.75.75 0 0 0 0-1.5H5.25Z"/>
                        </svg>
                        <span class="font-semibold">Edit Order</span>
                    </a>
                    <button class="action-btn flex justify-center gap-2 items-center order-issue-btn"
                            @click="OpenModal">
                        <span>
                            <svg fill="none" height="18" viewBox="0 0 14 18" width="14"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12.625 10.6875V8.71875C12.625 7.32078 11.4917 6.1875 10.0938 6.1875H8.96875C8.50276 6.1875 8.125 5.80974 8.125 5.34375V4.21875C8.125 2.82078 6.99172 1.6875 5.59375 1.6875H4.1875M4.1875 11.25H9.8125M4.1875 13.5H7M5.875 1.6875H2.21875C1.75276 1.6875 1.375 2.06526 1.375 2.53125V15.4688C1.375 15.9347 1.75276 16.3125 2.21875 16.3125H11.7812C12.2472 16.3125 12.625 15.9347 12.625 15.4688V8.4375C12.625 4.70958 9.60292 1.6875 5.875 1.6875Z"
                                    stroke="white" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                            </svg>
                        </span>
                        <span class="font-semibold">Report Order Issue</span>
                    </button>
                    <button
                        v-if="!isLoading"
                        :class="(isCompleteLoading || orderInfo.sellerAssignedId !== currentSellerId) || !isClaimed || isComplete ? 'bg-white text-gray-700 disabled:cursor-not-allowed'  : 'bg-027A48 text-white'"
                        :disabled="isCompleteLoading || !isClaimed || isComplete"
                        class="action-btn flex justify-center gap-2 flex-row items-center complete-order-btn relative"
                        @click="completeOrder">
                        <span v-if="isComplete">
                            <svg fill="none" height="14" viewBox="0 0 15 14" width="15"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.45 10.15L11.7375 4.8625L10.6875 3.8125L6.45 8.05L4.3125 5.9125L3.2625 6.9625L6.45 10.15ZM2.25 13.75C1.8375 13.75 1.48438 13.6031 1.19063 13.3094C0.896875 13.0156 0.75 12.6625 0.75 12.25V1.75C0.75 1.3375 0.896875 0.984375 1.19063 0.690625C1.48438 0.396875 1.8375 0.25 2.25 0.25H12.75C13.1625 0.25 13.5156 0.396875 13.8094 0.690625C14.1031 0.984375 14.25 1.3375 14.25 1.75V12.25C14.25 12.6625 14.1031 13.0156 13.8094 13.3094C13.5156 13.6031 13.1625 13.75 12.75 13.75H2.25ZM2.25 12.25H12.75V1.75H2.25V12.25Z"
                                    fill="#009E28"/>
                            </svg>
                        </span>
                        <div v-if="isCompleteLoading" class="w-6 h-5 absolute">
                            <Loader :isBlue="!isSeller"/>
                        </div>
                        <span :class="isCompleteLoading ? 'opacity-0' : ''" class="font-semibold">{{
                                isComplete ? 'Order Completed' : 'Complete Order'
                            }}</span>
                    </button>
                    <div>
                        <IssueOrderModal v-model:show="showIssueModal" :isSeller="isSeller" :orderId="orderId"/>
                    </div>
                </div>
            </div>
            <div class="content flex flex-col gap-4">
                <h1 class="text-gray-700 font-semibold heading_454C52 title-h1 ff dark:text-white mt-8">Order
                    Details</h1>
                <div class="flex gap-8 detailsBlock">
                    <Card :cardHeader="'Account Details'" :isSeller="isSeller" :items="orderInfo.accountDetails"
                          :showUpper="true"></Card>
                    <Card :cardHeader="'Customization'" :isSeller="isSeller" :items="orderInfo.customization"
                          :showDown="true"></Card>
                </div>
            </div>
            <div class="content flex flex-col gap-4">
                <h1 class="text-gray-700 font-semibold heading_454C52 title-h1 ff dark:text-white mt-8">Other
                    Information</h1>
                <Card :cardHeader="'General'" :isSeller="isSeller" :items="orderInfo.general"/>
                <Card v-if="!isSeller" :cardHeader="'Order Information'" :isSeller="isSeller"
                      :items="orderInfo.orderInformation"/>
            </div>
        </div>
        <div>
            <div class="flex gap-4 mb-4 ">
                <a :href="isSeller ? './dashboards/seller-order-overview' : '/admin/resources/orders'"
                   class="action-btn flex justify-center items-center btn back-btn">Back</a>
                <button :class="isClaimed || isComplete ? 'order-assigned disabled:cursor-not-allowed' : 'order-claim'"
                        :disabled="isClaimed || isComplete"
                        class="action-btn flex justify-center items-center gap-2 btn" @click="handleClaimOrOpenModal">
                    <div v-if="isClaimProcessing" class="w-6 h-5 absolute">
                        <Loader :is-white="true"/>
                    </div>
                    <template v-else>
                        <svg fill="none" height="18" viewBox="0 0 18 18" width="18" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_2607_1933)">
                                <path
                                    d="M12 15.75V14.25C12 13.4544 11.6839 12.6913 11.1213 12.1287C10.5587 11.5661 9.79565 11.25 9 11.25H3.75C2.95435 11.25 2.19129 11.5661 1.62868 12.1287C1.06607 12.6913 0.75 13.4544 0.75 14.25V15.75M12.75 8.25L14.25 9.75L17.25 6.75M9.375 5.25C9.375 6.90685 8.03185 8.25 6.375 8.25C4.71815 8.25 3.375 6.90685 3.375 5.25C3.375 3.59315 4.71815 2.25 6.375 2.25C8.03185 2.25 9.375 3.59315 9.375 5.25Z"
                                    stroke="white" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_2607_1933">
                                    <rect fill="white" height="18" width="18"/>
                                </clipPath>
                            </defs>
                        </svg>
                        {{ isClaimed || isComplete ? 'Order Assigned' : isSeller ? 'Claim Order' : 'Assign Seller' }}
                        {{ !isSeller && (isClaimed || isComplete) ? 'to ' + orderInfo.sellerAssigned : '' }}
                    </template>

                </button>
            </div>
            <button v-if="isClaimed && !isSeller && !isComplete"
                    class="flex justify-center items-center gap-2 btn order-claim" @click="handleClaimOrOpenModal">
                <svg fill="none" height="18" viewBox="0 0 18 18" width="18" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_2607_1933)">
                        <path
                            d="M12 15.75V14.25C12 13.4544 11.6839 12.6913 11.1213 12.1287C10.5587 11.5661 9.79565 11.25 9 11.25H3.75C2.95435 11.25 2.19129 11.5661 1.62868 12.1287C1.06607 12.6913 0.75 13.4544 0.75 14.25V15.75M12.75 8.25L14.25 9.75L17.25 6.75M9.375 5.25C9.375 6.90685 8.03185 8.25 6.375 8.25C4.71815 8.25 3.375 6.90685 3.375 5.25C3.375 3.59315 4.71815 2.25 6.375 2.25C8.03185 2.25 9.375 3.59315 9.375 5.25Z"
                            stroke="white" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                    </g>
                    <defs>
                        <clipPath id="clip0_2607_1933">
                            <rect fill="white" height="18" width="18"/>
                        </clipPath>
                    </defs>
                </svg>
                Change seller
            </button>


            <div>
                <ClaimOrderModal v-model:show="showModal" :currentSellerId="currentSellerId" :isSeller="isSeller"
                                 :teamMembers="teamMembers" @claim="claimOrder"/>
            </div>
            <div class="flex flex-col card-commission p-4 mt-8 mb-8">
                <span class="text-sm text-gray-700 font-semibold font-medium mb-3 dark:text-white">{{
                        isSeller ? "Your Commission" : "Supplier's commission"
                    }}</span>
                <div class="flex gap-2">
                    <component :is="BanknotesIcon" class="w-6 h-6 darkicon currency-icon"></component>
                    <span class="text-lg font-semibold text-gray-700 dark:text-white">
                        {{ orderInfo?.commission ? orderInfo.commission : '0.00' }}
                    </span>
                </div>
            </div>

            <div class="chat-block relative">
                <span v-if="!isLoading && isSeller && !currentUserCanChat && isClaimed" class="font-semibold text-lg">
                    Сhat is not available for current seller
                </span>
                <template v-else>
                    <template v-if="isMobile && !isChatOpen">
                        <div class="chat-button">
                            <button class="w-full px-2 py-4 rounded-lg font-semibold" @click="isChatOpen = !isChatOpen">
                                Open
                                Chat
                            </button>
                        </div>
                        <Chat v-if="isChatOpen" :can-chat="currentUserCanChat"
                              :chat-id="orderId" :is-order-loading="isLoading" :is-seller="isSeller"></Chat>
                    </template>
                    <Chat :can-chat="currentUserCanChat"
                          :chat-id="orderId" :is-order-loading="isLoading" :is-seller="isSeller"></Chat>
                </template>
            </div>
        </div>
    </div>
</template>

<script setup>
import {onMounted, onUnmounted, ref, computed} from 'vue';
import axios from 'axios';
import Card from '../components/Card.vue';
import Chat from '../components/Chat.vue'
import {BanknotesIcon} from '@heroicons/vue/24/solid';
import ClaimOrderModal from '../components/ClaimOrderModal.vue';
import IssueOrderModal from '../components/IssueOrderModal.vue';
import Loader from '../components/Loader.vue';

const orderInfo = ref({});
const orderId = Nova.config('orderId');
const isClaimed = ref(false);
const isComplete = ref(false);
const isCompleteLoading = ref(false);
const showModal = ref(false);
const showIssueModal = ref(false);
const teamMembers = ref({});
const currentSellerId = ref({});
const isChatOpen = ref(false);
const isSeller = ref(false);

const dropdownOpen = ref(false);
const dropdownRef = ref(null);
const statuses = ref([]);

const selectedStatus = ref();
const currentUserCanChat = ref(false)
const isLoading = ref(false)
const isClaimProcessing = ref(false)

const toggleDropdown = () => {
    dropdownOpen.value = !dropdownOpen.value;
};

const handleClickOutside = (event) => {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
        dropdownOpen.value = false;
    }
};

const changeStatus = (status) => {
    selectedStatus.value = status;
    dropdownOpen.value = false;
    axios.post(`/api/change-order-status`, {
        statusId: status.id,
        orderId: orderId
    })
        .then(response => {
            Nova.success('Order status updated successfully');
        })
        .catch(error => {
            console.error('Error updating status:', error);
        });
};

const fetchOrder = async (orderId) => {
    try {
        isLoading.value = true
        const response = await axios.get(`/api/order-info?orderId=${orderId}`);
        orderInfo.value = response.data;
        isClaimed.value = response.data.status === 'Claimed';
        isComplete.value = response.data.status === 'Completed';
        statuses.value = response.data.statuses;
        selectedStatus.value = statuses.value?.find(status => status?.label === response.data.display_name);
        currentUserCanChat.value = response.data.current_user_can_chat;
    } catch (error) {
        console.error('Failed to fetch orders:', error);
    } finally {
        isLoading.value = false
    }
};


const sellerTeam = async (isSeller) => {
    try {
        const response = await axios.get(`/api/sub-sellers`);
        teamMembers.value = !isSeller ? response.data?.filter(item => !item.claimed_orders?.includes(+orderId)) : response.data;
        const mainSeller = teamMembers.value.find(member => member.is_main_seller);
        currentSellerId.value = mainSeller ? mainSeller.id : null;
    } catch (error) {
        console.error('Failed to fetch sellers:', error);
    }
}

const updateSelectedStatus = (response) => {
    if (!statuses.value.length) return;

    const foundStatus = statuses.value.find(status => status?.label === response.data.display_name);

    if (foundStatus) {
        selectedStatus.value = foundStatus;
    } else {
        selectedStatus.value = {label: "Unknown", value: ""};
    }
};

const isSoloSeller = computed(() => teamMembers.value.length === 1);

const OpenModal = () => {
    showIssueModal.value = true;
}

const handleClaimOrOpenModal = () => {
    if (isSoloSeller.value && currentSellerId.value) {
        claimOrder(currentSellerId.value);
    } else {
        showModal.value = true;
    }
};

const isMobile = ref(window.innerWidth < 768);

const updateScreenSize = () => {
    isMobile.value = window.innerWidth < 768;
};

onMounted(() => {
    if (orderId) {
        fetchOrder(orderId);
    } else {
        console.warn('Order ID not provided');
    }
    window.addEventListener('resize', updateScreenSize);
    document.addEventListener("click", handleClickOutside);

    const customData = Nova.config('customData');
    const roles = customData.currentUser.roles;
    isSeller.value = roles.some(item => item.name === 'seller');

    sellerTeam(isSeller.value);
});

onUnmounted(() => {
    window.removeEventListener('resize', updateScreenSize);
    document.removeEventListener("click", handleClickOutside);
});

const claimOrder = async (sellerId) => {
    showModal.value = false;
    try {
        isClaimProcessing.value = true

        await axios.post('/api/claim-order', null, {
            params: {
                orderId: orderId,
                sellerId: sellerId,
                is_admin: !isSeller.value
            }
        });
        await fetchOrder(orderId)
        isClaimed.value = true;
        Nova.success('Order claimed.')
    } catch (error) {
        console.error('Failed to fetch orders:', error);
    } finally {
        isClaimProcessing.value = false
    }
}

const completeOrder = async () => {
    isCompleteLoading.value = true;
    try {
        await axios.post(`/api/complete-order?orderId=${orderId}`);
        isComplete.value = true;
    } catch (error) {
        Nova.error(error?.response?.data?.message ?? 'Something went wrong.')
        console.error('Failed to fetch orders:', error);
    } finally {
        isCompleteLoading.value = false;
    }
}

const getStatusColor = (status) => {
    if (!status || typeof status !== 'string') {
        return 'status';
    }

    switch (true) {
        case status === 'Completed':
            return 'text-green-500 dark:text-green-400 status-completed';
        case status === 'Payment In Progress':
        case status === 'New':
            return 'status-inprogress';
        case status.startsWith('Claimed'):
            return 'text-blue-500 dark:text-blue-400 status-claimed';
        case status.startsWith('Canceled'):
        case status === 'Payment Failure':
            return 'text-blue-500 dark:text-blue-400 status-canceled';
        case status === 'Awaiting Input':
            return 'text-red-500 dark:text-red-400 status-awaiting';
        case status === 'Unclaimed':
            return 'text-gray-500 dark:text-gray-400 status-unclaimed';
        default:
            return 'status';
    }
}
</script>

<style scoped>
.manage-container > :first-child {
    width: 64%;
}

.manage-container > :last-child {
    width: 33%;
}

.main-title {
    display: inline;
    font-family: "Inter", sans-serif !important;
    font-size: 30px;
    line-height: 38px;
}

.title-h1 {
    font-size: 18px;
}

.subtitle {
    color: #9EA5AD;
}

.status {
    padding: 2px 8px;
    border-radius: 16px;
    background-color: #E5E7EA;
    color: #596066;
    font-size: 12px;
    line-height: 18px;
    font-weight: 600;
    position: relative;
    top: -2px;
}

.status-mark {
    width: 6px;
    height: 6px;
    background-color: #596066;
    margin-right: 6px;
}

.action-btn {
    transition: background-color 0.2s ease-in-out;
}

.order-issue-btn {
    background-color: #dd1414;
    font-size: 14px;
    padding: 10px 16px;
    border-radius: 8px;
    color: #fff;
}

.order-issue-btn:hover {
    background-color: #C62828;
}

.complete-order-btn {
    font-size: 14px;
    padding: 10px 16px;
    border: 1px solid #027A48;
    color: #000;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
}

.isSeller .back-btn {
    color: #D41F79;
}

.back-btn {
    flex: 1;
    font-weight: 600;
    color: #0C52E9;
    background: #fff;
    border-radius: 8px;
    width: 100%;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
}

.complete-order-btn:hover {
    background-color: #f1f1f1;
}


.back-btn:hover {
    background-color: #f1f1f1;
}

.order-claim,
.order-assigned {
    flex: 1;
    font-weight: 600;
    color: #fff;
    border-radius: 8px;
    width: 100%;
    background-color: #0C52E9;
}

.order-claim:hover {
    background-color: #1D4ED8;
}

.isSeller .order-claim {
    background-color: #D41F79;
}

.isSeller .order-claim:hover {
    background-color: #c5126b
}

.order-assigned {
    background: #027A48;
}

.isSeller .currency-icon {
    color: #D41F79;
}

.currency-icon {
    color: #0C52E9;
}

.card-commission {
    border-radius: 8px;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
}

.dark .card-commission {
    background-color: #24292E;
}

.status-inprogress {
    background-color: #FFF6ED;
    color: #C4320A;
}

.status-inprogress .status-mark {
    background-color: #FB6514;
}

.status-completed {
    color: #027A48;
    background-color: #ECFDF3;
}

.status-completed .status-mark {
    background-color: #12B76A;
}

.status-claimed {
    color: #175CD3;
    background-color: #EFF8FF;
}

.status-claimed .status-mark {
    background-color: #2E90FA;
}

.status-awaiting,
.status-canceled {
    color: #B42318;
    background-color: #FEF3F2;
}

.status-awaiting .status-mark,
.status-canceled .status-mark {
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

.dark .status-inprogress {
    background-color: #C4320A;
    color: #FFF6ED;
}

.dark .status-awaiting,
.dark .status-canceled {
    color: #FEF3F2;
    background-color: #B42318;
}

.chat-button {
    display: none;
}

.isSeller .chat-button button {
    background-color: #D41F79;
    color: #fff;
}

.isSeller .chat-button button:hover {
    background-color: #c5126b;
}

.status-dropdown {
    position: relative;
    display: inline-block;
}

.status-dropdown svg {
    margin-left: 6px;
}

.dropdown-menu {
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    list-style: none;
    margin: 5px 0 0;
    min-width: 132px;
    max-width: 200px;
    width: fit-content;
    height: 200px;
    overflow-y: auto;
}

.dropdown-menu li {
    padding: 8px 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 4px;
    color: #596066;
    font-size: 12px;
    line-height: 16px;
    font-weight: 600;
    transition: background-color 0.2s ease-in;
}

.dropdown-menu li:hover {
    background-color: #F6F7F9;
    transition: background-color 0.1s ease-out;
}

.dark .dropdown-menu {
    background-color: #24292E
}

.dark .dropdown-menu li {
    color: #fff;
}

.dark .dropdown-menu li:hover {
    background-color: #383F45;
}

.edit-order {
    background-color: #0C52E9;
    font-size: 14px;
    padding: 10px 16px;
    border-radius: 8px;
    color: #fff;
}

.edit-order:hover {
    background-color: #1D4ED8;
}

@media (max-width: 768px) {
    .manage-container {
        flex-direction: column;
    }

    .manage-container > :last-child,
    .manage-container > :first-child {
        width: 100%;
    }

    .chat-button {
        display: block;
    }
}

@media (max-width: 550px) {
    .detailsBlock {
        flex-direction: column;
    }
}

/* #region Dropdown animation */
.fade-dropdown-enter-active, .fade-dropdown-leave-active {
    transition: opacity 0.2s ease, transform 0.1s ease;
}

.fade-dropdown-enter-from, .fade-dropdown-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}

.fade-dropdown-enter-to, .fade-dropdown-leave-from {
    opacity: 1;
    transform: translateY(0);
}

/* #endregion */
</style>
