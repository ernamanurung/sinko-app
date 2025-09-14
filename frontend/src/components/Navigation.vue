<template>
  <nav class="navigation">
    <div class="nav-brand">
      <router-link to="/" class="brand-link">
        <Factory class="brand-icon" />
        <span class="brand-text">Sinko</span>
      </router-link>
    </div>
    
    <div class="nav-menu">
      <router-link 
        v-if="canAccess('manager')" 
        to="/dashboard" 
        class="nav-link"
        :class="{ active: $route.path === '/' || $route.path === '/dashboard' }"
      >
        <Home class="nav-icon" />
        Dashboard
      </router-link>
      
      <router-link 
        v-if="canAccess('manager', 'ppic')" 
        to="/ppic" 
        class="nav-link"
        :class="{ active: $route.path.startsWith('/ppic') }"
      >
        <ClipboardList class="nav-icon" />
        PPIC
      </router-link>
      
      <router-link 
        v-if="canAccess('manager', 'produksi')" 
        to="/produksi" 
        class="nav-link"
        :class="{ active: $route.path.startsWith('/produksi') }"
      >
        <Factory class="nav-icon" />
        Produksi
      </router-link>
    </div>
    
    <div class="nav-user">
      <div class="user-info">
        <span class="user-name">{{ user.name }}</span>
        <span class="user-role">{{ userRoleDisplay }}</span>
      </div>
      <button @click="handleLogout" class="logout-btn" :disabled="logoutLoading">
        <LogOut class="logout-icon" />
      </button>
    </div>
  </nav>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { apiService } from '../services/api'
import { 
  Factory, 
  Home, 
  ClipboardList, 
  LogOut 
} from 'lucide-vue-next'

const router = useRouter()
const logoutLoading = ref(false)

// Get user from localStorage
const user = JSON.parse(localStorage.getItem('user') || '{}')

const userRoleDisplay = computed(() => {
  const roleMap = {
    'manager': 'Manager',
    'ppic': 'PPIC',
    'produksi': 'Produksi'
  }
  return roleMap[user.role] || 'User'
})

const canAccess = (...roles: string[]) => {
  return roles.includes(user.role)
}

const handleLogout = async () => {
  logoutLoading.value = true
  
  try {
    await apiService.logout()
    
    // Clear local storage
    apiService.removeToken()
    localStorage.removeItem('user')
    
    // Redirect to login
    router.push('/login')
  } catch (error) {
    console.error('Logout error:', error)
    // Even if logout fails on server, clear local data
    apiService.removeToken()
    localStorage.removeItem('user')
    router.push('/login')
  } finally {
    logoutLoading.value = false
  }
}
</script>

<style scoped>
.navigation {
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(20px);
  border-bottom: 1px solid rgba(30, 64, 175, 0.1);
  padding: 0 24px;
  height: 64px;
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 32px;
  position: sticky;
  top: 0;
  z-index: 100;
  box-shadow: 
    0 20px 40px rgba(0, 0, 0, 0.1),
    0 0 0 1px rgba(255, 255, 255, 0.2);
}

.nav-brand {
  display: flex;
  align-items: center;
  margin-right: auto;
}

.brand-link {
  display: flex;
  align-items: center;
  gap: 12px;
  text-decoration: none;
  color: #1e40af;
  font-weight: 600;
  font-size: 1.25rem;
}

.brand-icon {
  width: 28px;
  height: 28px;
  color: #1e40af;
}

.brand-text {
  font-weight: 700;
}

.nav-menu {
  display: flex;
  align-items: center;
  gap: 8px;
}

.nav-link {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 8px 16px;
  border-radius: 8px;
  text-decoration: none;
  color: #666;
  font-weight: 500;
  transition: all 0.2s ease;
}

.nav-link:hover {
  background: rgba(30, 64, 175, 0.1);
  color: #1e40af;
}

.nav-link.active {
  background: linear-gradient(135deg, #1e3a8a, #1e40af);
  color: white;
}

.nav-icon {
  width: 18px;
  height: 18px;
}

.nav-user {
  display: flex;
  align-items: center;
  gap: 16px;
}

.user-info {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
}

.user-name {
  font-weight: 500;
  color: #1a1a1a;
  font-size: 0.9rem;
}

.user-role {
  font-size: 0.75rem;
  color: #666;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.logout-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border: 1px solid rgba(30, 64, 175, 0.2);
  border-radius: 8px;
  background: rgba(255, 255, 255, 0.9);
  color: #1e40af;
  cursor: pointer;
  transition: all 0.2s ease;
  backdrop-filter: blur(10px);
}

.logout-btn:hover:not(:disabled) {
  background: rgba(30, 64, 175, 0.1);
  border-color: #1e40af;
  color: #1e40af;
  transform: translateY(-1px);
}

.logout-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.logout-icon {
  width: 16px;
  height: 16px;
}

/* Responsive */
@media (max-width: 768px) {
  .navigation {
    padding: 0 16px;
  }
  
  .nav-menu {
    gap: 4px;
  }
  
  .nav-link {
    padding: 6px 12px;
    font-size: 0.9rem;
  }
  
  .nav-link span {
    display: none;
  }
  
  .user-info {
    display: none;
  }
}
</style>
