<script setup lang="ts">
import {ref, onMounted} from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'

const pesanError = ref('')
const password_confirmation = ref('')
const API_BASE = import.meta.env.VITE_API_BASE_URL ?? 'http://127.0.0.1:8000'
const isLoading = ref(true)
const isSubmiting = ref(false)
const succesModal = ref(false)
const router = useRouter()
const userName = ref('')
const email = ref('')
const form = ref({
    name: '',
    email: '',
    password: '',
    password_confirmation: ''
})

const fetchProfile = async () => {
    try {
        const token = localStorage.getItem('auth_token')
        const config = {headers: {Authorization: `Bearer ${token}`}}
        const response = await axios.get(`${API_BASE}/api/me`, config)

        userName.value = response.data.data.name
        email.value = response.data.data.email
    } catch (error) {
        console.log('gagal mengambil data', error)
    } finally {
        isLoading.value = false
    }
}

const updateUser = async () => {
    isSubmiting.value = true
    try {
        const token = localStorage.getItem('auth_token')
        const config = {headers: {Authorization: `Bearer ${token}`}}
        await axios.get(`${API_BASE}/api/updateUser`, config)
        succesModal.value = true
        setTimeout(() => {
            succesModal.value = false
            form.value.name = ''
            form.value.email = ''
        }, 1500)
        router.push({name: 'dashboard'})
    } catch (error: any) {
        console.log('Eror update profile:', error)
        const erorMsg = error.response?.data?.message || 'gagal update profile'
        alert(erorMsg)
    }
}

onMounted(() => {
    fetchProfile()
})
</script>
<template>
  <div class="setting-container">
    <header class="page-header">
      <h1 class="page-title">Pengaturan Akun</h1>
      <p class="subtitle">Perbarui informasi profil dan kata sandi Anda di sini.</p>
    </header>

    <div v-if="isLoading" class="loading-state">
      ⏳ Memuat data profil...
    </div>

    <div v-else class="form-card">
      <form @submit.prevent="updateUser">
        
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" v-model="form.name" required :disabled="isSubmiting" :placeholder="userName" />
        </div>

        <div class="form-group">
          <label>Alamat Email</label>
          <input type="email" v-model="form.email" required :disabled="isSubmiting" :placeholder="email" />
        </div>

        <div class="form-group">
          <label>Kata Sandi Baru</label>
          <input type="password" v-model="form.password" placeholder="Minimal 6 karakter..." :disabled="isSubmiting" />
        </div>

        <div class="form-group">
          <label>Konfirmasi Kata Sandi Baru</label>
          <input type="password" v-model="form.password_confirmation" placeholder="Ketik ulang kata sandi baru..." :disabled="isSubmiting" />
        </div>

        <div class="form-actions">
          <button type="submit" class="btn-submit" :disabled="isSubmiting">
            {{ isSubmiting ? 'Menyimpan...' : 'Simpan Perubahan 💾' }}
          </button>
        </div>
      </form>
    </div>

    <div v-if="succesModal" class="modal-backdrop">
      <div class="modal-box">
        <div class="icon-success">✅</div>
        <h2>Berhasil!</h2>
        <p>Profil Anda telah diperbarui.</p>
      </div>
    </div>

  </div>
</template>

<style scoped>
.setting-container { max-width: 700px; margin: 0 auto; }
.page-header { margin-bottom: 30px; }
.page-title { font-size: 28px; color: #333; margin: 0 0 5px 0; }
.subtitle { color: #777; margin: 0; }
.loading-state { text-align: center; color: #888; padding: 40px; }

.form-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
.form-group { margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; font-size: 14px; }
.form-group input {
  width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px;
  font-family: inherit; font-size: 14px; color: #333; background: #fafafa; outline: none; transition: 0.3s;
}
.form-group input:focus { border-color: #5b72ff; background: white; box-shadow: 0 0 0 3px rgba(91,114,255,0.1); }

.divider { border: 0; border-top: 1px dashed #ddd; margin: 30px 0 15px 0; }
.note { font-size: 13px; color: #f2994a; margin-bottom: 20px; font-weight: 500; background: #fff4e5; padding: 10px; border-radius: 6px; }

.form-actions { display: flex; justify-content: flex-end; margin-top: 30px; }
.btn-submit {
  background: #5b72ff; color: white; border: none; padding: 12px 30px;
  border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s; width: 100%;
}
.btn-submit:hover:not(:disabled) { background: #4a5ee0; }
.btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }

/* Modal Styles */
.modal-backdrop {
  position: fixed; top: 0; left: 0; width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.4); backdrop-filter: blur(3px);
  display: flex; align-items: center; justify-content: center; z-index: 1000;
}
.modal-box {
  background: white; width: 320px; padding: 35px 20px; border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center; animation: popIn 0.3s ease-out;
}
@keyframes popIn {
  from { transform: scale(0.8); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}
.icon-success { font-size: 50px; margin-bottom: 10px; }
.modal-box h2 { color: #333; margin: 0 0 5px 0; font-size: 22px; }
.modal-box p { color: #666; margin: 0; font-size: 15px; }
</style>