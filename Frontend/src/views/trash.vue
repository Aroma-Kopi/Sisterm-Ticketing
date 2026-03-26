<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const API_BASE = import.meta.env.VITE_API_BASE_URL ?? 'http://localhost:8000'

const form = ref({
  title: '',
  content: '',
  priority: 'low' // Default value yang akan otomatis memilih radio button pertama
})

const isSubmitting = ref(false)
const showSuccessModal = ref(false)

const submitTicket = async () => {
  if (!form.value.title.trim() || !form.value.content.trim()) return

  isSubmitting.value = true
  
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) {
      router.push({ name: 'login' })
      return
    }

    await axios.post(
      `${API_BASE}/api/tickets`, 
      form.value,
      { headers: { Authorization: `Bearer ${token}` } }
    )

    // Munculkan Modal Sukses 1 Detik
    showSuccessModal.value = true
    setTimeout(() => {
      showSuccessModal.value = false
      router.push({ name: 'tickets' })
    }, 1000)

  } catch (error: any) {
    console.error('Error creating ticket:', error)
    alert('Gagal membuat tiket. Silakan coba lagi.')
  } finally {
    isSubmitting.value = false
  }
}
</script>

<template>
  <div class="page-wrapper">
    <div class="form-container">
      
      <div class="form-title">Buat Tiket</div>

      <form @submit.prevent="submitTicket">
        
        <div class="user-details">
          
          <div class="input-box full-width">
            <span class="details">Judul Kendala</span>
            <input 
              type="text" 
              v-model="form.title" 
              placeholder="Masukkan judul singkat masalah Anda" 
              required 
              :disabled="isSubmitting"
            />
          </div>

          <div class="input-box full-width">
            <span class="details">Detail Kendala</span>
            <textarea 
              v-model="form.content" 
              placeholder="Ceritakan detail masalah yang Anda alami..." 
              required 
              :disabled="isSubmitting"
              rows="4"
            ></textarea>
          </div>
          
        </div>

        <div class="priority-details">
          <input type="radio" id="dot-1" value="low" v-model="form.priority" :disabled="isSubmitting">
          <input type="radio" id="dot-2" value="medium" v-model="form.priority" :disabled="isSubmitting">
          <input type="radio" id="dot-3" value="high" v-model="form.priority" :disabled="isSubmitting">
          
          <span class="priority-title">Tingkat Prioritas</span>
          
          <div class="category">
            <label for="dot-1">
              <span class="dot one"></span>
              <span class="priority-text">Rendah</span>
            </label>
            <label for="dot-2">
              <span class="dot two"></span>
              <span class="priority-text">Sedang</span>
            </label>
            <label for="dot-3">
              <span class="dot three"></span>
              <span class="priority-text">Tinggi</span>
            </label>
          </div>
        </div>

        <div class="button">
          <button type="submit" :disabled="isSubmitting">
            {{ isSubmitting ? 'Memproses...' : 'Kirim Tiket' }}
          </button>
        </div>

      </form>
    </div>

    <div v-if="showSuccessModal" class="modal-backdrop">
      <div class="modal-box">
        <div class="icon-success">✅</div>
        <h2>Berhasil!</h2>
        <p>Tiket Anda sedang diproses...</p>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* Latar belakang halaman agar form menonjol */
.page-wrapper {
  display: flex;
  justify-content: center;
  align-items: flex-start;
  padding: 40px 20px;
}

/* Kotak Utama Form */
.form-container {
  max-width: 700px;
  width: 100%;
  background-color: #fff;
  padding: 30px 40px;
  border-radius: 10px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.05);
  border: 1px solid #f0f0f0;
}

/* Judul & Garis Bawah */
.form-title {
  font-size: 26px;
  font-weight: 600;
  color: #1f2937;
  position: relative;
  margin-bottom: 30px;
}
.form-title::before {
  content: "";
  position: absolute;
  left: 0;
  bottom: -6px;
  height: 3px;
  width: 45px;
  border-radius: 5px;
  background: linear-gradient(135deg, #71b7e6, #9b59b6);
}

/* Tata Letak Input */
.user-details {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  margin-bottom: 20px;
}
.input-box {
  margin-bottom: 15px;
  width: calc(100% / 2 - 10px);
}
.input-box.full-width {
  width: 100%;
}
.details {
  display: block;
  font-weight: 500;
  margin-bottom: 8px;
  color: #374151;
  font-size: 15px;
}
.input-box input, 
.input-box textarea {
  height: 45px;
  width: 100%;
  outline: none;
  font-size: 15px;
  border-radius: 6px;
  padding-left: 15px;
  border: 1px solid #d1d5db;
  transition: all 0.3s ease;
  font-family: inherit;
}
.input-box textarea {
  height: auto;
  padding-top: 12px;
  resize: vertical;
}
.input-box input:focus,
.input-box textarea:focus {
  border-color: #9b59b6;
}

/* Kustomisasi Radio Button (Prioritas) */
.priority-details {
  margin-bottom: 30px;
}
.priority-title {
  font-size: 16px;
  font-weight: 500;
  color: #374151;
  margin-bottom: 10px;
  display: block;
}
.category {
  display: flex;
  width: 100%;
  gap: 30px;
  margin-top: 10px;
}
.category label {
  display: flex;
  align-items: center;
  cursor: pointer;
}
.category label .dot {
  height: 18px;
  width: 18px;
  border-radius: 50%;
  margin-right: 10px;
  background: #e5e7eb;
  border: 4px solid transparent;
  transition: all 0.3s ease;
}
.priority-text {
  font-size: 15px;
  color: #4b5563;
}
/* Menyembunyikan radio button asli */
form input[type="radio"] {
  display: none;
}
/* Efek saat radio button dipilih */
#dot-1:checked ~ .category .one,
#dot-2:checked ~ .category .two,
#dot-3:checked ~ .category .three {
  background: #9b59b6;
  border-color: #e8dbf0;
}

/* Tombol Submit */
.button {
  height: 50px;
  margin-top: 10px;
}
.button button {
  height: 100%;
  width: 100%;
  border-radius: 8px;
  border: none;
  color: #fff;
  font-size: 18px;
  font-weight: 600;
  letter-spacing: 1px;
  cursor: pointer;
  background: linear-gradient(135deg, #71b7e6, #9b59b6);
  transition: all 0.3s ease;
}
.button button:hover:not(:disabled) {
  background: linear-gradient(-135deg, #71b7e6, #9b59b6);
}
.button button:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

/* --- TAMPILAN MODAL SUKSES --- */
.modal-backdrop {
  position: fixed; top: 0; left: 0; width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.4); backdrop-filter: blur(3px);
  display: flex; align-items: center; justify-content: center; z-index: 1000;
}
.modal-box {
  background: white; width: 320px; padding: 35px 20px; border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center;
  animation: popIn 0.3s ease-out;
}
@keyframes popIn {
  from { transform: scale(0.8); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}
.icon-success { font-size: 50px; margin-bottom: 10px; }
.modal-box h2 { color: #333; margin: 0 0 5px 0; font-size: 22px; }
.modal-box p { color: #666; margin: 0; font-size: 15px; }
</style>