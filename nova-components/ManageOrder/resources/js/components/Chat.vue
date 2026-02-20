<template>
    <div :class="[$style.chatContainer, { [$style.dark]: isDarkTheme,
       [$style.isSeller] : isSeller
     }]">
        <Loader :is-blue="!isSeller" v-if="isLoading || isOrderLoading"/>
        <div v-else-if="currentChat && canChat" :class="$style.mainChat">
            <button
                v-if="isMobile"
                :class="$style.closeBtn"
                @click="$emit('close')"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="16"
                    height="16"
                    viewBox="0 0 24 24"
                >
                    <path
                        fill="currentColor"
                        d="m12 13.4l-4.9 4.9q-.275.275-.7.275t-.7-.275t-.275-.7t.275-.7l4.9-4.9l-4.9-4.9q-.275-.275-.275-.7t.275-.7t.7-.275t.7.275l4.9 4.9l4.9-4.9q.275-.275.7-.275t.7.275t.275.7t-.275.7L13.4 12l4.9 4.9q.275.275.275.7t-.275.7t-.7.275t-.7-.275z"
                    />
                </svg>
            </button>
            <div :class="$style.mainHeader">
                <div :class="$style.userSection">
                    <div :class="$style.userImage">
                        <div :class="$style.userAvatar">
                            <span>{{ getInitials(currentChat.name) }}</span>
                        </div>
                        <div
                            :class="{
                                [$style.onlineIndicator]: true,
                                [$style.online]: isUserOnline,
                                [$style.offline]: !isUserOnline,
                            }"
                        ></div>
                    </div>
                    <div :class="$style.userInfo">
                        <div :class="$style.userName">
                            {{ currentChat.name }}
                        </div>
                    </div>
                </div>
            </div>
            <div ref="messageContainer" :class="$style.messagesArea" @scroll="handleScroll">
                <Loader :is-blue="!isSeller" height="100px" v-if="isLoadingMessages"></Loader>
                <div
                    v-for="message in reversedMessages"
                    :key="message.id"
                    :class="[
                        $style.messageContainer,
                        message.type === 'status' ? $style.status : '',
                    ]"
                >
                    <template v-if="message.type === 'status'">
                        <div class="flex items-center justify-center">
                            <div class="text-center" :class="$style.statusMessage">
                                <span :class="$style.statusText">{{
                                        message.content
                                    }}</span>
                            </div>
                            <span :class="$style.statusTime">{{
                                    formatMessageDate(message.created_at)
                                }}</span>
                        </div>
                    </template>
                    <template v-else>
                        <div
                            :class="[
                                $style.message,
                                { [$style.ownMessage]: message.isOwn },
                            ]"
                        >
                            <div :class="$style.messageWrapper">
                                <div
                                    v-if="!message.isOwn"
                                    :class="$style.messageUserImage"
                                >
                                    <div v-if="message.isStore" :class="$style.userAvatar">
                                        <img :src="message.brand.logo" alt="avatar">
                                    </div>
                                    <div v-else-if="message.sent_from_user" :class="$style.userAvatar">
                                        <img :src="message.sent_from_user.profile_picture_path" alt="avatar">
                                    </div>
                                    <div v-else :class="$style.userAvatar">
                                        <span>{{ getInitials(message.user) }}</span>
                                    </div>
                                    <div
                                        :class="{
                                            [$style.onlineIndicator]: message.isFromCustomer || Boolean(message.sent_from_id),
                                            [$style.online]: checkIfMessageUserOnline(message),
                                            [$style.offline]: !checkIfMessageUserOnline(message)
                                        }"
                                    ></div>
                                </div>
                                <div :class="$style.messageBody">
                                    <div :class="$style.messageUserInfo">
                                        <span :class="$style.messageUsername">{{
                                                message.user
                                            }}</span>
                                        <div :class="$style.messageTime">
                                            {{
                                                formatMessageDate(
                                                    message.created_at
                                                )
                                            }}
                                        </div>
                                    </div>
                                    <div :class="$style.messageContent">
                                        <template
                                            v-if="message.type === 'file'"
                                        >
                                            <a
                                                :href="message.file_path"
                                                target="_blank"
                                                :class="$style.messageContentFile"
                                            >
                                                <div :class="$style.fileContent">
                                                    <div :class="$style.fileImageContainer">
                                                        <component :class="$style.messageIcon"
                                                                   :is="getFileIcon(message.file_name)"/>
                                                    </div>
                                                    <div :class="$style.fileDescription">
                                                        <span :class="$style.fileImageName">{{
                                                                message.file_name
                                                            }}</span>
                                                        <span :class="$style.fileSize">{{ message.file_size }}</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </template>
                                        <div :class="$style.messageContentText">
                                            {{ message.content }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
            <div :class="$style.inputArea">
                <div :class="$style.sendMessageSection">
                    <div :class="$style.actionButtons">
                        <button :class="$style.attachmentBtn">
                            <label>
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 20 20"
                                >
                                    <path
                                        fill="currentColor"
                                        d="M1 5.25A2.25 2.25 0 0 1 3.25 3h13.5A2.25 2.25 0 0 1 19 5.25v9.5A2.25 2.25 0 0 1 16.75 17H3.25A2.25 2.25 0 0 1 1 14.75zm1.5 5.81v3.69c0 .414.336.75.75.75h13.5a.75.75 0 0 0 .75-.75v-2.69l-2.22-2.219a.75.75 0 0 0-1.06 0l-1.91 1.909l.47.47a.75.75 0 1 1-1.06 1.06L6.53 8.091a.75.75 0 0 0-1.06 0zM12 7a1 1 0 1 1-2 0a1 1 0 0 1 2 0"
                                    />
                                </svg>
                                <input
                                    type="file"
                                    style="display: none"
                                    @change="handleFileUpload"
                                    accept="image/*"
                                />
                            </label>
                        </button>
                        <button :class="$style.attachmentBtn">
                            <label
                                htmlFor="file-upload"
                                :class="$style.attachmentBtn"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        fill="currentColor"
                                        fillRule="evenodd"
                                        d="M18.97 3.659a2.25 2.25 0 0 0-3.182 0l-10.94 10.94a3.75 3.75 0 1 0 5.304 5.303l7.693-7.693a.75.75 0 0 1 1.06 1.06l-7.693 7.693a5.25 5.25 0 1 1-7.424-7.424l10.939-10.94a3.75 3.75 0 1 1 5.303 5.304L9.097 18.835l-.008.008l-.007.007l-.002.002l-.003.002A2.25 2.25 0 0 1 5.91 15.66l7.81-7.81a.75.75 0 0 1 1.061 1.06l-7.81 7.81a.75.75 0 0 0 1.054 1.068L18.97 6.84a2.25 2.25 0 0 0 0-3.182"
                                        clipRule="evenodd"
                                    />
                                </svg>
                                <input
                                    id="file-upload"
                                    type="file"
                                    style="display: none;"
                                    @change="handleFileUpload"
                                />
                            </label>
                        </button>
                    </div>
                    <button ref="emojiBtnRef" @click="toggleEmojiPicker">
                        <label :class="$style.emodjiBtn">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="20"
                                height="20"
                                viewBox="0 0 16 16"
                            >
                                <path
                                    fill="currentColor"
                                    d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16M7 6.5C7 7.328 6.552 8 6 8s-1-.672-1-1.5S5.448 5 6 5s1 .672 1 1.5M4.285 9.567a.5.5 0 0 1 .683.183A3.5 3.5 0 0 0 8 11.5a3.5 3.5 0 0 0 3.032-1.75a.5.5 0 1 1 .866.5A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1-3.898-2.25a.5.5 0 0 1 .183-.683M10 8c-.552 0-1-.672-1-1.5S9.448 5 10 5s1 .672 1 1.5S10.552 8 10 8"
                                />
                            </svg>
                        </label>
                    </button>

                    <div
                        v-if="showEmojiPicker"
                        ref="emojiRef"
                        :class="$style.emojiPickerContainer"
                    >
                        <EmojiPicker
                            :native="true"
                            @select="onSelectEmoji"
                            :theme="theme"
                        />
                    </div>

                    <div
                        v-if="fileAttachment"
                        :class="$style.fileAttachmentContent"
                    >
                        <div :class="$style.fileAttachmentInfo">
                            <component
                                :class="$style.messageIcon"
                                :is="getFileIcon(fileAttachment.name)"
                            />
                            <span>{{ fileAttachment.name }}</span>
                            <span>{{ fileAttachment.size }}</span>
                        </div>

                        <button
                            :class="$style.fileAttachmentCancel"
                            @click="fileAttachment = null"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="16"
                                height="16"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    fill="currentColor"
                                    d="M7 4a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2h4a1 1 0 1 1 0 2h-1.069l-.867 12.142A2 2 0 0 1 17.069 22H6.93a2 2 0 0 1-1.995-1.858L4.07 8H3a1 1 0 0 1 0-2h4zm2 2h6V4H9zM6.074 8l.857 12H17.07l.857-12zM10 10a1 1 0 0 1 1 1v6a1 1 0 1 1-2 0v-6a1 1 0 0 1 1-1m4 0a1 1 0 0 1 1 1v6a1 1 0 1 1-2 0v-6a1 1 0 0 1 1-1"
                                />
                            </svg>
                        </button>
                    </div>
                    <div :class="$style.inputMessageSection">
                        <input
                            ref="inputRef"
                            v-model="newMessage"
                            type="text"
                            placeholder="Write a message..."
                            :class="$style.messageInput"
                            @keydown="handleKeyDown"
                        />
                        <button :disabled="newMessage.length === 0" :class="$style.sendBtn" @click="sendMessage">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="20"
                                height="20"
                                viewBox="0 0 20 20"
                            >
                                <path
                                    fill="currentColor"
                                    d="M3.105 2.288a.75.75 0 0 0-.826.95l1.414 4.926A1.5 1.5 0 0 0 5.135 9.25h6.115a.75.75 0 0 1 0 1.5H5.135a1.5 1.5 0 0 0-1.442 1.086l-1.414 4.926a.75.75 0 0 0 .826.95a28.9 28.9 0 0 0 15.293-7.155a.75.75 0 0 0 0-1.114A28.9 28.9 0 0 0 3.105 2.288"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>


<script setup>
import "vue-toast-notification/dist/theme-default.css";
import "vue3-emoji-picker/css";
import {useToast} from "vue-toast-notification";
import {
    computed,
    nextTick,
    watchEffect,
    onMounted,
    onUnmounted,
    ref,
} from "vue";
import {v4 as uuidv4} from "uuid";
import * as Ably from "ably";
import {formatMessageDate} from "../utils";
import EmojiPicker from "vue3-emoji-picker";
import GifIcon from "./icons/GifIcon.vue";
import PdfIcon from "./icons/PdfIcon.vue";
import DocxIcon from "./icons/DocxIcon.vue";
import TxtIcon from "./icons/TxtIcon.vue";
import DefaultIcon from "./icons/DefaultIcon.vue";
import axios from 'axios'
import Loader from "./Loader.vue";
import {onClickOutside} from '@vueuse/core'

const $toast = useToast();

const props = defineProps({
    chatId: {
        type: Number,
    },
    isMobile: {
        type: Boolean,
        default: false,
    },
    isSeller: {
        type: Boolean,
        default: false
    },
    canChat: {
        type: Boolean,
        default: false
    },
    isOrderLoading: {
        type: Boolean,
        default: true
    }
});


const orderId = props.chatId

const data = Nova.config('customData')
const sellerId = data.currentUser?.seller?.id
const userId = data.currentUser?.id
const sellerData = data.currentUser?.seller

const currentChat = ref(null);
const fileAttachment = ref(null);
const messageContainer = ref(null);
const isLoading = ref(false);
const newMessage = ref('');
const showEmojiPicker = ref(false);
const theme = ref(localStorage.getItem("novaTheme"));
const inputRef = ref(null);
const authToken = Nova.config('sToken');
const channel = ref(null);
const ably = ref(null);
const ablyKey = Nova.config('ably_key')

const emojiRef = ref(null);
const emojiBtnRef = ref(null);
const presenceSet = ref([])
const onlineUsersChannel = ref(null)
const page = ref(1)
const isLoadingMessages = ref(false)
const isLastPage = ref(false)


const onlineUserIds = computed(() => {
    return presenceSet.value.map(item => item.data).filter(item => item?.type !== 'customer');
})

const onlineCustomerIds = computed(() => {
    return presenceSet.value.map(item => item.data).filter(item => item?.type === 'customer')
})


const isDarkTheme = ref(document.documentElement.classList.contains("dark"));

const isUserOnline = computed(() => {
    return onlineCustomerIds.value.some(item => item.id == currentChat.value?.customer?.id)
})

const checkIfMessageUserOnline = (message) => {
    if (message.isFromCustomer) {
        return isUserOnline.value
    }

    return onlineUserIds.value.some(item => item.id == message.sent_from_id)
}


const reversedMessages = computed(() => {
    return currentChat.value.messages.slice().reverse()
})

const getFileIcon = (fileName) => {
    const ext = fileName.split(".").pop()?.toLowerCase();

    switch (ext) {
        case "jpg":
        case "jpeg":
        case "png":
        case "gif":
            return GifIcon
        case "pdf":
            return PdfIcon
        case "doc":
        case "docx":
            return DocxIcon
        case "txt":
            return TxtIcon
        default:
            return DefaultIcon
    }
};

const closeEmojiPicker = (event) => {
    if (
        emojiRef.value &&
        !emojiRef.value.contains(event.target) &&
        !emojiBtnRef.value.contains(event.target)
    ) {
        showEmojiPicker.value = false;
    }
};

const loadMessages = async () => {
    try {
        isLoadingMessages.value = true
        const {data} = await axios.get(`/api/order-messages/${orderId}`, {
            params: {
                to: props.isSeller ? 'seller' : 'admin',
                seller_id: sellerId ?? null,
                page: ++page.value
            }
        });
        const newMessages = data.messages.map((message) => transformMessage(message));

        currentChat.value.messages.push(...newMessages);

        isLastPage.value = data.is_last_page
    } catch (error) {
        console.error("Error fetching messages:", error);
    } finally {
        messageContainer.value.scrollTop = 10;
        isLoadingMessages.value = false
    }
}

const handleScroll = () => {
    if (messageContainer.value.scrollTop === 0 && !isLoadingMessages.value && !isLastPage.value && !isLoading.value) {
        loadMessages()
    }
}

const toggleEmojiPicker = () => {
    showEmojiPicker.value = !showEmojiPicker.value;
};


onClickOutside(emojiRef, toggleEmojiPicker)

function onSelectEmoji(emoji) {
    newMessage.value += emoji.i;
    inputRef.value.focus();
}


const initializeAbly = () => {
    console.log("Order ID:", orderId);
    ably.value = new Ably.Realtime({
        key: ablyKey,
        clientId: String(userId),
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

const subscribeToChat = async () => {
    if (channel.value) {
        channel.value.unsubscribe();
    }

    // Subscribe to new channel using orderId
    const channelName = `chat.${orderId}`;
    console.log("Channel name:", channelName);
    channel.value = ably.value.channels.get(channelName);

    // Listen for new messages
    channel.value.subscribe('MessageSent', async (message) => {
        if (message && message.data) {
            const newMessage = transformMessage(message.data);

            if (!newMessage.isOwn || message.clientId === 'status') {
                if (currentChat.value) {
                    currentChat.value.messages.unshift(newMessage);
                }
                const response = await axios.patch(`/api/messages/${newMessage.id}`);
            }
        }

    });

    onlineUsersChannel.value = ably.value.channels.get('online-users')


    await onlineUsersChannel.value.presence.subscribe(async () => {

        const presenceSetUpdated = await onlineUsersChannel.value.presence.get();

        presenceSet.value = presenceSetUpdated

    });

    await onlineUsersChannel.value.presence.enter({
        id: String(userId)
    });
};


const transformMessage = (message) => {
    const isOwn = message.sent_from_id && message.sent_from_id == userId
    const isStore = message.brand_id
    return {
        id: message.id,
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
        isFromCustomer: Boolean(message.customer?.id),
    };
};


const getChats = async () => {

    try {
        isLoading.value = true;
        const {data: order} = await axios.get(`/api/order-messages/${orderId}`, {
            params: {
                to: props.isSeller ? 'seller' : 'admin',
                seller_id: sellerId ?? null
            }
        });
        const transformedChat = {
            id: order.id,
            customer: order.customer,
            seller: order.seller,
            brand: order.brand,
            name: `${order.customer.full_name}`,
            lastMessage: order.last_message.content,
            lastMessageTime: order.last_message.time,
            timestamp: order.ordered_at,
            online: true,
            messages: order.messages.map((msg) => transformMessage(msg)),
        };

        currentChat.value = transformedChat;
        isLoading.value = false;

        scrollToBottom();
    } catch (error) {
        console.log(error, 'error')
        isLoading.value = false;
    }
};

onMounted(() => {
    initializeAbly();
    subscribeToChat();
    getChats();

    const observer = new MutationObserver(() => {
        isDarkTheme.value = document.documentElement.classList.contains("dark");
    });

    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ["class"],
    });
});

onUnmounted(() => {
    if (channel.value) {
        channel.value.unsubscribe();
    }
    if (ably.value) {
        ably.value.close();
    }

    if (onlineUsersChannel.value) {
        onlineUsersChannel.value.unsubscribe()
    }

    document.removeEventListener("click", closeEmojiPicker);
    observer?.disconnect();
});

const handleFileUpload = async (event) => {
    const file = event.target.files[0];
    if (file) {
        const formData = new FormData();
        formData.append('file', file);

        try {
            const {data} = await axios.post('/api/upload-file', formData, {
                headers: {'Content-Type': 'multipart/form-data'},
            });

            fileAttachment.value = {
                name: data.filename,
                path: data.path,
                size: data.file_size
            };
        } catch (error) {
            console.error('Error uploading file:', error);
        }
    }
};

const scrollToBottom = async () => {
    await nextTick();
    if (messageContainer.value) {
        messageContainer.value.scrollTop = messageContainer.value.scrollHeight;
    }
};

const handleKeyDown = (event) => {
    if (event.key === 'Enter') {
        sendMessage();
    }
};

function getInitials(fullName) {
    // Split the full name by spaces
    const nameParts = fullName.split(' ');

    // Get the first letter of each part and join them
    const initials = nameParts.map(name => name.charAt(0).toUpperCase()).join('');

    return initials;
}


const sendMessage = async () => {
    if ((!newMessage.value.trim() && !fileAttachment.value) || !currentChat.value) return;

    const isMessageWithFile = !!fileAttachment.value;

    try {
        const messagePayload = {
            id: uuidv4(),
            user: "You",
            order_id: orderId,
            content: newMessage.value,
            type: isMessageWithFile ? "file" : "text", // Indicate type
            file_name: isMessageWithFile ? fileAttachment.value.name : null,
            file_path: isMessageWithFile ? fileAttachment.value.path : null,
            file_size: isMessageWithFile ? fileAttachment.value.size : null,
            created_at: new Date().toISOString(),
            customer_id: null,
            seller: sellerData,
        };

        // await channel.value.publish('MessageSent', messagePayload);

        const response = await axios.post('/api/send-message', {
            message: newMessage.value,
            type: messagePayload.type,
            user: messagePayload.user,
            orderId: currentChat.value.id,
            sellerId: props.isSeller ? currentChat.value.seller?.id : null,
            filePath: messagePayload.file_path,
            fileName: messagePayload.file_name,
            fileSize: messagePayload.file_size,
            brandId: !props.isSeller ? currentChat.value.brand?.id : null,
            sentFromId: userId
        });

        const createdMessage = response.data?.message

        if (createdMessage) {
            currentChat.value.messages.unshift({
                id: createdMessage.id,
                order_id: createdMessage.order_id,
                type: createdMessage.type,
                file_path: `${window.location.origin}/storage/${createdMessage.file_path}`,
                file_name: createdMessage.file_name,
                file_size: createdMessage.file_size,
                user: 'You',
                content: createdMessage.content ?? '',
                timestamp: createdMessage.created_at,
                isOwn: true,
            });
        }

        newMessage.value = '';
        fileAttachment.value = null;
        scrollToBottom();
    } catch (error) {
        console.error('Error sending message:', error);
    }
};

</script>

<style module>
.chatContainer {
    display: flex;
    font-family: -apple-system, BlinkMacSystemFont, sans-serif;
    width: 100%;
    border-radius: 12px;
    background-color: #f6f7f9;
    box-shadow: 0px 1px 4px 0px rgba(12, 12, 13, 0.05),
    0px 1px 4px 0px rgba(12, 12, 13, 0.1);
    overflow: hidden;
    /* height: calc(100% - 220px) */
    height: 645px;
}

.closeBtn {
    display: flex;
    align-items: center;
    justify-content: center;
    position: absolute;
    top: -10px;
    right: -10px;
    background-color: var(--accent-color);
    border-radius: 50%;
    height: 32px;
    width: 32px;
    color: #fafafa;
}

/* Sidebar Styles */
.chatSidebar {
    width: 70px;
    border-right: 1px solid #E6E8EC;
}

.sidebarHeader {
    display: none;
    padding: 20px;
    border-bottom: 1px solid #E6E8EC;
}

.sidebarHeader h1 {
    font-size: 18px;
    font-weight: 500;
    margin-bottom: 0px;
}

.chatList {
    overflow-y: auto;
}

.chatItem:hover {
    background: #F8FAFC;
}

.avatarContainer {
    position: relative;
}

.avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
}

.onlineIndicator {
    box-sizing: content-box;
    position: absolute;
    bottom: 0;
    right: 0;
    width: 10px;
    height: 10px;
    border: 2px solid #fff;
    border-radius: 50%;
}

.onlineIndicator.online {
    background: #53B483;
}

.onlineIndicator.offline {
    background: #CED2D6;
}

.chatInfo {
    display: none;
    margin-left: 12px;
    flex: 1;
}

.chatHeader {
    display: flex;
    justify-content: space-between;
    margin-bottom: 4px;
}

.chatName {
    font-size: 14px;
    font-weight: 500;
}

.chatTime {
    font-size: 12px;
    color: #6B7280;
}

.chatPreview {
    font-size: 13px;
    color: #6B7280;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.price {
    font-weight: 500;
}

.dropdownIcon {
    width: 16px;
    height: 16px;
    color: #6B7280;
}

/* Messages Area */
.mainChat {
    position: relative;
    display: flex;
    flex-direction: column;
    width: 100%;
    height: 100%; /* Full height of the parent container */
}

.messagesArea {
    flex: 1;
    max-height: 100%;
    overflow-y: scroll;
    padding: 24px;
    box-shadow: inset 0 1px 4px 0 rgba(12, 12, 13, 0.05);
}

.messageContainer {
    margin-bottom: 16px;
}

.messageContainer.status > div {
    flex-wrap: wrap-reverse;
}

.statusMessage {
    background: #CACACA;
    padding: 4px 8px;
    border-radius: 8px;
    color: rgb(67, 67, 67);
    font-size: 10px;
    font-weight: 600;
    line-height: 16px;
}

.statusTime {
    color: rgb(103, 110, 118);
    font-size: 10px;
    font-weight: 400;
    line-height: 18px;
    margin-left: 10px;
}

.messageWrapper {
    display: flex;
    gap: 12px;
}

.ownMessage .messageWrapper {
    justify-content: end;
}

.message.ownMessage {
    margin-left: auto;
}

.messageUserInfo {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 4px;
    gap: 16px;
}

.messageAvatar {
    flex-shrink: 0;
    flex-grow: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
}

.messageUsername {
    font-weight: 500;
}

.messageContent {
    padding: 10px 14px;
    border-radius: 0 12px 12px 12px;
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.12),
    0 3px 6px rgba(103, 110, 118, 0.08);
    background: #fafafa;
    color: black;
}

.ownMessage .messageContent {
    background: var(--primary-blue) !important;
    color: #fff;
    border-radius: 12px 12px 0 12px;
}

.isSeller .ownMessage .messageContent {
    background: var(--seller-color) !important;
    color: #fff;
    border-radius: 12px 12px 0 12px;
}

.attachmentPreview {
    padding: 8px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.fileIcon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.fileInfo {
    font-size: 13px;
}

.fileSize {
    color: #6B7280;
    margin-top: 2px;
}

.messageTime {
    font-size: 12px;
    color: #676E76;
    /* margin-top: 4px; */
    text-wrap: wrap;
}

.messageInput:focus {
    outline: none;
    border-color: #E91E63;
}

.mainHeader {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background-color: #fcfcfc;
}

.userSection {
    display: flex;
    align-items: center;
}

.userAvatar {
    width: 40px;
    height: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    background: #dfdfdf;
    overflow: hidden;
}

.userAvatar img {
    width: 100%;
    height: 100%;
}

.dark .userAvatar {
    background: #383F45;
    color: #fff;
}

.userInfo {
    display: flex;
    flex-direction: column;
}

.userName {
    font-weight: bold;
}

.orderDetails {
    font-size: 0.875rem;
    color: #555;
}

.statusSection {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 24px;
}

.orderStatus {
    display: flex;
    align-items: center;
    font-weight: bold;
    gap: 12px;
}

.status {
    margin-right: 10px;
    color: #10B981;
    font-weight: 500;
}

.location {
    display: flex;
    align-items: center;
    font-size: 0.875rem;
    color: #555;
    gap: 8px;
}

.countryFlag {
    width: 20px;
    height: 20px;
    margin-right: 5px;
}

/* Input Area Styles */
.inputArea {
    background-color: #fcfcfc;
    width: 100%;
    display: flex;
    align-items: center;
    padding: 16px 16px 32px 16px;
    border-top: 1px solid #e5e7ea;
    border-bottom-left-radius: 12px;
    border-bottom-right-radius: 12px;
}

.messageInput {
    flex: 1;
    min-width: 0;
    padding: 10px 56px 10px 86px;
    border-radius: 8px;
    border: none;
    box-shadow: 0 2px 5px 0 rgba(103, 110, 118, 0.08),
    0 0 0 1px rgba(103, 110, 118, 0.16), 0 1px 1px 0 rgba(0, 0, 0, 0.12);
}

.messageInput::placeholder {
    color: #9EA5AD;
}

.attachmentBtn,
.sendBtn,
.emodjiBtn {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 1.2em;
    padding: 6px;
    display: flex;
    justify-content: center;
    align-items: center;
    align-self: center;
    transition: all 0.2s;
}

.attachmentBtn:hover, .sendBtn:hover, .emodjiBtn:hover {
    opacity: 0.8;
}


.sendBtn:disabled {
    opacity: 0.5;
}

.emodjiBtn {
    padding: 0;
    position: absolute;
    right: 70px;
    bottom: 12px;
    z-index: 1;
    color: var(--primary-blue);
}

.isSeller .emodjiBtn {
    color: var(--seller-color);
}

.actionButtons {
    position: absolute;
    left: 14px;
    bottom: -1px;
    display: flex;
    transform: translateY(-50%);
    gap: 12px;
}

.attachmentBtn {
    padding: 0;
    color: #454c52;
}


.sendBtn {
    width: 44px;
    height: 44px;
    background: var(--primary-blue);
    border-radius: 8px;
    border: none;
    box-shadow: 0 2px 5px 0 rgba(103, 110, 118, 0.08),
    0 0 0 1px rgba(103, 110, 118, 0.16), 0 1px 1px 0 rgba(0, 0, 0, 0.12);
    color: white;
}

.isSeller .sendBtn {
    background: var(--seller-color);
}

.chatItem {
    display: flex;
    align-items: center;
    padding: 0.5rem;
    cursor: pointer;
    transition: background-color 0.3s;
    border-right: 4px solid transparent;
}

.chatItem.active {
    background-color: #e0e0e0;
}

.chatItem.online .onlineIndicator {
    background-color: #4caf50;
}

.fileContent {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    margin-bottom: 5px;
}

.fileImageContainer {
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

.ownMessage .fileImageName, .ownMessage .fileSize {
    color: #fff;
}

.messageContentText {
    text-wrap: wrap;
    word-break: break-word;
    font-weight: 300;
    padding-left: 5px;
}

.fileAttachmentContent {
    color: #454c52;
    display: flex;
    justify-content: space-between;
    gap: 10px;
    align-items: center;
    margin-bottom: 16px;
}

.fileAttachmentContent span {
    line-height: 14px;
    font-size: 12px;
}

.fileAttachmentInfo {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
}

.fileAttachmentCancel {
    transition: all 0.2s;
    background-color: rgba(0, 0, 0, 0);
    color: #454c52;
    width: 44px;
}

.fileAttachmentCancel:hover {
    opacity: 0.8;
}

.inputMessageSection {
    display: flex;
    gap: 14px;
}

.sendMessageSection {
    position: relative;
    width: 100%;
    display: flex;
    flex-direction: column;
}

.emojiPickerContainer {
    position: absolute;
    bottom: 50px;
    right: 0;
}

.userImage {
    position: relative;
    margin-right: 10px;
}

:global(.EmojiPickerReact) {
    --epr-emoji-size: 20px !important;
    --epr-picker-border-radius: 12px !important;
    --epr-dark-bg-color: #24292e !important;
    --epr-dark-category-label-bg-color: #24292e !important;
    --epr-dark-search-input-bg-color: #454c52 !important;
    --epr-category-navigation-button-size: 20px !important;
    --epr-dark-search-input-bg-color-active: #24292e !important;
}

.dark.chatContainer {
    background: #24292e;
}

.dark .mainHeader {
    border-bottom: 1px solid #383f45;
    background: #24292e;
}

.dark .inputArea {
    background: #24292e;
    border-top-color: #383f45;
}

.dark .messageInput {
    background: #9ea5ad;
    color: #454c52;
}

.dark .attachmentBtn {
    color: #454c52;
}

.dark .sendBtn,
.dark .emodjiBtn {
    color: #17181b;
}

.dark .messageContent {
    background: #8b8f93;
}

.dark .messageUsername {
    color: #454c52;
}

.dark .messageTime {
    color: #9ea5ad;
}

.dark .messageInput::placeholder {
    color: #454c52;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.dark .chatItem.active {
    background-color: var(--bs-gray-900);
}

.dark .fileAttachmentContent,
.dark .fileAttachmentCancel {
    color: #9ea5ad;
}

/* @media only screen and (min-width: 768px) {
    .chatSidebar {
        width: 335px;
    }

    .chatInfo {
        display: block;
    }

    .sidebarHeader {
        display: block;
    }
} */

.messageIcon {
    width: 16px;
    height: 16px;
}

.messageUserImage {
    position: relative;
    height: max-content;
    flex-shrink: 0;
}

.fileDescription {
    display: flex;
    flex-direction: column;
}

.fileSize {
    font-size: 14px;
    font-weight: 400;
    line-height: 20px;
    color: #676E76;
}
</style>

