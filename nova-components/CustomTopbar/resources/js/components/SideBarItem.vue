<script setup>
import {defineProps, defineEmits, computed} from 'vue';
import {
    BeakerIcon,
    Cog8ToothIcon,
    Cog6ToothIcon,
    ChartBarIcon,
    ChartPieIcon,
    ShoppingBagIcon,
    UserGroupIcon,
    CubeIcon,
    SquaresPlusIcon,
    SparklesIcon,
    EllipsisVerticalIcon,
    EllipsisHorizontalCircleIcon,
    EnvelopeIcon,
    TagIcon,
    ReceiptPercentIcon,
    LockClosedIcon,
    ChatBubbleOvalLeftIcon,
    ChatBubbleOvalLeftEllipsisIcon,
    WalletIcon,
    ScaleIcon,
    KeyIcon,
    CreditCardIcon,
    CurrencyDollarIcon,
    UserCircleIcon,
    ShieldCheckIcon,
    GlobeAltIcon,
    TruckIcon,
    BuildingStorefrontIcon, 
    UserIcon
} from '@heroicons/vue/24/solid';

// Props
const props = defineProps({
    label: String,
    isActive: Boolean,
    hasDropdown: Boolean,
    icon: String,
    linkTo: String,
    external: Boolean,
    isOpened: Boolean,
    isSeller: Boolean,
    isShowCounter: Boolean,
    countValue: {
        type: Number,
        default: 0
    },
    isSubItem: Boolean,
    closeSidebar: Function,
    subItems: Object,
});

// Emit for custom events
const emit = defineEmits(['toggle', 'activate']);

// Icon mapping
const iconsMap = {
    Cog8ToothIcon,
    Cog6ToothIcon,
    BeakerIcon,
    ChartBarIcon,
    ChartPieIcon,
    ShoppingBagIcon,
    UserGroupIcon,
    CubeIcon,
    SquaresPlusIcon,
    SparklesIcon,
    EllipsisVerticalIcon,
    EllipsisHorizontalCircleIcon,
    EnvelopeIcon,
    TagIcon,
    ReceiptPercentIcon,
    LockClosedIcon,
    ChatBubbleOvalLeftIcon,
    ChatBubbleOvalLeftEllipsisIcon,
    WalletIcon,
    ScaleIcon,
    KeyIcon,
    CreditCardIcon,
    CurrencyDollarIcon,
    UserCircleIcon,
    ShieldCheckIcon,
    GlobeAltIcon,
    TruckIcon,
    BuildingStorefrontIcon,
    UserIcon
};

const callCloseSidebar = () => {
    if (props.closeSidebar) {
        props.closeSidebar();
    }
}

// Default icon
const defaultIcon = BeakerIcon;

const toggle = () => {
    if (props.hasDropdown) {
        emit('toggle');
    }
};

const clickLink = (linkTo, external) => {
    if (external) {
        window.location = linkTo;
        callCloseSidebar();

    } else {
        emit('activate'); // Emit the activate event to parent
        Nova.visit(linkTo);
        callCloseSidebar();
    }
};

const getHeightOfItem = (subItems) => {
    console.log("subItems: ", subItems);
    const height = (subItems.length * 40) + 40;
    return `${height}px`;
};

</script>

<template>
    <div :class="[ 'sidebar-item', { 'cursor-pointer': hasDropdown }, { 'is-opened': hasDropdown && isOpened }, {'sidebar-spacer' : !label && !icon} ]"
         @click.prevent="toggle"
         :style="{ maxHeight: hasDropdown && isOpened ? getHeightOfItem(subItems) : '40px'}">
        <a v-if="linkTo" @click.prevent.stop="clickLink(linkTo, external)">
            <!-- Prevent default to handle click in code -->
            <div :class="[
                'flex items-center px-4 transition-colors rounded-md hoverAnchor',
                isActive
                    ? 'text-blue-600 bg-gray-100 dark:bg-gray-800 dark:text-blue-400 font-medium isActive'
                    : 'text-gray-700 hover:text-gray-900 dark:text-gray-300 hover:dark:text-white font-normal',
                { 'text-pink isSeller': isActive && isSeller },
            ]" :style="{ paddingBlock: '10px' }">
                <component :is="iconsMap[icon] || defaultIcon" class="w-5 h-5 darkicon" :class="{'opacity-0': !isSeller && isSubItem}"></component>
                <span class="ml-3 flex-grow dark:text-white truncate" :class="{ 'text-pink': isActive && isSeller }"
                      style="font-size: 16px; font-weight: 600;">
                    {{ label }}
                </span>
                <svg v-if="hasDropdown" xmlns="http://www.w3.org/2000/svg"
                     class="h-4 w-4 transform transition-transform darkicon" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                          d="M5.23 7.21a.75.75 0 011.06 0L10 10.93l3.71-3.72a.75.75 0 111.06 1.06l-4 4a.75.75 0 01-1.06 0l-4-4a.75.75 0 010-1.06z"
                          clip-rule="evenodd"/>
                </svg>
                <div v-if="isShowCounter && countValue > 0" class="sidebar-item-counter">
                    {{ countValue }}
                </div>
            </div>
        </a>
        <div v-else-if="!label && !icon" class="menu-spacer"></div>
        <a v-else href="#">
            <div :class="[
                'flex items-center px-4 transition-colors rounded-md hoverAnchor',
                isActive
                    ? 'text-blue-600 bg-gray-100 dark:bg-gray-800 dark:text-blue-400 font-medium isActive'
                    : 'text-gray-700 hover:text-gray-900 dark:text-gray-300 hover:dark:text-white font-normal'
            ]" :style="{ paddingBlock: '10px' }">
                <component :is="iconsMap[icon] || defaultIcon" class="w-5 h-5 darkicon"></component>
                <span class="ml-3 flex-grow dark:text-white" style="font-size: 16px; font-weight: 600;">
                    {{ label }}
                </span>
                <svg v-if="hasDropdown" xmlns="http://www.w3.org/2000/svg" :class="['sidebar-arrow', { 'rotate-180': isOpened }]"
                     class="darkicon h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                          d="M5.23 7.21a.75.75 0 011.06 0L10 10.93l3.71-3.72a.75.75 0 111.06 1.06l-4 4a.75.75 0 01-1.06 0l-4-4a.75.75 0 010-1.06z"
                          clip-rule="evenodd"/>
                </svg>
            </div>
        </a>
        <slot></slot>

    </div>
</template>

<style scoped>
.menu-spacer {
    height: 1px;
    background-color: #f6f7f9;
}

.sidebar-spacer:last-child {
    display: none;
}

.sidebar a {
  transition: background-color 0.2s ease-in;
}

.sidebar a:hover {
    transition: background-color 0.1s ease-out;
}

.sidebar-item {
    overflow: hidden;
    transition: max-height 0.2s ease-in-out, background-color 0.3s ease-in-out;
    border-radius: 8px;
}

.sidebar-item.is-opened {
    background-color: #F6F7F9;
    border-radius: 8px;
    transition: none;
}

.dark .sidebar-item.is-opened {
    background-color: #24292E;
    border-radius: 8px;
    transition: none;
}

.flex {
    display: flex;
    align-items: center;
}

.text-blue-600 {
    color: #0C52E9;
}

.text-pink {
    color: #D41F79;
}

.bg-gray-100 {
    background-color: #F6F7F9;
}

.ml-3 {
    font-size: 18px;
    font-weight: 600;
}

.dark .menu-spacer {
    background-color: #383f45;
}

.dark .bg-gray-800 {
    background-color: #1f2937;
}

.dark .text-gray-300 {
    color: #d1d5db;
}

.text-pink {
    color: #D41F79 !important;
}

.dark .hover\:text-white:hover {
    color: #ffffff;
}

.dark .hover\:bg-gray-800:hover {
    background-color: #1f2937;
}

.dark .sidebar a:hover,
.sidebar a.active {
    background-color: #24292E;
    color: #0C52E9;
    border-radius: 8px;
}

.dark .desig {
    color: #9EA5AD !important;
}

.hoverAnchor:hover {
    cursor: pointer;
}

.dark .darkicon {
    color: white;
}

.sidebar-arrow {
    transition: transform 0.2s ease-in-out;
}

.rotate-180 {
    transform: rotate(180deg);
}

.sidebar-item-counter {
    background: #24292E;
    color: rgb(255, 255, 255);
    font-family: Inter;
    font-size: 10px;
    font-weight: 600;
    line-height: 18px;
    text-align: center;
    width: 16px;
    height: 16px;
    border-radius: 8px;
}

.isSeller .sidebar-item-counter {
    background-color: #D41F79;
}
</style>
