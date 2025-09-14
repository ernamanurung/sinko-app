<template>
  <div class="product-list">
    <!-- Page Header -->
    <div class="page-header">
      <div class="header-content">
        <div class="header-title">
          <Package class="header-icon" />
          <div class="title-text">
            <h1>Modul PPIC</h1>
            <p>Kelola rencana produksi dan manajemen produk dengan workflow yang terstruktur</p>
          </div>
        </div>
        <div class="header-actions">
          <router-link to="/ppic/products/new" class="btn btn-primary">
            <Plus class="btn-icon" />
            Tambah Produk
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
            <option value="active">Aktif</option>
            <option value="inactive">Tidak Aktif</option>
          </select>
        </div>
        <div class="filter-group">
          <label>Unit:</label>
          <select v-model="filters.unit" @change="applyFilters">
            <option value="">Semua Unit</option>
            <option value="pcs">Pcs</option>
            <option value="kg">Kg</option>
            <option value="m">Meter</option>
            <option value="liter">Liter</option>
          </select>
        </div>
        <div class="filter-group search-group">
          <label>Pencarian:</label>
          <div class="search-input">
            <Search class="search-icon" />
            <input 
              type="text" 
              v-model="filters.search" 
              @input="applyFilters"
              placeholder="Cari kode, nama produk..."
            >
          </div>
        </div>
      </div>
    </div>

    <!-- Data Table -->
    <div class="table-section">
      <div class="table-header">
        <div class="table-title">
          <Package class="table-icon" />
          <h3>Data Produk</h3>
          <span class="count">({{ filteredProducts.length }} item)</span>
        </div>
        <div class="table-actions">
          <button @click="loadProducts" class="btn btn-outline" :disabled="loading">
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
              <th>Kode Produk</th>
              <th>Nama Produk</th>
              <th>Deskripsi</th>
              <th>Unit</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Min Stok</th>
              <th>Status</th>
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
            <tr v-else-if="filteredProducts.length === 0">
              <td colspan="11" class="empty-cell">
                <div class="empty-state">
                  <Package class="empty-icon" />
                  <p>Tidak ada data produk</p>
                </div>
              </td>
            </tr>
            <tr v-else v-for="(product, index) in paginatedProducts" :key="product.id">
              <td class="number">{{ (currentPage - 1) * itemsPerPage + index + 1 }}</td>
              <td class="code">{{ product.code }}</td>
              <td class="name">{{ product.name }}</td>
              <td class="description">{{ product.description || '-' }}</td>
              <td class="unit">{{ product.unit }}</td>
              <td class="price">{{ formatCurrency(product.price) }}</td>
              <td class="stock">{{ product.stock.toLocaleString() }}</td>
              <td class="min-stock">{{ product.min_stock.toLocaleString() }}</td>
              <td class="status">
                <StatusBadge :status="product.is_active ? 'active' : 'inactive'" />
              </td>
              <td class="date">{{ formatDate(product.created_at) }}</td>
              <td class="actions">
                <div class="action-buttons">
                  <button @click="viewDetail(product.id)" class="btn btn-sm btn-outline" title="Lihat Detail">
                    <Eye class="btn-icon" />
                  </button>
                  <button 
                    @click="editProduct(product.id)" 
                    class="btn btn-sm btn-outline" 
                    title="Edit"
                  >
                    <Edit class="btn-icon" />
                  </button>
                  <button 
                    @click="toggleStatus(product)" 
                    :class="['btn', 'btn-sm', product.is_active ? 'btn-warning' : 'btn-success']"
                    :title="product.is_active ? 'Nonaktifkan' : 'Aktifkan'"
                  >
                    <component :is="product.is_active ? X : Check" class="btn-icon" />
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
  Package, 
  Plus, 
  Filter, 
  Search, 
  Eye, 
  Edit, 
  Check, 
  X,
  RefreshCw,
  ClipboardList
} from 'lucide-vue-next'
import { apiService } from '@/services/api'
import { useAuth } from '@/composables/useAuth'
import StatusBadge from '../../components/StatusBadge.vue'

const router = useRouter()
const { checkAuth, isPPIC } = useAuth()

// Data from database
const productList = ref([])

const filters = ref({
  status: '',
  unit: '',
  search: ''
})

const currentPage = ref(1)
const itemsPerPage = ref(10)
const loading = ref(false)

const filteredProducts = computed(() => {
  let filtered = productList.value

  // Filter by status
  if (filters.value.status) {
    if (filters.value.status === 'active') {
      filtered = filtered.filter(p => p.is_active)
    } else if (filters.value.status === 'inactive') {
      filtered = filtered.filter(p => !p.is_active)
    }
  }

  // Filter by unit
  if (filters.value.unit) {
    filtered = filtered.filter(p => p.unit === filters.value.unit)
  }

  // Filter by search
  if (filters.value.search) {
    const searchLower = filters.value.search.toLowerCase()
    filtered = filtered.filter(p => 
      p.code.toLowerCase().includes(searchLower) ||
      p.name.toLowerCase().includes(searchLower) ||
      (p.description && p.description.toLowerCase().includes(searchLower))
    )
  }

  return filtered
})

const paginatedProducts = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + itemsPerPage.value
  return filteredProducts.value.slice(start, end)
})

const totalPages = computed(() => {
  return Math.ceil(filteredProducts.value.length / itemsPerPage.value)
})

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString('id-ID')
}

const formatCurrency = (amount: number) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount)
}

const loadProducts = async () => {
  loading.value = true
  try {
    const response = await apiService.getProducts()
    productList.value = response.data
  } catch (error) {
    console.error('Error loading products:', error)
    alert('Gagal memuat data produk')
  } finally {
    loading.value = false
  }
}

const applyFilters = () => {
  currentPage.value = 1
}

const viewDetail = (id: number) => {
  router.push(`/ppic/products/${id}`)
}

const editProduct = (id: number) => {
  router.push(`/ppic/products/${id}/edit`)
}

const toggleStatus = async (product: any) => {
  const action = product.is_active ? 'nonaktifkan' : 'aktifkan'
  if (confirm(`Apakah Anda yakin ingin ${action} produk "${product.name}"?`)) {
    try {
      await apiService.updateProduct(product.id, {
        ...product,
        is_active: !product.is_active
      })
      alert(`Produk berhasil ${action}!`)
      loadProducts()
    } catch (error) {
      console.error('Error updating product:', error)
      alert('Gagal mengupdate status produk')
    }
  }
}

onMounted(() => {
  // Check authentication first
  if (!checkAuth()) {
    return
  }
  
  loadProducts()
})
</script>

<style scoped>
.product-list {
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

.code {
  font-weight: 500;
  color: #1a1a2e;
  font-family: monospace;
}

.name {
  font-weight: 500;
  color: #1a1a1a;
  min-width: 150px;
}

.description {
  color: #666;
  max-width: 200px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.unit {
  text-align: center;
  color: #666;
  width: 80px;
}

.price {
  text-align: right;
  font-weight: 500;
  color: #1a1a1a;
}

.stock, .min-stock {
  text-align: right;
  font-weight: 500;
}

.date {
  color: #666;
  white-space: nowrap;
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
