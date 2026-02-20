<script setup>
import {ref, onMounted, watchEffect, onUnmounted, defineProps} from 'vue';
import SideBarItem from './SideBarItem.vue';
import * as Ably from 'ably';

defineProps({
    isModal: {
        type: Boolean,
        default: false,
    },
});

const isOpen = defineModel();

const isCollapsed = ref({
    other: true,
    storeSettings: true,
    settings: true
});

const sidebarItems = ref([]);
const sidebarHeight = ref('100vh');

const isSellerClass = ref(false);
const ably = ref(false)
const sidebarRef = ref(null);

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

const handleClose = () => {
    isOpen.value = false;
};

const handleClickOutside = (event) => {
    if (isOpen && sidebarRef.value && !sidebarRef.value.contains(event.target)) {
        handleClose();
    }
};

const handleResize = () => {
    updateSidebarHeight();

    if (window.innerWidth >= 1023) {
        handleClose();
    }
};

watchEffect(() => {
  if (isOpen.value) {
    document.body.style.overflow = 'hidden';
  } else {
    document.body.style.overflow = '';
  }
});

onMounted(() => {
    let roles = customData.currentUser.roles;
    let isSuperAdmin = 0;
    let isAdmin = 0;
    let isSeller = 0;
    let isStoreSelected = customData.currentBrand;
    let isSubSeller = customData.is_sub_seller;

    isSellerClass.value = roles.some(item => item.name === 'seller');

    if (!isStoreSelected) {
        var noSection = ['Orders', 'Customers', 'Products', 'Categories', 'Invoices', 'Stock', 'Store Information'];
        sidebarItems.value = customData.sidebar.map(section => {
            section.items = section.items.reduce((acc, item) => {
                if (!noSection.includes(item.label)) {
                    if (item.subItems) {
                        const subItems = item.subItems.filter(subItem => !noSection.includes(subItem.label));
                        acc.push({...item, subItems});
                    } else {
                        acc.push(item);
                    }
                }
                return acc;
            }, []).map(checkIfActive);

            return section;
        });
    }

    roles.map((v, i) => {
        if (v.name == "seller") {
            isSeller = 1;
        }
        if (v.name == "super-admin") {
            isSuperAdmin = 1;
        }
        if (v.name == "admin") {
            isAdmin = 1;
        }
    });

    if (isSeller) {
        sidebarItems.value = customData.seller_sidebar.map(section => {
            if (isSubSeller) {
                section.items.forEach(item => {
                    if (item.subItems) {
                        item.subItems = item.subItems.filter(subItem => subItem.label !== 'Team');
                    }
                });
            }
            section.items = section.items.map(checkIfActive);
            return section;
        });

        initializeAbly()
        const channelName = `user.${customData.currentUser.id}`;
        channel.value = ably.value.channels.get(channelName);

        channel.value.subscribe('UpdateUnreadMessagesCount', async (message) => {
            const index = sidebarItems.value.length ? sidebarItems.value[0].items?.findIndex(item => item.label === 'Messages') : -1;
            if (index !== -1) {
                const updatedItem = {
                    ...sidebarItems.value[0].items[index],
                    count_value: message.data.unread_count
                };

                sidebarItems.value[0].items.splice(index, 1, updatedItem);
            }

        })

    }

    if (isSuperAdmin) {
        sidebarItems.value = customData.sidebar.map(section => {
            section.items = section.items.map(checkIfActive);
            return section;
        });
    }

    if (isAdmin) {
        const sidebarData = customData.brand.length === 0 
            ? customData.admin_without_brand
            : customData.admin_sidebar;

        sidebarItems.value = sidebarData.map(section => {
            section.items = section.items.map(checkIfActive);
            return section;
        });
    }

    updateSidebarHeight();
    window.addEventListener('resize', handleResize);
    document.addEventListener('mousedown', handleClickOutside);
});

onUnmounted(() => {
    if (channel.value) {
        channel.value.unsubscribe()
    }

    if (ably.value) {
        ably.value.close();
    }

    document.removeEventListener('mousedown', handleClickOutside);
    window.addEventListener('resize', handleResize);
})

const updateSidebarHeight = () => {
    sidebarHeight.value = `${document.documentElement.scrollHeight}px`;
};

const toggleSection = (section) => {
    isCollapsed.value[section] = !isCollapsed.value[section];
};

const isActiveLink = (linkTo) => {

    const currentPath = window.location.pathname;
    if (linkTo === '/my-seller-profile' && currentPath.includes('/admin/resources/sellers/')) {
        return true;
    }

    if (linkTo === '/payout-settings' && currentPath.includes('/admin/resources/seller-payout-settings/')) {
        return true;
    }

    if (linkTo === '/store-information' && currentPath.includes('/admin/resources/stores/')) {
        return true;
    }



    linkTo = '/admin' + linkTo;
    return window.location.pathname === linkTo;
};

const checkIfActive = (item, parentItem = null, nested = false) => {
    const isActive = isActiveLink(item.linkTo);

    if (isActive && parentItem && nested) {
        isCollapsed.value[parentItem.sectionKey] = false;
    }

    return {
        ...item,
        isActive,
        subItems: item.subItems ? item.subItems.map((subItem) => checkIfActive(subItem, item, true)) : undefined
    }
}

// Function to set the active item
const setActiveItem = (clickedItem) => {
    sidebarItems.value.forEach(section => {
        section.items.forEach(item => {
            if (item.subItems) {
                item.subItems.forEach(subItem => {
                    subItem.isActive = subItem.label === clickedItem.label;
                });
            } else {
                item.isActive = item.label === clickedItem.label;
            }
        });
    });
};

const getHeightOfSubItems = (subItems) => {
    const height = subItems.length * 40;
    return `${height}px`;
};
</script>

<template>
    <!-- <FixedButton v-model="isOpen" :isSeller="isSellerClass"/> -->
    <div :class="{ 'closed': !isOpen && isModal, 'modal-sidebar lg:hidden' : isModal, 'sidebar-container': !isModal}">
        <div ref="sidebarRef" class="sidebar flex flex-col" :class="{ 'isSeller': isSellerClass }">
            <button v-if="isModal" @click="handleClose" class="mb-2 close-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 16 16">
                    <path fill="currentColor"
                          d="m8 8.71l-4.15 4.15a.48.48 0 0 1-.352.146a.5.5 0 0 1-.361-.142a.5.5 0 0 1-.142-.361q0-.205.146-.352l4.15-4.15l-4.15-4.15a.48.48 0 0 1-.146-.356a.496.496 0 0 1 .502-.497q.205 0 .352.146L8 7.294l4.15-4.15a.48.48 0 0 1 .356-.146q.103 0 .19.039a.497.497 0 0 1 .161.814l-4.15 4.15l4.15 4.15a.496.496 0 0 1 0 .708a.5.5 0 0 1-.351.146a.48.48 0 0 1-.356-.146z"/>
                </svg>
            </button>
            <nav class="py-4">
                <div v-for="section in sidebarItems" :key="section.title" class="mb-4 bbg">
                    <h3 class="text-xs font-semibold dark:text-grey text-gray-500 uppercase px-4 mb-2 head-s1">
                        {{ section.title }}
                    </h3>

                    <SideBarItem v-for="item in section.items" :key="item.label" :label="item.label" :icon="item.icon"
                                 :is-active="item.isActive" :linkTo="item.linkTo"
                                 :external="item.external ? item.external : false"
                                 :has-dropdown="item.hasDropdown" @toggle="toggleSection(item.sectionKey)"
                                 @activate="setActiveItem(item)"
                                 :isOpened="item.hasDropdown && !isCollapsed[item.sectionKey]" :isSeller="isSellerClass"
                                 :is-show-counter="item.label === 'Messages' && isSellerClass"
                                 :closeSidebar="isModal ? handleClose : null"
                                 :count-value="item.count_value" class="mb-2"
                                 :subItems="item.hasDropdown && item.subItems">
                        <div class="sub-items" :class="{ 'isOpenSubs' : item.hasDropdown && !isCollapsed[item.sectionKey]}" :style="{  height: item.hasDropdown && !isCollapsed[item.sectionKey] ? getHeightOfSubItems(item.subItems) : '0px'}">
                            <SideBarItem v-for="subItem in item.subItems" :key="subItem.label" :label="subItem.label"
                                            :icon="subItem.icon" :linkTo="subItem.linkTo" :is-active="subItem.isActive"
                                            @activate="setActiveItem(subItem)" class='sub-item' :closeSidebar="isModal ? handleClose : null"
                                            :external="subItem.external ? subItem.external : false"
                                            :isSeller="isSellerClass" :isSubItem="true"/>
                        </div>
                    </SideBarItem>
                </div>
            </nav>
        </div>
    </div>
</template>

<style scoped>
.sub-items {
    opacity: 0;
    overflow: hidden;
    border-radius: 0 0 8px 8px;

    transition: opacity 0.2s ease-in-out, height 0.2s ease-in-out;
}

.sub-items.isOpenSubs {
    opacity: 1;
}

.sidebar {
    width: 240px;
    height: 100%;
}

.bbg:not(:last-child) {
    border-bottom: 1px solid #f6f7f9;
}

.head-s1 {
    color: #b5bbc7;
}

.isSeller .sub-item {
    margin-left: 30px;
}

.dark .bbg {
    border-color: #383f45;
}

.close-btn {
    display: none;
    position: relative;
    left: 12px;
    height: 24px;
    width: 24px;
    color: #b5bbc7;
}

@media (max-width: 1023px) {
    .modal-sidebar {
        position: fixed;
        display: block;
        width: 100%;
        height: 100vh;
        background-color: rgba(18, 18, 18, 0.5);
        /* transform: translateX(0); */
        opacity: 100%;
        top: 0;
        left: 0;
        z-index: 1000;

        transition: opacity 0.3s ease-in-out;
    }

    .modal-sidebar.closed {
        opacity: 0;
        pointer-events: none;
    }

    .modal-sidebar.closed .sidebar {
        transform: translateX(-115%);
    }

    .close-btn {
        display: block;
    }

    .sidebar {
        background-color: #fcfcfc;
        padding-top: 32px;
        width: 60%;
        overflow-y: scroll;
        transform: translateX(0);
        transition: transform 0.3s ease-in-out;
    }
    .dark .sidebar {
        background-color: #121212;
    }
}

@media (max-width: 767px) {
    .modal-sidebar {
        background-color: transparent;
    }
    .sidebar {
        width: 100%;
    }
}
</style>
