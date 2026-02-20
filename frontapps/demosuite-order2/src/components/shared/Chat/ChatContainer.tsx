import styles from "./Chat.module.css";
import classNames from "classnames";
import { useEffect, useState, useRef, useContext, useMemo } from "react";
import axios from "@/api/api";
import { useChannel, useAbly } from "ably/react";
import formatMessageDate from "@/utils/helpers/formatMessageDate.ts";
import { Loader } from "@components/ui/Loader/Loader.tsx";
import { toast } from "react-toastify";
import { TrackOrderInfo } from "@store/slices/orderTracking/orderTracking.types.ts";
import EmojiPicker, { Theme } from "emoji-picker-react";
import ThemeContext from "@/providers/ThemeProvider/ThemeProvider";
import { useClickOutside } from "@/hooks";
import { getFileIcon } from "@/utils/helpers/getFileIcon";

interface ChatContainerProps {
    orderDetails: TrackOrderInfo;
    isMobile?: boolean;
    onClose?: () => void;
}

export const ChatContainer = ({
                                  orderDetails,
                                  isMobile = false,
                                  onClose,
                              }: ChatContainerProps) => {
    const [currentChat, setCurrentChat] = useState<Chat | null>(null);
    // const [sidebarChats, setSidebarChats] = useState<Chat[]>([]);
    const [fileAttachment, setFileAttachment] = useState<FileAttachment | null>(
        null
    );
    const messageContainer = useRef<HTMLDivElement>(null);
    const [isLoading, setIsLoading] = useState(false);
    const [newMessage, setNewMessage] = useState("");
    const [showEmojiPicker, setShowEmojiPicker] = useState(false);
    const {theme} = useContext(ThemeContext);
    const emojiRef = useRef(null);
    const emojiBtnRef = useRef(null);
    const inputRef = useRef<HTMLInputElement>(null);
    const [presenceMembers, setPresenceMembers] = useState<any[]>([])
    const [page, setPage] = useState(1)
    const [isLoadingMessages, setIsLoadingMessages] = useState(false)
    const [isLastPage, setIsLastPage] = useState(false)

    const reversedMessages = useMemo(() => {
        return currentChat ? currentChat.messages.slice().reverse() : []
    }, [currentChat?.messages?.length])


    const onlineUserIds = useMemo(() => {
        return presenceMembers.filter(set => set?.type != 'customer').map(set => set?.id)
    }, [presenceMembers.length]) as string[]


    const isSellerOnline = useMemo(() => {
        return onlineUserIds.some(id => id == currentChat?.seller?.user_id)
    }, [onlineUserIds.length])

    const isAdminOnline = useMemo(() => {
        return onlineUserIds.some(id => id == currentChat?.brand?.admin?.id)
    }, [onlineUserIds.length])

    const isUserOnline = useMemo(() => {
        return isSellerOnline || isAdminOnline
    }, [isSellerOnline, isAdminOnline])

    const checkIfMessageUserOnline = (message: Message) => {
        return onlineUserIds.some(id => id === String(message.sent_from_id))
    }

    useClickOutside(emojiRef, () => setShowEmojiPicker(false), emojiBtnRef);

    const handleEmojiClick = (emoji: any) => {
        setNewMessage((prev) => prev + emoji.emoji);
        inputRef.current?.focus();
    };

    const toggleEmojiPicker = () => {
        setShowEmojiPicker((prev) => !prev);
    };

    const transformMessage = (message: Message) => {
        const isOwn = !!message.customer_id;
        const isStore = Boolean(message.brand_id)

        return {
            id: message.id,
            type: message.type,
            file_path: message.file_path,
            file_name: message.file_name,
            file_size: message.file_size,
            user: isOwn ? "You" : isStore ? message.brand.name : `${message.seller?.full_name}`,
            avatar: !isStore ? message.seller?.profile_picture ? message.seller?.profile_picture_path : null : message.brand.logo,
            content: message.content,
            created_at: message.created_at,
            isOwn: isOwn,
            brand: message.brand,
            sent_from_id: message.sent_from_id
        };
    };

    const client = useAbly();

    useChannel(
        `chat.${orderDetails.id}`,
        (message) => {

            const newMessage = transformMessage(message.data);
            if (!newMessage.isOwn || message.clientId === 'status') {
                setCurrentChat((prev: any) => ({
                    ...prev,
                    messages: [newMessage, ...prev.messages],
                }));
            }
        }
    );


    useEffect(() => {
        if (messageContainer.current) {
            scrollToBottom()
        }
    }, [messageContainer.current]);

    // Fetch orders and messages on component mount
    useEffect(() => {
        const onlineChannel = client.channels.get('online-users')
        const getChats = async () => {
            try {
                setIsLoading(true);
                const {data: order} = await axios.get<OrderMessageItem>(
                    `/order-messages/${orderDetails.id}?to=customer`
                );
                const transformedChat = {
                    id: order.id,
                    customer: order.customer,
                    seller: order.seller,
                    brand: order.brand,
                    name: order.seller ? `${order.seller.first_name} ${order.seller.last_name}` : order.brand.name,
                    lastMessage: order.last_message.content,
                    lastMessageTime: order.last_message.time,
                    timestamp: order.ordered_at,
                    avatar: order.seller ? order.seller?.profile_picture ? order.seller?.profile_picture_path : null : order.brand.logo,
                    online: true,
                    messages: order.messages.map((msg) => transformMessage(msg)),
                };

                setCurrentChat(transformedChat);
                setIsLoading(false);
                scrollToBottom()

                await onlineChannel.presence.subscribe(async (member) => {
                    setPresenceMembers(prevMembers => {
                        const index = prevMembers.findIndex(item => item.id === member.data.id && item.type === member.data.type);

                        if (member.action === 'update' || member.action === 'enter' || member.action === 'present') {
                            if (index === -1) {
                                return [...prevMembers, member.data];
                            }
                        }

                        if (member.action === 'leave' && index !== -1) {
                            return prevMembers.filter((_, idx) => idx !== index);
                        }

                        return prevMembers;
                    });
                });

                await onlineChannel.presence.enter({
                    id: String(order.customer.id),
                    type: 'customer'
                });
            } catch (error) {
                console.log(error, 'error')
                toast.error(`Chat is unavailable`);
                setIsLoading(false);
            }
        };

        getChats();


        return () => {
            onlineChannel.unsubscribe()
        }

    }, []);

 
    const handleFileUpload = async (event: any) => {
        const file = event.target.files[0];
        if (file) {
            const formData = new FormData();
            formData.append("file", file);

            try {
                const {data} = await axios.post("/upload-file", formData, {
                    headers: {"Content-Type": "multipart/form-data"},
                });

                setFileAttachment({
                    name: data.filename,
                    path: data.path,
                    size: data.file_size
                });
                console.log("File uploaded:", data);
            } catch (error) {
                console.error("Error uploading file:", error);
            }
        }
    };

    const loadMessages = async () => {
        try {
            setIsLoadingMessages(true)
            const newPage = page + 1
            const {data} = await axios.get(`/order-messages/${orderDetails.id}?to=customer&page=${newPage}`);
            const newMessages = data.messages.map((message: Message) => transformMessage(message));

            if (currentChat) {
                setCurrentChat({
                    ...currentChat,
                    messages: [...currentChat.messages, ...newMessages]
                });
            }
            setIsLastPage(data.is_last_page)
            setPage(prev => prev + 1)

        } catch (error) {
            console.error("Error fetching messages:", error);
        } finally {
            if (messageContainer.current) {
                messageContainer.current.scrollTop = 5;
            }
            setIsLoadingMessages(false)
        }
    }


    const handleScroll = () => {
        if (messageContainer.current!.scrollTop === 0 && !isLoadingMessages && !isLastPage && !isLoading) {
            loadMessages()
        }
    }

    const scrollToBottom = () => {
        if (messageContainer.current) {
            messageContainer.current!.scrollTop =
                messageContainer.current!.scrollHeight;
        }
    };

    const handleKeyDown = (event: React.KeyboardEvent<HTMLInputElement>) => {
        if (event.key === "Enter") {
            sendMessage();
        }
    };

    const sendMessage = async () => {
        if ((!newMessage.trim() && !fileAttachment) || !currentChat) return;

        const isMessageWithFile = !!fileAttachment;

        try {
            const newMessagePayload = {
                user: 'You',
                order_id: currentChat.id,
                content: newMessage,
                type: isMessageWithFile ? "file" : "text",
                file_path: isMessageWithFile ? fileAttachment?.path : null,
                file_name: isMessageWithFile ? fileAttachment?.name : null,
                file_size: isMessageWithFile ? fileAttachment?.size : null,
                customer_id: currentChat.customer?.id,
                seller_id: currentChat.seller?.id
            };


            // Send message to the server
            const response = await axios.post("/send-message", {
                message: newMessage,
                type: newMessagePayload.type,
                orderId: newMessagePayload.order_id,
                sellerId: newMessagePayload.seller_id,
                customerId: newMessagePayload.customer_id,
                filePath: newMessagePayload.file_path,
                fileName: newMessagePayload.file_name,
                fileSize: newMessagePayload.file_size
            });

            const createdMessage = response.data?.message

            if (createdMessage) {
                const newMessage = transformMessage(createdMessage);
                setCurrentChat((prev: any) => ({
                    ...prev,
                    messages: [newMessage, ...prev.messages],
                }));
            }

            // Clear inputs after sending
            setNewMessage("");
            setFileAttachment(null);
            scrollToBottom();
        } catch (error) {
            console.error("Error sending message:", error);
        }
    };


    function getInitials(fullName: string) {
        // Split the full name by spaces
        const nameParts = fullName.split(' ');

        // Get the first letter of each part and join them
        const initials = nameParts.map(name => name.charAt(0).toUpperCase()).join('');

        return initials;
    }

    if (isLoading) {
        return <Loader/>;
    }

    if (!currentChat && !isLoading) {
        return null;
    }

    return (
        <div className={styles.chatContainer}>
            {currentChat && (
                <div className={styles.mainChat}>
                    {isMobile && (
                        <button className={styles.closeBtn} onClick={onClose}>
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
                    )}
                    <div className={styles.mainHeader}>
                        <div className={styles.userSection}>
                            <div className={styles.userImage}>
                                {currentChat.avatar ?
                                    <img
                                        src={currentChat.avatar}
                                        alt="avatar"
                                        className={styles.userAvatar}
                                    />
                                    : <div className={styles.userAvatar}>
                                        <span>{getInitials(currentChat.name)}</span>
                                    </div>
                                }
                                <div className={
                                    classNames(styles.onlineIndicator, {
                                        [styles.online]: isUserOnline,
                                        [styles.offline]: !isUserOnline
                                    })
                                }></div>
                            </div>
                            <div className={styles.userInfo}>
                                <div className={styles.userName}>
                                    {currentChat.name}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div ref={messageContainer} className={styles.messagesArea} onScroll={handleScroll}>
                        {isLoadingMessages && <Loader small={true}/>}
                        {reversedMessages?.map((message) => (
                            <div
                                key={message.id}
                                className={classNames(styles.messageContainer, {
                                    [styles.messageType]: message.type,
                                    [styles.statusContainer]: message.type === 'status'
                                })}
                            >
                                {message.type === "status" ? (
                                    <>
                                        <div className={styles.statusMessage}>
                                        <span className={styles.statusText}>
                                            {message.content}
                                        </span>{" "}
                                        </div>
                                        <span className={styles.statusTime}>
                                            {formatMessageDate(message.created_at)}
                                        </span>
                                    </>
                                ) : (
                                    <div
                                        className={classNames(styles.message, {
                                            [styles.ownMessage]: message.isOwn,
                                        })}
                                    >
                                        <div
                                            className={classNames(
                                                styles.messageWrapper
                                            )}
                                        >
                                            {!message.isOwn && (
                                                <div className={styles.messageUserImage}>
                                                    {message.avatar ?
                                                        <img
                                                            src={message.avatar}
                                                            className={
                                                                styles.messageAvatar
                                                            }
                                                            alt="avatar"
                                                        /> :
                                                        <div className={styles.userAvatar}>
                                                            <span>{getInitials(currentChat.name)}</span>
                                                        </div>
                                                    }
                                                    <div className={
                                                        classNames({
                                                            [styles.onlineIndicator]: Boolean(message.sent_from_id),
                                                            [styles.online]: checkIfMessageUserOnline(message),
                                                            [styles.offline]: !checkIfMessageUserOnline(message)
                                                        })
                                                    }></div>
                                                </div>
                                            )}
                                            <div className={styles.messageBody}>
                                                <div
                                                    className={
                                                        styles.messageUserInfo
                                                    }
                                                >
                                                    <span
                                                        className={
                                                            styles.messageUsername
                                                        }
                                                    >
                                                        {message.user}
                                                    </span>
                                                    <div
                                                        className={
                                                            styles.messageTime
                                                        }
                                                    >
                                                        {formatMessageDate(
                                                            message.created_at
                                                        )}
                                                    </div>
                                                </div>

                                                <div
                                                    className={
                                                        styles.messageContent
                                                    }
                                                >
                                                    {message.type ===
                                                        "file" && (
                                                            <a
                                                                target="_blank"
                                                                href={`${import.meta.env.VITE_STORAGE_BASE_URL}/${
                                                                    message.file_path
                                                                }`}
                                                                className={
                                                                    styles.messageContentFile
                                                                }
                                                            >
                                                                <div
                                                                    className={
                                                                        styles.fileContent
                                                                    }
                                                                >
                                                                    <div
                                                                        className={
                                                                            styles.fileImageContainer
                                                                        }
                                                                    >
                                                                        {getFileIcon(message.file_name, 16)}
                                                                    </div>
                                                                    <div className={styles.fileDescription}>
                                                                        <span
                                                                            className={
                                                                                styles.fileImageName
                                                                            }
                                                                        >
                                                                        {message.file_name}
                                                                        </span>
                                                                        <span
                                                                            className={
                                                                                styles.fileSize
                                                                            }
                                                                        >
                                                                        {message.file_size}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        )}
                                                    <div
                                                        className={
                                                            styles.messageContentText
                                                        }
                                                    >
                                                        {message.content}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                )}
                            </div>
                        ))}
                    </div>
                    <div className={styles.inputArea}>
                        <div className={styles.sendMessageSection}>
                            <div className={styles.actionButtons}>
                                <button className={styles.attachmentBtn}>
                                    <label className={styles.attachmentBtn}>
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="24"
                                            height="24"
                                            viewBox="0 0 20 20"
                                        >
                                            <path
                                                fill="currentColor"
                                                fillRule="evenodd"
                                                d="M1 5.25A2.25 2.25 0 0 1 3.25 3h13.5A2.25 2.25 0 0 1 19 5.25v9.5A2.25 2.25 0 0 1 16.75 17H3.25A2.25 2.25 0 0 1 1 14.75zm1.5 5.81v3.69c0 .414.336.75.75.75h13.5a.75.75 0 0 0 .75-.75v-2.69l-2.22-2.219a.75.75 0 0 0-1.06 0l-1.91 1.909l.47.47a.75.75 0 1 1-1.06 1.06L6.53 8.091a.75.75 0 0 0-1.06 0zM12 7a1 1 0 1 1-2 0a1 1 0 0 1 2 0"
                                                clipRule="evenodd"
                                            />
                                        </svg>
                                        <input
                                            type="file"
                                            style={{display: "none"}}
                                            onChange={handleFileUpload}
                                            accept="image/*"
                                        />
                                    </label>
                                </button>
                                <button className={styles.attachmentBtn}>
                                    <label
                                        htmlFor="file-upload"
                                        className={styles.attachmentBtn}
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
                                            style={{display: "none"}}
                                            onChange={handleFileUpload}
                                        />
                                    </label>
                                </button>
                            </div>

                            <button
                                ref={emojiBtnRef}
                                onClick={toggleEmojiPicker}
                            >
                                <label className={styles.emodjiBtn}>
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill="currentColor"
                                            fillRule="evenodd"
                                            d="M10 18a8 8 0 1 0 0-16a8 8 0 0 0 0 16m3.536-4.464a.75.75 0 1 0-1.061-1.061a3.5 3.5 0 0 1-4.95 0a.75.75 0 0 0-1.06 1.06a5 5 0 0 0 7.07 0M9 8.5c0 .828-.448 1.5-1 1.5s-1-.672-1-1.5S7.448 7 8 7s1 .672 1 1.5m3 1.5c.552 0 1-.672 1-1.5S12.552 7 12 7s-1 .672-1 1.5s.448 1.5 1 1.5"
                                            clipRule="evenodd"
                                        />
                                    </svg>
                                </label>
                            </button>

                            {showEmojiPicker && (
                                <div
                                    ref={emojiRef}
                                    className={styles.emojiPickerContainer}
                                >
                                    <EmojiPicker
                                        previewConfig={{
                                            showPreview: false,
                                        }}
                                        skinTonesDisabled={true}
                                        className={styles.emojiPicker}
                                        width="100%"
                                        height={350}
                                        onEmojiClick={handleEmojiClick}
                                        theme={
                                            theme === "dark"
                                                ? Theme.DARK
                                                : Theme.LIGHT
                                        }
                                    />
                                </div>
                            )}

                            {fileAttachment && (
                                <div className={styles.fileAttachmentContent}>
                                    <div className={styles.fileAttachmentInfo}>
                                        {getFileIcon(fileAttachment.name)}
                                        <span>{fileAttachment.name}</span>
                                    </div>

                                    <button
                                        className={styles.fileAttachmentCancel}
                                        onClick={() => setFileAttachment(null)}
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
                            )}
                            <div className={styles.inputMessageSection}>
                                <input
                                    ref={inputRef}
                                    value={newMessage}
                                    onChange={(e) =>
                                        setNewMessage(e.target.value)
                                    }
                                    type="text"
                                    placeholder="Write a message..."
                                    className={styles.messageInput}
                                    onKeyDown={handleKeyDown}
                                />
                                <button
                                    className={styles.sendBtn}
                                    onClick={sendMessage}
                                >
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
            )}
        </div>
    );
};
