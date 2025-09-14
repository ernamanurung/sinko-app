<template>
  <div class="dashboard">
    <!-- Welcome Section -->
    <div class="welcome-section">
      <div class="welcome-content">
        <div class="welcome-header">
          <div>
            <h1 class="welcome-title">Selamat Datang di Sinko</h1>
            <p class="welcome-subtitle">Sistem Informasi Produksi dan PPIC yang Terintegrasi</p>
          </div>
        </div>
        <div class="welcome-stats">
          <div class="welcome-stat">
            <Calendar class="stat-icon" />
            <span>{{ new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}</span>
          </div>
          <button @click="loadDashboardData" class="refresh-btn" :disabled="loading">
            <RefreshCw class="refresh-icon" :class="{ 'animate-spin': loading }" />
            Refresh Data
          </button>
        </div>
      </div>
    </div>

    <!-- Stats Overview -->
    <div class="stats-overview">
      <div class="stat-card">
        <div class="stat-icon-wrapper ppic">
          <ClipboardList class="stat-icon" />
        </div>
        <div class="stat-content">
          <h3>Rencana Produksi</h3>
          <div class="stat-number">{{ ppicStats.total }}</div>
          <div class="stat-detail">
            <span class="stat-item">
              <Clock class="mini-icon" />
              {{ ppicStats.pendingApproval }} Menunggu
            </span>
            <span class="stat-item">
              <CheckCircle class="mini-icon" />
              {{ ppicStats.approved }} Disetujui
            </span>
          </div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon-wrapper produksi">
          <Factory class="stat-icon" />
        </div>
        <div class="stat-content">
          <h3>Order Produksi</h3>
          <div class="stat-number">{{ produksiStats.total }}</div>
          <div class="stat-detail">
            <span class="stat-item">
              <Play class="mini-icon" />
              {{ produksiStats.inProgress }} Aktif
            </span>
            <span class="stat-item">
              <CheckCircle class="mini-icon" />
              {{ produksiStats.completed }} Selesai
            </span>
          </div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon-wrapper efficiency">
          <TrendingUp class="stat-icon" />
        </div>
        <div class="stat-content">
          <h3>Efisiensi Hari Ini</h3>
          <div class="stat-number">{{ efficiency }}%</div>
          <div class="stat-detail">
            <span class="stat-item">
              <Target class="mini-icon" />
              Target: 85%
            </span>
            <span class="stat-item">
              <ArrowUp class="mini-icon success" />
              +2% dari kemarin
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content Grid -->
    <div class="dashboard-grid">
      <!-- PPIC Module Card -->
      <div class="module-card ppic-card">
        <div class="card-header">
          <div class="card-title">
            <ClipboardList class="card-icon" />
            <h2>Modul PPIC</h2>
          </div>
          <span class="module-badge">Production Planning</span>
        </div>
        <div class="card-content">
          <p class="card-description">Kelola rencana produksi dan persetujuan dengan workflow yang terstruktur</p>
          <div class="stats-grid">
            <div class="stat-item">
              <div class="stat-icon-small">
                <Clock class="icon" />
              </div>
              <div class="stat-info">
                <span class="stat-number">{{ ppicStats.pendingApproval }}</span>
                <span class="stat-label">Menunggu Persetujuan</span>
              </div>
            </div>
            <div class="stat-item">
              <div class="stat-icon-small">
                <CheckCircle class="icon" />
              </div>
              <div class="stat-info">
                <span class="stat-number">{{ ppicStats.approved }}</span>
                <span class="stat-label">Disetujui</span>
              </div>
            </div>
            <div class="stat-item">
              <div class="stat-icon-small">
                <Play class="icon" />
              </div>
              <div class="stat-info">
                <span class="stat-number">{{ ppicStats.inProgress }}</span>
                <span class="stat-label">Sedang Diproses</span>
              </div>
            </div>
          </div>
        </div>
        <div class="card-actions">
          <router-link to="/ppic/rencana" class="btn btn-primary">
            <ClipboardList class="btn-icon" />
            Kelola Rencana
          </router-link>
        </div>
      </div>

      <!-- Produksi Module Card -->
      <div class="module-card produksi-card">
        <div class="card-header">
          <div class="card-title">
            <Factory class="card-icon" />
            <h2>Modul Produksi</h2>
          </div>
          <span class="module-badge">Production</span>
        </div>
        <div class="card-content">
          <p class="card-description">Monitor dan kelola order produksi dengan tracking real-time</p>
          <div class="stats-grid">
            <div class="stat-item">
              <div class="stat-icon-small">
                <Clock class="icon" />
              </div>
              <div class="stat-info">
                <span class="stat-number">{{ produksiStats.waiting }}</span>
                <span class="stat-label">Menunggu</span>
              </div>
            </div>
            <div class="stat-item">
              <div class="stat-icon-small">
                <Play class="icon" />
              </div>
              <div class="stat-info">
                <span class="stat-number">{{ produksiStats.inProgress }}</span>
                <span class="stat-label">Sedang Dikerjakan</span>
              </div>
            </div>
            <div class="stat-item">
              <div class="stat-icon-small">
                <CheckCircle class="icon" />
              </div>
              <div class="stat-info">
                <span class="stat-number">{{ produksiStats.completed }}</span>
                <span class="stat-label">Selesai</span>
              </div>
            </div>
          </div>
        </div>
        <div class="card-actions">
          <router-link to="/produksi/order" class="btn btn-primary">
            <Factory class="btn-icon" />
            Kelola Order
          </router-link>
        </div>
      </div>


      <!-- Recent Activity -->
      <div class="module-card activity-card">
        <div class="card-header">
          <div class="card-title">
            <Activity class="card-icon" />
            <h2>Aktivitas Terbaru</h2>
          </div>
        </div>
        <div class="card-content">
          <div v-if="loading" class="loading-state">
            <div class="loading-spinner">Memuat aktivitas...</div>
          </div>
          <div v-else-if="recentActivities.length === 0" class="empty-state">
            <p>Tidak ada aktivitas terbaru</p>
          </div>
          <div v-else class="activity-list">
            <div v-for="activity in recentActivities" :key="activity.id" class="activity-item">
              <div class="activity-icon" :class="activity.type">
                <component :is="activity.iconComponent" class="icon" />
              </div>
              <div class="activity-content">
                <p class="activity-text">{{ activity.text }}</p>
                <span class="activity-time">{{ activity.time }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { apiService } from '../services/api'
import { 
  Calendar, 
  ClipboardList, 
  Factory, 
  TrendingUp, 
  Clock, 
  CheckCircle, 
  Play, 
  Target, 
  ArrowUp, 
  Activity, 
  RefreshCw
} from 'lucide-vue-next'

const router = useRouter()

// Dynamic data from API
const ppicStats = ref({
  pendingApproval: 0,
  approved: 0,
  inProgress: 0,
  total: 0
})

const produksiStats = ref({
  waiting: 0,
  inProgress: 0,
  completed: 0,
  total: 0
})

const recentActivities = ref<any[]>([])
const loading = ref(false)
const efficiency = ref(0)

onMounted(() => {
  // Load dashboard data from API
  loadDashboardData()
})

const loadDashboardData = async () => {
  loading.value = true
  try {
    // Load data in parallel
    await Promise.all([
      loadPPICStats(),
      loadProduksiStats(),
      loadRecentActivities(),
      calculateEfficiency()
    ])
  } catch (error) {
    console.error('Error loading dashboard data:', error)
  } finally {
    loading.value = false
  }
}

const loadPPICStats = async () => {
  try {
    const response = await apiService.getProductionPlans()
    const plans = response.data
    
    ppicStats.value = {
      pendingApproval: plans.filter((plan: any) => plan.status === 'pending').length,
      approved: plans.filter((plan: any) => plan.status === 'approved').length,
      inProgress: plans.filter((plan: any) => plan.status === 'in_progress').length,
      total: plans.length
    }
  } catch (error) {
    console.error('Error loading PPIC stats:', error)
  }
}

const loadProduksiStats = async () => {
  try {
    const response = await apiService.getProductionOrders()
    const orders = response.data
    
    produksiStats.value = {
      waiting: orders.filter((order: any) => order.status === 'waiting').length,
      inProgress: orders.filter((order: any) => order.status === 'in_progress').length,
      completed: orders.filter((order: any) => order.status === 'completed').length,
      total: orders.length
    }
  } catch (error) {
    console.error('Error loading produksi stats:', error)
  }
}

const loadRecentActivities = async () => {
  try {
    // Get recent production plans
    const plansResponse = await apiService.getProductionPlans()
    const recentPlans = plansResponse.data
      .sort((a: any, b: any) => new Date(b.created_at).getTime() - new Date(a.created_at).getTime())
      .slice(0, 3)
      .map((plan: any) => ({
        id: plan.id,
        type: 'ppic',
        iconComponent: ClipboardList,
        text: `Rencana produksi "${plan.product?.name || 'Unknown'}" ${getStatusText(plan.status)}`,
        time: getTimeAgo(plan.created_at)
      }))

    // Get recent production orders
    const ordersResponse = await apiService.getProductionOrders()
    const recentOrders = ordersResponse.data
      .sort((a: any, b: any) => new Date(b.created_at).getTime() - new Date(a.created_at).getTime())
      .slice(0, 2)
      .map((order: any) => ({
        id: order.id,
        type: 'produksi',
        iconComponent: Factory,
        text: `Order #${order.order_number} ${getStatusText(order.status)}`,
        time: getTimeAgo(order.created_at)
      }))

    // Combine and sort by time
    recentActivities.value = [...recentPlans, ...recentOrders]
      .sort((a, b) => new Date(b.time).getTime() - new Date(a.time).getTime())
      .slice(0, 4)
  } catch (error) {
    console.error('Error loading recent activities:', error)
  }
}

const calculateEfficiency = async () => {
  try {
    // Calculate efficiency based on completed vs total orders
    const ordersResponse = await apiService.getProductionOrders()
    const orders = ordersResponse.data
    
    const completed = orders.filter((order: any) => order.status === 'completed').length
    const total = orders.length
    
    if (total > 0) {
      efficiency.value = Math.round((completed / total) * 100)
    } else {
      efficiency.value = 0
    }
  } catch (error) {
    console.error('Error calculating efficiency:', error)
  }
}

const getStatusText = (status: string) => {
  const statusMap: { [key: string]: string } = {
    'draft': 'dibuat',
    'pending': 'menunggu persetujuan',
    'approved': 'disetujui',
    'rejected': 'ditolak',
    'completed': 'selesai',
    'waiting': 'menunggu',
    'in_progress': 'sedang dikerjakan',
    'cancelled': 'dibatalkan'
  }
  return statusMap[status] || status
}

const getTimeAgo = (dateString: string) => {
  const now = new Date()
  const date = new Date(dateString)
  const diffInHours = Math.floor((now.getTime() - date.getTime()) / (1000 * 60 * 60))
  
  if (diffInHours < 1) {
    return 'Baru saja'
  } else if (diffInHours < 24) {
    return `${diffInHours} jam yang lalu`
  } else {
    const diffInDays = Math.floor(diffInHours / 24)
    return `${diffInDays} hari yang lalu`
  }
}

</script>

<style scoped>
.dashboard {
  padding: 16px;
  max-width: 1400px;
  margin: 0 auto;
  min-height: 100vh;
  background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
  background-image: 
    radial-gradient(circle at 25% 25%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
    radial-gradient(circle at 75% 75%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
}

/* Welcome Section */
.welcome-section {
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(20px);
  color: #1a1a1a;
  padding: 24px;
  margin-bottom: 24px;
  border-radius: 16px;
  position: relative;
  overflow: hidden;
  box-shadow: 
    0 20px 40px rgba(0, 0, 0, 0.1),
    0 0 0 1px rgba(255, 255, 255, 0.2);
}

.welcome-section::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%231e40af" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="%231e40af" opacity="0.1"/><circle cx="50" cy="10" r="1" fill="%231e40af" opacity="0.1"/><circle cx="10" cy="60" r="1" fill="%231e40af" opacity="0.1"/><circle cx="90" cy="40" r="1" fill="%231e40af" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
  opacity: 0.3;
}

.welcome-content {
  position: relative;
  z-index: 1;
}

.welcome-header {
  margin-bottom: 16px;
}


.welcome-title {
  font-size: 2rem;
  font-weight: 700;
  margin: 0 0 8px 0;
  text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.welcome-subtitle {
  font-size: 1rem;
  margin: 0 0 16px 0;
  opacity: 0.9;
}

.welcome-stats {
  display: flex;
  gap: 24px;
  align-items: center;
}

.welcome-stat {
  display: flex;
  align-items: center;
  gap: 8px;
  background: rgba(30, 64, 175, 0.1);
  padding: 8px 16px;
  border-radius: 20px;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(30, 64, 175, 0.2);
}

.stat-icon {
  width: 16px;
  height: 16px;
}

.refresh-btn {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 8px 16px;
  background: rgba(30, 64, 175, 0.1);
  border: 1px solid rgba(30, 64, 175, 0.2);
  border-radius: 20px;
  color: #1e40af;
  font-size: 0.9rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
}

.refresh-btn:hover:not(:disabled) {
  background: rgba(30, 64, 175, 0.2);
  border-color: rgba(30, 64, 175, 0.3);
}

.refresh-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.refresh-icon {
  width: 16px;
  height: 16px;
}

.animate-spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* Stats Overview */
.stats-overview {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 24px;
  margin-bottom: 32px;
}

.stat-card {
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(20px);
  border-radius: 16px;
  padding: 24px;
  box-shadow: 
    0 20px 40px rgba(0, 0, 0, 0.1),
    0 0 0 1px rgba(255, 255, 255, 0.2);
  border: 1px solid rgba(30, 64, 175, 0.1);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.stat-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: linear-gradient(90deg, #1e3a8a, #1e40af);
}

.stat-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.stat-icon-wrapper {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 16px;
}

.stat-icon-wrapper.ppic {
  background: linear-gradient(135deg, #1e3a8a, #1e40af);
  color: white;
}

.stat-icon-wrapper.produksi {
  background: linear-gradient(135deg, #1e40af, #3b82f6);
  color: white;
}

.stat-icon-wrapper.efficiency {
  background: linear-gradient(135deg, #3b82f6, #60a5fa);
  color: white;
}

.stat-icon {
  width: 24px;
  height: 24px;
}

.stat-content h3 {
  font-size: 1rem;
  font-weight: 600;
  color: #1a1a1a;
  margin: 0 0 8px 0;
}

.stat-number {
  font-size: 2rem;
  font-weight: 700;
  color: #1a1a1a;
  margin-bottom: 12px;
}

.stat-detail {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.stat-detail .stat-item {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 0.8rem;
  color: #666;
}

.mini-icon {
  width: 12px;
  height: 12px;
}

.mini-icon.success {
  color: #10b981;
}

/* Dashboard Grid */
.dashboard-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 24px;
}

.module-card {
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(20px);
  border-radius: 16px;
  box-shadow: 
    0 20px 40px rgba(0, 0, 0, 0.1),
    0 0 0 1px rgba(255, 255, 255, 0.2);
  border: 1px solid rgba(30, 64, 175, 0.1);
  overflow: hidden;
  transition: all 0.3s ease;
}

.module-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.card-header {
  padding: 24px 24px 16px;
  border-bottom: 1px solid #f0f0f0;
}

.card-title {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 8px;
}

.card-icon {
  width: 24px;
  height: 24px;
  color: #1e40af;
}

.card-title h2 {
  margin: 0;
  font-size: 1.25rem;
  font-weight: 600;
  color: #1a1a1a;
}

.module-badge {
  display: inline-block;
  background: linear-gradient(135deg, #1e3a8a, #1e40af);
  color: white;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.card-content {
  padding: 24px;
}

.card-description {
  color: #666;
  margin: 0 0 20px 0;
  line-height: 1.5;
}

.stats-grid {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.stat-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px;
  background: #f8f9fa;
  border-radius: 8px;
}

.stat-icon-small {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  background: linear-gradient(135deg, #1e3a8a, #1e40af);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
}

.stat-icon-small .icon {
  width: 16px;
  height: 16px;
}

.stat-info {
  flex: 1;
}

.stat-info .stat-number {
  font-size: 1.25rem;
  font-weight: 600;
  color: #1a1a1a;
  display: block;
}

.stat-info .stat-label {
  font-size: 0.8rem;
  color: #666;
  display: block;
}

.card-actions {
  padding: 16px 24px 24px;
}

.btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 20px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.2s ease;
  border: none;
  cursor: pointer;
}

.btn-primary {
  background: linear-gradient(135deg, #1e3a8a, #1e40af);
  color: white;
}

.btn-primary:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(30, 64, 175, 0.4);
}

.btn-outline {
  background: transparent;
  color: #1e40af;
  border: 1px solid #1e40af;
}

.btn-outline:hover {
  background: #1e40af;
  color: white;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(30, 64, 175, 0.4);
}

.btn-icon {
  width: 16px;
  height: 16px;
}


/* Activity List */
.activity-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.activity-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 16px;
  border: 1px solid #f0f0f0;
  border-radius: 12px;
  background: white;
  transition: all 0.2s ease;
}

.activity-item:hover {
  background: #f8f9fa;
  border-color: #e0e0e0;
}

.activity-icon {
  width: 40px;
  height: 40px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.activity-icon.ppic {
  background: linear-gradient(135deg, #1e3a8a, #1e40af);
  color: white;
}

.activity-icon.produksi {
  background: linear-gradient(135deg, #1e40af, #3b82f6);
  color: white;
}

.activity-icon .icon {
  width: 20px;
  height: 20px;
}

.activity-content {
  flex: 1;
}

.activity-text {
  margin: 0 0 4px 0;
  font-size: 0.9rem;
  color: #1a1a1a;
  font-weight: 500;
}

.activity-time {
  font-size: 0.75rem;
  color: #666;
}

/* Loading and Empty States */
.loading-state {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px;
}

.loading-spinner {
  color: #1a1a2e;
  font-weight: 500;
}

.empty-state {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px;
  color: #666;
  font-style: italic;
}

/* Responsive */
@media (max-width: 768px) {
  .dashboard {
    padding: 16px;
  }
  
  .welcome-section {
    padding: 32px 20px;
  }
  
  
  .welcome-title {
    font-size: 2rem;
  }
  
  .stats-overview {
    grid-template-columns: 1fr;
  }
  
  .dashboard-grid {
    grid-template-columns: 1fr;
  }
  
  .welcome-stats {
    flex-direction: column;
    gap: 12px;
  }
}
</style>
