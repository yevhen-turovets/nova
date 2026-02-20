<script setup>
import { ref, onMounted, nextTick,onUnmounted  } from 'vue'
import Cookies from 'js-cookie'
import { ChevronDown, Paperclip, Send } from 'lucide-vue-next'
import * as Ably from 'ably'

const messageContainer = ref(null)
const newMessage = ref('')
const activeChat = ref(1)
const messages = ref([/* ... your existing messages ... */])
const ably = ref(null)
const channel = ref(null)

// Initialize Ably connection
const initializeAbly = () => {
  const authToken = Cookies.get('sToken')
  
  // Create Ably instance with your API key
  ably.value = new Ably.Realtime({
    key: 'q3u6Uw.mVK5wg:XeiDboG1Ilpbl5iaxVVJ27yM3PRu7qMmuYc0HRBWT0', // Replace with your actual Ably API key
    clientId: '12', // Optional: Set a client ID
    authUrl: '/api/broadcasting/auth', // Your auth endpoint
    authHeaders: {
      'Authorization': `Bearer ${authToken}`
    }
  })

  // Subscribe to channel
  channel.value = ably.value.channels.get('public:community')

  // Listen for messages
  channel.value.subscribe('message', (message) => {
    if (message && message.data) {
      messages.value.push({
        id: Date.now(),
        type: 'message',
        user: message.data.user,
        content: message.data.content,
        timestamp: new Date().toLocaleTimeString(),
        isOwn: false
      })
      scrollToBottom()
    }
  })

  // Handle connection state changes
  ably.value.connection.on('connected', () => {
    console.log('Connected to Ably!')
  })

  ably.value.connection.on('failed', () => {
    console.error('Failed to connect to Ably')
  })
}

// Send message function
const sendMessage = async () => {
  if (!newMessage.value.trim()) return

  try {
    // Publish message to Ably channel
    await channel.value.publish('message', {
      user: 'You',
      content: newMessage.value,
      timestamp: new Date().toLocaleTimeString()
    })

    // Add message to local state
    messages.value.push({
      id: Date.now(),
      type: 'message',
      user: 'You',
      content: newMessage.value,
      timestamp: new Date().toLocaleTimeString(),
      isOwn: true
    })

    newMessage.value = ''
    scrollToBottom()
  } catch (error) {
    console.error('Error sending message:', error)
  }
}

const scrollToBottom = async () => {
  await nextTick()
  if (messageContainer.value) {
    messageContainer.value.scrollTop = messageContainer.value.scrollHeight
  }
}

// Cleanup function
const cleanup = () => {
  if (channel.value) {
    channel.value.unsubscribe()
  }
  if (ably.value) {
    ably.value.close()
  }
}

onMounted(() => {
  initializeAbly()
  scrollToBottom()
})

onUnmounted(() => {
  cleanup()
})
</script>