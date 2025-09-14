<template>
  <div v-if="isOpen" class="modal-overlay" @click="closeModal">
    <div class="modal-content" @click.stop>
      <div class="modal-header">
        <h3>Lengkapi Hasil Produksi</h3>
        <button @click="closeModal" class="close-btn">
          <X class="close-icon" />
        </button>
      </div>
      
      <div class="modal-body">
        <div class="order-info">
          <h4>{{ order?.order_number }}</h4>
          <p>Produk: {{ order?.product?.name }}</p>
          <p>Target: {{ order?.quantity }} {{ order?.product?.unit }}</p>
        </div>
        
        <form @submit.prevent="submitForm" class="complete-form">
          <div class="form-group">
            <label for="actual_quantity">Jumlah Produksi Aktual *</label>
            <input
              id="actual_quantity"
              v-model="form.actual_quantity"
              type="number"
              min="0"
              required
              placeholder="Masukkan jumlah yang diproduksi"
            >
          </div>
          
          <div class="form-group">
            <label for="rejected_quantity">Jumlah Reject (NG) *</label>
            <input
              id="rejected_quantity"
              v-model="form.rejected_quantity"
              type="number"
              min="0"
              required
              placeholder="Masukkan jumlah reject"
            >
          </div>
          
          <div class="form-group">
            <label for="good_quantity">Jumlah yang Baik *</label>
            <input
              id="good_quantity"
              v-model="form.good_quantity"
              type="number"
              min="0"
              required
              placeholder="Masukkan jumlah yang baik"
            >
          </div>
          
          <div class="form-group">
            <label for="notes">Catatan</label>
            <textarea
              id="notes"
              v-model="form.notes"
              rows="3"
              placeholder="Catatan tambahan (opsional)"
            ></textarea>
          </div>

          <!-- Validation Error Display -->
          <div v-if="validationError" class="validation-error">
            <div class="error-icon">⚠️</div>
            <div class="error-message">{{ validationError }}</div>
          </div>

          <!-- Quantity Summary -->
          <div class="quantity-summary">
            <div class="summary-item">
              <span class="label">Jumlah Aktual:</span>
              <span class="value">{{ form.actual_quantity }}</span>
            </div>
            <div class="summary-item">
              <span class="label">Jumlah Reject:</span>
              <span class="value">{{ form.rejected_quantity }}</span>
            </div>
            <div class="summary-item">
              <span class="label">Jumlah Baik:</span>
              <span class="value">{{ form.good_quantity }}</span>
            </div>
            <div class="summary-item total">
              <span class="label">Total (Reject + Baik):</span>
              <span class="value" :class="{ 'error': totalQuantity !== form.actual_quantity }">
                {{ totalQuantity }}
              </span>
            </div>
          </div>
          
          <div class="form-actions">
            <button type="button" @click="closeModal" class="btn btn-outline">
              Batal
            </button>
            <button type="submit" class="btn btn-primary" :disabled="loading">
              <Loader2 v-if="loading" class="btn-icon animate-spin" />
              Selesaikan Produksi
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { X, Loader2 } from 'lucide-vue-next'
import { apiService } from '@/services/api'

interface Props {
  isOpen: boolean
  order: any
}

interface Emits {
  (e: 'close'): void
  (e: 'success'): void
}

const props = defineProps<Props>()
const emit = defineEmits<Emits>()

const loading = ref(false)

const form = ref({
  actual_quantity: 0,
  rejected_quantity: 0,
  good_quantity: 0,
  notes: ''
})

const validationError = ref('')

const isFormValid = computed(() => {
  return form.value.actual_quantity > 0 && 
         form.value.rejected_quantity >= 0 && 
         form.value.good_quantity > 0 &&
         form.value.actual_quantity === form.value.rejected_quantity + form.value.good_quantity
})

const totalQuantity = computed(() => {
  return form.value.rejected_quantity + form.value.good_quantity
})

const quantityDifference = computed(() => {
  return form.value.actual_quantity - totalQuantity.value
})

// Reset form when modal opens
watch(() => props.isOpen, (isOpen) => {
  if (isOpen && props.order) {
    form.value = {
      actual_quantity: props.order.quantity,
      rejected_quantity: 0,
      good_quantity: props.order.quantity,
      notes: ''
    }
    validationError.value = ''
  }
})

// Watch for validation errors
watch([() => form.value.actual_quantity, () => form.value.rejected_quantity, () => form.value.good_quantity], () => {
  validationError.value = ''
  if (form.value.actual_quantity > 0 && form.value.rejected_quantity >= 0 && form.value.good_quantity >= 0) {
    if (totalQuantity.value !== form.value.actual_quantity) {
      validationError.value = `Jumlah reject + jumlah baik (${totalQuantity.value}) tidak sama dengan jumlah aktual (${form.value.actual_quantity}). Selisih: ${quantityDifference.value}`
    }
  }
})

const closeModal = () => {
  emit('close')
}

const submitForm = async () => {
  if (!isFormValid.value) {
    validationError.value = 'Jumlah aktual harus sama dengan jumlah reject + jumlah baik'
    return
  }

  loading.value = true
  validationError.value = ''
  
  try {
    await apiService.completeProductionOrder(props.order.id, {
      actual_quantity: form.value.actual_quantity,
      rejected_quantity: form.value.rejected_quantity,
      good_quantity: form.value.good_quantity,
      notes: form.value.notes
    })
    
    alert('Produksi berhasil diselesaikan!')
    emit('success')
    closeModal()
  } catch (error: any) {
    console.error('Error completing order:', error)
    
    if (error.response?.status === 422 && error.response?.data?.error) {
      validationError.value = error.response.data.error
    } else {
      alert('Gagal menyelesaikan produksi: ' + (error.response?.data?.message || error.message))
    }
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.modal-overlay {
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

.modal-content {
  background: white;
  border-radius: 12px;
  width: 90%;
  max-width: 500px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
}

.modal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 20px 24px;
  border-bottom: 1px solid #e5e7eb;
}

.modal-header h3 {
  margin: 0;
  font-size: 1.25rem;
  font-weight: 600;
  color: #1a1a1a;
}

.close-btn {
  background: none;
  border: none;
  padding: 8px;
  border-radius: 6px;
  cursor: pointer;
  color: #6b7280;
  transition: all 0.2s;
}

.close-btn:hover {
  background: #f3f4f6;
  color: #374151;
}

.close-icon {
  width: 20px;
  height: 20px;
}

.modal-body {
  padding: 24px;
}

.order-info {
  background: #f8f9fa;
  padding: 16px;
  border-radius: 8px;
  margin-bottom: 24px;
}

.order-info h4 {
  margin: 0 0 8px 0;
  font-size: 1.1rem;
  font-weight: 600;
  color: #1a1a1a;
}

.order-info p {
  margin: 4px 0;
  color: #6b7280;
  font-size: 0.9rem;
}

.complete-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.form-group label {
  font-weight: 500;
  color: #374151;
  font-size: 0.9rem;
}

.form-group input,
.form-group textarea {
  padding: 12px;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  font-size: 0.9rem;
  transition: border-color 0.2s;
}

.form-group input:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-actions {
  display: flex;
  gap: 12px;
  justify-content: flex-end;
  margin-top: 8px;
}

.btn {
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 500;
  font-size: 0.9rem;
  cursor: pointer;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  gap: 8px;
  border: none;
}

.btn-outline {
  background: white;
  color: #6b7280;
  border: 1px solid #d1d5db;
}

.btn-outline:hover {
  background: #f9fafb;
  color: #374151;
}

.btn-primary {
  background: #3b82f6;
  color: white;
}

.btn-primary:hover:not(:disabled) {
  background: #2563eb;
}

.btn-primary:disabled {
  background: #9ca3af;
  cursor: not-allowed;
}

.btn-icon {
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

.validation-error {
  background: #fef2f2;
  border: 1px solid #fecaca;
  border-radius: 8px;
  padding: 12px;
  display: flex;
  align-items: flex-start;
  gap: 8px;
  margin-bottom: 16px;
}

.error-icon {
  font-size: 16px;
  flex-shrink: 0;
  margin-top: 2px;
}

.error-message {
  color: #dc2626;
  font-size: 0.9rem;
  line-height: 1.4;
}

.quantity-summary {
  background: #f8f9fa;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 16px;
  margin-bottom: 16px;
}

.summary-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 4px 0;
  border-bottom: 1px solid #e5e7eb;
}

.summary-item:last-child {
  border-bottom: none;
  font-weight: 600;
  margin-top: 8px;
  padding-top: 8px;
  border-top: 2px solid #e5e7eb;
}

.summary-item.total .value.error {
  color: #dc2626;
  font-weight: 700;
}

.label {
  color: #6b7280;
  font-size: 0.9rem;
}

.value {
  color: #1a1a1a;
  font-weight: 500;
}
</style>

