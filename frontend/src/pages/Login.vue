<template>
    <div class="login-container">
      <!-- Background Pattern -->
      <div class="background-pattern"></div>
      
      <!-- Login Card -->
      <div class="login-card">
        <!-- Header -->
        <div class="login-header">
          <div class="logo">
            <Factory class="logo-icon" />
            <h1 class="logo-text">Sinko</h1>
          </div>
          <h2 class="login-title">Selamat Datang</h2>
          <p class="login-subtitle">Masuk ke sistem untuk melanjutkan</p>
        </div>
  
        <!-- Login Form -->
        <form class="login-form" @submit.prevent="handleLogin">
          <!-- Email Field -->
          <div class="form-group">
            <label for="email" class="form-label">
              <Mail class="label-icon" />
              Email
            </label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              autocomplete="email"
              required
              class="form-input"
              :class="{ 'error': errors.email }"
              placeholder="Masukkan email Anda"
            />
            <p v-if="errors.email" class="error-message">{{ errors.email }}</p>
          </div>
  
          <!-- Password Field -->
          <div class="form-group">
            <label for="password" class="form-label">
              <Lock class="label-icon" />
              Password
            </label>
            <div class="password-input-wrapper">
              <input
                id="password"
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                autocomplete="current-password"
                required
                class="form-input"
                :class="{ 'error': errors.password }"
                placeholder="Masukkan password Anda"
              />
              <button
                type="button"
                @click="showPassword = !showPassword"
                class="password-toggle"
              >
                <Eye v-if="!showPassword" class="toggle-icon" />
                <EyeOff v-else class="toggle-icon" />
              </button>
            </div>
            <p v-if="errors.password" class="error-message">{{ errors.password }}</p>
          </div>
  
          <!-- Error Message -->
          <div v-if="errorMessage" class="error-alert">
            <AlertCircle class="alert-icon" />
            <div class="alert-content">
              <h4 class="alert-title">Login Gagal</h4>
              <p class="alert-message">{{ errorMessage }}</p>
            </div>
          </div>
  
          <!-- Submit Button -->
          <button
            type="submit"
            :disabled="loading"
            class="login-button"
          >
            <div v-if="loading" class="loading-spinner"></div>
            <LogIn v-else class="button-icon" />
            {{ loading ? 'Memproses...' : 'Masuk' }}
          </button>
        </form>
      </div>
    </div>
  </template>
  
  <script setup lang="ts">
  import { ref, reactive } from 'vue'
  import { useRouter } from 'vue-router'
  import { apiService } from '../services/api'
  import { 
    Factory, 
    Mail, 
    Lock, 
    Eye, 
    EyeOff, 
    AlertCircle, 
    LogIn 
  } from 'lucide-vue-next'
  
  const router = useRouter()
  
  const loading = ref(false)
  const errorMessage = ref('')
  const showPassword = ref(false)
  const errors = reactive({
    email: '',
    password: ''
  })
  
  const form = reactive({
    email: '',
    password: ''
  })
  
  const handleLogin = async () => {
    loading.value = true
    errorMessage.value = ''
    errors.email = ''
    errors.password = ''
  
    try {
      const response = await apiService.login(form.email, form.password)
      
      if (response.data.token) {
        localStorage.setItem('access_token', response.data.token)
        localStorage.setItem('user', JSON.stringify(response.data.user))
        
        const userRole = response.data.user.role
        if (userRole === 'manager') {
          router.push('/dashboard')
        } else if (userRole === 'ppic') {
          router.push('/ppic')
        } else if (userRole === 'produksi') {
          router.push('/produksi')
        } else {
          router.push('/dashboard')
        }
      }
    } catch (error: any) {
      console.error('Login error:', error)
      
      if (error.response?.status === 422) {
        const validationErrors = error.response.data.errors
        if (validationErrors.email) {
          errors.email = validationErrors.email[0]
        }
        if (validationErrors.password) {
          errors.password = validationErrors.password[0]
        }
      } else if (error.response?.status === 401) {
        errorMessage.value = error.response.data.message || 'Invalid email or password'
      } else {
        errorMessage.value = error.response?.data?.message || 'Login failed. Please try again.'
      }
    } finally {
      loading.value = false
    }
  }
  </script>
  
  <style scoped>
  .login-container {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    padding: 20px;
  }
  
  .background-pattern {
    position: fixed;
    inset: 0;
    background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
    background-image: 
      radial-gradient(circle at 25% 25%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
      radial-gradient(circle at 75% 75%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
    pointer-events: none;
    z-index: -1;
  }
  
  .login-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 16px;
    padding: 24px;
    width: 100%;
    max-width: 360px;
    box-shadow: 
      0 20px 40px rgba(0, 0, 0, 0.1),
      0 0 0 1px rgba(255, 255, 255, 0.2);
    position: relative;
    z-index: 1;
  }
  
  .login-header {
    text-align: center;
    margin-bottom: 24px;
  }
  
  .logo {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-bottom: 16px;
  }
  
  .logo-icon {
    width: 28px;
    height: 28px;
    color: #1e40af;
  }
  
  .logo-text {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0;
  }
  
  .login-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1a1a1a;
    margin: 0 0 4px 0;
  }
  
  .login-subtitle {
    color: #666;
    margin: 0;
    font-size: 0.9rem;
  }
  
  .login-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }
  
  .form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
  align-items: stretch; /* biar input full width */
}

  .form-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
    color: #374151;
    font-size: 0.9rem;
    align-self: flex-start;
  }
  
  .label-icon {
    width: 16px;
    height: 16px;
    color: #1e40af;
  }
  .form-input {
  width: 100%;
  padding: 12px 14px;
  border: 2px solid #e5e7eb;
  border-radius: 8px;
  font-size: 0.9rem;
  transition: all 0.2s ease;
  background: white;
  color: #1a1a1a;
  outline: none;
  box-sizing: border-box;
}

.form-input:focus {
  border-color: #1e40af;           /* biru */
  box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
}

.form-input.error {
  border-color: #ef4444;
  box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
}
.password-input-wrapper {
  position: relative;
  width: 100%;   /* ini penting */
}

.password-input-wrapper .form-input {
  padding-right: 40px; /* ruang buat tombol 👁️ */
}
.password-toggle {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  cursor: pointer;
  padding: 0;
  color: #9ca3af;
  transition: color 0.2s ease;
  width: 20px;
  height: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.password-toggle:hover {
  color: #1e40af;
}

.toggle-icon {
  width: 18px;
  height: 18px;
}

/* ==== LABEL & ERROR ==== */
.form-label {
  display: flex;
  align-items: center;
  gap: 8px;
  font-weight: 500;
  color: #374151;
  font-size: 0.9rem;
}

.error-message {
  color: #ef4444;
  font-size: 0.8rem;
  margin: 2px 0 0;
}

  .error-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px;
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 12px;
    color: #dc2626;
  }
  
  .alert-icon {
    width: 20px;
    height: 20px;
    flex-shrink: 0;
    margin-top: 2px;
  }
  
  .alert-content {
    flex: 1;
  }
  
  .alert-title {
    font-weight: 600;
    margin: 0 0 4px 0;
    font-size: 0.9rem;
  }
  
  .alert-message {
    margin: 0;
    font-size: 0.875rem;
  }
  
  .login-button {
    width: 100%;
    max-width: 280px; /* tombol juga ikut */
    margin: 0 auto;
    padding: 12px 18px;
    background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    position: relative;
    overflow: hidden;
  }
  
  .login-button:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(30, 64, 175, 0.3);
  }
  
  .login-button:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
  }
  
  .button-icon {
    width: 20px;
    height: 20px;
  }
  
  .loading-spinner {
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-top: 2px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
  }
  
  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }
  
  .login-footer {
    margin-top: 20px;
    text-align: center;
  }
  
  .footer-text {
    color: #6b7280;
    font-size: 0.75rem;
    margin: 0 0 12px 0;
  }
  
  .demo-accounts {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 10px;
  }
  
  .demo-title {
    font-weight: 600;
    color: #374151;
    margin: 0 0 6px 0;
    font-size: 0.8rem;
  }
  
  .demo-list {
    display: flex;
    flex-direction: column;
    gap: 3px;
    margin-bottom: 6px;
  }
  
  .demo-item {
    font-size: 0.7rem;
    color: #6b7280;
    font-family: 'Courier New', monospace;
  }
  
  .demo-password {
    font-size: 0.7rem;
    color: #6b7280;
    font-family: 'Courier New', monospace;
    margin: 0;
    font-weight: 600;
  }
  
  @media (max-width: 640px) {
    .login-card {
      padding: 20px 16px;
      margin: 12px;
    }
    
    .form-input,
    .password-input-wrapper,
    .login-button {
      max-width: 100%;
    }
  }

  ::placeholder {
  font-size: 0.9rem;
  color: #9ca3af;
}

  </style>
  