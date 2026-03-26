<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const API_BASE = import.meta.env.VITE_API_BASE_URL ?? 'http://localhost:8000'
const isSubmitting = ref(false)
const pesanError = ref('')
const showModal = ref(false)
const isSuccess = ref(false)

const form = ref({
  title: '',
  description: '',
  priority: ''
})

const submitTicket = async () => {
  if (!form.value.title.trim() || !form.value.description.trim() || !form.value.priority.trim()) {
    pesanError.value = 'Kolom masih ada yang kosong, harap diisi'
    return
  }

  isSubmitting.value = true
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) {
      router.push({ name: 'login' })
      return
    }

    await axios.post(
      `${API_BASE}/api/ticket`, 
      form.value,
      {
        headers: { Authorization: `Bearer ${token}` }
      }
    )
    
    showModal.value = true
    isSuccess.value = true
    setTimeout(() => {
        showModal.value = false
    }, 2000)
    router.push({ name: 'ticket' })

  } catch (error: any) {
    console.error('Error creating ticket:', error)
    pesanError.value = error.response?.data?.message || 'Gagal membuat tiket, silahkan coba lagi'
    showModal.value = true
    isSuccess.value = false
    setTimeout(() => {
        showModal.value = false
    }, 3000)
  } finally {
    isSubmitting.value = false
  }
}

// Fungsi untuk tombol Batal
const cancelTicket = () => {
  router.push({ name: 'tickets' })
}
</script>

<template>
  <div class="wrapper">
    <div class="form-container">

      <div class="form-title">Buat Tiket</div>

      <form @submit.prevent="submitTicket">
        <div v-if="pesanError" class="error-msg">{{ pesanError }}</div>
        <div class="user-detail">

          <div class="input-box full-width">
            <span class="details">Judul Kendala</span>
            <input 
            type="text"
            v-model="form.title"
            placeholder="Masukan Judul Tiket Anda"
            required
            :disabled="isSubmitting">
          </div>

          <div class="input-box full-width">
            <span class="details">Detail Kendala</span>
            <textarea
            type="text"
            v-model="form.description"
            placeholder="Jelaskan Kendala Yang Anda Alami..."
            required
            :disabled="isSubmitting"
            rows="4">
          </textarea>
          </div>

        </div>

        <div class="priority-detail">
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
              <span class="dot one"></span>
              <span class="priority-text">Sedang</span>
            </label>
            <label for="dot-3">
              <span class="dot one"></span>
              <span class="priority-text">Tinggi</span>
            </label>
          </div>
        </div>

        <div class="button">
          <button type="submit" :disabled="isSubmitting">
            {{ isSubmitting ? 'Memproses' : 'Kirim Tiket' }}
          </button>
        </div>

      </form>
    </div>

    <div v-if="showModal" class="modal-backdrop">
      <div class="modal-box">
        <div class="icon-success">✅</div>
        <h2>Berhasil!</h2>
        <p>Tiket Anda Sedang Diproses</p>
      </div>
    </div>
  </div>
</template>

<style scoped>
.wrapper {
  display: flex;
  justify-content: center;
  align-items: flex-start;
  padding: 40px 20px;
}

.form-container {
  max-width: 700px;
  width: 100%;
  background-color: #fff;
  padding: 30px 40px;
  border-radius: 10px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.05);
  border: 1px solid #f0f0f0;
}

.form-title {
  font-size: 26px;
  font-weight: 600;
  color: #1f2837;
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
  border-radius: 5pc;
  background: linear-gradient(135deg, #71b7e6, #9b59b6);
}

.user-detail {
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

.priority-detail {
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

form input[type="radio"] {
  display: none;
}

#dot-1:checked ~ .category .one,
#dot-2:checked ~ .category .two,
#dot-3:checked ~ .category .three {
  background: #9b59b6;
  border-color: #e8dbf0;
}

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

.error-msg {
  color: #d93025;
  background-color: #fce8e6;
  padding: 10px;
  border-radius: 5px;
  margin-bottom: 15px;
  font-size: 14px;
}

/* Modal Styling */
.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal-box {
  background: white;
  border-radius: 15px;
  padding: 40px;
  max-width: 400px;
  width: 90%;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
  animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateY(-30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.modal-content {
  text-align: center;
}

.modal-content h2 {
  color: #333;
  margin: 15px 0 0 0;
  font-size: 20px;
}

.modal-content.success h2 {
  color: #1e8e3e;
}

.modal-content.success {
  color: #1e8e3e;
}
</style>