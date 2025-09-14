<template>
  <div class="rencana-form">
    <!-- Page Header -->
    <div class="page-header">
      <div class="header-content">
        <div class="header-title">
          <component :is="isEdit ? Edit : Plus" class="header-icon" />
          <div class="title-text">
            <h1>{{ isEdit ? 'Edit Rencana Produksi' : 'Buat Rencana Produksi Baru' }}</h1>
            <p>{{ isEdit ? 'Ubah detail rencana produksi yang sudah ada' : 'Buat rencana produksi baru untuk produk dengan workflow yang terstruktur' }}</p>
          </div>
        </div>
        <div class="header-actions">
          <router-link to="/ppic/rencana" class="btn btn-outline">
            <ArrowLeft class="btn-icon" />
            Kembali ke Daftar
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

    <form @submit.prevent="submitForm" class="form-container">
      <div class="form-grid">
        <!-- Basic Information -->
        <div class="form-section">
          <div class="section-header">
            <ClipboardList class="section-icon" />
            <h3>Informasi Dasar</h3>
          </div>
          <div class="form-group">
            <label for="produk">Produk *</label>
            <select id="produk" v-model="form.product_id" required>
              <option value="">Pilih Produk</option>
              <option v-for="produk in produkList" :key="produk.id" :value="produk.id">
                {{ produk.nama }} ({{ produk.kode }})
              </option>
            </select>
          </div>

          <div class="form-group">
            <label for="jumlah">Jumlah Produksi *</label>
            <div class="input-group">
              <input 
                type="number" 
                id="jumlah" 
                v-model.number="form.quantity" 
                required
                min="1"
                placeholder="Masukkan jumlah"
              >
              <span class="input-suffix">{{ (selectedProduk as any)?.unit || 'pcs' }}</span>
            </div>
          </div>

          <div class="form-group">
            <label for="startDate">Tanggal Mulai *</label>
            <input 
              type="date" 
              id="startDate" 
              v-model="form.start_date" 
              required
              :min="minDate"
            >
            <small>Tanggal mulai produksi</small>
          </div>

          <div class="form-group">
            <label for="endDate">Tanggal Selesai *</label>
            <input 
              type="date" 
              id="endDate" 
              v-model="form.end_date" 
              required
              :min="form.start_date || minDate"
            >
            <small>Target selesai produksi</small>
          </div>
        </div>

        <!-- Production Details -->
        <div class="form-section">
          <div class="section-header">
            <Factory class="section-icon" />
            <h3>Detail Produksi</h3>
          </div>
          
          <div class="form-group">
            <label for="catatan">Catatan</label>
            <textarea 
              id="catatan" 
              v-model="form.notes" 
              rows="4"
              placeholder="Catatan tambahan untuk rencana produksi..."
            ></textarea>
          </div>
        </div>


        <!-- Preview Section -->
        <div class="form-section preview-section">
          <div class="section-header">
            <Eye class="section-icon" />
            <h3>Preview</h3>
          </div>
          <div class="preview-card">
            <div class="preview-item">
              <span class="label">Produk:</span>
              <span class="value">{{ selectedProduk?.nama || 'Belum dipilih' }}</span>
            </div>
            <div class="preview-item">
              <span class="label">Jumlah:</span>
              <span class="value">{{ form.quantity ? (form.quantity as number).toLocaleString() : '0' }} {{ (selectedProduk as any)?.unit || 'pcs' }}</span>
            </div>
            <div class="preview-item">
              <span class="label">Tanggal Mulai:</span>
              <span class="value">{{ formatDate(form.start_date) || 'Belum dipilih' }}</span>
            </div>
            <div class="preview-item">
              <span class="label">Tanggal Selesai:</span>
              <span class="value">{{ formatDate(form.end_date) || 'Belum dipilih' }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Actions -->
      <div class="form-actions">
        <button type="button" @click="resetForm" class="btn btn-outline">
          <RotateCcw class="btn-icon" />
          Reset
        </button>
        <button type="submit" :disabled="loading || !isFormValid" class="btn btn-primary">
          <component :is="loading ? Loader2 : Save" class="btn-icon" />
          {{ loading ? 'Menyimpan...' : (isEdit ? 'Update Rencana' : 'Buat Rencana') }}
        </button>
      </div>
    </form>

    <!-- Loading Overlay -->
    <div v-if="loading" class="loading-overlay">
      <div class="loading-spinner">{{ loading ? 'Menyimpan...' : 'Loading...' }}</div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { 
  Edit, 
  Plus, 
  ArrowLeft, 
  ClipboardList, 
  Factory, 
  Package, 
  Eye, 
  X, 
  RotateCcw, 
  Save, 
  Loader2 
} from 'lucide-vue-next'
import { apiService } from '@/services/api'
import { useAuth } from '@/composables/useAuth'

const router = useRouter()
const route = useRoute()
const { checkAuth, isAuthenticated, isPPIC } = useAuth()

const isEdit = computed(() => route.name === 'RencanaEdit')
const rencanaId = computed(() => route.params.id)

// Data from database
const produkList = ref<any[]>([])
const materialList = ref<any[]>([])

const form = ref({
  plan_number: '',
  product_id: '',
  quantity: null,
  start_date: '',
  end_date: '',
  notes: '',
  materials: [
    { materialId: '', jumlah: null }
  ]
})

const loading = ref(false)

const selectedProduk = computed(() => {
  return produkList.value.find(p => p.id == form.value.product_id)
})

const minDate = computed(() => {
  return new Date().toISOString().split('T')[0]
})

const isFormValid = computed(() => {
  return form.value.product_id && 
         form.value.quantity && 
         form.value.start_date &&
         form.value.end_date
})

const formatDate = (dateString: string) => {
  if (!dateString) return ''
  return new Date(dateString).toLocaleDateString('id-ID')
}


const resetForm = () => {
  if (confirm('Apakah Anda yakin ingin mereset form?')) {
    form.value = {
      plan_number: '',
      product_id: '',
      quantity: null,
      start_date: '',
      end_date: '',
      notes: '',
      materials: [{ materialId: '', jumlah: null }]
    }
  }
}

const submitForm = async () => {
  console.log('Form validation:', isFormValid.value)
  console.log('Form data:', form.value)
  
  if (!isFormValid.value) {
    alert('Mohon lengkapi semua field yang wajib diisi')
    return
  }

  // Check authentication
  if (!checkAuth()) {
    return
  }

  loading.value = true
  try {
    const payload = {
      product_id: form.value.product_id,
      quantity: form.value.quantity,
      start_date: form.value.start_date,
      end_date: form.value.end_date,
      notes: form.value.notes
    }

    console.log('Sending payload:', payload)

    if (isEdit.value) {
      console.log('Updating production plan:', rencanaId.value)
      await apiService.updateProductionPlan(rencanaId.value as string, payload)
      alert('Rencana berhasil diupdate!')
    } else {
      console.log('Creating production plan')
      const response = await apiService.createProductionPlan(payload)
      console.log('Create response:', response)
      alert('Rencana berhasil dibuat!')
    }
    
    router.push('/ppic/rencana')
  } catch (error: any) {
    console.error('Error submitting form:', error)
    console.error('Error details:', error.response?.data)
    
    if (error.response?.status === 401) {
      alert('Session expired. Silakan login kembali')
      router.push('/login')
    } else {
      alert('Terjadi kesalahan saat menyimpan data: ' + (error.response?.data?.message || error.message))
    }
  } finally {
    loading.value = false
  }
}


const loadRencanaData = async () => {
  if (isEdit.value && rencanaId.value) {
    loading.value = true
    try {
      const response = await apiService.getProductionPlan(rencanaId.value as string)
      const data = response.data
      
      form.value = {
        plan_number: data.plan_number,
        product_id: data.product_id,
        quantity: data.quantity,
        start_date: data.start_date,
        end_date: data.end_date,
        notes: data.notes || '',
        materials: [{ materialId: '', jumlah: null }]
      }
    } catch (error: any) {
      console.error('Error loading rencana data:', error)
      alert('Gagal memuat data rencana')
    } finally {
      loading.value = false
    }
  }
}

// Load data from database
const loadProducts = async () => {
  try {
    console.log('Loading products...')
    const response = await apiService.getProducts()
    console.log('Products response:', response)
    produkList.value = response.data.map((product: any) => ({
      id: product.id,
      nama: product.name,
      kode: product.code,
      unit: product.unit
    }))
  } catch (error: any) {
    console.error('Error loading products:', error)
    console.error('Error details:', error.response?.data)
    alert('Gagal memuat data produk: ' + (error.response?.data?.message || error.message))
  }
}

onMounted(() => {
  // Check authentication first
  if (!checkAuth()) {
    return
  }
  
  loadProducts()
  loadRencanaData()
})
</script>

<style scoped>
.rencana-form {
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

.form-container {
  background: white;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  border: 1px solid rgba(0, 0, 0, 0.05);
  overflow: hidden;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 0;
}

.form-section {
  padding: 24px;
  border-bottom: 1px solid #f0f0f0;
}

.form-section:last-child {
  border-bottom: none;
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

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 500;
  color: #1a1a1a;
}

.form-group input,
.form-group select,
.form-group textarea {
  width: 100%;
  padding: 12px;
  border: 1px solid #e0e0e0;
  border-radius: 6px;
  font-size: 14px;
  transition: border-color 0.2s ease;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #1a1a2e;
}

.form-group small {
  display: block;
  margin-top: 4px;
  color: #666;
  font-size: 0.8rem;
}

.input-group {
  display: flex;
  align-items: center;
}

.input-group input {
  border-top-right-radius: 0;
  border-bottom-right-radius: 0;
  border-right: none;
}

.input-suffix {
  padding: 12px;
  background: #f8f9fa;
  border: 1px solid #ddd;
  border-left: none;
  border-top-right-radius: 6px;
  border-bottom-right-radius: 6px;
  color: #666;
  font-size: 0.8rem;
}

.material-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.material-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 16px;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  background: #f8f9fa;
  transition: all 0.2s ease;
}

.material-item:hover {
  background: #f0f0f0;
  border-color: #1a1a2e;
}

.material-info {
  display: flex;
  align-items: center;
  gap: 12px;
  flex: 1;
}

.material-info select,
.material-info input {
  flex: 1;
  background: white;
}

.material-info .unit {
  color: #666;
  font-size: 0.8rem;
  min-width: 40px;
  font-weight: 500;
}

.preview-section {
  background: #f8f9fa;
}

.preview-card {
  background: white;
  border-radius: 8px;
  padding: 20px;
  border: 1px solid #e0e0e0;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.preview-item {
  display: flex;
  justify-content: space-between;
  margin-bottom: 8px;
}

.preview-item:last-child {
  margin-bottom: 0;
}

.preview-item .label {
  font-weight: 500;
  color: #666;
}

.preview-item .value {
  color: #1a1a1a;
}

.form-actions {
  padding: 24px;
  background: #f8f9fa;
  display: flex;
  justify-content: flex-end;
  gap: 12px;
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

.btn-primary:disabled {
  background: #6c757d;
  cursor: not-allowed;
  transform: none;
  box-shadow: none;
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

.btn-danger {
  background: linear-gradient(135deg, #d32f2f, #b71c1c);
  color: white;
}

.btn-danger:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(211, 47, 47, 0.4);
}

.btn-icon {
  width: 14px;
  height: 14px;
}

.loading-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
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
  .form-grid {
    grid-template-columns: 1fr;
  }
  
  .page-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 16px;
  }
  
  .form-actions {
    flex-direction: column;
  }
}
</style>
