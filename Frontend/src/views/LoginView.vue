<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const isLogin = ref(true)
const password_confirmation = ref('')
const router = useRouter()
const pesanError = ref('')
const pesanSukses = ref('')
const API_BASE = import.meta.env.VITE_API_BASE_URL ?? 'http://localhost:8000'
const register = ref({
  name: '',
  email: '',
  password: ''
})

const prosesRegister = async () => {
  pesanSukses.value = ''
  pesanError.value = ''
  const formatEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  if(!formatEmail.test(register.value.email)) {
    pesanError.value = 'Format email tidak valid'
    return
  }

  if(register.value.password !== password_confirmation.value) {
    pesanError.value = 'password tidak sesuai'
    return
  }
  try {
     await axios.post(`${API_BASE}/api/register`, {
      name: register.value.name,
      email: register.value.email,
      password: register.value.password,
      password_confirmation: password_confirmation.value
    })

    pesanSukses.value = 'akun berhasil dibuat, silahkan login'
    router.push({name: 'login'})
  } catch (error: any) {
    pesanError.value = 'gagal mendaftar'
    console.log(error)
  }
}

const prosesLogin = async () => {
  pesanError.value = ''
  pesanSukses.value = ''
  try {
    const response = await axios.post(`${API_BASE}/api/login`, {
        email: register.value.email,
        password: register.value.password,
    })

    const token = response.data.data.token
    localStorage.setItem('auth_token', token)

    pesanSukses.value = 'Login berhasil'
    router.push({ name: 'dashboard' })

  } catch (error: any) {
      if(error.response && error.response.status == 401 ) {
      pesanError.value = error.response.data.message || 'terjadi kesalahan pada server'
      console.log(error)
    }
  }
}
</script>

<template>
  <div class="body-wrapper">
    <div class="container" :class="{ active: !isLogin }">

      <div class="form-box login">
        <form @submit.prevent="prosesLogin">
          <h1>Login</h1>
          <div v-if="pesanError && isLogin" class="error-msg">{{ pesanError }}</div>
          <div v-if="pesanSukses && isLogin" class="success-msg">{{ pesanSukses }}</div>

          <div class="input-box">
            <input type="email" v-model="register.email" placeholder="Email" required />
          </div>
          <div class="input-box">
            <input type="password" v-model="register.password" placeholder="Password" required />
          </div>

          <button type="submit" class="btn">Login</button>
        </form>
      </div>

      <div class="form-box register">
        <form @submit.prevent="prosesRegister">
          <h1>Registration</h1>
          <div v-if="pesanError && !isLogin" class="error-msg">{{ pesanError }}</div>
          <div v-if="pesanSukses && !isLogin" class="success-msg">{{ pesanSukses }}</div>

          <div class="input-box">
            <input type="text" v-model="register.name" placeholder="Nama Lengkap" required />
          </div>
          <div class="input-box">
            <input type="email" v-model="register.email" placeholder="Email" required />
          </div>
          <div class="input-box">
            <input type="password" v-model="register.password" placeholder="Password" required />
          </div>
          <div class="input-box">
            <input type="password" v-model="password_confirmation" placeholder="Konfirmasi Password" required />
          </div>

          <button type="submit" class="btn">Register</button>
        </form>
      </div>

      <div class="toggle-box">

        <div class="toggle-panel panel-register">
          <h1>Hello, Welcome!</h1>
          <p>Belum punya akun? Daftar sekarang untuk bergabung ke dalam sistem.</p>
          <button class="btn toggle-btn" @click.prevent="isLogin = false">Register</button>
        </div>

        <div class="toggle-panel panel-login">
          <h1>Welcome Back!</h1>
          <p>Sudah punya akun? Silakan masuk menggunakan data personal Anda.</p>
          <button class="btn toggle-btn" @click.prevent="isLogin = true">Login</button>
        </div>

      </div>

    </div>
  </div>
</template>

<style scoped>
/* Latar belakang layar penuh */
.body-wrapper {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  background: #e2e2e2;
  font-family: 'Poppins', sans-serif;
}

/* Kotak putih utama */
.container {
  position: relative;
  width: 850px;
  height: 550px;
  background: #fff;
  border-radius: 30px;
  box-shadow: 0 0 30px rgba(0, 0, 0, 0.15);
  overflow: hidden;
}

/* Area untuk form (kiri & kanan) */
.form-box {
  position: absolute;
  top: 0;
  width: 50%;
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 40px;
  box-sizing: border-box;
  transition: all 0.6s ease-in-out;
}

.form-box form {
  width: 100%;
  text-align: center;
}

.form-box h1 {
  font-size: 32px;
  color: #333;
  margin-bottom: 20px;
}

.input-box {
  position: relative;
  width: 100%;
  margin: 15px 0;
}

.input-box input {
  width: 100%;
  padding: 15px 20px;
  background: #eee;
  border: none;
  outline: none;
  border-radius: 8px;
  font-size: 16px;
  color: #333;
  box-sizing: border-box;
}

.btn {
  width: 100%;
  padding: 15px;
  background: #5b72ff;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  cursor: pointer;
  font-weight: bold;
  margin-top: 15px;
  transition: 0.3s;
}

.btn:hover {
  background: #4a5ee0;
}

/* Animasi Pergerakan Form */
.form-box.login {
  left: 0;
  opacity: 1;
  z-index: 2;
  transform: translateX(0);
}
.container.active .form-box.login {
  transform: translateX(-100%);
  opacity: 0;
  z-index: 1;
}

.form-box.register {
  right: 0;
  opacity: 0;
  z-index: 1;
  transform: translateX(100%);
}
.container.active .form-box.register {
  transform: translateX(0);
  opacity: 1;
  z-index: 2;
}

/* Panel Biru Penutup */
.toggle-box {
  position: absolute;
  top: 0;
  left: 50%;
  width: 50%;
  height: 100%;
  background: #5b72ff;
  border-radius: 150px 0 0 150px;
  transition: all 0.6s ease-in-out;
  z-index: 100;
  overflow: hidden;
}

.container.active .toggle-box {
  left: 0;
  border-radius: 0 150px 150px 0;
}

.toggle-panel {
  position: absolute;
  width: 100%;
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  color: #fff;
  padding: 0 40px;
  text-align: center;
  box-sizing: border-box;
  transition: all 0.6s ease-in-out;
}

.toggle-panel h1 {
  font-size: 36px;
  margin-bottom: 15px;
}

.toggle-panel p {
  font-size: 14px;
  margin-bottom: 30px;
}

.toggle-btn {
  background: transparent;
  border: 2px solid #fff;
  width: 160px;
}

.toggle-btn:hover {
  background: #fff;
  color: #5b72ff;
}

/* Animasi Tulisan di dalam Panel Biru */
.panel-register {
  transform: translateX(0);
  opacity: 1;
}
.container.active .panel-register {
  transform: translateX(200%);
  opacity: 0;
}

.panel-login {
  transform: translateX(-200%);
  opacity: 0;
}
.container.active .panel-login {
  transform: translateX(0);
  opacity: 1;
}

/* Desain Kotak Notifikasi */
.error-msg {
  color: #d93025;
  background-color: #fce8e6;
  padding: 10px;
  border-radius: 5px;
  margin-bottom: 15px;
  font-size: 14px;
}

.success-msg {
  color: #1e8e3e;
  background-color: #e6f4ea;
  padding: 10px;
  border-radius: 5px;
  margin-bottom: 15px;
  font-size: 14px;
}
</style>
