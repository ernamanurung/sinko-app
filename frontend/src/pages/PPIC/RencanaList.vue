<template>
  <div class="rencana-list">
    <!-- Page Header -->
    <div class="page-header">
      <div class="header-content">
        <div class="header-title">
          <ClipboardList class="header-icon" />
          <div class="title-text">
            <h1>Modul PPIC</h1>
            <p>Kelola rencana produksi dan manajemen produk dengan workflow yang terstruktur</p>
          </div>
        </div>
        <div class="header-actions">
          <router-link to="/ppic/rencana/new" class="btn btn-primary">
            <Plus class="btn-icon" />
            Buat Rencana Baru
          </router-link>
        </div>
      </div>
    </div>

    <!-- Tab Navigation -->
    <div class="tab-navigation">
      <div class="tab-list">
        <router-link 
          to="/ppic/rencana" 
          class="tab-item"
          :class="{ active: $route.path.startsWith('/ppic/rencana') }"
        >
          <ClipboardList class="tab-icon" />
          <span>Rencana Produksi</span>
        </router-link>
        <router-link 
          v-if="isPPIC"
          to="/ppic/products" 
          class="tab-item"
          :class="{ active: $route.path.startsWith('/ppic/products') }"
        >
          <Package class="tab-icon" />
          <span>Manajemen Produk</span>
        </router-link>
      </div>
    </div>

    <!-- Filters -->
    <div class="filters-section">
      <div class="filters-header">
        <Filter class="filter-icon" />
        <h3>Filter & Pencarian</h3>
      </div>
      <div class="filters-grid">
        <div class="filter-group">
          <label>Status:</label>
          <select v-model="filters.status" @change="applyFilters">
            <option value="">Semua Status</option>
            <option value="draft">Draft</option>
            <option value="pending">Menunggu Persetujuan</option>
            <option value="approved">Disetujui</option>
            <option value="rejected">Ditolak</option>
            <option value="completed">Selesai</option>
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
              placeholder="Cari nomor rencana, produk..."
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
          <h3>Data Rencana Produksi</h3>
          <span class="count">({{ filteredRencana.length }} item)</span>
        </div>
        <div class="table-actions">
          <router-link to="/ppic/reports" class="btn btn-outline">
            <BarChart3 class="btn-icon" />
            Laporan PPIC
          </router-link>
          <button @click="loadRencanaList" class="btn btn-outline" :disabled="loading">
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
              <th>Nomor Rencana</th>
              <th>Produk</th>
              <th>Jumlah</th>
              <th>Tanggal Mulai</th>
              <th>Tanggal Selesai</th>
              <th>Status</th>
              <th>Dibuat Oleh</th>
              <th>Tanggal Dibuat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td colspan="10" class="loading-cell">
                <div class="loading-spinner">Memuat data...</div>
              </td>
            </tr>
            <tr v-else-if="filteredRencana.length === 0">
              <td colspan="10" class="empty-cell">
                <div class="empty-state">
                  <FileText class="empty-icon" />
                  <p>Tidak ada data rencana produksi</p>
                </div>
              </td>
            </tr>
            <tr v-else v-for="(rencana, index) in paginatedRencana" :key="rencana.id">
              <td class="number">{{ (currentPage - 1) * itemsPerPage + index + 1 }}</td>
              <td class="nomor">{{ rencana.plan_number }}</td>
              <td class="produk-info">
                <div class="produk-name">{{ rencana.product.name }}</div>
                <div class="produk-code">{{ rencana.product.code }}</div>
              </td>
              <td class="jumlah">{{ rencana.quantity.toLocaleString() }} {{ rencana.product.unit }}</td>
              <td class="tanggal">{{ formatDate(rencana.start_date) }}</td>
              <td class="tanggal">{{ formatDate(rencana.end_date) }}</td>
              <td class="status">
                <StatusBadge :status="rencana.status" />
              </td>
              <td class="user">{{ rencana.creator?.name || 'N/A' }}</td>
              <td class="tanggal">{{ formatDate(rencana.created_at) }}</td>
              <td class="actions">
                <div class="action-buttons">
                  <button @click="viewDetail(rencana.id)" class="btn btn-sm btn-outline" title="Lihat Detail">
                    <Eye class="btn-icon" />
                  </button>
                  <button 
                    v-if="canEdit(rencana)" 
                    @click="editRencana(rencana.id)" 
                    class="btn btn-sm btn-outline" 
                    title="Edit"
                  >
                    <Edit class="btn-icon" />
                  </button>
                  <button 
                    v-if="canSubmit(rencana)" 
                    @click="submitForApproval(rencana.id)" 
                    class="btn btn-sm btn-warning" 
                    title="Kirim untuk Persetujuan"
                  >
                    <Send class="btn-icon" />
                  </button>
                  <button 
                    v-if="canApprove(rencana)" 
                    @click="approveRencana(rencana.id)" 
                    class="btn btn-sm btn-success" 
                    title="Setujui"
                  >
                    <Check class="btn-icon" />
                  </button>
                  <button 
                    v-if="canReject(rencana)" 
                    @click="rejectRencana(rencana.id)" 
                    class="btn btn-sm btn-danger" 
                    title="Tolak"
                  >
                    <X class="btn-icon" />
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
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { 
  ClipboardList, 
  Plus, 
  Filter, 
  Search, 
  FileText, 
  Eye, 
  Edit, 
  Check, 
  X,
  RefreshCw,
  Send,
  Package,
  BarChart3
} from 'lucide-vue-next'
import { apiService } from '@/services/api'
import { useAuth } from '@/composables/useAuth'
import StatusBadge from '../../components/StatusBadge.vue'

const router = useRouter()
const { checkAuth, isManager, isPPIC } = useAuth()

// Data from database
const rencanaList = ref<any[]>([])

const filters = ref({
  status: '',
  startDate: '',
  endDate: '',
  search: ''
})

const currentPage = ref(1)
const itemsPerPage = ref(10)
const loading = ref(false)

const filteredRencana = computed(() => {
  let filtered = rencanaList.value

  // Filter by status
  if (filters.value.status) {
    filtered = filtered.filter(r => r.status === filters.value.status)
  }

  // Filter by date range
  if (filters.value.startDate) {
    filtered = filtered.filter(r => r.created_at >= filters.value.startDate)
  }
  if (filters.value.endDate) {
    filtered = filtered.filter(r => r.created_at <= filters.value.endDate)
  }

  // Filter by search
  if (filters.value.search) {
    const searchLower = filters.value.search.toLowerCase()
    filtered = filtered.filter(r => 
      r.plan_number.toLowerCase().includes(searchLower) ||
      r.product.name.toLowerCase().includes(searchLower) ||
      r.product.code.toLowerCase().includes(searchLower)
    )
  }

  return filtered
})

const paginatedRencana = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + itemsPerPage.value
  return filteredRencana.value.slice(start, end)
})

const totalPages = computed(() => {
  return Math.ceil(filteredRencana.value.length / itemsPerPage.value)
})

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString('id-ID')
}

const loadRencanaList = async () => {
  loading.value = true
  try {
    const response = await apiService.getProductionPlans()
    rencanaList.value = response.data
  } catch (error) {
    console.error('Error loading rencana list:', error)
    alert('Gagal memuat data rencana')
  } finally {
    loading.value = false
  }
}

const applyFilters = () => {
  currentPage.value = 1
  loadRencanaList()
}

const viewDetail = (id: number) => {
  router.push(`/ppic/rencana/${id}`)
}

const editRencana = (id: number) => {
  router.push(`/ppic/rencana/${id}/edit`)
}

const canEdit = (rencana: any) => {
  return ['draft', 'rejected'].includes(rencana.status)
}

const canSubmit = (rencana: any) => {
  return isPPIC.value && rencana.status === 'draft'
}

const canApprove = (rencana: any) => {
  return isManager.value && rencana.status === 'pending'
}

const canReject = (rencana: any) => {
  return isManager.value && rencana.status === 'pending'
}

const approveRencana = async (id: number) => {
  if (confirm('Apakah Anda yakin ingin menyetujui rencana ini?')) {
    try {
      await apiService.approveRejectProductionPlan(id.toString(), { action: 'approve' })
      alert('Rencana berhasil disetujui!')
      loadRencanaList()
    } catch (error: any) {
      console.error('Error approving rencana:', error)
      alert('Gagal menyetujui rencana')
    }
  }
}

const submitForApproval = async (id: number) => {
  if (confirm('Apakah Anda yakin ingin mengirim rencana ini untuk persetujuan?')) {
    try {
      await apiService.submitProductionPlanForApproval(id.toString())
      alert('Rencana berhasil dikirim untuk persetujuan!')
      loadRencanaList()
    } catch (error: any) {
      console.error('Error submitting rencana:', error)
      alert('Gagal mengirim rencana untuk persetujuan')
    }
  }
}

const rejectRencana = async (id: number) => {
  const reason = prompt('Alasan penolakan:')
  if (reason) {
    try {
      await apiService.approveRejectProductionPlan(id.toString(), { 
        action: 'reject', 
        rejection_reason: reason 
      })
      alert('Rencana berhasil ditolak!')
      loadRencanaList()
    } catch (error: any) {
      console.error('Error rejecting rencana:', error)
      alert('Gagal menolak rencana')
    }
  }
}

onMounted(() => {
  // Check authentication first
  if (!checkAuth()) {
    return
  }
  
  loadRencanaList()
})
</script>

<style scoped>
.rencana-list {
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

/* Tab Navigation */
.tab-navigation {
  background: white;
  border-radius: 12px;
  margin-bottom: 24px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  border: 1px solid rgba(0, 0, 0, 0.05);
  overflow: hidden;
}

.tab-list {
  display: flex;
  border-bottom: 1px solid #f0f0f0;
}

.tab-item {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 16px 24px;
  text-decoration: none;
  color: #666;
  font-weight: 500;
  font-size: 0.9rem;
  transition: all 0.2s ease;
  border-bottom: 3px solid transparent;
  background: white;
}

.tab-item:hover {
  color: #1a1a2e;
  background: #f8f9fa;
}

.tab-item.active {
  color: #1a1a2e;
  background: #f8f9fa;
  border-bottom-color: #1a1a2e;
  font-weight: 600;
}

.tab-icon {
  width: 16px;
  height: 16px;
}

.filters-section {
  background: white;
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 24px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  border: 1px solid rgba(0, 0, 0, 0.05);
}

.filters-header {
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

.filters-header h3 {
  margin: 0;
  color: #1a1a1a;
  font-size: 1.1rem;
  font-weight: 600;
}

.filters-grid {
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

.nomor {
  font-weight: 500;
  color: #1a1a2e;
}

.produk-info {
  min-width: 150px;
}

.produk-name {
  font-weight: 500;
  color: #1a1a1a;
}

.produk-code {
  font-size: 0.8rem;
  color: #666;
}

.jumlah {
  text-align: right;
  font-weight: 500;
}

.tanggal {
  color: #666;
}

.user {
  color: #666;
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

.btn-danger {
  background: linear-gradient(135deg, #d32f2f, #b71c1c);
  color: white;
}

.btn-danger:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(211, 47, 47, 0.4);
}

.btn-warning {
  background: linear-gradient(135deg, #f57c00, #e65100);
  color: white;
}

.btn-warning:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(245, 124, 0, 0.4);
}

.btn-sm {
  padding: 6px 12px;
  font-size: 0.8rem;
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
  .filters-grid {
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
</style>
