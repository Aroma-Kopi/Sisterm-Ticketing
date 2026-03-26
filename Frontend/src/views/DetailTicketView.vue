<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import axios from 'axios'

interface Ticket {
  code: string
  title: string
  priority: string
  status: string
  user: {
    id: number
    name: string
    email: string
    role: string
  }
}

interface TicketReply {
  id: number
  content: string
  user: {
    id: number
    name: string
    role: string
  }
  created_at: string
}

interface ChatMessage {
  id: number
  sender: string
  text: string
  time: string
  userName: string
}

const router = useRouter()
const route = useRoute()
const API_BASE = import.meta.env.VITE_API_BASE_URL ?? 'http://127.0.0.1:8000'
const isLoading = ref(true)
const isSending = ref(false)
const ticket = ref<Ticket | null>(null)
const ticketReplies = ref<TicketReply[]>([])
const messages = ref<ChatMessage[]>([])
const newMessage = ref('')
const selectedStatus = ref('open')
const showModal = ref(false)
const isSuccess = ref(false)
const ticketCode = route.params.code as string

const fetchTicketDetails = async () => {
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) {
      router.push({ name: 'login' })
      return
    }

    const ticketDetail = await axios.get(`${API_BASE}/api/ticket/${ticketCode}`, {
      headers: { Authorization: `Bearer ${token}` }
    })
    
    ticket.value = ticketDetail.data.data

    if (ticketDetail.data.data.ticket_replies && ticketDetail.data.data.ticket_replies.length > 0) {
      ticketReplies.value = ticketDetail.data.data.ticket_replies
      
      messages.value = ticketReplies.value.map((reply: TicketReply) => ({
        id: reply.id,
        sender: reply.user.role,
        text: reply.content,
        time: new Date(reply.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
        userName: reply.user.name
      }))
    }
  } catch (error: any) {
    console.error('Error fetching ticket:', error)
    if (error.response?.status === 404) {
      alert('Tiket tidak ditemukan')
      router.push({ name: 'ticket' })
    } else {
      alert('Gagal memuat detail tiket')
    }
  } finally {
    isLoading.value = false
  }
}

const sendMessage = async () => {
  if (!newMessage.value.trim()) return
  
  isSending.value = true
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) {
      router.push({ name: 'login' })
      return
    }

    const userRes = await axios.get(`${API_BASE}/api/me`, {
      headers: { Authorization: `Bearer ${token}` }
    })
    const userRole = userRes.data.data.role

    const payload: any = {
      content: newMessage.value
    }

    if (userRole === 'admin') {
      payload.status = selectedStatus.value
    }

    const response = await axios.post(
      `${API_BASE}/api/replyTiket/${ticketCode}`,
      payload,
      {
        headers: { Authorization: `Bearer ${token}` }
      }
    )

    messages.value.push({
      id: Date.now(),
      sender: userRole,
      text: newMessage.value,
      time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
      userName: userRes.data.data.name
    })

    newMessage.value = ''
  } catch (error: any) {
    console.error('Error sending message:', error)
    const errorMsg = error.response?.data?.message || 'Gagal mengirim balasan'
    alert(errorMsg)
  } finally {
    isSending.value = false
  }
}

const triggerResolve = () => {
  showModal.value = true
  isSuccess.value = false
}

const resolveTicket = async () => {
  isSending.value = true
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) {
      router.push({ name: 'login' })
      return
    }

    const response = await axios.post(
      `${API_BASE}/api/replyTiket/${ticketCode}`,
      {
        content: `Tiket ditutup oleh admin`,
        status: 'resolved'
      },
      {
        headers: { Authorization: `Bearer ${token}` }
      }
    )

    if (ticket.value) {
      ticket.value.status = 'Resolved'
    }

    isSuccess.value = true
    setTimeout(() => {
      showModal.value = false
    }, 2000); 

  } catch (error: any) {
    console.error('Error resolving ticket:', error)
    alert('Gagal mengubah status tiket')
  } finally {
    isSending.value = false
  }
}

onMounted(() => {
  fetchTicketDetails()
})
</script>

<template>
  <div class="ticket-detail-container">
    
    <div v-if="isLoading" class="loading-state">
      ⏳ Memuat detail tiket...
    </div>

    <div v-else-if="!ticket" class="error-state">
      ❌ Tiket tidak ditemukan
    </div>

    <div v-else class="content-wrapper">
      <header class="detail-header">
        <div class="info">
          <span class="ticket-id">{{ ticket.code }}</span>
          <h1 class="title">{{ ticket.title }}</h1>
          <p class="creator">Dari: {{ ticket.user.name }}</p>
        </div>
        <div class="actions">
          <span class="badge" :class="ticket.status.replace(' ', '-').toLowerCase()">
            Status: {{ ticket.status }}
          </span>
          <button 
            v-if="ticket.status !== 'Resolved' && ticket.status !== 'resolved'" 
            @click="triggerResolve" 
            class="btn-resolve"
            :disabled="isSending">
            ✅ Tandai Selesai
          </button>
        </div>
      </header>

      <div class="chat-room">
        <div v-if="messages.length === 0" class="empty-chat">
          Belum ada balasan untuk tiket ini.
        </div>
        <div 
          v-for="msg in messages" 
          :key="msg.id" 
          class="chat-bubble-wrapper"
          :class="msg.sender === 'admin' ? 'is-admin' : 'is-user'"
        >
          <div class="chat-bubble">
            <p class="sender-name">{{ msg.userName }} ({{ msg.sender }})</p>
            <p class="text">{{ msg.text }}</p>
            <span class="time">{{ msg.time }}</span>
          </div>
        </div>
      </div>

      <div class="chat-input-area" v-if="ticket.status !== 'Resolved' && ticket.status !== 'resolved'">
        <div class="input-wrapper">
          <textarea 
            v-model="newMessage" 
            placeholder="Ketik balasan Anda di sini..." 
            rows="2"
            :disabled="isSending"
          ></textarea>
        </div>
        <button 
          @click="sendMessage" 
          class="btn-send"
          :disabled="!newMessage.trim() || isSending">
          {{ isSending ? 'Mengirim...' : 'Kirim ✈️' }}
        </button>
      </div>
      
      <div v-else class="closed-notice">
        🔒 Tiket ini sudah diselesaikan. Percakapan ditutup.
      </div>
    </div>
  </div>

  <div v-if="showModal" class="modal-backdrop">
      <div class="modal-box">
        
        <div v-if="!isSuccess" class="modal-content">
          <div class="icon-warning">⚠️</div>
          <h2>Tutup Tiket?</h2>
          <p>Yakin ingin menandai tiket <strong>{{ ticket?.code }}</strong> ini sebagai selesai? Tiket yang sudah ditutup tidak bisa dibalas lagi.</p>
          <div class="modal-actions">
            <button @click="showModal = false" class="btn-cancel">Batal</button>
            <button @click="resolveTicket" class="btn-confirm">Ya, Tutup Tiket</button>
          </div>
        </div>

        <div v-else class="modal-content success">
          <div class="icon-success">🎉</div>
          <h2>Berhasil!</h2>
          <p>Status tiket telah diubah menjadi Resolved.</p>
        </div>

      </div>
    </div>
</template>

<style scoped>
.ticket-detail-container {
  background: white; border-radius: 15px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03);
  max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; height: 80vh;
}

.loading-state, .error-state {
  display: flex; align-items: center; justify-content: center; height: 100%; font-size: 18px; color: #888;
}

.detail-header { display: flex; justify-content: space-between; border-bottom: 2px solid #f0f0f0; padding-bottom: 20px; margin-bottom: 20px; align-items: flex-start; }
.ticket-id { color: #5b72ff; font-weight: bold; font-size: 14px; }
.title { font-size: 22px; margin: 5px 0; color: #333; }
.creator { color: #777; font-size: 14px; margin: 5px 0 0 0; }
.actions { display: flex; flex-direction: column; align-items: flex-end; gap: 10px; }
.badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
.badge.on-progress { background: #fff4e5; color: #f2994a; }
.badge.resolved { background: #e6f4ea; color: #1e8e3e; }
.badge.open { background: #e3f2fd; color: #1976d2; }
.btn-resolve { background: #27ae60; color: white; border: none; padding: 8px 15px; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s; }
.btn-resolve:hover:not(:disabled) { background: #219653; }
.btn-resolve:disabled { background: #999; cursor: not-allowed; opacity: 0.6; }

.chat-room { flex-grow: 1; overflow-y: auto; padding: 10px; display: flex; flex-direction: column; gap: 15px; }
.empty-chat { text-align: center; color: #999; padding: 20px; font-style: italic; }
.chat-bubble-wrapper { display: flex; width: 100%; }
.chat-bubble-wrapper.is-user { justify-content: flex-start; }
.chat-bubble-wrapper.is-admin { justify-content: flex-end; }

.chat-bubble { max-width: 70%; padding: 12px 18px; border-radius: 15px; position: relative; }
.is-user .chat-bubble { background: #f1f3f5; color: #333; border-bottom-left-radius: 2px; }
.is-admin .chat-bubble { background: #5b72ff; color: white; border-bottom-right-radius: 2px; }

.sender-name { font-size: 12px; font-weight: bold; margin: 0 0 5px 0; opacity: 0.8; }
.chat-bubble .text { margin: 0 0 5px 0; line-height: 1.4; font-size: 15px; }
.chat-bubble .time { font-size: 11px; opacity: 0.7; text-align: right; display: block; }

.chat-input-area { display: flex; gap: 15px; margin-top: 20px; border-top: 2px solid #f0f0f0; padding-top: 20px; align-items: stretch; flex-shrink: 0; }
.input-wrapper { display: flex; gap: 15px; align-items: flex-end; flex: 1; }
.input-wrapper textarea { flex: 1; padding: 12px; border: 1px solid #ddd; border-radius: 8px; resize: none; font-family: inherit; outline: none; }
.input-wrapper textarea:focus { border-color: #5b72ff; }
.status-selector { display: flex; align-items: center; gap: 10px; }
.status-selector label { font-size: 12px; font-weight: bold; color: #666; white-space: nowrap; }
.status-selector select { padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 12px; background: white; cursor: pointer; outline: none; }
.status-selector select:focus { border-color: #5b72ff; }
.btn-send { background: #5b72ff; color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-weight: bold; flex-shrink: 0; }
.btn-send:hover:not(:disabled) { background: #4a5ee0; }
.btn-send:disabled { background: #999; cursor: not-allowed; opacity: 0.6; }

.closed-notice { text-align: center; padding: 15px; background: #f8f9fc; color: #666; border-radius: 8px; margin-top: 20px; font-weight: 500; }
.content-wrapper {
  display: flex;
  flex-direction: column;
  height: 100%;
  overflow: hidden;
}

.modal-backdrop {
  position: fixed; top: 0; left: 0; width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(3px);
  display: flex; align-items: center; justify-content: center; z-index: 1000;
}
.modal-box {
  background: white; width: 400px; padding: 30px; border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center;
  animation: popIn 0.3s ease-out;
}
@keyframes popIn {
  from { transform: scale(0.8); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}

.icon-warning { font-size: 40px; margin-bottom: 10px; }
.icon-success { font-size: 40px; margin-bottom: 10px; }
.modal-content h2 { margin: 0 0 10px 0; color: #333; }
.modal-content p { color: #666; font-size: 14px; margin-bottom: 25px; line-height: 1.5; }

.modal-actions { display: flex; gap: 10px; justify-content: center; }
.btn-cancel { padding: 10px 20px; border: none; border-radius: 8px; background: #f1f3f5; color: #555; font-weight: bold; cursor: pointer; }
.btn-cancel:hover { background: #e2e6ea; }
.btn-confirm { padding: 10px 20px; border: none; border-radius: 8px; background: #5b72ff; color: white; font-weight: bold; cursor: pointer; }
.btn-confirm:hover { background: #4a5ee0; }
</style>