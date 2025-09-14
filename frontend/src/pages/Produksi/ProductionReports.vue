<template>
  <div class="production-reports">
    <!-- Page Header -->
    <div class="page-header">
      <div class="header-content">
        <div class="header-title">
          <BarChart3 class="header-icon" />
          <div class="title-text">
            <h1>Laporan Hasil Produksi</h1>
            <p>Cetak laporan produksi per order atau periodik dengan detail lengkap</p>
          </div>
        </div>
        <div class="header-actions">
          <button @click="generateReport" class="btn btn-primary" :disabled="loading">
            <FileText class="btn-icon" />
            Generate Laporan
          </button>
          <button @click="printReport" class="btn btn-outline" :disabled="!reportData">
            <Printer class="btn-icon" />
            Cetak Laporan
          </button>
          <button @click="downloadPDF" class="btn btn-outline" :disabled="!reportData">
            <Download class="btn-icon" />
            Download PDF
          </button>
          <button @click="downloadExcel" class="btn btn-outline" :disabled="!reportData">
            <FileSpreadsheet class="btn-icon" />
            Download Excel
          </button>
        </div>
      </div>
    </div>

    <!-- Report Configuration -->
    <div class="config-section">
      <div class="section-header">
        <Settings class="section-icon" />
        <h3>Konfigurasi Laporan</h3>
      </div>
      
      <div class="config-grid">
        <div class="config-item">
          <label for="reportType">Jenis Laporan</label>
          <select id="reportType" v-model="config.reportType" @change="onReportTypeChange">
            <option value="order">Per Order</option>
            <option value="weekly">Mingguan</option>
            <option value="monthly">Bulanan</option>
          </select>
        </div>

        <div class="config-item" v-if="config.reportType === 'order'">
          <label for="orderId">Pilih Order</label>
          <select id="orderId" v-model="config.orderId">
            <option value="">Pilih Order...</option>
            <option v-for="order in orderList" :key="order.id" :value="order.id">
              {{ order.order_number }} - {{ order.product?.name }}
            </option>
          </select>
        </div>

        <div class="config-item" v-if="config.reportType === 'weekly'">
          <label for="weekRange">Minggu</label>
            <input 
            id="weekRange" 
            type="week" 
            v-model="config.weekRange"
            :min="getMinWeek()"
            :max="getMaxWeek()"
            >
          </div>

        <div class="config-item" v-if="config.reportType === 'monthly'">
          <label for="monthRange">Bulan</label>
          <input 
            id="monthRange" 
            type="month" 
            v-model="config.monthRange"
            :min="getMinMonth()"
            :max="getMaxMonth()"
          >
    </div>

        <div class="config-item">
          <label for="includeDetails">Include Detail</label>
          <div class="checkbox-group">
            <label class="checkbox-item">
              <input type="checkbox" v-model="config.includeDetails.timeline">
              <span>Timeline Produksi</span>
            </label>
            <label class="checkbox-item">
              <input type="checkbox" v-model="config.includeDetails.quality">
              <span>Quality Control</span>
            </label>
            <label class="checkbox-item">
              <input type="checkbox" v-model="config.includeDetails.operator">
              <span>Detail Operator</span>
            </label>
            <label class="checkbox-item">
              <input type="checkbox" v-model="config.includeDetails.materials">
              <span>Penggunaan Material</span>
            </label>
        </div>
        </div>
      </div>
        </div>

    <!-- Report Preview -->
    <div v-if="reportData" class="report-section">
      <div class="section-header">
        <Eye class="section-icon" />
        <h3>Preview Laporan</h3>
        </div>
      
      <div class="report-preview" id="reportContent">
        <!-- Report Header -->
        <div class="report-header">
          <div class="company-info">
            <h2>PT. SINKO MANUFACTURING</h2>
            <p>Laporan Hasil Produksi</p>
            <p>{{ getReportTitle() }}</p>
      </div>
          <div class="report-info">
            <p><strong>Tanggal Laporan:</strong> {{ formatDate(new Date().toISOString()) }}</p>
            <p><strong>Dibuat oleh:</strong> {{ currentUser?.name || 'System' }}</p>
        </div>
        </div>

        <!-- Report Summary -->
        <div class="report-summary">
          <div class="summary-grid">
            <div class="summary-item">
              <span class="summary-label">Total Order</span>
              <span class="summary-value">{{ reportData.summary.totalOrders }}</span>
      </div>
            <div class="summary-item">
              <span class="summary-label">Total Produksi</span>
              <span class="summary-value">{{ reportData.summary.totalProduction.toLocaleString() }} pcs</span>
        </div>
            <div class="summary-item">
              <span class="summary-label">Total Reject</span>
              <span class="summary-value">{{ reportData.summary.totalReject.toLocaleString() }} pcs</span>
        </div>
            <div class="summary-item">
              <span class="summary-label">Efisiensi Rata-rata</span>
              <span class="summary-value">{{ reportData.summary.averageEfficiency }}%</span>
      </div>
        </div>
      </div>

        <!-- Report Details -->
        <div class="report-details">
          <h3>Detail Produksi</h3>
          <table class="report-table">
          <thead>
            <tr>
              <th>No</th>
                <th>Order Number</th>
              <th>Produk</th>
              <th>Target</th>
              <th>Hasil Aktual</th>
              <th>Reject</th>
                <th>Good</th>
                <th>Efisiensi</th>
              <th>Status</th>
                <th>Operator</th>
              <th>Tanggal Selesai</th>
            </tr>
          </thead>
          <tbody>
              <tr v-for="(order, index) in reportData.orders" :key="order.id">
                <td>{{ index + 1 }}</td>
                <td>{{ order.order_number }}</td>
                <td>
                <div class="product-info">
                    <div class="product-name">{{ order.product?.name }}</div>
                    <div class="product-code">{{ order.product?.code }}</div>
                </div>
              </td>
                <td>{{ order.quantity?.toLocaleString() }} {{ order.product?.unit }}</td>
                <td>{{ getActualQuantity(order)?.toLocaleString() || 0 }} {{ order.product?.unit }}</td>
                <td>{{ getRejectedQuantity(order)?.toLocaleString() || 0 }} {{ order.product?.unit }}</td>
                <td>{{ getGoodQuantity(order)?.toLocaleString() || 0 }} {{ order.product?.unit }}</td>
                <td>{{ calculateEfficiency(order) }}%</td>
                <td>
                  <span class="status-badge" :class="order.status">
                    {{ getStatusText(order.status) }}
                  </span>
              </td>
                <td>{{ getOperatorName(order) }}</td>
                <td>{{ formatDate(order.completed_at) }}</td>
            </tr>
          </tbody>
        </table>
      </div>

        <!-- Additional Details -->
        <div v-if="config.includeDetails.timeline" class="timeline-section">
          <h3>Timeline Produksi</h3>
          <div class="timeline-list">
            <div v-for="(order, index) in reportData.orders" :key="`timeline-${order.id}`" class="timeline-item">
              <h4>{{ order.order_number }} - {{ order.product?.name }}</h4>
              <div class="timeline-events">
                <div class="event">
                  <span class="event-time">{{ formatDateTime(order.created_at) }}</span>
                  <span class="event-desc">Order dibuat</span>
      </div>
                <div v-if="order.started_at" class="event">
                  <span class="event-time">{{ formatDateTime(order.started_at) }}</span>
                  <span class="event-desc">Produksi dimulai</span>
                </div>
                <div v-if="order.completed_at" class="event">
                  <span class="event-time">{{ formatDateTime(order.completed_at) }}</span>
                  <span class="event-desc">Produksi selesai</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Quality Control Section -->
        <div v-if="config.includeDetails.quality" class="quality-section">
          <h3>Quality Control Summary</h3>
          <div class="quality-grid">
            <div class="quality-item">
              <span class="quality-label">Total Produksi</span>
              <span class="quality-value">{{ reportData.summary.totalProduction.toLocaleString() }} pcs</span>
            </div>
            <div class="quality-item">
              <span class="quality-label">Good Product</span>
              <span class="quality-value">{{ reportData.summary.totalGood.toLocaleString() }} pcs</span>
            </div>
            <div class="quality-item">
              <span class="quality-label">Reject Rate</span>
              <span class="quality-value">{{ reportData.summary.rejectRate }}%</span>
            </div>
            <div class="quality-item">
              <span class="quality-label">Target Achievement</span>
              <span class="quality-value">{{ reportData.summary.targetAchievement }}%</span>
            </div>
          </div>
        </div>

        <!-- Report Footer -->
        <div class="report-footer">
          <p>Laporan ini dibuat secara otomatis oleh sistem pada {{ formatDateTime(new Date().toISOString()) }}</p>
          <p>Untuk informasi lebih lanjut, hubungi tim produksi.</p>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="loading-state">
      <div class="loading-spinner">Generating laporan...</div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useAuth } from '@/composables/useAuth'
import { apiService } from '@/services/api'
import { 
  BarChart3, 
  FileText, 
  Printer, 
  Settings, 
  Eye, 
  Download,
  FileSpreadsheet
} from 'lucide-vue-next'

const { user: currentUser } = useAuth()

const loading = ref(false)
const orderList = ref<any[]>([])
const reportData = ref<any>(null)

const config = ref({
  reportType: 'order',
  orderId: '',
  weekRange: '',
  monthRange: '',
  includeDetails: {
    timeline: true,
    quality: true,
    operator: true,
    materials: false
  }
})

const onReportTypeChange = () => {
  reportData.value = null
}

const getMinWeek = () => {
  const date = new Date()
  date.setDate(date.getDate() - 365) // 1 year ago
  return date.toISOString().slice(0, 10)
}

const getMaxWeek = () => {
  return new Date().toISOString().slice(0, 10)
}

const getMinMonth = () => {
  const date = new Date()
  date.setMonth(date.getMonth() - 12) // 1 year ago
  return date.toISOString().slice(0, 7)
}

const getMaxMonth = () => {
  return new Date().toISOString().slice(0, 7)
}

const getReportTitle = () => {
  switch (config.value.reportType) {
    case 'order':
      const order = orderList.value.find(o => o.id == config.value.orderId)
      return `Laporan Order: ${order?.order_number || 'N/A'}`
    case 'weekly':
      return `Laporan Mingguan: ${config.value.weekRange}`
    case 'monthly':
      return `Laporan Bulanan: ${config.value.monthRange}`
    default:
      return 'Laporan Produksi'
  }
}

const generateReport = async () => {
  if (!validateConfig()) return

  loading.value = true
  try {
    let response
    switch (config.value.reportType) {
      case 'order':
        response = await apiService.getProductionOrder(config.value.orderId)
        reportData.value = {
          summary: calculateOrderSummary(response.data),
          orders: [response.data]
        }
        break
      case 'weekly':
        response = await apiService.getWeeklyProductionReport(config.value.weekRange)
        reportData.value = response.data
        break
      case 'monthly':
        response = await apiService.getMonthlyProductionReport(config.value.monthRange)
        reportData.value = response.data
        break
    }
  } catch (error: any) {
    console.error('Error generating report:', error)
    alert('Gagal generate laporan: ' + (error.response?.data?.message || error.message))
  } finally {
    loading.value = false
  }
}

const validateConfig = () => {
  if (config.value.reportType === 'order' && !config.value.orderId) {
    alert('Pilih order terlebih dahulu')
    return false
  }
  if (config.value.reportType === 'weekly' && !config.value.weekRange) {
    alert('Pilih minggu terlebih dahulu')
    return false
  }
  if (config.value.reportType === 'monthly' && !config.value.monthRange) {
    alert('Pilih bulan terlebih dahulu')
    return false
  }
  return true
}

const calculateOrderSummary = (order: any) => {
  const actualQty = getActualQuantity(order)
  const rejectedQty = getRejectedQuantity(order)
  const goodQty = getGoodQuantity(order)
  const targetQty = order.quantity || 0
  
  return {
    totalOrders: 1,
    totalProduction: actualQty,
    totalReject: rejectedQty,
    totalGood: goodQty,
    averageEfficiency: calculateEfficiency(order),
    rejectRate: calculateRejectRate(order),
    targetAchievement: calculateTargetAchievement(order)
  }
}

const printReport = () => {
  const printContent = document.getElementById('reportContent')
  if (!printContent) return

  const printWindow = window.open('', '_blank')
  printWindow?.document.write(`
    <html>
      <head>
        <title>Laporan Produksi</title>
        <style>
          body { font-family: Arial, sans-serif; margin: 20px; }
          .report-header { display: flex; justify-content: space-between; margin-bottom: 30px; }
          .company-info h2 { margin: 0; color: #1a1a2e; }
          .company-info p { margin: 5px 0; color: #666; }
          .report-info p { margin: 5px 0; text-align: right; }
          .report-summary { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px; }
          .summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
          .summary-item { text-align: center; }
          .summary-label { display: block; font-size: 0.9rem; color: #666; margin-bottom: 5px; }
          .summary-value { display: block; font-size: 1.5rem; font-weight: bold; color: #1a1a2e; }
          .report-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
          .report-table th, .report-table td { padding: 12px; border: 1px solid #ddd; text-align: left; }
          .report-table th { background: #f8f9fa; font-weight: bold; }
          .product-info { display: flex; flex-direction: column; }
          .product-name { font-weight: bold; }
          .product-code { font-size: 0.8rem; color: #666; }
          .status-badge { padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; }
          .status-badge.completed { background: #d4edda; color: #155724; }
          .status-badge.in_progress { background: #fff3cd; color: #856404; }
          .status-badge.waiting { background: #f8d7da; color: #721c24; }
          .timeline-section, .quality-section { margin-top: 30px; }
          .timeline-item { margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 8px; }
          .timeline-events { margin-top: 10px; }
          .event { display: flex; margin-bottom: 5px; }
          .event-time { font-weight: bold; margin-right: 10px; min-width: 150px; }
          .quality-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
          .quality-item { text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 8px; }
          .quality-label { display: block; font-size: 0.9rem; color: #666; margin-bottom: 5px; }
          .quality-value { display: block; font-size: 1.2rem; font-weight: bold; color: #1a1a2e; }
          .report-footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center; color: #666; }
          @media print { body { margin: 0; } }
        </style>
      </head>
      <body>
        ${printContent.innerHTML}
      </body>
    </html>
  `)
  printWindow?.document.close()
  printWindow?.print()
}

const downloadPDF = async () => {
  if (!reportData.value) return

  loading.value = true
  try {
    const response = await apiService.downloadProductionReportPDF({
      reportType: config.value.reportType,
      orderId: config.value.orderId,
      weekRange: config.value.weekRange,
      monthRange: config.value.monthRange,
      includeDetails: config.value.includeDetails
    })

    // Create blob and download
    const blob = new Blob([response.data], { type: 'application/pdf' })
    const url = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = url
    link.download = `laporan-produksi-${getReportTitle().toLowerCase().replace(/\s+/g, '-')}-${new Date().toISOString().split('T')[0]}.pdf`
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    window.URL.revokeObjectURL(url)
  } catch (error: any) {
    console.error('Error downloading PDF:', error)
    alert('Gagal download PDF: ' + (error.response?.data?.message || error.message))
  } finally {
    loading.value = false
  }
}

const downloadExcel = async () => {
  if (!reportData.value) return

  loading.value = true
  try {
    const response = await apiService.downloadProductionReportExcel({
      reportType: config.value.reportType,
      orderId: config.value.orderId,
      weekRange: config.value.weekRange,
      monthRange: config.value.monthRange,
      includeDetails: config.value.includeDetails
    })

    // Create blob and download
    const blob = new Blob([response.data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' })
    const url = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = url
    link.download = `laporan-produksi-${getReportTitle().toLowerCase().replace(/\s+/g, '-')}-${new Date().toISOString().split('T')[0]}.xlsx`
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    window.URL.revokeObjectURL(url)
  } catch (error: any) {
    console.error('Error downloading Excel:', error)
    alert('Gagal download Excel: ' + (error.response?.data?.message || error.message))
  } finally {
    loading.value = false
  }
}

// Helper functions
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

const getOperatorName = (order: any) => {
  if (order?.production_results && order.production_results.length > 0) {
    return order.production_results[0].creator?.name || 'Unknown'
  }
  return order?.assigned_user?.name || '-'
}

const getStatusText = (status: string) => {
  const statusMap: { [key: string]: string } = {
    'waiting': 'Menunggu',
    'in_progress': 'Sedang Dikerjakan',
    'completed': 'Selesai',
    'cancelled': 'Dibatalkan'
  }
  return statusMap[status] || status
}

const formatDate = (dateString: string | Date) => {
  if (!dateString) return '-'
  const date = typeof dateString === 'string' ? new Date(dateString) : dateString
  return date.toLocaleDateString('id-ID')
}

const formatDateTime = (dateString: string) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleString('id-ID')
}

onMounted(async () => {
  try {
    const response = await apiService.getProductionOrders()
    orderList.value = response.data
  } catch (error) {
    console.error('Error loading orders:', error)
  }
})
</script>

<style scoped>
.production-reports {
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

.config-section,
.report-section {
  background: white;
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 24px;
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

.config-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
}

.config-item {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.config-item label {
  font-weight: 500;
  color: #374151;
  font-size: 0.9rem;
}

.config-item select,
.config-item input {
  padding: 12px;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  font-size: 0.9rem;
  transition: border-color 0.2s;
}

.config-item select:focus,
.config-item input:focus {
  outline: none;
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.checkbox-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.checkbox-item {
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
}

.checkbox-item input[type="checkbox"] {
  width: 16px;
  height: 16px;
}

.report-preview {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 24px;
}

.report-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 30px;
  padding-bottom: 20px;
  border-bottom: 2px solid #e5e7eb;
}

.company-info h2 {
  margin: 0;
  color: #1a1a2e;
  font-size: 1.5rem;
}

.company-info p {
  margin: 5px 0;
  color: #666;
}

.report-info p {
  margin: 5px 0;
  text-align: right;
  font-size: 0.9rem;
}

.report-summary {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 8px;
  margin-bottom: 30px;
}

.summary-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
}

.summary-item {
  text-align: center;
}

.summary-label {
  display: block;
  font-size: 0.9rem;
  color: #666;
  margin-bottom: 5px;
}

.summary-value {
  display: block;
  font-size: 1.5rem;
  font-weight: bold;
  color: #1a1a2e;
}

.report-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 30px;
}

.report-table th,
.report-table td {
  padding: 12px;
  border: 1px solid #e5e7eb;
  text-align: left;
}

.report-table th {
  background: #f8f9fa;
  font-weight: 600;
  color: #1a1a1a;
}

.product-info {
  display: flex;
  flex-direction: column;
}

.product-name {
  font-weight: 500;
  color: #1a1a1a;
}

.product-code {
  font-size: 0.8rem;
  color: #666;
}

.status-badge {
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 0.8rem;
  font-weight: 500;
}

.status-badge.completed {
  background: #d4edda;
  color: #155724;
}

.status-badge.in_progress {
  background: #fff3cd;
  color: #856404;
}

.status-badge.waiting {
  background: #f8d7da;
  color: #721c24;
}

.timeline-section,
.quality-section {
  margin-top: 30px;
}

.timeline-item {
  margin-bottom: 20px;
  padding: 15px;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
}

.timeline-item h4 {
  margin: 0 0 10px 0;
  color: #1a1a1a;
}

.timeline-events {
  margin-top: 10px;
}

.event {
  display: flex;
  margin-bottom: 5px;
}

.event-time {
  font-weight: 500;
  margin-right: 10px;
  min-width: 150px;
  color: #666;
}

.event-desc {
  color: #1a1a1a;
}

.quality-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
}

.quality-item {
  text-align: center;
  padding: 15px;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
}

.quality-label {
  display: block;
  font-size: 0.9rem;
  color: #666;
  margin-bottom: 5px;
}

.quality-value {
  display: block;
  font-size: 1.2rem;
  font-weight: bold;
  color: #1a1a1a;
}

.report-footer {
  margin-top: 30px;
  padding-top: 20px;
  border-top: 1px solid #e5e7eb;
  text-align: center;
  color: #666;
  font-size: 0.9rem;
}

.btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 20px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.2s ease;
  font-size: 0.9rem;
}

.btn-primary {
  background: linear-gradient(135deg, #3b82f6, #1d4ed8);
  color: white;
}

.btn-primary:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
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

.btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.btn-icon {
  width: 16px;
  height: 16px;
}

.loading-state {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 200px;
}

.loading-spinner {
  background: white;
  padding: 20px;
  border-radius: 8px;
  color: #3b82f6;
  font-weight: 500;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

@media (max-width: 768px) {
  .header-content {
    flex-direction: column;
    align-items: flex-start;
    gap: 16px;
  }
  
  .header-actions {
    width: 100%;
    flex-wrap: wrap;
  }
  
  .config-grid {
    grid-template-columns: 1fr;
  }
  
  .summary-grid,
  .quality-grid {
    grid-template-columns: 1fr;
  }
  
  .report-header {
    flex-direction: column;
    gap: 16px;
  }
  
  .report-table {
    font-size: 0.8rem;
  }
}
</style>