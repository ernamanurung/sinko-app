<template>
  <div class="product-form">
    <!-- Page Header -->
    <div class="page-header">
      <div class="header-content">
        <div class="header-title">
          <component :is="isEdit ? Edit : Plus" class="header-icon" />
          <div class="title-text">
            <h1>{{ isEdit ? 'Edit Produk' : 'Tambah Produk Baru' }}</h1>
            <p>{{ isEdit ? 'Ubah detail produk yang sudah ada' : 'Tambahkan produk baru untuk perencanaan produksi' }}</p>
          </div>
        </div>
        <div class="header-actions">
          <router-link to="/ppic/products" class="btn btn-outline">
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
            <Package class="section-icon" />
            <h3>Informasi Dasar</h3>
          </div>
          
          <div class="form-group">
            <label for="code">Kode Produk *</label>
            <input 
              type="text" 
              id="code" 
              v-model="form.code" 
              required
              placeholder="Contoh: PRD001"
              :disabled="isEdit"
            >
            <small v-if="!isEdit">Kode produk harus unik dan tidak dapat diubah setelah dibuat</small>
          </div>

          <div class="form-group">
            <label for="name">Nama Produk *</label>
            <input 
              type="text" 
              id="name" 
              v-model="form.name" 
              required
              placeholder="Masukkan nama produk"
            >
          </div>

          <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea 
              id="description" 
              v-model="form.description" 
              rows="3"
              placeholder="Deskripsi produk (opsional)"
            ></textarea>
          </div>

          <div class="form-group">
            <label for="unit">Unit *</label>
            <select id="unit" v-model="form.unit" required>
              <option value="">Pilih Unit</option>
              <option value="pcs">Pcs (Pieces)</option>
              <option value="kg">Kg (Kilogram)</option>
              <option value="g">G (Gram)</option>
              <option value="m">M (Meter)</option>
              <option value="cm">Cm (Centimeter)</option>
              <option value="liter">Liter</option>
              <option value="ml">Ml (Mililiter)</option>
              <option value="box">Box</option>
              <option value="set">Set</option>
              <option value="pack">Pack</option>
            </select>
          </div>
        </div>

        <!-- Pricing & Stock Information -->
        <div class="form-section">
          <div class="section-header">
            <DollarSign class="section-icon" />
            <h3>Harga & Stok</h3>
          </div>

          <div class="form-group">
            <label for="price">Harga Satuan *</label>
            <div class="input-group">
              <span class="input-prefix">Rp</span>
              <input 
                type="number" 
                id="price" 
                v-model.number="form.price" 
                required
                min="0"
                step="0.01"
                placeholder="0"
              >
            </div>
            <small>Harga per unit dalam Rupiah</small>
          </div>

          <div class="form-group">
            <label for="stock">Stok Awal *</label>
            <input 
              type="number" 
              id="stock" 
              v-model.number="form.stock" 
              required
              min="0"
              placeholder="0"
            >
            <small>Jumlah stok awal produk</small>
          </div>

          <div class="form-group">
            <label for="min_stock">Stok Minimum *</label>
            <input 
              type="number" 
              id="min_stock" 
              v-model.number="form.min_stock" 
              required
              min="0"
              placeholder="0"
            >
            <small>Batas minimum stok untuk peringatan</small>
          </div>

          <div class="form-group">
            <label class="checkbox-label">
              <input 
                type="checkbox" 
                v-model="form.is_active"
              >
              <span class="checkmark"></span>
              Produk Aktif
            </label>
            <small>Produk aktif dapat digunakan dalam perencanaan produksi</small>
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
          {{ loading ? 'Menyimpan...' : (isEdit ? 'Update Produk' : 'Tambah Produk') }}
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
import { ref, computed, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { 
  Edit, 
  Plus, 
  ArrowLeft, 
  Package, 
  DollarSign, 
  RotateCcw, 
  Save, 
  Loader2,
  ClipboardList
} from 'lucide-vue-next'
import { apiService } from '@/services/api'
import { useAuth } from '@/composables/useAuth'

const router = useRouter()
const route = useRoute()
const { checkAuth, isPPIC } = useAuth()

const isEdit = computed(() => route.name === 'ProductEdit')
const productId = computed(() => route.params.id)

const form = ref({
  code: '',
  name: '',
  description: '',
  unit: '',
  price: null,
  stock: null,
  min_stock: null,
  is_active: true
})

const loading = ref(false)

const isFormValid = computed(() => {
  return form.value.code && 
         form.value.name && 
         form.value.unit &&
         form.value.price !== null &&
         form.value.stock !== null &&
         form.value.min_stock !== null
})

const resetForm = () => {
  if (confirm('Apakah Anda yakin ingin mereset form?')) {
    form.value = {
      code: '',
      name: '',
      description: '',
      unit: '',
      price: null,
      stock: null,
      min_stock: null,
      is_active: true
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
      code: form.value.code,
      name: form.value.name,
      description: form.value.description,
      unit: form.value.unit,
      price: form.value.price,
      stock: form.value.stock,
      min_stock: form.value.min_stock,
      is_active: form.value.is_active
    }

    console.log('Sending payload:', payload)

    if (isEdit.value) {
      console.log('Updating product:', productId.value)
      await apiService.updateProduct(productId.value, payload)
      alert('Produk berhasil diupdate!')
    } else {
      console.log('Creating product')
      const response = await apiService.createProduct(payload)
      console.log('Create response:', response)
      alert('Produk berhasil ditambahkan!')
    }
    
    router.push('/ppic/products')
  } catch (error) {
    console.error('Error submitting form:', error)
    console.error('Error details:', error.response?.data)
    
    if (error.response?.status === 401) {
      alert('Session expired. Silakan login kembali')
      router.push('/login')
    } else if (error.response?.status === 422) {
      // Validation errors
      const errors = error.response.data.errors
      let errorMessage = 'Terjadi kesalahan validasi:\n'
      Object.keys(errors).forEach(key => {
        errorMessage += `- ${errors[key].join(', ')}\n`
      })
      alert(errorMessage)
    } else {
      alert('Terjadi kesalahan saat menyimpan data: ' + (error.response?.data?.message || error.message))
    }
  } finally {
    loading.value = false
  }
}

const loadProductData = async () => {
  if (isEdit.value && productId.value) {
    loading.value = true
    try {
      const response = await apiService.getProduct(productId.value)
      const data = response.data
      
      form.value = {
        code: data.code,
        name: data.name,
        description: data.description || '',
        unit: data.unit,
        price: data.price,
        stock: data.stock,
        min_stock: data.min_stock,
        is_active: data.is_active
      }
    } catch (error) {
      console.error('Error loading product data:', error)
      alert('Gagal memuat data produk')
    } finally {
      loading.value = false
    }
  }
}

onMounted(() => {
  // Check authentication first
  if (!checkAuth()) {
    return
  }
  
  loadProductData()
})
</script>

<style scoped>
.product-form {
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
  padding: 24px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  border: 1px solid rgba(0, 0, 0, 0.05);
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 32px;
  margin-bottom: 32px;
}

.form-section {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.section-header {
  display: flex;
  align-items: center;
  gap: 12px;
  padding-bottom: 16px;
  border-bottom: 1px solid #f0f0f0;
  margin-bottom: 8px;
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
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.form-group label {
  font-weight: 500;
  color: #1a1a1a;
  font-size: 0.9rem;
}

.form-group input,
.form-group select,
.form-group textarea {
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
  box-shadow: 0 0 0 3px rgba(26, 26, 46, 0.1);
}

.form-group input:disabled {
  background-color: #f5f5f5;
  color: #666;
  cursor: not-allowed;
}

.input-group {
  position: relative;
  display: flex;
  align-items: center;
}

.input-prefix {
  position: absolute;
  left: 12px;
  color: #666;
  font-weight: 500;
  z-index: 1;
}

.input-group input {
  padding-left: 40px;
  width: 100%;
}

.checkbox-label {
  display: flex;
  align-items: center;
  gap: 12px;
  cursor: pointer;
  font-weight: 500;
  color: #1a1a1a;
  font-size: 0.9rem;
}

.checkbox-label input[type="checkbox"] {
  display: none;
}

.checkmark {
  width: 20px;
  height: 20px;
  border: 2px solid #e0e0e0;
  border-radius: 4px;
  position: relative;
  transition: all 0.2s ease;
}

.checkbox-label input[type="checkbox"]:checked + .checkmark {
  background-color: #1a1a2e;
  border-color: #1a1a2e;
}

.checkbox-label input[type="checkbox"]:checked + .checkmark::after {
  content: '';
  position: absolute;
  left: 6px;
  top: 2px;
  width: 6px;
  height: 10px;
  border: solid white;
  border-width: 0 2px 2px 0;
  transform: rotate(45deg);
}

.form-group small {
  color: #666;
  font-size: 0.8rem;
  margin-top: 4px;
}

.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 16px;
  padding-top: 24px;
  border-top: 1px solid #f0f0f0;
}

.btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 24px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.2s ease;
  font-size: 0.9rem;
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
  opacity: 0.6;
  cursor: not-allowed;
  transform: none;
  box-shadow: none;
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

.btn-icon {
  width: 16px;
  height: 16px;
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
  padding: 24px 32px;
  border-radius: 8px;
  color: #1a1a2e;
  font-weight: 500;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

@media (max-width: 768px) {
  .form-grid {
    grid-template-columns: 1fr;
    gap: 24px;
  }
  
  .header-content {
    flex-direction: column;
    align-items: flex-start;
    gap: 16px;
  }
  
  .form-actions {
    flex-direction: column;
  }
}
</style>
