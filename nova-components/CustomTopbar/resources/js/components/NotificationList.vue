<script setup>
import MessageNotification from "./MessageNotification.vue";
import {useNotifications} from "../../composables/notifications";

const {
    notifications
} = useNotifications()
</script>

<template>
    <div
        class="divide-y divide-gray-200 dark:divide-gray-600"
        dusk="notifications-content"
    >
        <div
            v-for="notification in notifications"
            :key="notification.id"
        >
            <!-- Leave the extra div below, it allows the side border to work correctly -->
            <div
                class="relative transition transition-colors flex flex-col gap-2"
            >
                <message-notification
                    :notification="notification"
                />

            </div>
        </div>
    </div>
</template>

<style>
.notification-unread-indicator {
    background-color: var(--primary-blue);
    z-index: 1000;
}

.isSeller .notification-unread-indicator {
    background-color: var(--seller-color);
}
</style>
