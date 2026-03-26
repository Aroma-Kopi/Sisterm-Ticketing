<script setup lang="ts">
import {ref, onMounted} from 'vue'
import { useRouter } from 'vue-router';
import axios from 'axios';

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

const router = useRouter()
const API_BASE = import.meta.env.VITE_API_BASE_URL ?? 'http://127.0.0.1:8000'
const userName = ref('')
const isLoading = ref(true)

const stats = ref({
  total: 0,
  active: 0,
  resolved: 0,
  avgTime: 0,
  distribution: {
    open: 0,
    onProgres: 0,
    resolved: 0,
    rejected: 0
  }
})

const recentTickets = ref<Ticket[]>([])
const fetchDashboard = async () => {
  try {
    const token = localStorage.getItem('auth_token')
    const config = {headers: {Authorization: `Bearer ${token}`}}
    const getUserName = await axios.get(`${API_BASE}/api/me`, config)
    userName.value = getUserName.data.data.name

    const dashBoard = await axios.get(`${API_BASE}/api/dashboard/statistics`, config)
    const dashboardData = dashBoard.data.data

    stats.value = {
      total: dashboardData.total_ticket,
      active: dashboardData.active_ticket,
      resolved: dashboardData.resolved_ticket,
      avgTime: dashboardData.avg_resolution_time,
      distribution: dashboardData.status_distribution
    }

    recentTickets.value = dashboardData.recent_tickets || []
  } catch (error: any) {
    console.log('gagal mengambil data', error)
    if(error.response && error.response.status === 401) {
    }
  } finally {
    isLoading.value = false
  }
}

onMounted(() => {
  fetchDashboard()
})
</script>

<template>
  <div class="dashboard-layout">

    <main class="main-content">

      <header class="topbar">
        <div>
          <h1 class="page-title">Dashboard Overview</h1>
          <p class="subtitle">Selamat datang kembali, <strong>{{ userName }}</strong>!</p>
        </div>
        <div class="profile-circle">
          {{ userName.charAt(0).toUpperCase() }}
        </div>
      </header>

      <div v-if="isLoading" class="loading-state">
        ⏳ Menarik data langsung dari server...
      </div>

      <div v-else>
        <div class="stat-grid">
          <div class="stat-card">
            <h3>Total Tiket (Bulan Ini)</h3>
            <div class="value">{{ stats.total }}</div>
          </div>
          <div class="stat-card active-card">
            <h3>Tiket Aktif</h3>
            <div class="value text-warning">{{ stats.active }}</div>
          </div>
          <div class="stat-card resolved-card">
            <h3>Tiket Selesai</h3>
            <div class="value text-success">{{ stats.resolved }}</div>
          </div>
          <div class="stat-card time-card">
            <h3>Rata-rata Resolusi</h3>
            <div class="value text-purple">{{ stats.avgTime }} <span style="font-size: 16px;">Jam</span></div>
          </div>
        </div>

        <div class="distribution-box">
          <h3>Distribusi Status Tiket</h3>
          <div class="dist-badges">
            <span class="badge outline open">Open: {{ stats.distribution.open }}</span>
            <span class="badge outline on-progress">On Progress: {{ stats.distribution.onProgres }}</span>
            <span class="badge outline resolved">Resolved: {{ stats.distribution.resolved }}</span>
            <span class="badge outline rejected">Rejected: {{ stats.distribution.rejected }}</span>
          </div>
        </div>

        <div class="table-container">
          <div class="table-header">
            <h2>Daftar Tiket Terbaru</h2>
            <button class="btn-primary">Lihat Semua</button>
          </div>

          <table class="ticket-table">
            <thead>
              <tr>
                <th>KODE TIKET</th>
                <th>JUDUL KENDALA</th>
                <th>PEMBUAT TIKET</th>
                <th>PRIORITAS</th>
                <th>STATUS</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="ticket in recentTickets" :key="ticket.code">
                <td style="font-weight: bold; color: #5b72ff;">{{ ticket.code }}</td>
                <td>{{ ticket.title }}</td>
                <td>{{ ticket.user.name }}</td>
                <td>
                  <span class="badge" :class="ticket.priority.toLowerCase()">{{ ticket.priority }}</span>
                </td>
                <td>
                  <span class="badge outline" :class="ticket.status.replace(' ', '-').toLowerCase()">
                    {{ ticket.status }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
</template>

<style scoped>
* { box-sizing: border-box; }

.dashboard-layout {
  display: flex;
  min-height: 100vh;
  background-color: #f4f7fe;
  font-family: 'Poppins', sans-serif;
}

/* SIDEBAR */
.sidebar {
  width: 260px;
  background: #ffffff;
  border-right: 1px solid #e0e0e0;
  display: flex;
  flex-direction: column;
  padding: 20px;
}
.logo h2 { color: #333; font-size: 24px; margin-bottom: 40px; text-align: center; }
.logo span { color: #5b72ff; }
.nav-links { list-style: none; padding: 0; margin: 0; flex-grow: 1; }
.nav-links li { margin-bottom: 10px; }
.nav-links a {
  display: block; padding: 12px 15px; color: #666; text-decoration: none;
  border-radius: 8px; font-weight: 500; transition: 0.3s;
}
.nav-links li.active a, .nav-links a:hover { background: #5b72ff; color: white; }
.btn-logout {
  width: 100%; padding: 12px; background: #ffebee; color: #d93025;
  border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s;
}
.btn-logout:hover { background: #d93025; color: white; }

/* KONTEN UTAMA */
.main-content { flex-grow: 1; padding: 30px 40px; overflow-y: auto; }
.topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.page-title { font-size: 28px; color: #333; margin: 0 0 5px 0; }
.subtitle { color: #777; margin: 0; }
.profile-circle {
  width: 50px; height: 50px; background: #5b72ff; color: white;
  border-radius: 50%; display: flex; align-items: center; justify-content: center;
  font-size: 24px; font-weight: bold;
}

/* KOTAK STATISTIK (DIUBAH JADI 4 KOLOM) */
.stat-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
  margin-bottom: 20px;
}
.stat-card {
  background: white; padding: 25px; border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.03);
}
.stat-card h3 { margin: 0 0 10px 0; font-size: 14px; color: #777; }
.stat-card .value { font-size: 32px; font-weight: bold; color: #333; }
.text-warning { color: #f2994a !important; }
.text-success { color: #27ae60 !important; }
.text-purple { color: #9b51e0 !important; }

/* DISTRIBUSI STATUS */
.distribution-box {
  background: white; padding: 15px 25px; border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 30px;
  display: flex; align-items: center; gap: 20px;
}
.distribution-box h3 { margin: 0; font-size: 15px; color: #555; }
.dist-badges { display: flex; gap: 10px; }

/* TABEL */
.table-container {
  background: white; padding: 25px; border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.03);
}
.table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.table-header h2 { margin: 0; font-size: 20px; color: #333; }
.btn-primary {
  background: #5b72ff; color: white; border: none; padding: 8px 16px;
  border-radius: 6px; cursor: pointer; transition: 0.3s;
}
.btn-primary:hover { background: #4a5ee0; }

.ticket-table { width: 100%; border-collapse: collapse; }
.ticket-table th { text-align: left; padding: 15px; background: #f8f9fc; color: #888; font-size: 13px; }
.ticket-table td { padding: 15px; border-bottom: 1px solid #eee; color: #444; font-size: 14px; }

/* BADGES */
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

.loading-state { text-align: center; font-size: 18px; color: #666; margin-top: 50px; }
</style>
