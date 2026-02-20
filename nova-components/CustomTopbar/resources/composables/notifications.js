import {ref} from "vue";

const notifications = ref([]);
const notificationsShown = ref(false);
const unreadNotifications = ref(0);

export function useNotifications() {

// 🔄 Toggle notifications visibility
    const toggleNotifications = () => {
        notificationsShown.value = !notificationsShown.value;
    };

// 🔥 Fetch notifications from the API
    const fetchNotifications = async () => {
        try {
            const {
                data: {notifications: fetchedNotifications, unread},
            } = await Nova.request().get("/nova-api/nova-notifications");

            notifications.value = fetchedNotifications;
            unreadNotifications.value = unread;
        } catch (error) {
            console.error("Error fetching notifications:", error);
        }
    };

// 📨 Mark notification as unread
    const markNotificationAsUnread = async (id) => {
        await Nova.request().post(`/nova-api/nova-notifications/${id}/unread`);
        await fetchNotifications();
    };

// ✅ Mark notification as read
    const markNotificationAsRead = async (id) => {
        await Nova.request().post(`/nova-api/nova-notifications/${id}/read`);
        await fetchNotifications();
    };

// ❌ Delete a single notification
    const deleteNotification = async (id) => {
        await Nova.request().delete(`/nova-api/nova-notifications/${id}`);
        await fetchNotifications();
    };

// 🗑️ Delete all notifications
    const deleteAllNotifications = async () => {
        await Nova.request().delete(`/nova-api/nova-notifications`);
        await fetchNotifications();
    };

// ✅ Mark all notifications as read
    const markAllNotificationsAsRead = async () => {
        await Nova.request().post(`/nova-api/nova-notifications/read-all`);
        await fetchNotifications();
    };

    return {
        notifications,
        notificationsShown,
        unreadNotifications,
        toggleNotifications,
        fetchNotifications,
        markNotificationAsUnread,
        markNotificationAsRead,
        deleteNotification,
        deleteAllNotifications,
        markAllNotificationsAsRead,
    };
}

