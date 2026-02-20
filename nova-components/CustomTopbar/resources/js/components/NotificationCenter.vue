<template>
    <div :class="{'closed' : !notificationsShown}" class="notification-container fixed flex inset-0">
        <div
            @click="toggleNotifications"
            class="absolute inset-0 notification-back"
            dusk="notifications-backdrop"
        ></div>

        <div
            class="relative divide-y divide-gray-200 dark:divide-gray-700 shadow w-[20rem] ml-auto border-b border-gray-200 dark:border-gray-700 overflow-x-hidden overflow-y-scroll notifications-sidebar"
        >
            <!-- Notification Header -->
            <nav
                v-if="notifications.length > 0"
                class="flex flex-col px-4 py-4 gap-3"
            >
                <h2 class="text-gray-700 dark:text-white text-lg leading-7 font-semibold">Notifications</h2>

                <div class="flex justify-between">
                    <button
                        class="notification-general-action-button"
                        @click="markAllNotificationsAsRead"
                    >
                        Mark all as Read
                    </button>

                    <button
                        class="notification-general-action-button"
                        @click="deleteAllNotifications"
                    >
                        Delete all notifications
                    </button>
                </div>
            </nav>

            <!-- Notification List -->
            <NotificationList
                v-if="notifications.length > 0"
                :notifications="notifications"
            />

            <!-- No Notifications -->
            <div v-else class="py-12">
                <p class="text-center">
                    <svg
                        class="inline-block color-9EA5AD"
                        xmlns="http://www.w3.org/2000/svg"
                        width="65"
                        height="51"
                        viewBox="0 0 65 51"
                    >
                        <path
                            class="fill-current"
                            d="M56 40h2c.552285 0 1 .447715 1 1s-.447715 1-1 1h-2v2c0 .552285-.447715 1-1 1s-1-.447715-1-1v-2h-2c-.552285 0-1-.447715-1-1s.447715-1 1-1h2v-2c0-.552285.447715-1 1-1s1 .447715 1 1v2zm-5.364125-8H38v8h7.049375c.350333-3.528515 2.534789-6.517471 5.5865-8zm-5.5865 10H6c-3.313708 0-6-2.686292-6-6V6c0-3.313708 2.686292-6 6-6h44c3.313708 0 6 2.686292 6 6v25.049375C61.053323 31.5511 65 35.814652 65 41c0 5.522847-4.477153 10-10 10-5.185348 0-9.4489-3.946677-9.950625-9zM20 30h16v-8H20v8zm0 2v8h16v-8H20zm34-2v-8H38v8h16zM2 30h16v-8H2v8zm0 2v4c0 2.209139 1.790861 4 4 4h12v-8H2zm18-12h16v-8H20v8zm34 0v-8H38v8h16zM2 20h16v-8H2v8zm52-10V6c0-2.209139-1.790861-4-4-4H6C3.790861 2 2 3.790861 2 6v4h52zm1 39c4.418278 0 8-3.581722 8-8s-3.581722-8-8-8-8 3.581722-8 8 3.581722 8 8 8z"
                        />
                    </svg>
                </p>

                <p class="mt-3 text-center color-9EA5AD">
                    There are no new notifications.
                </p>

                <p class="mt-6 px-4 text-center">
                    <button
                        class="notification-general-action-button"
                        @click="toggleNotifications"
                    >
                        Close
                    </button>
                </p>
            </div>
        </div>
    </div>

</template>

<script setup>
import {useNotifications} from "../../composables/notifications";
import {onMounted} from "vue";
import NotificationList from "./NotificationList.vue";

const {
    notifications, notificationsShown, unreadNotifications,
    toggleNotifications,
    fetchNotifications,
    markNotificationAsUnread,
    markNotificationAsRead,
    deleteNotification,
    deleteAllNotifications,
    markAllNotificationsAsRead,
} = useNotifications()


onMounted(() => {
    fetchNotifications()
})
</script>

<style>
.color-9EA5AD {
    color: #9EA5AD
}
.notification-container {
    opacity: 100%;
    top: 0;
    left: 0;
    z-index: 1000;

    transition: opacity 0.3s ease-in-out;
}

.notifications-sidebar {
    background-color: #ffffff;
    transform: translateX(0);
    transition: transform 0.3s ease-in-out;
}

.notification-container.closed {
        opacity: 0;
        pointer-events: none;
}

.notification-container.closed  .notifications-sidebar {
        transform: translateX(100%);
    }

.notification-back {
    background-color: rgba(18, 18, 18, 0.5);
}

.dark .notifications-sidebar {
    background-color: var(--dark-sidebar);
    color: white;
}

.notification-general-action-button {
    color: rgba(var(--colors-gray-600));
}

.notification-general-action-button:hover {
    color: rgba(var(--colors-gray-500));
}

.dark .notification-general-action-button {
    color: rgba(var(--colors-gray-300));
}

.dark .notification-general-action-button:hover {
    color: rgba(var(--colors-gray-400));
}
</style>
