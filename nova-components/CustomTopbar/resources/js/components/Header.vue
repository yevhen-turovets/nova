<script setup>
import {ref, reactive, onMounted, onBeforeUnmount, computed} from 'vue';
import * as Ably from "ably";
import NotificationCenter from './NotificationCenter.vue'
import {useNotifications} from "../../composables/notifications";
import Sidebar from './Sidebar.vue';


const darkMode = ref(false);
const isDropdownOpen = ref(false);
const userLink = reactive({
    users: [],
    logo: '/images/logo-normal.png',
    currentBrand: false,
    currentBrandName: null,
    currentBrandDepartment: "Super Admin",
    currentBrandImage: "/images/blue-store.png",
    currentUser: ""
});

const homePageLinks = {
    admin: '/',
    seller: '/admin/dashboards/seller-order-overview'
}

const isSeller = computed(() => {
    return userLink.currentUser?.roles?.some(item => item.name === 'seller') ?? false
})

const isAdmin = computed(() => {
    return userLink.currentUser.is_admin ||
        (userLink.currentUser?.roles?.some(item => ['admin', 'super-admin'].includes(item.name)) ?? false);
});


const isSuperAdmin = computed(() => {
    return userLink.currentUser?.is_superadmin ?? false;
});

const channel = ref(null)
const ably = ref(null)
const ablyKey = Nova.config('ably_key')
const customData = Nova.config('customData');
const authToken = Nova.config('sToken');

const {
    toggleNotifications,
    unreadNotifications,
    fetchNotifications
} = useNotifications()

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

const handleLogoClick = () => {
    let role = null;

    if (isAdmin.value) {
        role = 'admin';
    } else if (isSeller.value) {
        role = 'seller';
    }

    const linkTo = homePageLinks[role] ?? '/';
    window.location.href = linkTo;
}

const toggleDarkMode = () => {
    darkMode.value = !darkMode.value;
//   document.body.classList.toggle('dark', darkMode.value);
    document.documentElement.classList.toggle('dark', darkMode.value);

    // Save the user's dark mode preference in localStorage
    localStorage.setItem("novaTheme", darkMode.value ? 'dark' : 'light');
    // localStorage.novaTheme = darkMode.value ? 'dark' : 'light';

    // Update the logo based on dark mode state
    userLink.logo = darkMode.value ? '/images/logo-dark.svg' : '/images/logo-normal.png';
};

const toggleDropdown = () => {
    isDropdownOpen.value = !isDropdownOpen.value;
};

const closeDropdown = (event) => {
    // Close dropdown if click was outside the dropdown area
    if (!event.target.closest('.dropdown-trigger') && !event.target.closest('.dropdown-menu')) {
        isDropdownOpen.value = false;
    }
};

const isSidebarOpen = ref(false);

const handleOpenSidebar = () => {
    isSidebarOpen.value = true;
}

onMounted(() => {

    userLink.users = customData.brand;
    userLink.currentBrand = customData.currentBrand;
    userLink.currentUser = customData.currentUser;
    userLink.currentBrandDepartment = userLink.currentUser.name;
    if (userLink.currentBrand) {
        userLink.users = userLink.users.filter((v, i) => {
            if (v.id == userLink.currentBrand) {
                userLink.currentBrandName = v.name;
                userLink.currentBrandImage = v.logo
                return false;
            } else {
                return true;
            }
        });
    }

    // Apply dark mode if saved in localStorage
    if (localStorage.novaTheme === 'dark' || document.documentElement.classList.contains('dark')) {
        darkMode.value = true;
        document.documentElement.classList.add('dark');
        localStorage.setItem('novaTheme', 'dark');
        userLink.logo = '/images/logo-dark.svg';  // Set dark logo
    } else {
        darkMode.value = false;
        localStorage.setItem('novaTheme', 'light');
        userLink.logo = '/images/logo-normal.png';  // Set normal logo
    }

    initializeAbly()

    channel.value = ably.value.channels.get(`App.Models.User.${customData.currentUser.id}`);

    channel.value.subscribe((message) => {
        const notificationMessage = message.data?.data?.message
        if (notificationMessage) {
            Nova.info(notificationMessage)
            fetchNotifications()
        }
    })

    // Add event listener to close dropdown
    document.addEventListener('click', closeDropdown);
});

onBeforeUnmount(() => {
    // Remove event listener to avoid memory leaks
    if (channel.value) {
        channel.value.unsubscribe()
    }
    document.removeEventListener('click', closeDropdown);
});

console.log(userLink, 'currentUser')
</script>

<template>
    <div class="topbar flex items-center justify-between px-8 py-4 bg-gray-100 dark:bg-gray-900"
         :class="{'isSeller': isSeller}"
    >
        <notification-center/>
        <Sidebar v-model="isSidebarOpen" :isModal="true"/>
        <div class="topbar-left-section flex items-center justify-end gap-4">
            <button class="burger-menu lg:hidden" @click="handleOpenSidebar">
                <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2.5" d="M3 6h18M3 12h18M3 18h18"/>
                </svg>
            </button>
            <div class="flex items-center" style="min-width: 64px;">
                <div class="cursor-pointer" @click="handleLogoClick">
                    <img :src="userLink.logo" alt="DemoSuite Logo" style="width: 116px;"/>
                </div>
            </div>
        </div>

        <!-- Dark Mode Toggle and Profile Section -->
        <div class="topbar-right-section flex items-center justify-end gap-6">
            <!-- Dark Mode Button -->
            <button
                @click="toggleDarkMode"
                class="toogle-btn relative inline-flex h-7 w-12 cursor-pointer rounded-full transition-colors duration-300 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark-button"
                :class="{ 'bg-indigo-600': darkMode, 'normalBlackgray': !darkMode, 'bg-pink': isSeller}"
            >
                <span class="sr-only">Toggle dark mode</span>
                <span
                    aria-hidden="true"
                    class="pointer-events-none inline-block h-6 w-6 transform rounded-full bg-white shadow-lg ring-0 transition duration-300 ease-in-out"
                    :class="{ 'translate-x-5': darkMode, 'translate-x-0': !darkMode,darkMode,'darkmodeClass':darkMode }"
                    style="position: relative; top: 4px; left: 5px;"
                >
                    <div v-if="darkMode">
                        <svg
                            style=""
                            class="h-full w-full text-indigo-600 moon-icon" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"
                                fill="currentColor"/>
                        </svg>
                        <svg style="position: relative;left: -25px;top:-22px;width:20px;"
                             class="h-full w-full text-yellow-400"
                             viewBox="0 0 24 24" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"
                                stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div v-else>
                        <svg style="width: 20px; position: relative; top: 2px; left: 2px;"
                             class="h-full w-full text-yellow-400 sunIcon" viewBox="0 0 24 24" fill="#0C52E9"
                             xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"
                                stroke="#0C52E9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <svg style="position: relative; left: 28px; top: -21px;color:#9EA5AD"
                             class="h-full w-full text-indigo-600 moon-icon" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"
                                fill="currentColor"/>
                        </svg>
                    </div>
                </span>
            </button>
            <!-- Notification Icon -->
            <div id="notification-btn" class="relative focus:outline-none" @click="toggleNotifications"
                 dusk="notifications-dropdown notification-btn-container">
                <button type="button"
                        class="border text-left appearance-none cursor-pointer rounded text-sm font-bold disabled:cursor-not-allowed inline-flex items-center justify-center bg-transparent border-transparent text-gray-500 dark:text-gray-400 h-9 w-9 notification-btn">
                    <span class="flex items-center gap-1">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                 stroke="currentColor" aria-hidden="true" data-slot="icon" class="w-6 h-6"><path
                                stroke-linecap="round" stroke-linejoin="round"
                                d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"></path>
                            </svg>
                        </span>
                    </span>
                </button>
                <span
                    v-if="unreadNotifications > 0"
                    v-html="unreadNotifications > 99 ? '99+' : unreadNotifications"
                    class="font-black tracking-normal absolute top-[-5px] left-[15px] inline-flex items-center justify-center  rounded-full text-white text-xxs  notification-unread-counter"
                ></span>
            </div>

            <!-- Gear Icon -->
            <!-- <button class="relative focus:outline-none w-6 h-6 shrink-0">
                <img src="/images/cog-8-tooth.png"/>
                <span class="absolute top-0 right-0 h-2 w-2 bg-blue-500 rounded-full"></span>
            </button> -->

            <!-- User Profile Dropdown -->
            <div class="relative dropdown-container">
                <div @click="toggleDropdown"
                     class="dropdown-trigger p-2 flex items-center gap-3 cursor-pointer dark:bg-slate-300">
                    <img :src="isSeller ? userLink.currentUser.profile_picture_path : '/images/logo-small.svg'"
                         alt="Admin Avatar"
                         class="h-9 w-9 rounded-full"/>
                    <span class="dropdown-info text-gray-700 dark:text-white flex flex-col gap-1 overflow-hidden">
                        <span class="truncate" style="font-weight: 700; line-height: 14px;">{{
                                userLink.currentUser?.full_name ?? 'Admin'
                            }}</span>
                        <span style="font-size: small; line-height: 14px;" class="desig truncate">{{
                                isSeller ? 'Seller' : userLink.currentBrandName ?? 'No store selected'
                            }}</span>
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 dark:text-gray-400"
                         viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M5.23 7.21a1 1 0 011.42-.04L10 10.29l3.35-3.12a1 1 0 111.38 1.44l-4 3.73a1 1 0 01-1.38 0l-4-3.73a1 1 0 01-.02-1.42z"
                              clip-rule="evenodd"/>
                    </svg>
                </div>

                <!-- Dropdown Menu -->
                <transition name="fade-dropdown">
                    <div v-if="isDropdownOpen"
                         class="dropdown-menu user-profile-drop-down absolute right-0 mt-2 w-48 rounded-lg shadow-lg bg-white dark:bg-gray-800"
                         style="width: 300px;">
                        <div class="py-2 flex flex-col" style="gap: 2px;">
                            <!-- Admin  -->
                            <a v-if="isSuperAdmin"
                               :href="'/admin/set-brand/0'"
                               :class="{'selectedBrand': userLink.currentBrand === null, 'userList': userLink.currentBrand !== null}"
                               class="font-semibold dark:bg-gray-800 flex items-center justify-between px-3 py-10 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-900"
                            >
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-6 h-6" width="21.000000" height="19.500000"
                                         viewBox="0 0 21 19.5" fill="none"
                                         xmlns="http://www.w3.org/2000/svg"
                                         xmlns:xlink="http://www.w3.org/1999/xlink">
                                        <path id="Subtract"
                                              d="M2.39 0.54C2.74 0.19 3.22 0 3.72 0L17.27 0C17.77 0 18.25 0.19 18.6 0.54L19.9 1.84C21.36 3.31 21.36 5.68 19.9 7.15C18.56 8.48 16.46 8.6 15 7.5C14.37 7.97 13.59 8.25 12.75 8.25C11.9 8.25 11.12 7.97 10.5 7.5C9.87 7.97 9.09 8.25 8.25 8.25C7.4 8.25 6.62 7.97 6 7.5C4.53 8.6 2.43 8.48 1.09 7.15C-0.37 5.68 -0.37 3.31 1.09 1.84L2.39 0.54ZM1.5 9.24L1.5 18L0.75 18C0.33 18 0 18.33 0 18.75C0 19.16 0.33 19.5 0.75 19.5L20.25 19.5C20.66 19.5 21 19.16 21 18.75C21 18.33 20.66 18 20.25 18L19.5 18L19.5 9.24C18.08 9.91 16.41 9.91 15 9.24C14.31 9.56 13.55 9.75 12.75 9.75C11.94 9.75 11.18 9.56 10.5 9.24C9.81 9.56 9.05 9.75 8.25 9.75C7.44 9.75 6.68 9.56 6 9.24C4.58 9.91 2.91 9.91 1.5 9.24ZM5.25 11.25C4.83 11.25 4.5 11.58 4.5 12L4.5 15C4.5 15.41 4.83 15.75 5.25 15.75L8.25 15.75C8.66 15.75 9 15.41 9 15L9 12C9 11.58 8.66 11.25 8.25 11.25L5.25 11.25ZM12 12C12 11.58 12.33 11.25 12.75 11.25L15.75 11.25C16.16 11.25 16.5 11.58 16.5 12L16.5 17.25C16.5 17.66 16.16 18 15.75 18L12.75 18C12.33 18 12 17.66 12 17.25L12 12Z"
                                              fill="currentColor" fill-opacity="1.000000" fill-rule="evenodd"/>
                                    </svg>

                                    <span>Admin</span>
                                </div>
                                <svg v-if="userLink.currentBrand !== null" class="ml-2" width="6" height="12"
                                     viewBox="0 0 6 12" fill="currentColor"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M5.85355 5.64645C6.04882 5.84171 6.04882 6.15829 5.85355 6.35355L0.853553 11.3536C0.658291 11.5488 0.341709 11.5488 0.146447 11.3536C-0.0488156 11.1583 -0.0488156 10.8417 0.146447 10.6464L4.79289 6L0.146447 1.35355C-0.0488152 1.15829 -0.0488152 0.841709 0.146447 0.646447C0.341709 0.451184 0.658292 0.451184 0.853554 0.646447L5.85355 5.64645Z"
                                          fill="currentColor"/>
                                </svg>
                            </a>

                            <!-- User's Current Brand -->
                            <a v-if="userLink.currentBrand !== null && (isAdmin || isSuperAdmin)" href="#"
                               class="selectedBrand font-semibold flex justify-between items-center px-3 py-10 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-900"
                               >
                                <div class="flex items-center gap-2.5">
                                    <img class="w-6 h-6 object-fit-cover rounded-lg" :src="userLink.currentBrandImage"
                                         alt="brand image"/>
                                    <span>{{ userLink.currentBrandName }}</span>
                                </div>
                            </a>

                            <!-- User List -->
                            <a
                                v-if="isAdmin || isSuperAdmin"
                                v-for="user in userLink.users"
                                :href="'/admin' + user.path"
                                class="userList font-semibold dark:bg-gray-800 flex justify-between  items-center px-3 py-10 text-gray-700 dark:text-gray-300 dark:hover:bg-gray-900 truncate"
                            >
                                <div class="flex items-center gap-2.5">
                                    <img :src="user.logo" alt="user logo"
                                         class="darkUser w-6 h-6 object-fit-cover rounded-lg"/>
                                    <span>
                                        {{ user.name }}
                                    </span>
                                </div>
                                <svg class="ml-2" width="6" height="12" viewBox="0 0 6 12"
                                     fill="currentColor"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M5.85355 5.64645C6.04882 5.84171 6.04882 6.15829 5.85355 6.35355L0.853553 11.3536C0.658291 11.5488 0.341709 11.5488 0.146447 11.3536C-0.0488156 11.1583 -0.0488156 10.8417 0.146447 10.6464L4.79289 6L0.146447 1.35355C-0.0488152 1.15829 -0.0488152 0.841709 0.146447 0.646447C0.341709 0.451184 0.658292 0.451184 0.853554 0.646447L5.85355 5.64645Z"
                                          fill="currentColor"/>
                                </svg>
                            </a>

                            <!-- Create New Store -->
                            <a v-if="isSuperAdmin" href="/admin/resources/brands/new"
                               class="flex font-semibold justify-between items-center px-3 py-10 text-gray-700 dark:text-gray-300 dark:hover:bg-gray-900"
                               style="font-size: 16px;">
                                <span>Create New Store</span>
                                <svg class="plus-btn" xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                     viewBox="0 0 16 16">
                                    <path fill="currentColor"
                                          d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0m1.062 4.312a1 1 0 1 0-2 0v2.75h-2.75a1 1 0 0 0 0 2h2.75v2.75a1 1 0 1 0 2 0v-2.75h2.75a1 1 0 1 0 0-2h-2.75Z"/>
                                </svg>
                            </a>

                            <!-- Logout-->
                            <a href="/logout" style="font-size: 16px;"
                               class="font-semibold flex items-center px-3 py-10 text-gray-700 dark:text-gray-300  dark:hover:bg-gray-900">
                                Logout
                            </a>
                        </div>
                    </div>
                </transition>
            </div>
        </div>
    </div>
</template>

<style scoped>
.topbar {
    color: #454C52;
    background-color: #fff;
}

a.py-10 {
    padding-block: 10px;
}

.ml-10 {
    margin-left: 10px;
}

.plus-btn {
    color: #0C52E9;
}

.isSeller .plus-btn {
    color: #D41F79;
}

.isSeller .bg-pink {
    background-color: #E5E7EA;
}

.dark .isSeller .bg-pink {
    background-color: #D41F79;
}

.isSeller .bg-pink:focus {
    --tw-ring-color: rgb(224, 31, 140, 0.3);
}

.userList {
    font-size: 16px;
}

#mode-toggle-container {
    width: 100%;
}

.dark .topbar {
    background-color: black;
    border-color: #374151;
    color: #fff;
}

.dark .dropdown-trigger {
    background-color: #24292E;
    border-radius: 9999px;
}

button svg {
    transition: fill 0.2s;
}

button:hover svg {
    color: #0C52E9;
}

.isSeller button:hover svg {
    color: #D41F79;;
}


.isSeller button svg {
    fill: #D41F79;
    --tw-ring-ofset-color: rgb(224, 31, 140, 0.3);
}

.dark .isSeller button svg {
    fill: #ffffff;
    --tw-ring-ofset-color: rgb(224, 31, 140, 0.3);
}

.dark .isSeller button:hover svg {
    fill: #D41F79;
}

.isSeller button svg.sunIcon path {
    stroke: #D41F79;
}

button {
    transition: background-color 0.3s, color 0.3s;
}

.notification-btn svg {
    color: #9ea5ad;
}

.user-profile-drop-down {
    z-index: 999;
    border: none;
    padding: 8px; /* Adjust padding as needed */
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Slight shadow for better visibility */
}

.dropdown-trigger {
    background-color: #f1f1f1; /* Adjust to the background color you prefer */
    border-radius: 9999px; /* Full rounded border to match the image */
    box-shadow: none; /* Remove any unwanted shadow */
    width: max-content;
}

.dropdown-trigger img {
    border: 2px solid transparent; /* Remove or customize the border */
    border-radius: 50%; /* Ensure the image stays circular */
}

.dropdown-menu a {
    transition: background-color 0.2s ease-in;
    border-radius: 8px;
    color: #383F45;
}

.dropdown-menu a:hover {
    background-color: #F6F7F9;
    transition: background-color 0.1s ease-out;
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

.selectedBrand path {
    fill: var(--primary-blue);
}

.isSeller .selectedBrand path {
    fill: var(--seller-color);
}

/* #endregion */

.dark .dropdown-menu a:hover,
.dark .selectedBrand {
    background-color: #24292E;
}

.dark:bg-slate-300 {
    background-color: turquoise;
}

.dark .dark-button {
    background-color: #0C52E9;
}

.dark-button svg {
    /* position: relative;
    top:3px; */
}

.darkmodeClass {
    position: relative !important;
    left: 32px !important;
    background-color: black !important;
}

.normalBlackgray {
    background-color: #E5E7EA;
}

.dark .user-profile-drop-down {
    background-color: #17181B;
}

.desig {
    color: #9EA5AD;
}

.dark .userList {
    background-color: #17181B;
}

.dark .userList:hover {
    background-color: rgba(var(--colors-gray-800));
    color: #2563eb;
}
.selectedBrand {
    background-color: #F6F7F9;
}

.selectedBrand span {
    font-size: 16px;
    color: #0C52E9;
}

.isSeller .selectedBrand span {
    color: #D41F79;
}

.dark .darkUser {
    color: white;
}

.notification-btn svg {
    fill: none !important;
}

.toogle-btn {
    height: 31px;
    width: 63px;
    min-width: 63px;
}

.dark .toogle-btn .moon-icon {
    color: #9EA5AD
}

/* @media (max-width: 1023px) {
    .topbar {
        padding-left: 72px;
    }
} */

@media (max-width: 767px) {
    .topbar > :last-child {
        max-width: 70%;
    }

    .topbar-right-section {
        gap: 16px;
    }

    .dropdown-trigger {
        width: 100%;
    }
}

@media (max-width: 624px) {
    .toogle-btn, .dropdown-info {
        display: none;
    }

    .dropdown-trigger {
        gap: 0;
    }
}

</style>
