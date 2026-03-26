<script setup lang="ts">
import { RouterView, useRoute, useRouter } from 'vue-router'
import axios from 'axios'
import { ref } from 'vue'

const route = useRoute()
const router = useRouter()
const API_BASE = import.meta.env.VITE_API_BASE_URL ?? 'http://localhost:8000'
const showModal = ref(false)
const isSuccess = ref(false)

const triggerLogout = () => {
  showModal.value = true
  isSuccess.value = false
}

const prosesLogout = async () => {
    try {
        const token = localStorage.getItem('auth_token')
        if(token) {
            await axios.post(`${API_BASE}/api/logout`, {}, {
                headers: { Authorization: `Bearer ${token}` }
            })
        }
        isSuccess.value = true
    setTimeout(() => {
      showModal.value = false
    }, 500); 
    } catch(e) {
        console.log(e)
    } finally {
        localStorage.removeItem('auth_token')
        router.push({ name: 'login' })
    }
}
</script>

<template>
  <template v-if="route.name === 'login'">
    <RouterView />
  </template>

  <template v-else>
    <div class="dashboard-layout">
      
      <aside class="sidebar">
        <div class="sidebar-header">
          <img src="@/assets/ticket.png" alt="Logo Aplikasi" class="logo-img">
          <h2><span>Sistem  </span>Tiketing</h2>
        </div>
        <ul class="nav-links">
          <li :class="{ active: route.name === 'dashboard' }">
            <router-link :to="{ name: 'dashboard' }">📊 Dashboard</router-link>
          </li>
          <li :class="{ active: route.name === 'ticket'}">
            <router-link :to="{ name: 'ticket' }">🎫 Semua Tiket</router-link>
          </li>
          <li :class="{ active: route.name === 'createTicket'}">
            <router-link :to="{ name: 'createTicket' }">➕ Buat Tiket</router-link>
          </li>
          <li :class="{ active: route.name === 'updateUser'}">
            <router-link :to="{ name: 'updateUser' }">⚙️ Pengaturan</router-link>
          </li>
          <li><a @click="triggerLogout" class="btn-logout">🚪 Keluar Sistem</a></li>
        </ul>
      </aside>

      <main class="main-content">
        <RouterView />
      </main>

    </div>
  </template>
  <div v-if="showModal" class="modal-backdrop">
      <div class="modal-box">
        
        <div v-if="!isSuccess" class="modal-content">
          <div class="icon-warning">⚠️</div>
          <h2>Logout</h2>
          <p>Yakin ingin Keluar?</p>
          <div class="modal-actions">
            <button @click="showModal = false" class="btn-cancel">Batal</button>
            <button @click="prosesLogout" class="btn-confirm">Keluar</button>
          </div>
        </div>

        <div v-else class="modal-content success">
          <div class="icon-success">✔</div>
          <h2>Berhasil Keluar</h2>
        </div>

      </div>
    </div>
</template>

<style>
/* 1. Reset Dasar (Dipindah) */
* { box-sizing: border-box; }
body, html, #app { margin: 0; padding: 0; width: 100%; height: 100%; }

/* 2. Pembungkus Kiri-Kanan (Dipindah) */
.dashboard-layout {
  display: flex;
  min-height: 100vh;
  background-color: #f4f7fe;
  font-family: 'Poppins', sans-serif;
}

/* 3. Semua Style Sidebar (Dipindah) */
.sidebar {
  width: 260px; background: #ffffff; border-right: 1px solid #e0e0e0;
  display: flex; flex-direction: column; padding: 20px;
}
.sidebar-header {
  text-align: center;
  border-bottom: 1px solid #eee;
}
.logo-img {
  width: auto;
  height: 120px;
}
.sidebar-header h2 {
  font-family: inherit;
}
.sidebar-header span {
  color: #6c0097;
}
.nav-links { list-style: none; padding: 0; margin: 0; flex-grow: 1; }
.nav-links li { margin-bottom: 10px; }
.nav-links a {
  display: block; padding: 12px 15px; color: #666; text-decoration: none;
  border-radius: 8px; font-weight: 500; transition: 0.3s;
}
.nav-links li.active a, .nav-links a:hover { background: #5b72ff; color: white; }
/* .btn-logout {
  width: 100%; padding: 12px; background: #ffebee; color: #d93025;
  border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s;
} */
 .btn-logout {
  background: #ffebee; color: #d93025; cursor: pointer; font-weight: bold; transition: 0.3s; border: none;
}
.btn-logout:hover { background: #d93025; color: white; }

/* 4. Ruang untuk Konten Utama (Dipindah) */
.main-content { 
  flex-grow: 1; 
  padding: 30px 40px; 
  overflow-y: auto; 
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