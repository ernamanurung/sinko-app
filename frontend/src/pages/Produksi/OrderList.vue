<template>
  <div class="order-list">
    <!-- Page Header -->
    <div class="page-header">
      <div class="header-content">
        <div class="header-title">
          <Factory class="header-icon" />
          <div class="title-text">
            <h1>Daftar Order Produksi</h1>
            <p>Kelola order produksi dan status dengan workflow yang terstruktur</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Filters -->
    <div class="filters-section">
      <div class="filter-header">
        <Filter class="filter-icon" />
        <h3>Filter & Pencarian</h3>
      </div>
      <div class="filter-grid">
        <div class="filter-group">
          <label>Status:</label>
          <select v-model="filters.status" @change="applyFilters">
            <option value="">Semua Status</option>
            <option value="waiting">Menunggu</option>
            <option value="in_progress">Sedang Dikerjakan</option>
            <option value="completed">Selesai</option>
            <option value="cancelled">Dibatalkan</option>
          </select>
        </div>
        <div class="filter-group">
          <label>Periode:</label>
          <div class="date-range">
            <input type="date" v-model="filters.startDate" @change="applyFilters">
            <span>s/d</span>
            <input type="date" v-model="filters.endDate" @change="applyFilters">
          </div>
        </div>
        <div class="filter-group search-group">
          <label>Pencarian:</label>
          <div class="search-input">
            <Search class="search-icon" />
            <input 
              type="text" 
              v-model="filters.search" 
              @input="applyFilters"
              placeholder="Cari nomor order, produk..."
            >
          </div>
        </div>
      </div>
    </div>

    <!-- Data Table -->
    <div class="table-section">
      <div class="table-header">
        <div class="table-title">
          <FileText class="table-icon" />
          <h3>Data Order Produksi</h3>
          <span class="count">({{ filteredOrders.length }} item)</span>
        </div>
        <div class="table-actions">
          <router-link to="/produksi/reports" class="btn btn-outline">
            <BarChart3 class="btn-icon" />
            Laporan Produksi
          </router-link>
          <button @click="loadOrderList" class="btn btn-outline" :disabled="loading">
            <RefreshCw class="btn-icon" :class="{ 'animate-spin': loading }" />
            Refresh
          </button>
        </div>
      </div>

      <div class="table-container">
        <table class="data-table">
          <thead>
            <tr>
              <th>No</th>
              <th>Nomor Order</th>
              <th>Produk</th>
              <th>Jumlah</th>
              <th>Tanggal Mulai</th>
              <th>Tanggal Selesai</th>
              <th>Status</th>
              <th>Progress</th>
              <th>Operator</th>
              <th>Tanggal Dibuat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td colspan="11" class="loading-cell">
                <div class="loading-spinner">Memuat data...</div>
              </td>
            </tr>
            <tr v-else-if="filteredOrders.length === 0">
              <td colspan="11" class="empty-cell">
                <div class="empty-state">
                  <FileText class="empty-icon" />
                  <p>Tidak ada data order produksi</p>
                </div>
              </td>
            </tr>
            <tr v-else v-for="(order, index) in paginatedOrders" :key="order.id">
              <td class="number">{{ (currentPage - 1) * itemsPerPage + index + 1 }}</td>
              <td class="order-number">{{ order.order_number }}</td>
              <td class="product-info">
                <div class="product-name">{{ order.product.name }}</div>
                <div class="product-code">{{ order.product.code }}</div>
              </td>
              <td class="quantity">{{ order.quantity.toLocaleString() }} {{ order.product.unit }}</td>
              <td class="tanggal">{{ formatDate(order.start_date) }}</td>
              <td class="tanggal">{{ formatDate(order.end_date) }}</td>
              <td class="status">
                <StatusBadge :status="order.status" />
              </td>
              <td class="progress">
                <div class="progress-bar">
                  <div class="progress-fill" :style="{ width: getProgress(order) + '%' }"></div>
                  <span class="progress-text">{{ getProgress(order) }}%</span>
                </div>
              </td>
              <td class="operator">
                <div v-if="order.production_results && order.production_results.length > 0" class="operator-info">
                  <div class="operator-name">{{ order.production_results[0].creator?.name || 'Unknown' }}</div>
                  <div class="operator-role">Operator</div>
                </div>
                <div v-else-if="order.assigned_user" class="operator-info">
                  <div class="operator-name">{{ order.assigned_user.name }}</div>
                  <div class="operator-role">Ditugaskan</div>
                </div>
                <div v-else class="operator-info">
                  <div class="operator-name">Belum ditugaskan</div>
                </div>
              </td>
              <td class="tanggal">{{ formatDate(order.created_at) }}</td>
              <td class="actions">
                <div class="action-buttons">
                  <button @click="viewDetail(order.id)" class="btn btn-sm btn-outline" title="Lihat Detail">
                    <Eye class="btn-icon" />
                  </button>
                  <button 
                    v-if="isProduksi && canStart(order)" 
                    @click="startOrder(order.id)" 
                    class="btn btn-sm btn-success" 
                    title="Mulai Produksi"
                  >
                    <Play class="btn-icon" />
                  </button>
                  <button 
                    v-if="isProduksi && canComplete(order)" 
                    @click="completeOrder(order.id)" 
                    class="btn btn-sm btn-primary" 
                    title="Selesai"
                  >
                    <Check class="btn-icon" />
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="pagination" v-if="totalPages > 1">
        <button 
          @click="currentPage = Math.max(1, currentPage - 1)" 
          :disabled="currentPage === 1"
          class="btn btn-outline"
        >
          Previous
        </button>
        <span class="page-info">
          Halaman {{ currentPage }} dari {{ totalPages }}
        </span>
        <button 
          @click="currentPage = Math.min(totalPages, currentPage + 1)" 
          :disabled="currentPage === totalPages"
          class="btn btn-outline"
        >
          Next
        </button>
      </div>
    </div>
    
    <!-- Complete Order Modal -->
    <CompleteOrderModal 
      :is-open="showCompleteModal"
      :order="selectedOrder"
      @close="showCompleteModal = false"
      @success="handleCompleteSuccess"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import StatusBadge from '../../components/StatusBadge.vue'
import { 
  Factory, 
  Filter, 
  Search, 
  FileText, 
  Eye, 
  Play, 
  Check, 
  RefreshCw,
  BarChart3
} from 'lucide-vue-next'
import { apiService } from '@/services/api'
import { useAuth } from '@/composables/useAuth'
import CompleteOrderModal from './CompleteOrderModal.vue'

const router = useRouter()
const { checkAuth, isProduksi, isManager } = useAuth()

// Data from database
const orderList = ref([])

const filters = ref({
  status: '',
  startDate: '',
  endDate: '',
  search: ''
})

const currentPage = ref(1)
const itemsPerPage = ref(10)
const loading = ref(false)

// Modal state
const showCompleteModal = ref(false)
const selectedOrder = ref(null)

const filteredOrders = computed(() => {
  let filtered = orderList.value

  // Filter by status
  if (filters.value.status) {
    filtered = filtered.filter(o => o.status === filters.value.status)
  }

  // Filter by date range
  if (filters.value.startDate) {
    filtered = filtered.filter(o => o.created_at >= filters.value.startDate)
  }
  if (filters.value.endDate) {
    filtered = filtered.filter(o => o.created_at <= filters.value.endDate)
  }

  // Filter by search
  if (filters.value.search) {
    const searchLower = filters.value.search.toLowerCase()
    filtered = filtered.filter(o => 
      o.order_number.toLowerCase().includes(searchLower) ||
      o.product.name.toLowerCase().includes(searchLower) ||
      o.product.code.toLowerCase().includes(searchLower)
    )
  }

  return filtered
})

const paginatedOrders = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + itemsPerPage.value
  return filteredOrders.value.slice(start, end)
})

const totalPages = computed(() => {
  return Math.ceil(filteredOrders.value.length / itemsPerPage.value)
})

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString('id-ID')
}

const getProgress = (order: any) => {
  if (order.status === 'completed') return 100
  if (order.status === 'in_progress') return 50 // Mock progress
  return 0
}

const loadOrderList = async () => {
  loading.value = true
  try {
    const response = await apiService.getProductionOrders()
    orderList.value = response.data
  } catch (error) {
    console.error('Error loading order list:', error)
    alert('Gagal memuat data order')
  } finally {
    loading.value = false
  }
}

const applyFilters = () => {
  currentPage.value = 1
  loadOrderList()
}

const viewDetail = (id: number) => {
  router.push(`/produksi/order/${id}`)
}

const canStart = (order: any) => {
  return order.status === 'waiting'
}

const canComplete = (order: any) => {
  return order.status === 'in_progress'
}

const startOrder = async (id: number) => {
  if (confirm('Apakah Anda yakin ingin memulai produksi order ini?')) {
    try {
      await apiService.startProductionOrder(id)
      alert('Order berhasil dimulai!')
      loadOrderList()
    } catch (error) {
      console.error('Error starting order:', error)
      alert('Gagal memulai order')
    }
  }
}

const completeOrder = async (id: number) => {
  const order = orderList.value.find(o => o.id === id)
  if (order) {
    selectedOrder.value = order
    showCompleteModal.value = true
  }
}

const handleCompleteSuccess = () => {
  loadOrderList()
  showCompleteModal.value = false
  selectedOrder.value = null
}

onMounted(() => {
  // Check authentication and role first
  if (!checkAuth() || (!isProduksi.value && !isManager.value)) {
    router.push('/login')
    return
  }
  
  loadOrderList()
})
</script>

<style scoped>
.order-list {
  padding: 16px;
  max-width: 1400px;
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

.filters-section {
  background: white;
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 24px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  border: 1px solid rgba(0, 0, 0, 0.05);
}

.filter-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 20px;
  padding-bottom: 16px;
  border-bottom: 1px solid #f0f0f0;
}

.filter-icon {
  width: 20px;
  height: 20px;
  color: #1a1a2e;
}

.filter-header h3 {
  margin: 0;
  color: #1a1a1a;
  font-size: 1.1rem;
  font-weight: 600;
}

.filter-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  align-items: end;
}

.filter-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.filter-group label {
  font-weight: 500;
  color: #1a1a1a;
  font-size: 0.9rem;
  margin-bottom: 4px;
}

.filter-group select,
.filter-group input {
  padding: 10px;
  border: 1px solid #e0e0e0;
  border-radius: 6px;
  font-size: 14px;
  height: 40px;
  box-sizing: border-box;
}

.date-range {
  display: flex;
  align-items: center;
  gap: 8px;
  height: 40px;
}

.date-range span {
  color: #666;
  font-size: 0.9rem;
}

.date-range input {
  flex: 1;
  min-width: 0;
}

.search-group {
  grid-column: 1 / -1;
}

.search-input {
  position: relative;
  height: 40px;
}

.search-icon {
  position: absolute;
  left: 12px;
  top: 50%;
  transform: translateY(-50%);
  width: 16px;
  height: 16px;
  color: #666;
  z-index: 1;
}

.search-input input {
  padding-left: 40px;
  width: 100%;
  height: 100%;
  box-sizing: border-box;
}

.table-section {
  background: white;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  border: 1px solid rgba(0, 0, 0, 0.05);
  overflow: hidden;
}

.table-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 24px;
  border-bottom: 1px solid #f0f0f0;
  background: #f8f9fa;
}

.table-title {
  display: flex;
  align-items: center;
  gap: 12px;
}

.table-icon {
  width: 20px;
  height: 20px;
  color: #1a1a2e;
}

.table-title h3 {
  margin: 0;
  color: #1a1a1a;
  font-size: 1.1rem;
  font-weight: 600;
}

.count {
  color: #666;
  font-size: 0.9rem;
  font-weight: normal;
}

.table-container {
  overflow-x: auto;
}

.data-table {
  width: 100%;
  border-collapse: collapse;
}

.data-table th {
  background: #f8f9fa;
  padding: 16px 12px;
  text-align: left;
  font-weight: 600;
  color: #1a1a1a;
  border-bottom: 1px solid #e0e0e0;
  font-size: 0.9rem;
}

.data-table td {
  padding: 16px 12px;
  border-bottom: 1px solid #f0f0f0;
  font-size: 0.9rem;
}

.data-table tr:hover {
  background: #f8f9fa;
}

.number {
  text-align: center;
  color: #666;
  width: 60px;
}

.order-number {
  font-weight: 500;
  color: #1a1a2e;
}

.product-info {
  min-width: 150px;
}

.product-name {
  font-weight: 500;
  color: #1a1a1a;
}

.product-code {
  font-size: 0.8rem;
  color: #666;
}

.quantity {
  text-align: right;
  font-weight: 500;
}

.tanggal {
  color: #666;
}

.operator {
  color: #666;
}

.progress {
  min-width: 120px;
}

.progress-bar {
  position: relative;
  background: #e0e0e0;
  border-radius: 10px;
  height: 20px;
  overflow: hidden;
}

.progress-fill {
  background: linear-gradient(90deg, #4caf50, #2e7d32);
  height: 100%;
  transition: width 0.3s ease;
}

.progress-text {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  font-size: 0.8rem;
  font-weight: 500;
  color: #1a1a1a;
}

.actions {
  width: 120px;
}

.action-buttons {
  display: flex;
  gap: 4px;
}

.loading-cell,
.empty-cell {
  text-align: center;
  padding: 40px;
}

.loading-spinner {
  color: #1a1a2e;
  font-weight: 500;
}

.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
  color: #666;
}

.empty-icon {
  width: 48px;
  height: 48px;
  color: #ccc;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 16px;
  padding: 20px;
  border-top: 1px solid #f0f0f0;
}

.page-info {
  color: #666;
  font-size: 0.9rem;
}

.btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 8px 16px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.2s ease;
  font-size: 0.9rem;
}

.btn-sm {
  padding: 6px 10px;
  font-size: 0.8rem;
}

.btn-primary {
  background: linear-gradient(135deg, #1a1a2e, #16213e);
  color: white;
}

.btn-primary:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(26, 26, 46, 0.4);
}

.btn-outline {
  background: transparent;
  color: #1a1a2e;
  border: 1px solid #e0e0e0;
}

.btn-outline:hover:not(:disabled) {
  background: #f8f9fa;
  border-color: #1a1a2e;
}

.btn-outline:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.btn-success {
  background: linear-gradient(135deg, #4caf50, #388e3c);
  color: white;
}

.btn-success:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(76, 175, 80, 0.4);
}

.btn-icon {
  width: 14px;
  height: 14px;
}

.animate-spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

@media (max-width: 768px) {
  .filter-grid {
    grid-template-columns: 1fr;
  }
  
  .header-content {
    flex-direction: column;
    align-items: flex-start;
    gap: 16px;
  }
  
  .table-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 16px;
  }
  
  .action-buttons {
    flex-direction: column;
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
