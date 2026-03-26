<script setup lang="ts">
import {ref, onMounted, computed} from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios';

interface Ticket {
    code: string;
    title: string;
    description: string;
    status: string;
    priority: string;
    created_at: string;
    user: {
        name: string;
    }
}

const router = useRouter()
const API_BASE = import.meta.env.VITE_API_BASE_URL ?? 'http://127.0.0.1:8000'
const ticket = ref<Ticket[]>([])
const isLoading = ref(true)
const searchQuery = ref('')
const selectedStatus = ref('Semua')

const fetchTickets = async () => {
    try {
        const token = localStorage.getItem('auth_token')
        const response = await axios.get(`${API_BASE}/api/ticket`, {
            headers: {Authorization: `Bearer ${token}`}
        })
        ticket.value = response.data.data
    } catch (error) {
        console.log('gagal mengambil data tiket', error)
    } finally {
        isLoading.value = false
    }
}

const filteredTickets = computed(() => {
    let result = ticket.value
    if(selectedStatus.value !== 'Semua') {
        result = result.filter(t => t.status.toLowerCase() === selectedStatus.value.toLowerCase())
    }
    if(searchQuery.value) {
        const query = searchQuery.value.toLowerCase()
        result = result.filter(t => 
        t.title.toLowerCase().includes(query) || 
        t.code.toLowerCase().includes(query) ||
        t.user.name.toLowerCase().includes(query))
    }
    return result
})

const goToDetailTicket = (code: string) => {
    router.push({ name: 'ticketDetail', params: { code } })
}

onMounted(() => {
    fetchTickets()
})
</script>

<template>
    <div>
        <header class="page-header">
            <div>
                <h1 class="page-title">Daftar Semua Tiket</h1>
                <p class="subtitle">Kelola dan pantau seluruh kendala yang masuk ke sistem.</p>
            </div>
        </header>

        <div class="control-bar">
            <div class="search-box">
                <input 
                type="text"
                v-model="searchQuery"
                placeholder="Cari ID Tiket atau judul kendala">
            </div>
            <div class="filter-box">
                <select v-model="selectedStatus">
                    <option value="Semua">Semua</option>
                    <option value="Open">Open</option>
                    <option value="onProgress">On Progress</option>
                    <option value="Resolved">Resolved</option>
                    <option value="Rejected">Rejected</option>
                </select>
            </div>
        </div>

        <div class="table-container">
            <div v-if="isLoading" class="laoding-state">
                ⏳ Memuat data tiket dari server...
            </div>

            <table v-else class="ticket-table">
                <thead>
                    <tr>
                        <th>NAMA USER</th>
                        <th>CODE TIKET</th>
                        <th>TANGGAL</th>
                        <th>JUDUL KENDALA</th>
                        <th>PRIORITAS</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="filteredTickets.length === 0">
                        <td colspan="6" class="empty-table-stats">
                            📭 Tidak ada tiket yang sesuai dengan pencarian/filter.
                        </td>
                    </tr>

                    <tr v-else v-for="ticket in filteredTickets" :key="ticket.code">
                        <td style="color: #777;">{{ ticket. user.name}}</td>
                        <td style="font-weight: bold; color: #5b72ff;">{{ ticket.code }}</td>
                        <td style="color: #777;">{{ ticket. created_at}}</td>
                        <td style="font-weight: 500;">{{ ticket.title }}</td>
                        <td>
                            <span class="badge" :class="ticket.priority.toLowerCase()">{{ ticket.priority }}</span>
                        </td>
                        <td>
                            <span class="badge outline" :class="ticket.status.replace('','-').toLowerCase()">{{ ticket.status }}</span>
                        </td>
                        <td>
                            <button @click="goToDetailTicket(ticket.code)" class="btn-action">Detail</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<style scoped>
/* Header */
.page-header {
  display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;
}
.page-title { font-size: 28px; color: #333; margin: 0 0 5px 0; }
.subtitle { color: #777; margin: 0; }
.btn-primary {
  background: #5b72ff; color: white; border: none; padding: 10px 20px;
  border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s;
}
.btn-primary:hover { background: #4a5ee0; }

/* Control Bar (Search & Filter) */
.control-bar {
  display: flex; gap: 15px; margin-bottom: 20px;
}
.search-box input {
  width: 350px; padding: 12px 15px; border: 1px solid #e0e0e0; border-radius: 8px;
  font-family: inherit; font-size: 14px; outline: none; transition: 0.3s;
}
.search-box input:focus { border-color: #5b72ff; box-shadow: 0 0 0 3px rgba(91,114,255,0.1); }
.filter-box select {
  padding: 12px 12px; border: 1px solid #e0e0e0; border-radius: 8px;
  font-family: inherit; font-size: 14px; background: white; cursor: pointer; outline: none;
}
.filter-box select:focus { border-color: #5b72ff; }

/* Table Container (Re-used dari Dashboard) */
.table-container {
  background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.03);
}
.ticket-table { width: 100%; border-collapse: collapse; }
.ticket-table th { text-align: left; padding: 15px; background: #f8f9fc; color: #888; font-size: 13px; }
.ticket-table td { padding: 15px; border-bottom: 1px solid #eee; color: #444; font-size: 14px; }
.ticket-table tr:hover { background-color: #fcfcfc; } /* Efek hover baris */

/* Badges */
.badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
.badge.high { background: #fce8e6; color: #d93025; }
.badge.low { background: #e6f4ea; color: #1e8e3e; }
.badge.outline.open { border: 1px solid #5b72ff; color: #5b72ff; background: transparent;}
.badge.outline.on-progress { border: 1px solid #f2994a; color: #f2994a; background: transparent;}
.badge.outline.resolved { border: 1px solid #27ae60; color: #27ae60; background: transparent;}
.badge.outline.rejected { border: 1px solid #d93025; color: #d93025; background: transparent;}

.btn-action {
  background: #f0f0f0; border: none; padding: 6px 12px; border-radius: 4px;
  cursor: pointer; font-weight: 500; color: #555; transition: 0.2s;
}
.btn-action:hover { background: #e0e0e0; }

.empty-table-state, .loading-state {
  text-align: center; padding: 40px !important; color: #888; font-size: 15px; font-style: italic;
}
</style>