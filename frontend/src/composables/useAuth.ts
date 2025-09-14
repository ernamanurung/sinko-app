import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'

export function useAuth() {
  const router = useRouter()
  
  const user = ref(JSON.parse(localStorage.getItem('user') || 'null'))
  const token = ref(localStorage.getItem('access_token'))
  
  const isAuthenticated = computed(() => {
    return !!token.value && !!user.value
  })
  
  const isManager = computed(() => {
    return user.value?.role === 'manager'
  })
  
  const isPPIC = computed(() => {
    return user.value?.role === 'ppic'
  })
  
  const isProduksi = computed(() => {
    return user.value?.role === 'produksi'
  })
  
  const checkAuth = () => {
    if (!isAuthenticated.value) {
      router.push('/login')
      return false
    }
    return true
  }
  
  const logout = () => {
    localStorage.removeItem('access_token')
    localStorage.removeItem('user')
    user.value = null
    token.value = null
    router.push('/login')
  }
  
  const updateUser = (newUser: any) => {
    user.value = newUser
    localStorage.setItem('user', JSON.stringify(newUser))
  }
  
  const updateToken = (newToken: string) => {
    token.value = newToken
    localStorage.setItem('access_token', newToken)
  }
  
  return {
    user,
    token,
    isAuthenticated,
    isManager,
    isPPIC,
    isProduksi,
    checkAuth,
    logout,
    updateUser,
    updateToken
  }
}

