<script setup>
import {ref, onMounted, nextTick, onUnmounted, computed} from "vue";
import axios from "axios";
import moment from "moment";
import * as Ably from "ably";
import {v4 as uuidv4} from "uuid";
import EmojiPicker from "vue3-emoji-picker";
import "vue3-emoji-picker/css";
import GifIcon from "./icons/GifIcon.vue";
import PdfIcon from "./icons/PdfIcon.vue";
import DocxIcon from "./icons/DocxIcon.vue";
import TxtIcon from "./icons/TxtIcon.vue";
import DefaultIcon from "./icons/DefaultIcon.vue";
import Loader from "../Loader.vue";

const messageContainer = ref(null);
const newMessage = ref("");
const activeChat = ref(null);
const ably = ref(null);
const channels = ref([]);
const props = defineProps(["data", "card", "config"]);
const authToken = props.config.config.session.sToken;
const userId = props.config.config.user_id;
const sellerId = props.config.config.seller_id;
const sellerData = props.config.config.seller_data;
const showEmojiPicker = ref(false);
const theme = ref(localStorage.getItem("novaTheme"));
const onlineUsersChannel = ref(null);
const ablyKey = Nova.config("ably_key");

// Placeholder for order ID until dynamically set
const orderId = ref(null);

const emojiRef = ref(null);
const emojiBtnRef = ref(null);
const messageInput = ref(null);
const presenceSet = ref([]);
const page = ref(1);
const isLoadingMessages = ref(false);
const isLastPage = ref(false);
const isChatLoading = ref(false);

const isNoChats = computed(() => sidebarChats.value.length === 0);

const closeEmojiPicker = (event) => {
    if (
        emojiRef.value &&
        !emojiRef.value.contains(event.target) &&
        !emojiBtnRef.value.contains(event.target)
    ) {
        showEmojiPicker.value = false;
    }
};

const toggleEmojiPicker = () => {
    showEmojiPicker.value = !showEmojiPicker.value;
};

function onSelectEmoji(emoji) {
    newMessage.value += emoji.i;
    messageInput.value.focus();
}

const currentChat = ref({
    name: "",
    avatar: "",
    readable_id: "none",
    products: [],
    orderStatus: "",
    price: "",
    time: "",
});


const orderDetails = ref({
    status: "",
    price: "",
    time: "",
});

const sidebarChats = ref([]);
const messages = ref([]);

const onlineCustomerIds = computed(() => {
    return presenceSet.value
        .filter((set) => set.data?.type === "customer")
        .map((set) => set.data?.id);
});

const onlineUserIds = computed(() => {
    return presenceSet.value
        .filter((set) => set.data?.type !== "customer")
        .map((set) => set.data?.id);
});

const isCurrentChatUserOnline = computed(() => {
    return checkIsCustomerOnline(currentChat.value?.customer_id);
});

const reversedMessages = computed(() => {
    return messages.value.slice().reverse();
});

const sortedSidebarChats = computed(() => {
    return sidebarChats.value.sort((a, b) => new Date(b.lastMessageCreatedAt) - new Date(a.lastMessageCreatedAt));
})

// Initialize Ably connection
const initializeAbly = () => {
    ably.value = new Ably.Realtime({
        key: ablyKey,
        clientId: String(userId),
        authUrl: `/api/broadcasting/auth`,
        authHeaders: {
            Authorization: `Bearer ${authToken}`,
        },
    });

    // Handle connection state changes
    ably.value.connection.on("connected", () => {
        console.log("Connected to Ably!");
    });

    ably.value.connection.on("failed", () => {
        console.error("Failed to connect to Ably");
    });
};

// Subscribe to a specific chat channel
const subscribeToChat = (chatId) => {
    // Subscribe to new channel using orderId
    const channelName = `chat.${chatId}`;
    const channel = ably.value.channels.get(channelName);
    channels.value.push(channel);

    // Listen for new messages
    channel.subscribe("MessageSent", async (message) => {
        if (message && message.data) {
            const newMessage = transformMessage(message.data);

            const sidebarChatWithNewMessages = sidebarChats.value.find(
                (chat) => chat.id === newMessage.order_id
            );
            const index = sidebarChats.value.findIndex(
                (chat) => chat.id === newMessage.order_id
            );

            if (index !== -1) {
                const lastMessage = newMessage;
                const lastMessageContent = newMessage.isOwn
                    ? `You: ${lastMessage.content ?? ""}`
                    : lastMessage.content ?? "";
                const lastMessageTime = moment
                    .utc(lastMessage.created_at)
                    .local()
                    .fromNow();
                const lastMessageCreatedAt = lastMessage.created_at;
                const lastMessageFileName = lastMessage.file_name;
                const lastMessageFilePath = lastMessage.file_path;
                const lastMessageFileSize = lastMessage.file_size;
                const lastMessageType = lastMessage.type;
                sidebarChats.value[index] = {
                    ...sidebarChatWithNewMessages,
                    message: lastMessageContent,
                    lastMessageCreatedAt,
                    lastMessageTime,
                    lastMessageFileName,
                    lastMessageFilePath,
                    lastMessageFileSize,
                    lastMessageType,
                };

                if (!newMessage.isOwn || message.clientId === "status") {
                    if (sidebarChatWithNewMessages.id === activeChat.value) {
                        messages.value.unshift(newMessage);
                        const response = await axios.patch(
                            `/api/messages/${message.data.id}`
                        );
                    } else {
                        sidebarChats.value[index] = {
                            ...sidebarChats.value[index],
                            unread_seller_messages_count:
                                sidebarChatWithNewMessages.unread_seller_messages_count +
                                1,
                        };
                    }
                }

                scrollToBottom();
            }

        }
    });
};

// Fetch orders and messages on component mount
onMounted(async () => {
    try {
        const {data} = await axios.get(
            `/api/order-messages?seller_id=${sellerId}`
        );

        sidebarChats.value = data.map((order) => ({
            id: order.id,
            name: order.customer.full_name,
            customer_id: order.customer.id,
            message: !order.last_message?.customer_id
                ? `You: ${order.last_message?.content ?? ""}`
                : order.last_message?.content ?? "",
            lastMessageFileName: order.last_message?.file_name,
            lastMessageFilePath: order.last_message?.file_path,
            lastMessageFileSize: order.last_message?.file_size,
            lastMessageType: order.last_message?.type,
            timestamp: order.ordered_at,
            avatar: "https://picsum.photos/200/300/?blur=2&?random=" + order.id,
            lastMessageTime: formatTimestamp(order.last_message?.created_at),
            lastMessageCreatedAt: order.last_message?.created_at,
            unread_seller_messages_count: order.unread_seller_messages_count,
        }));


        if (sidebarChats.value.length > 0) {
            setActiveChat(sidebarChats.value[0].id);
        }
        document.addEventListener("click", closeEmojiPicker);

        initializeAbly();
        sidebarChats.value.forEach((chat) => {
            subscribeToChat(chat.id);
        });
        onlineUsersChannel.value = ably.value.channels.get("online-users");

        await onlineUsersChannel.value.presence.subscribe(async () => {
            const presenceSetUpdated =
                await onlineUsersChannel.value.presence.get();

            presenceSet.value = presenceSetUpdated;
        });

        await onlineUsersChannel.value.presence.enter({
            id: String(userId),
        });
    } catch (error) {
        console.error("Error fetching orders:", error);
    }
});

const checkIsCustomerOnline = (customerId) => {
    return onlineCustomerIds.value.some((id) => id == customerId);
};

const checkIfMessageUserOnline = (message) => {
    if (message.isFromCustomer) {
        return checkIsCustomerOnline(message.customer?.id)
    }

    return onlineUserIds.value.some(id => id == message.sent_from_id)
}

const transformMessage = (message) => {
    const isOwn = message.sent_from_id && message.sent_from_id == userId
    const isStore = message.brand_id
    return {
        id: message.id,
        order_id: message.order_id,
        type: message.type,
        file_path: `${window.location.origin}/storage/${message.file_path}`,
        file_name: message.file_name,
        file_size: message.file_size,
        user: isStore ? message.brand.name : isOwn ? 'You' : message.sent_from_user ? message.sent_from_user?.full_name : message.customer?.full_name,
        content: message.content,
        created_at: message.created_at,
        sent_from_id: message.sent_from_id,
        sent_from_user: message.sent_from_user,
        isOwn: isOwn,
        brand: message.brand,
        isStore,
        customer: message.customer,
        isFromCustomer: Boolean(message.customer?.id),
    };
};

const setActiveChat = async (chatId) => {
    page.value = 1;
    isLastPage.value = false;
    newMessage.value = "";
    fileAttachment.value = null;
    activeChat.value = chatId;
    const selectedChat = sidebarChats.value.find((chat) => chat.id === chatId);

    if (!selectedChat) return;

    const selectedChatIndex = sidebarChats.value.findIndex(
        (chat) => chat.id === chatId
    );

    if (selectedChatIndex !== -1) {
        sidebarChats.value[selectedChatIndex] = {
            ...selectedChat,
            unread_seller_messages_count: 0,
        };
    }

    currentChat.value = selectedChat;
    currentChat.value.products = [];
    currentChat.value.readable_id = "";
    messages.value = [];
    orderId.value = chatId; // Set orderId based on chat ID

    try {
        isChatLoading.value = true;
        const {data: orderDetails} = await axios.get(
            `/api/order-messages/${chatId}?to=seller&seller_id=${sellerId}`
        );

        currentChat.value.readable_id = orderDetails.readable_id;
        currentChat.value.orderId = orderDetails.id;
        currentChat.value.orderStatus = orderDetails.status.display_name;
        currentChat.value.price = orderDetails.total_amount;
        currentChat.value.time = moment(orderDetails.ordered_at);
        currentChat.value.country = orderDetails.customer.country;
        currentChat.value.country_flag = orderDetails.country_flag;

        currentChat.value.products = orderDetails.order_items.map(
            (item) => item.product
        );

        messages.value = orderDetails.messages.map((message) => transformMessage(message));
    } catch (error) {
        console.error("Error fetching messages:", error);
    } finally {
        isChatLoading.value = false;
    }

    scrollToBottom();
};

const loadMessages = async () => {
    try {
        isLoadingMessages.value = true;
        const {data} = await axios.get(
            `/api/order-messages/${
                activeChat.value
            }?to=seller&seller_id=${sellerId}&page=${++page.value}`
        );
        const newMessages = data.messages.map((message) => transformMessage(message));

        messages.value.push(...newMessages);
        isLastPage.value = data.is_last_page;
    } catch (error) {
        console.error("Error fetching messages:", error);
    } finally {
        messageContainer.value.scrollTop = 10;
        isLoadingMessages.value = false;
    }
};

const handleScroll = () => {
    if (
        messageContainer.value.scrollTop === 0 &&
        !isLoadingMessages.value &&
        !isLastPage.value &&
        !isChatLoading.value
    ) {
        loadMessages();
    }
};

const fileAttachment = ref(null); // To hold the file metadata

// Handle file selection
const handleFileUpload = async (event) => {
    const file = event.target.files[0];
    if (file) {
        const formData = new FormData();
        formData.append("file", file);

        try {
            const {data} = await axios.post("/api/upload-file", formData, {
                headers: {"Content-Type": "multipart/form-data"},
            });

            // Save file path for attachment
            fileAttachment.value = {
                name: data.filename,
                path: data.path,
                size: data.file_size,
            };
            console.log("File uploaded:", fileAttachment.value);
        } catch (error) {
            console.error("Error uploading file:", error);
        }
    }
};

// Send message
const sendMessage = async () => {
    if (!newMessage.value.trim() && !fileAttachment.value) return;

    const isMessageWithFile = !!fileAttachment.value;

    try {
        const messagePayload = {
            id: uuidv4(),
            user: "You",
            order_id: orderId.value,
            content: newMessage.value,
            type: isMessageWithFile ? "file" : "text", // Indicate type
            file_name: isMessageWithFile ? fileAttachment.value.name : null,
            file_path: isMessageWithFile ? fileAttachment.value.path : null, // File path if uploaded,
            file_size: isMessageWithFile ? fileAttachment.value.size : null,
            created_at: new Date().toISOString(),
            customer_id: null,
            seller: sellerData,
        };

        const channel = channels.value.find(
            (el) => el.name === `chat.${orderId.value}`
        );

        if (channel) {
            const response = await axios.post("/api/send-message", {
                message: newMessage.value,
                orderId: orderId.value,
                sellerId: sellerData.id,
                filePath: messagePayload.file_path,
                fileName: messagePayload.file_name,
                fileSize: messagePayload.file_size,
                type: messagePayload.type,
                sentFromId: userId
            });

            console.log("Message saved to DB:", response.data);
            const createdMessage = response.data?.message;

            if (createdMessage) {
                messages.value.unshift({
                    id: createdMessage.id,
                    order_id: createdMessage.order_id,
                    type: createdMessage.type,
                    file_path: `${window.location.origin}/storage/${createdMessage.file_path}`,
                    file_name: createdMessage.file_name,
                    file_size: createdMessage.file_size,
                    user: "You",
                    content: createdMessage.content ?? "",
                    timestamp: createdMessage.created_at,
                    isOwn: true,
                });
            }

            newMessage.value = "";
            fileAttachment.value = null; // Clear attachment after sending
            scrollToBottom();
        }
    } catch (error) {
        console.error("Error sending message:", error);
    }
};

const scrollToBottom = async () => {
    await nextTick();
    if (messageContainer.value) {
        messageContainer.value.scrollTop = messageContainer.value.scrollHeight;
    }
};

// Cleanup on component unmount
onUnmounted(() => {
    channels.value?.forEach((channel) => {
        channel.unsubscribe();
    });
    if (ably.value) {
        ably.value.close();
    }

    if (onlineUsersChannel.value) {
        onlineUsersChannel.value.unsubscribe();
    }

    document.removeEventListener("click", closeEmojiPicker);
});

function formatTimestamp(dateString) {
    const now = moment();
    const inputDate = moment(dateString);
    const diffHours = now.diff(inputDate, "hours");

    if (diffHours < 2) {
        return inputDate.fromNow(); // "2 minutes ago"
    } else if (inputDate.isSame(now, "day")) {
        return inputDate.format("h:mma"); // "2:20pm"
    } else if (inputDate.isSame(now, "week")) {
        return inputDate.format("dddd h:mma"); // "Saturday 2:20pm"
    } else {
        return inputDate.format("h:mma D MMM YYYY"); // "3:42pm 20 Jan 2022"
    }
}

const formatOrderStatus = (status) => {
    switch (status) {
        case "New":
            return "New";
        case "Open":
            return "Open";
        case "InProgress":
            return "In Progress";
        case "Resolved":
            return "Resolved";
        case "Closed":
            return "Closed";
        default:
            return "Unknown";
    }
};

const getFileIcon = (fileName) => {
    const ext = fileName.split(".").pop()?.toLowerCase();

    switch (ext) {
        case "jpg":
        case "jpeg":
        case "png":
        case "gif":
            return GifIcon;
        case "pdf":
            return PdfIcon;
        case "doc":
        case "docx":
            return DocxIcon;
        case "txt":
            return TxtIcon;
        default:
            return DefaultIcon;
    }
};

function getInitials(fullName) {
    // Split the full name by spaces
    const nameParts = fullName?.split(' ');

    // Get the first letter of each part and join them
    const initials = nameParts?.map(name => name.charAt(0).toUpperCase()).join('');

    return initials ?? '';
}
</script>

<!-- Your existing template code remains the same -->
<template>
    <div class="chat-container">
        <div v-if="isNoChats" class="no-chats p-8 font-semibold text-3xl">
            <p>No chats available</p>
        </div>
        <template v-else>
            <!-- Left Sidebar -->
            <div class="chat-sidebar">
                <div class="sidebar-header">
                    <h1>Messages</h1>
                </div>
                <div class="chat-list">
                    <div
                        v-for="chat in sortedSidebarChats"
                        :key="chat.id"
                        :class="{ active: chat.id === activeChat }"
                        class="chat-item"
                        @click="setActiveChat(chat.id)"
                    >
                        <div class="avatar-container">
                            <div
                                class="avatar">
                                <span>{{ getInitials(chat.name) }}</span>
                            </div>
                            <div
                                :class="{
                                    offline: !checkIsCustomerOnline(
                                        chat.customer_id
                                    ),
                                }"
                                class="online-indicator"
                            ></div>
                        </div>
                        <div class="chat-info">
                            <div class="chat-header">
                                <span class="chat-name">{{ chat.name }}</span>
                                <span class="chat-time">{{
                                        chat.lastMessageTime
                                    }}</span>
                            </div>
                            <div class="chat-preview-container">
                                <div class="chat-preview">
                                    {{ chat.message ?? "" }}
                                </div>
                                <div
                                    v-if="
                                        chat.lastMessageType === 'file' &&
                                        chat.lastMessageFileName
                                    "
                                    class="chat-file-preview"
                                >
                                    <div class="chat-file-container">
                                        <!-- <File size="16"/> -->
                                        <component
                                            :is="
                                                getFileIcon(
                                                    chat.lastMessageFileName
                                                )
                                            "
                                            class="messageIcon"
                                        />
                                    </div>
                                    <div class="file-description">
                                        <span class="fileImageName">{{
                                                chat.lastMessageFileName
                                            }}</span>
                                        <span class="file-size">{{
                                                chat.lastMessageFileSize
                                            }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            v-if="chat.unread_seller_messages_count > 0"
                            class="chat-unread-indicator"
                        ></div>
                    </div>
                </div>
            </div>

            <!-- Main Chat Area -->
            <div class="main-chat">
                <Loader v-if="isChatLoading"></Loader>

                <template v-else>
                    <div class="main-header">
                        <div class="user-section">
                            <div
                                class="avatar"
                            >
                                <span>{{ getInitials(currentChat.name) }}</span>
                            </div>
                            <div class="user-info">
                                <div class="user-name">
                                    {{ currentChat.name }}
                                </div>
                                <div class="order-details">
                                    <div
                                        :title="
                                            (currentChat.products || []).join(
                                                ', '
                                            )
                                        "
                                        class="product-id"
                                    >
                                        Product:
                                        <span>{{
                                                (currentChat.products || [])
                                                    .slice(0, 2)
                                                    .join(", ") +
                                                ((currentChat.products || [])
                                                    .length > 2
                                                    ? "..."
                                                    : "Demo Product")
                                            }}</span>
                                    </div>
                                    <div class="order-id">
                                        Order ID:
                                        <span><a :href="`/admin/manage-order?orderId=${currentChat.orderId}`">{{
                                                currentChat.readable_id
                                            }}</a></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="status-section">
                            <div class="order-status">
                                <span class="price">{{
                                        currentChat.price
                                    }}</span>
                                |
                                <span class="status">{{
                                        currentChat.orderStatus
                                    }}</span>
                            </div>
                            <div class="location">
                                <img
                                    v-if="currentChat.country_flag"
                                    :src="currentChat.country_flag"
                                    alt=""
                                    class="country-flag"
                                />
                                <span class="country">{{
                                        currentChat.country
                                    }}</span>
                                <span class="time">{{
                                        formatTimestamp(currentChat.time).split(
                                            " "
                                        )[0]
                                    }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Messages Area -->
                    <div
                        ref="messageContainer"
                        class="messages-area"
                        @scroll="handleScroll"
                    >
                        <Loader
                            v-if="isLoadingMessages"
                            height="100px"
                        ></Loader>
                        <div
                            v-for="message in reversedMessages"
                            :key="message.id"
                            :class="['message-container', message.type]"
                        >
                            <div
                                v-if="message.type === 'status'"
                                class="flex items-center justify-center w-full flex-wrap-reverse"
                            >
                                <div class="status-message whitespace-normal text-center">
                                    <span class="status-text">{{
                                            message.content
                                        }}</span>
                                </div>
                                <span class="status-time">{{
                                        formatTimestamp(message.created_at)
                                    }}</span>
                            </div>

                            <div
                                v-else
                                :class="{ 'own-message': message.isOwn }"
                                class="message"
                            >
                                <div class="message-wrapper">
                                    <div
                                        v-if="!message.isOwn"
                                        class="message-user-avatar"
                                    >
                                        <div v-if="message.isStore" class="avatar message-avatar">
                                            <img :src="message.brand.logo" alt="avatar">
                                        </div>
                                        <div v-else-if="message.sent_from_user" class="avatar message-avatar">
                                            <img :src="message.sent_from_user.profile_picture_path" alt="avatar">
                                        </div>
                                        <div v-else class="avatar message-avatar">
                                            <span>{{ getInitials(message.user) }}</span>
                                        </div>
                                        <div
                                            :class="{
                                                offline:
                                                    !checkIfMessageUserOnline(message),
                                            }"
                                            class="message-online-indicator"
                                        ></div>
                                    </div>
                                    <div class="message-body">
                                        <div class="message-info">
                                            <span class="message-username">{{
                                                    message.user
                                                }}</span>
                                            <div class="message-time">
                                                {{
                                                    formatTimestamp(
                                                        message.created_at
                                                    )
                                                }}
                                            </div>
                                        </div>

                                        <div class="message-content">
                                            <a
                                                v-if="message.type === 'file'"
                                                :href="message.file_path"
                                                class="message-content-file"
                                                target="_blank"
                                            >
                                                <div class="file-content">
                                                    <div
                                                        class="file-image-container"
                                                    >
                                                        <!-- <File size="16"/> -->
                                                        <component
                                                            :is="
                                                                getFileIcon(
                                                                    message.file_name
                                                                )
                                                            "
                                                            class="messageIcon"
                                                        />
                                                    </div>
                                                    <div
                                                        class="file-description"
                                                    >
                                                        <span
                                                            class="fileImageName"
                                                        >{{
                                                                message.file_name
                                                            }}</span
                                                        >
                                                        <span
                                                            class="file-size"
                                                        >{{
                                                                message.file_size
                                                            }}</span
                                                        >
                                                    </div>
                                                </div>
                                            </a>
                                            {{ message.content }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Input Area -->
                    <div class="input-area">
                        <div class="send-message-section">
                            <div class="action-buttons">
                                <button class="attachment-Btn">
                                    <label class="attachment-Btn">
                                        <svg
                                            height="24"
                                            viewBox="0 0 20 20"
                                            width="24"
                                            xmlns="http://www.w3.org/2000/svg"
                                        >
                                            <path
                                                clipRule="evenodd"
                                                d="M1 5.25A2.25 2.25 0 0 1 3.25 3h13.5A2.25 2.25 0 0 1 19 5.25v9.5A2.25 2.25 0 0 1 16.75 17H3.25A2.25 2.25 0 0 1 1 14.75zm1.5 5.81v3.69c0 .414.336.75.75.75h13.5a.75.75 0 0 0 .75-.75v-2.69l-2.22-2.219a.75.75 0 0 0-1.06 0l-1.91 1.909l.47.47a.75.75 0 1 1-1.06 1.06L6.53 8.091a.75.75 0 0 0-1.06 0zM12 7a1 1 0 1 1-2 0a1 1 0 0 1 2 0"
                                                fill="currentColor"
                                                fillRule="evenodd"
                                            />
                                        </svg>
                                        <input
                                            accept="image/*"
                                            style="display: none"
                                            type="file"
                                            @change="handleFileUpload"
                                        />
                                    </label>
                                </button>
                                <button class="attachment-Btn">
                                    <label
                                        class="attachment-Btn"
                                        for="file-upload"
                                    >
                                        <svg
                                            height="24"
                                            viewBox="0 0 24 24"
                                            width="24"
                                            xmlns="http://www.w3.org/2000/svg"
                                        >
                                            <path
                                                clipRule="evenodd"
                                                d="M18.97 3.659a2.25 2.25 0 0 0-3.182 0l-10.94 10.94a3.75 3.75 0 1 0 5.304 5.303l7.693-7.693a.75.75 0 0 1 1.06 1.06l-7.693 7.693a5.25 5.25 0 1 1-7.424-7.424l10.939-10.94a3.75 3.75 0 1 1 5.303 5.304L9.097 18.835l-.008.008l-.007.007l-.002.002l-.003.002A2.25 2.25 0 0 1 5.91 15.66l7.81-7.81a.75.75 0 0 1 1.061 1.06l-7.81 7.81a.75.75 0 0 0 1.054 1.068L18.97 6.84a2.25 2.25 0 0 0 0-3.182"
                                                fill="currentColor"
                                                fillRule="evenodd"
                                            />
                                        </svg>
                                        <input
                                            id="file-upload"
                                            style="display: none"
                                            type="file"
                                            @change="handleFileUpload"
                                        />
                                    </label>
                                </button>
                            </div>

                            <button
                                ref="emojiBtnRef"
                                @click="toggleEmojiPicker"
                            >
                                <label class="emodji-Btn">
                                    <svg
                                        height="20"
                                        viewBox="0 0 16 16"
                                        width="20"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16M7 6.5C7 7.328 6.552 8 6 8s-1-.672-1-1.5S5.448 5 6 5s1 .672 1 1.5M4.285 9.567a.5.5 0 0 1 .683.183A3.5 3.5 0 0 0 8 11.5a3.5 3.5 0 0 0 3.032-1.75a.5.5 0 1 1 .866.5A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1-3.898-2.25a.5.5 0 0 1 .183-.683M10 8c-.552 0-1-.672-1-1.5S9.448 5 10 5s1 .672 1 1.5S10.552 8 10 8"
                                            fill="currentColor"
                                        />
                                    </svg>
                                </label>
                            </button>

                            <div
                                v-if="showEmojiPicker"
                                ref="emojiRef"
                                class="emojiPickerContainer"
                            >
                                <EmojiPicker
                                    :native="true"
                                    :theme="theme"
                                    @select="onSelectEmoji"
                                />
                            </div>

                            <div
                                v-if="fileAttachment"
                                class="file-attachment-content"
                            >
                                <div class="file-attachment-info">
                                    <component
                                        :is="getFileIcon(fileAttachment.name)"
                                        class="messageIcon"
                                    />
                                    <span>{{ fileAttachment.name }}</span>
                                    <span>{{ fileAttachment.size }}</span>
                                </div>

                                <button
                                    className="file-attachment-cancel"
                                    @click="fileAttachment = null"
                                >
                                    <svg
                                        height="16"
                                        viewBox="0 0 24 24"
                                        width="16"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M7 4a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2h4a1 1 0 1 1 0 2h-1.069l-.867 12.142A2 2 0 0 1 17.069 22H6.93a2 2 0 0 1-1.995-1.858L4.07 8H3a1 1 0 0 1 0-2h4zm2 2h6V4H9zM6.074 8l.857 12H17.07l.857-12zM10 10a1 1 0 0 1 1 1v6a1 1 0 1 1-2 0v-6a1 1 0 0 1 1-1m4 0a1 1 0 0 1 1 1v6a1 1 0 1 1-2 0v-6a1 1 0 0 1 1-1"
                                            fill="currentColor"
                                        />
                                    </svg>
                                </button>
                            </div>

                            <div class="input-message-section">
                                <input
                                    ref="messageInput"
                                    v-model="newMessage"
                                    class="message-input"
                                    placeholder="Write a message..."
                                    type="text"
                                    @keyup.enter="sendMessage"
                                />
                                <button
                                    :disabled="newMessage.length === 0"
                                    class="send-btn"
                                    @click="sendMessage"
                                >
                                    <svg
                                        height="20"
                                        viewBox="0 0 20 20"
                                        width="20"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M3.105 2.288a.75.75 0 0 0-.826.95l1.414 4.926A1.5 1.5 0 0 0 5.135 9.25h6.115a.75.75 0 0 1 0 1.5H5.135a1.5 1.5 0 0 0-1.442 1.086l-1.414 4.926a.75.75 0 0 0 .826.95a28.9 28.9 0 0 0 15.293-7.155a.75.75 0 0 0 0-1.114A28.9 28.9 0 0 0 3.105 2.288"
                                            fill="currentColor"
                                        />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </template>
    </div>
</template>

<style scoped>
/* Existing styles, with updates to the main header section */
.main-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    padding: 12px 32px;
    border-bottom: 1px solid #ddd;
}

.dark .main-header {
    border-bottom: none;
}

.user-section {
    display: flex;
    gap: 12px;
    align-items: center;
}

.user-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    flex-shrink: 0;
}

.user-info {
    display: flex;
    flex-direction: column;
}

.order-details {
    font-size: 0.875rem;
    color: #555;
}

.dark .order-details {
    color: #8d969e;
}

.order-id span,
.product-id span {
    font-weight: 600;
}

.order-id span {
    color: #d41f79;
    text-decoration: underline;
}

.status-section {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
}

.order-status {
    display: flex;
    align-items: center;
    font-weight: bold;
}

.location {
    display: flex;
    align-items: center;
    font-size: 0.875rem;
    color: #8d969e;
}

.location .country {
    font-weight: 600;
    color: #454c52;
}

.dark .location .country {
    color: #8d969e;
}

.location .time {
    font-weight: 600;
    text-transform: uppercase;
}

.country-flag {
    width: 16px;
    height: 16px;
    margin-right: 5px;
}

.chat-sidebar {
    overflow-y: auto;
}

/* Messages Area */
.main-chat {
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%; /* Full height of the parent container */
}

.message-container.status {
    overflow: hidden;
}

.message-container.status > div {
    flex-wrap: wrap-reverse;
    /* width: 100%; */
}

.status-text {

}

/* Input Area Styles */
.input-area {
    position: sticky; /* This makes it fixed within the parent .main-chat */
    bottom: 0;
    width: 100%;
    display: flex;
    align-items: center;
    padding: 16px 24px;
    background: #fff;
    border-top: 1px solid #e0e0e0;
    box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1); /* Optional shadow */
}

.dark .input-area {
    background: #17181b;
    border-top: none;
}

.message-input {
    color: #454c52;
    flex: 1;
    font-size: 14px;
    padding: 10px 40px 10px 86px;
    border-radius: 8px;
    box-shadow: 0 2px 5px 0 rgba(103, 110, 118, 0.08),
    0 0 0 1px rgba(103, 110, 118, 0.16), 0 1px 1px 0 rgba(0, 0, 0, 0.12);
}

.message-input:focus {
    outline: none;
    border-color: #d41f79;
}

.dark .message-input {
    background-color: #9ea5ad;
    border-color: #9ea5ad;
    color: #454c52;
}

.dark .message-input::placeholder {
    color: #454c52;
}

.attachment-Btn {
    border: none;
    cursor: pointer;
}

.action-buttons {
    position: absolute;
    left: 14px;
    bottom: 10px;
    /* left: 38px;
    bottom: 14px; */
    display: flex;
    /* transform: translateY(-50%); */
    gap: 12px;
    z-index: 1;
    color: #454c52;
}

.emodji-Btn {
    cursor: pointer;
    color: #d41f79;
    padding: 0;
    position: absolute;
    right: 70px;
    bottom: 12px;
    /* right: 94px;
    bottom: 18px; */
    /* transform: translateY(-50%); */
    z-index: 1;
}

.attachment-Btn:hover,
.send-btn:hover,
.emodji-Btn:hover,
.file-attachment-cancel:hover {
    opacity: 0.8;
}

.send-btn:disabled {
    opacity: 0.5;
}

.chat-item.active {
    background-color: #F6F7F9;
    border-right-color: #d41f79;
}

.dark .chat-item.active {
    background-color: #383f45;
}

.chat-item.online .online-indicator {
    background-color: #4caf50;
}

.file-content {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    margin-bottom: 5px;
}

.chat-file-preview {
    display: flex;
    gap: 10px;
    align-items: flex-start;
}

.file-image-container {
    flex-shrink: 0;
    box-sizing: border-box;
    border: 4px solid #e7edfc;
    background-color: #cedcf9;
    border-radius: 100%;
    color: #596066;
    width: 35px;
    height: 35px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.chat-file-container {
    flex-shrink: 0;
    box-sizing: border-box;
    border: 4px solid rgb(255, 245, 245);
    background-color: #cedcf9;
    border-radius: 100%;
    color: #0a40b6;
    width: 35px;
    height: 35px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.send-message-section {
    width: 100%;
    display: flex;
    flex-direction: column;
}

.file-attachment-content {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    align-items: center;
    margin-bottom: 16px;
    color: #454c52;
}

.dark .file-attachment-content {
    color: #9ea5ad;
}

.file-attachment-info {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    font-size: 12px;
}

.file-attachmen-cancel {
    background-color: rgba(0, 0, 0, 0);
    color: #454c52;
    width: 44px;
}

.dark .file-attachmen-cancel {
    color: #9ea5ad;
}

.input-message-section {
    display: flex;
    gap: 12px;
}

.send-message-section {
    position: relative;
}

.chat-unread-indicator {
    position: absolute;
    right: 15px;
    top: 17px;
    width: 8px;
    height: 8px;
    border-radius: 6px;
    background: var(--seller-color);
}

.messageIcon {
    width: 16px;
    height: 16px;
}

.file-description {
    display: flex;
    flex-direction: column;
}

.chat-preview-container {
    display: flex;
    flex-direction: column;
    gap: 5px;
    margin-top: 12px;
}

.dark .location .country {
    color: white;
}

.no-chats {
    padding-top: 48px;
}


@media (max-width: 768px) {
    .sidebar-header {
        display: none;
    }

    .chat-sidebar {
        max-width: 68px;
        min-width: 68px;
    }

    .chat-info {
        display: none;
    }

    .main-chat {
        width: calc(100vw - 68px);
    }

    .order-status {
        display: inline-block;
        max-width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-section {
        max-width: 60%;
    }

    .status-section {
        max-width: 38%;
        overflow: hidden;
    }

    .user-info {
        max-width: 80%;
        white-space: nowrap;
        overflow: hidden;
    }

    .order-details div {
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .message-input {
        width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
}

@media (max-width: 374px) {
    .main-chat {
        width: 306px;
    }
}

.message-avatar {
    min-width: unset !important;
    width: 40px;
    height: 40px;
    overflow: hidden;
}
</style>
