<template>
    <div
        class="relative flex items-start px-4 py-4 gap-4 notification"
        :dusk="`notification-${notification.id}`"
    >
        <!-- <div class="shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                 stroke="currentColor" class="w-8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
            </svg>

        </div> -->

        <div class="flex-auto space-y-4">
            <div>
                <div class="flex items-center">
                    <div class="flex-auto">
                        <p :class="{'font-bold': !notification.read_at}"
                            class="mr-1 leading-normal break-words text-gray-700 dark:text-white"
                        >
                            <span
                                v-if="!notification.read_at"
                                class="inline-block mr-1 rounded-full notification-unread-indicator w-2 h-2"
                            ></span>
                            {{ notification.message }}
                        </p>
                    </div>
                </div>

                <p class="mt-1 text-xs text-gray-600 dark:text-gray-400" :title="notification.created_at">
                    {{ notification.created_at_friendly }}
                </p>
            </div>


            <button class="notification-action" v-if="hasUrl"
                    @click="handleClick">
                {{ notification.actionText }}
            </button>

            <div>
                <div class="flex items-start message-notification-buttons gap-3">
                    <Button
                        @click="notification.read_at ? markNotificationAsUnread(notification.id) :  markNotificationAsRead(notification.id)"
                        dusk="mark-as-read-button"
                        variant="link"
                        state="mellow"
                        size="small"
                        :label="notification.read_at ? 'Mark Unread' : 'Mark Read'"
                        class="notification-action-button"
                    />

                    <Button
                        @click="deleteNotification(notification.id)"
                        dusk="delete-button"
                        variant="link"
                        state="mellow"
                        size="small"
                        label="Delete"
                        class="notification-action-button"
                    />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {Button, Icon} from 'laravel-nova-ui'
import {useNotifications} from "../../composables/notifications";
import {computed} from "vue";

const {
    markNotificationAsUnread,
    markNotificationAsRead,
    deleteNotification,
    toggleNotifications,
} = useNotifications()

const props = defineProps({
    notification: {
        type: Object,
        required: true,
    },
})

const hasUrl = computed(() => {
    return props.notification.actionUrl
})

const openInNewTab = computed(() => {
    return props.notification.openInNewTab
})

const handleClick = () => {
    if (hasUrl.value) {
        markNotificationAsRead(props.notification.id)
        toggleNotifications()
        if (openInNewTab.value) {
            window.open(props.notification.actionUrl.url, '_blank');
        } else {
            Nova.visit(props.notification.actionUrl);
        }
    }
}

</script>


<style>
.notification {
    box-shadow: 0 1px 4px 0 rgba(12, 12, 13, 0.15);
}

.message-notification-buttons button {
    margin: 0 !important;
    padding: 0 !important;
}

.notification-action-button {
    color: #454C52 !important;
    position: relative;
}
.notification-action-button:focus {
    box-shadow: none;
}

.dark .notification-action-button {
    color: rgba(var(--colors-gray-300)) !important;
}

.notification-action-button ::after {
    position: absolute;
    bottom: 4px;
    left: 0;
    content: "";
    width: 100%;
    height: 1px;
    transform: scale(0);
    transform-origin: left;
    background-color: var(--primary-blue) !important;

    transition: transform 0.3s ease-in;
}

.notification-action-button:hover ::after {
    transform: scale(1);
}

.notification-action {
    background-color: var(--primary-blue);
    border-radius: 8px;
    color: white;
    padding-top: 5px;
    padding-bottom: 5px;
    padding-left: 10px;
    padding-right: 10px;
    font-weight: 700;
}

.notification-action:hover {
    opacity: 0.8;
}

.isSeller .notification-action {
    background-color: var(--seller-color);
}


</style>
