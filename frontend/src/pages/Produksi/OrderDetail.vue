<template>
  <div class="order-detail">
    <!-- Page Header -->
    <div class="page-header">
      <div class="header-content">
        <div class="header-title">
          <Factory class="header-icon" />
          <div class="title-text">
            <h1>Detail Order Produksi</h1>
            <p>{{ order?.order_number }} - {{ order?.product?.name }}</p>
          </div>
        </div>
        <div class="header-actions">
          <router-link to="/produksi/order" class="btn btn-outline">
            <ArrowLeft class="btn-icon" />
            Kembali ke Daftar
          </router-link>
          <button 
            v-if="isProduksi && order?.status === 'waiting'"
            @click="startProduction" 
            class="btn btn-success"
          >
            <Play class="btn-icon" />
            Mulai Produksi
          </button>
          <button 
            v-if="isProduksi && order?.status === 'in_progress'"
            @click="completeOrder" 
            class="btn btn-primary"
          >
            <Check class="btn-icon" />
            Selesaikan Produksi
          </button>
        </div>
      </div>
    </div>

    <div v-if="loading" class="loading-state">
      <div class="loading-spinner">Loading...</div>
    </div>

    <div v-else-if="order" class="detail-content">
      <!-- Order Information -->
      <div class="info-section">
        <div class="section-header">
          <ClipboardList class="section-icon" />
          <h3>Informasi Order</h3>
        </div>
        <div class="info-grid">
          <div class="info-item">
            <span class="label">Nomor Order:</span>
            <span class="value">{{ order?.order_number }}</span>
          </div>
          <div class="info-item">
            <span class="label">Produk:</span>
            <span class="value">{{ order?.product?.name }} ({{ order?.product?.code }})</span>
          </div>
          <div class="info-item">
            <span class="label">Jumlah Target:</span>
            <span class="value">{{ order?.quantity?.toLocaleString() }} {{ order?.product?.unit }}</span>
          </div>
          <div class="info-item">
            <span class="label">Tanggal Mulai:</span>
            <span class="value">{{ formatDate(order?.start_date) }}</span>
          </div>
          <div class="info-item">
            <span class="label">Tanggal Selesai:</span>
            <span class="value">{{ formatDate(order?.end_date) }}</span>
          </div>
          <div class="info-item">
            <span class="label">Status:</span>
            <span class="value">
              <StatusBadge :status="order?.status" />
            </span>
          </div>
          <div class="info-item">
            <span class="label">Progress:</span>
            <span class="value">{{ getProgress(order) }}%</span>
          </div>
          <div class="info-item">
            <span class="label">Ditugaskan ke:</span>
            <span class="value">{{ order?.assigned_user?.name || 'Belum ditugaskan' }}</span>
          </div>
          <div class="info-item">
            <span class="label">Operator Produksi:</span>
            <span class="value">
              <div v-if="order?.production_results && order.production_results.length > 0" class="operator-info">
                <div class="operator-name">{{ order.production_results[0].creator?.name || 'Unknown' }}</div>
                <div class="operator-role">Operator</div>
              </div>
              <span v-else>-</span>
            </span>
          </div>
          <div class="info-item">
            <span class="label">Tanggal Dibuat:</span>
            <span class="value">{{ formatDate(order?.created_at) }}</span>
          </div>
        </div>
      </div>

      <!-- Production Progress -->
      <div class="progress-section">
        <div class="section-header">
          <BarChart3 class="section-icon" />
          <h3>Progress Produksi</h3>
        </div>
        <div class="progress-container">
          <div class="progress-bar-large">
            <div 
              class="progress-fill" 
              :style="{ width: getProgress(order) + '%' }"
            ></div>
          </div>
          <div class="progress-info">
            <span class="progress-text">{{ getProgress(order) }}% Selesai</span>
            <span class="progress-detail">
              {{ getActualQuantity(order) }} / {{ order?.quantity }} {{ order?.product?.unit }}
            </span>
          </div>
        </div>
      </div>

      <!-- Production Results -->
      <div v-if="order?.status === 'completed'" class="results-section">
        <div class="section-header">
          <TrendingUp class="section-icon" />
          <h3>Hasil Produksi</h3>
        </div>
        <div class="results-grid">
          <div class="result-card">
            <div class="result-icon">✅</div>
            <div class="result-content">
              <span class="result-label">Hasil Aktual</span>
              <span class="result-value">{{ getActualQuantity(order)?.toLocaleString() || 0 }} {{ order?.product?.unit }}</span>
            </div>
          </div>
          <div class="result-card">
            <div class="result-icon">❌</div>
            <div class="result-content">
              <span class="result-label">Reject</span>
              <span class="result-value">{{ getRejectedQuantity(order)?.toLocaleString() || 0 }} {{ order?.product?.unit }}</span>
            </div>
          </div>
          <div class="result-card">
            <div class="result-icon">📊</div>
            <div class="result-content">
              <span class="result-label">Efisiensi</span>
              <span class="result-value">{{ calculateEfficiency(order) }}%</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Production Timeline -->
      <div class="timeline-section">
        <div class="section-header">
          <Clock class="section-icon" />
          <h3>Timeline Produksi</h3>
        </div>
        <div class="timeline">
          <div 
            v-for="(event, index) in productionTimeline" 
            :key="index" 
            class="timeline-item"
            :class="{ active: event.completed }"
          >
            <div class="timeline-icon">
              {{ event.icon }}
            </div>
            <div class="timeline-content">
              <div class="timeline-title">{{ event.title }}</div>
              <div class="timeline-time">{{ event.time }}</div>
              <div v-if="event.note" class="timeline-note">{{ event.note }}</div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- Complete Order Modal -->
    <CompleteOrderModal
      :isOpen="showCompleteModal"
      :order="order"
      @close="showCompleteModal = false"
      @success="handleCompleteSuccess"
    />

    <!-- Loading Overlay -->
    <div v-if="loading" class="loading-overlay">
      <div class="loading-spinner">{{ loading ? 'Loading...' : 'Processing...' }}</div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuth } from '../../composables/useAuth'
import { apiService } from '@/services/api'
import StatusBadge from '../../components/StatusBadge.vue'
import CompleteOrderModal from './CompleteOrderModal.vue'
import { 
  Factory, 
  ArrowLeft, 
  Play, 
  BarChart3, 
  Check, 
  ClipboardList, 
  TrendingUp, 
  Clock
} from 'lucide-vue-next'

const router = useRouter()
const route = useRoute()
const { isProduksi, isManager, checkAuth } = useAuth()

// Check authentication and role
if (!checkAuth() || (!isProduksi.value && !isManager.value)) {
  router.push('/login')
}

const orderId = computed(() => route.params.id)
const loading = ref(false)
const order = ref<any>(null)

// Modal state
const showCompleteModal = ref(false)

const productionTimeline = computed(() => {
  if (!order.value) return []
  
  const timeline = []
  
  // Order created
  timeline.push({
    icon: '📝',
    title: 'Order Dibuat',
    time: formatDateTime(order.value.created_at),
    completed: true,
    note: `Order dibuat oleh ${order.value.production_plan?.creator?.name || 'Staff PPIC'}`
  })
  
  // Plan approved
  if (order.value.production_plan?.status === 'approved') {
    timeline.push({
      icon: '✅',
      title: 'Rencana Disetujui',
      time: formatDateTime(order.value.production_plan.approved_at),
      completed: true,
      note: `Disetujui oleh ${order.value.production_plan.approver?.name || 'Manager'}`
    })
  }
  
  // Production started
  if (order.value.started_at) {
    timeline.push({
      icon: '▶️',
      title: 'Produksi Dimulai',
      time: formatDateTime(order.value.started_at),
      completed: true,
      note: `Dimulai oleh ${order.value.assigned_user?.name || 'Operator'}`
    })
  }
  
  // Production completed
  if (order.value.completed_at) {
    const actualQty = getActualQuantity(order.value)
    const rejectedQty = getRejectedQuantity(order.value)
    timeline.push({
      icon: '✅',
      title: 'Produksi Selesai',
      time: formatDateTime(order.value.completed_at),
      completed: true,
      note: `Hasil: ${actualQty} pcs, Reject: ${rejectedQty} pcs`
    })
  }
  
  return timeline
})

const formatDate = (dateString: string) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('id-ID')
}

const formatDateTime = (dateString: string) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleString('id-ID')
}

const getProgress = (order: any) => {
  if (!order) return 0
  if (order.status === 'completed') return 100
  if (order.status === 'in_progress') return 50
  return 0
}

const getActualQuantity = (order: any) => {
  if (!order?.production_results || order.production_results.length === 0) return 0
  return order.production_results[0].actual_quantity || 0
}

const getRejectedQuantity = (order: any) => {
  if (!order?.production_results || order.production_results.length === 0) return 0
  return order.production_results[0].rejected_quantity || 0
}

const getGoodQuantity = (order: any) => {
  if (!order?.production_results || order.production_results.length === 0) return 0
  return order.production_results[0].good_quantity || 0
}

const calculateEfficiency = (order: any) => {
  const actualQty = getActualQuantity(order)
  const targetQty = order?.quantity || 0
  if (targetQty === 0) return 0
  return Math.round((actualQty / targetQty) * 100)
}

const calculateRejectRate = (order: any) => {
  const actualQty = getActualQuantity(order)
  const rejectedQty = getRejectedQuantity(order)
  const total = actualQty + rejectedQty
  if (total === 0) return 0
  return Math.round((rejectedQty / total) * 100)
}

const calculateTargetAchievement = (order: any) => {
  const actualQty = getActualQuantity(order)
  const targetQty = order?.quantity || 0
  if (targetQty === 0) return 0
  return Math.round((actualQty / targetQty) * 100)
}

const startProduction = async () => {
  if (confirm('Apakah Anda yakin ingin memulai produksi order ini?')) {
    loading.value = true
    try {
      await apiService.startProductionOrder(orderId.value as string)
      await loadOrderDetail()
      alert('Produksi berhasil dimulai!')
    } catch (error: any) {
      console.error('Error starting production:', error)
      alert('Gagal memulai produksi: ' + (error.response?.data?.message || error.message))
    } finally {
      loading.value = false
    }
  }
}

const completeOrder = () => {
  showCompleteModal.value = true
}

const handleCompleteSuccess = async () => {
  await loadOrderDetail()
  showCompleteModal.value = false
}

onMounted(() => {
  loadOrderDetail()
})

const loadOrderDetail = async () => {
  loading.value = true
  try {
    const response = await apiService.getProductionOrder(orderId.value as string)
    order.value = response.data
  } catch (error: any) {
    console.error('Error loading order detail:', error)
    alert('Gagal memuat detail order: ' + (error.response?.data?.message || error.message))
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.order-detail {
  padding: 16px;
  max-width: 1200px;
  margin: 0 auto;
}

.page-header {
  background: white;
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 24px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  border: 1px solid rgba(0, 0, 0, 0.05);
}

.header-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.header-title {
  display: flex;
  align-items: center;
  gap: 16px;
}

.header-icon {
  width: 32px;
  height: 32px;
  color: #1a1a2e;
}

.title-text h1 {
  font-size: 1.5rem;
  color: #1a1a1a;
  margin: 0;
  font-weight: 600;
}

.title-text p {
  color: #666;
  margin: 4px 0 0 0;
  font-size: 0.9rem;
}

.header-actions {
  display: flex;
  gap: 12px;
}

.detail-content {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.info-section,
.progress-section,
.results-section,
.timeline-section {
  background: white;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  border: 1px solid rgba(0, 0, 0, 0.05);
}

.section-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 20px;
  padding-bottom: 16px;
  border-bottom: 1px solid #f0f0f0;
}

.section-icon {
  width: 20px;
  height: 20px;
  color: #1a1a2e;
}

.section-header h3 {
  margin: 0;
  color: #1a1a1a;
  font-size: 1.1rem;
  font-weight: 600;
}

.info-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 16px;
}

.info-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px;
  background: #f8f9fa;
  border-radius: 6px;
}

.info-item .label {
  font-weight: 500;
  color: #666;
}

.info-item .value {
  color: #1a1a1a;
  font-weight: 500;
}

.progress-container {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.progress-bar-large {
  height: 20px;
  background: #e0e0e0;
  border-radius: 10px;
  overflow: hidden;
}

.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, #4caf50, #8bc34a);
  transition: width 0.3s ease;
}

.progress-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.progress-text {
  font-weight: 600;
  color: #1a1a1a;
}

.progress-detail {
  color: #666;
  font-size: 0.9rem;
}

.results-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
}

.result-card {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 20px;
  background: #f8f9fa;
  border-radius: 8px;
}

.result-icon {
  font-size: 2rem;
}

.result-content {
  display: flex;
  flex-direction: column;
}

.result-label {
  font-size: 0.8rem;
  color: #666;
  margin-bottom: 4px;
}

.result-value {
  font-size: 1.2rem;
  font-weight: 600;
  color: #1a1a1a;
}

.timeline {
  position: relative;
  padding-left: 30px;
}

.timeline::before {
  content: '';
  position: absolute;
  left: 15px;
  top: 0;
  bottom: 0;
  width: 2px;
  background: #e0e0e0;
}

.timeline-item {
  position: relative;
  margin-bottom: 24px;
  padding-left: 20px;
}

.timeline-item.active .timeline-icon {
  background: #4caf50;
  color: white;
}

.timeline-icon {
  position: absolute;
  left: -22px;
  top: 0;
  width: 30px;
  height: 30px;
  border-radius: 50%;
  background: #e0e0e0;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.8rem;
}

.timeline-content {
  background: #f8f9fa;
  padding: 16px;
  border-radius: 8px;
}

.timeline-title {
  font-weight: 600;
  color: #1a1a1a;
  margin-bottom: 4px;
}

.timeline-time {
  font-size: 0.8rem;
  color: #666;
  margin-bottom: 4px;
}

.timeline-note {
  font-size: 0.8rem;
  color: #666;
  font-style: italic;
}


.btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 20px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.2s ease;
  font-size: 0.9rem;
}

.btn-outline {
  background: transparent;
  color: #1a1a2e;
  border: 1px solid #e0e0e0;
}

.btn-outline:hover {
  background: #f8f9fa;
  border-color: #1a1a2e;
}

.btn-success {
  background: linear-gradient(135deg, #2e7d32, #1b5e20);
  color: white;
}

.btn-success:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(46, 125, 50, 0.4);
}

.btn-warning {
  background: linear-gradient(135deg, #f57c00, #e65100);
  color: white;
}

.btn-warning:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(245, 124, 0, 0.4);
}

.btn-icon {
  width: 14px;
  height: 14px;
}

.loading-state,
.loading-overlay {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 200px;
}

.loading-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  z-index: 1000;
}

.loading-spinner {
  background: white;
  padding: 20px;
  border-radius: 8px;
  color: #1976d2;
  font-weight: 500;
}

@media (max-width: 768px) {
  .page-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 16px;
  }
  
  .header-actions {
    width: 100%;
    flex-wrap: wrap;
  }
  
  .info-grid {
    grid-template-columns: 1fr;
  }
  
  .results-grid {
    grid-template-columns: 1fr;
  }
}

.operator-info {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.operator-name {
  font-weight: 500;
  color: #1a1a2e;
  font-size: 0.9rem;
}

.operator-role {
  font-size: 0.75rem;
  color: #6b7280;
  background: #f3f4f6;
  padding: 2px 6px;
  border-radius: 4px;
  display: inline-block;
  width: fit-content;
}
</style>
