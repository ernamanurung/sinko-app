<template>
  <div class="ppic-reports">
    <!-- Page Header -->
    <div class="page-header">
      <div class="header-content">
        <div class="header-title">
          <BarChart3 class="header-icon" />
          <div class="title-text">
            <h1>Laporan Produksi PPIC</h1>
            <p>Laporan periodik rencana, status, dan progres produksi dengan detail lengkap</p>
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
        <h3>Konfigurasi Laporan PPIC</h3>
      </div>
      
      <div class="config-grid">
        <div class="config-item">
          <label for="reportType">Jenis Laporan</label>
          <select id="reportType" v-model="config.reportType" @change="onReportTypeChange">
            <option value="weekly">Mingguan</option>
            <option value="monthly">Bulanan</option>
            <option value="quarterly">Triwulan</option>
            <option value="yearly">Tahunan</option>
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

        <div class="config-item" v-if="config.reportType === 'quarterly'">
          <label for="quarterRange">Triwulan</label>
          <select id="quarterRange" v-model="config.quarterRange">
            <option value="">Pilih Triwulan...</option>
            <option value="Q1-2024">Q1 2024</option>
            <option value="Q2-2024">Q2 2024</option>
            <option value="Q3-2024">Q3 2024</option>
            <option value="Q4-2024">Q4 2024</option>
          </select>
        </div>

        <div class="config-item" v-if="config.reportType === 'yearly'">
          <label for="yearRange">Tahun</label>
          <select id="yearRange" v-model="config.yearRange">
            <option value="">Pilih Tahun...</option>
            <option value="2024">2024</option>
            <option value="2023">2023</option>
            <option value="2022">2022</option>
          </select>
        </div>

        <div class="config-item">
          <label for="includeDetails">Include Detail</label>
          <div class="checkbox-group">
            <label class="checkbox-item">
              <input type="checkbox" v-model="config.includeDetails.plans">
              <span>Detail Rencana Produksi</span>
            </label>
            <label class="checkbox-item">
              <input type="checkbox" v-model="config.includeDetails.orders">
              <span>Status Order Produksi</span>
            </label>
            <label class="checkbox-item">
              <input type="checkbox" v-model="config.includeDetails.progress">
              <span>Progres Produksi</span>
            </label>
            <label class="checkbox-item">
              <input type="checkbox" v-model="config.includeDetails.efficiency">
              <span>Analisis Efisiensi</span>
            </label>
            <label class="checkbox-item">
              <input type="checkbox" v-model="config.includeDetails.timeline">
              <span>Timeline Produksi</span>
            </label>
            <label class="checkbox-item">
              <input type="checkbox" v-model="config.includeDetails.products">
              <span>Detail Produk</span>
            </label>
          </div>
        </div>
      </div>
    </div>

    <!-- Report Preview -->
    <div v-if="reportData" class="report-section">
      <div class="section-header">
        <Eye class="section-icon" />
        <h3>Preview Laporan PPIC</h3>
      </div>
      
      <div class="report-preview" id="ppicReportContent">
        <!-- Report Header -->
        <div class="report-header">
          <div class="company-info">
            <h2>PT. SINKO MANUFACTURING</h2>
            <p>Laporan Produksi PPIC</p>
            <p>{{ getReportTitle() }}</p>
          </div>
          <div class="report-info">
            <p><strong>Tanggal Laporan:</strong> {{ formatDate(new Date().toISOString()) }}</p>
            <p><strong>Dibuat oleh:</strong> {{ currentUser?.name || 'PPIC Staff' }}</p>
            <p><strong>Departemen:</strong> PPIC (Production Planning & Inventory Control)</p>
          </div>
        </div>

        <!-- Executive Summary -->
        <div class="executive-summary">
          <h3>Executive Summary</h3>
          <div class="summary-grid">
            <div class="summary-item">
              <span class="summary-label">Total Rencana</span>
              <span class="summary-value">{{ reportData.summary.totalPlans }}</span>
            </div>
            <div class="summary-item">
              <span class="summary-label">Rencana Disetujui</span>
              <span class="summary-value">{{ reportData.summary.approvedPlans }}</span>
            </div>
            <div class="summary-item">
              <span class="summary-label">Total Order</span>
              <span class="summary-value">{{ reportData.summary.totalOrders }}</span>
            </div>
            <div class="summary-item">
              <span class="summary-label">Order Selesai</span>
              <span class="summary-value">{{ reportData.summary.completedOrders }}</span>
            </div>
            <div class="summary-item">
              <span class="summary-label">Total Produksi</span>
              <span class="summary-value">{{ reportData.summary.totalProduction.toLocaleString() }} pcs</span>
            </div>
            <div class="summary-item">
              <span class="summary-label">Efisiensi Rata-rata</span>
              <span class="summary-value">{{ reportData.summary.averageEfficiency }}%</span>
            </div>
          </div>
        </div>

        <!-- Production Plans Detail -->
        <div v-if="config.includeDetails.plans" class="plans-section">
          <h3>Detail Rencana Produksi</h3>
          <table class="report-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Nomor Rencana</th>
                <th>Produk</th>
                <th>Jumlah Target</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Status</th>
                <th>Dibuat oleh</th>
                <th>Disetujui oleh</th>
                <th>Tanggal Disetujui</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(plan, index) in reportData.plans" :key="plan.id">
                <td>{{ index + 1 }}</td>
                <td>{{ plan.plan_number }}</td>
                <td>
                  <div class="product-info">
                    <div class="product-name">{{ plan.product?.name }}</div>
                    <div class="product-code">{{ plan.product?.code }}</div>
                  </div>
                </td>
                <td>{{ plan.quantity?.toLocaleString() }} {{ plan.product?.unit }}</td>
                <td>{{ formatDate(plan.start_date) }}</td>
                <td>{{ formatDate(plan.end_date) }}</td>
                <td>
                  <span class="status-badge" :class="plan.status">
                    {{ getPlanStatusText(plan.status) }}
                  </span>
                </td>
                <td>{{ plan.creator?.name || '-' }}</td>
                <td>{{ plan.approver?.name || '-' }}</td>
                <td>{{ formatDate(plan.approved_at) }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Production Orders Status -->
        <div v-if="config.includeDetails.orders" class="orders-section">
          <h3>Status Order Produksi</h3>
          <table class="report-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Nomor Order</th>
                <th>Produk</th>
                <th>Jumlah Target</th>
                <th>Status</th>
                <th>Ditugaskan ke</th>
                <th>Operator</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Progres</th>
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
                <td>
                  <span class="status-badge" :class="order.status">
                    {{ getOrderStatusText(order.status) }}
                  </span>
                </td>
                <td>{{ order.assigned_user?.name || '-' }}</td>
                <td>{{ getOperatorName(order) }}</td>
                <td>{{ formatDate(order.started_at) }}</td>
                <td>{{ formatDate(order.completed_at) }}</td>
                <td>{{ getProgress(order) }}%</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Production Progress Analysis -->
        <div v-if="config.includeDetails.progress" class="progress-section">
          <h3>Analisis Progres Produksi</h3>
          <div class="progress-grid">
            <div class="progress-item">
              <div class="progress-header">
                <span class="progress-title">On-Time Delivery</span>
                <span class="progress-percentage">{{ reportData.summary.onTimeDelivery }}%</span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill" :style="{ width: reportData.summary.onTimeDelivery + '%' }"></div>
              </div>
            </div>
            <div class="progress-item">
              <div class="progress-header">
                <span class="progress-title">Production Efficiency</span>
                <span class="progress-percentage">{{ reportData.summary.averageEfficiency }}%</span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill" :style="{ width: reportData.summary.averageEfficiency + '%' }"></div>
              </div>
            </div>
            <div class="progress-item">
              <div class="progress-header">
                <span class="progress-title">Quality Rate</span>
                <span class="progress-percentage">{{ reportData.summary.qualityRate }}%</span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill" :style="{ width: reportData.summary.qualityRate + '%' }"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Efficiency Analysis -->
        <div v-if="config.includeDetails.efficiency" class="efficiency-section">
          <h3>Analisis Efisiensi Produksi</h3>
          <div class="efficiency-grid">
            <div class="efficiency-item">
              <span class="efficiency-label">Target Achievement</span>
              <span class="efficiency-value">{{ reportData.summary.targetAchievement }}%</span>
            </div>
            <div class="efficiency-item">
              <span class="efficiency-label">Reject Rate</span>
              <span class="efficiency-value">{{ reportData.summary.rejectRate }}%</span>
            </div>
            <div class="efficiency-item">
              <span class="efficiency-label">Good Product Rate</span>
              <span class="efficiency-value">{{ reportData.summary.goodProductRate }}%</span>
            </div>
            <div class="efficiency-item">
              <span class="efficiency-label">Resource Utilization</span>
              <span class="efficiency-value">{{ reportData.summary.resourceUtilization }}%</span>
            </div>
          </div>
        </div>

        <!-- Product Analysis -->
        <div v-if="config.includeDetails.products" class="products-section">
          <h3>Analisis Produk</h3>
          <table class="report-table">
            <thead>
              <tr>
                <th>Produk</th>
                <th>Total Rencana</th>
                <th>Total Order</th>
                <th>Total Produksi</th>
                <th>Efisiensi</th>
                <th>Reject Rate</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(product, index) in reportData.productAnalysis" :key="index">
                <td>
                  <div class="product-info">
                    <div class="product-name">{{ product.name }}</div>
                    <div class="product-code">{{ product.code }}</div>
                  </div>
                </td>
                <td>{{ product.totalPlans.toLocaleString() }} {{ product.unit }}</td>
                <td>{{ product.totalOrders.toLocaleString() }} {{ product.unit }}</td>
                <td>{{ product.totalProduction.toLocaleString() }} {{ product.unit }}</td>
                <td>{{ product.efficiency }}%</td>
                <td>{{ product.rejectRate }}%</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Report Footer -->
        <div class="report-footer">
          <p>Laporan ini dibuat secara otomatis oleh sistem PPIC pada {{ formatDateTime(new Date().toISOString()) }}</p>
          <p>Untuk informasi lebih lanjut, hubungi tim PPIC.</p>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="loading-state">
      <div class="loading-spinner">Generating laporan PPIC...</div>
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
const reportData = ref<any>(null)

const config = ref({
  reportType: 'weekly',
  weekRange: '',
  monthRange: '',
  quarterRange: '',
  yearRange: '',
  includeDetails: {
    plans: true,
    orders: true,
    progress: true,
    efficiency: true,
    timeline: false,
    products: true
  }
})

const onReportTypeChange = () => {
  reportData.value = null
}

const getMinWeek = () => {
  const date = new Date()
  date.setDate(date.getDate() - 365)
  return date.toISOString().slice(0, 10)
}

const getMaxWeek = () => {
  return new Date().toISOString().slice(0, 10)
}

const getMinMonth = () => {
  const date = new Date()
  date.setMonth(date.getMonth() - 12)
  return date.toISOString().slice(0, 7)
}

const getMaxMonth = () => {
  return new Date().toISOString().slice(0, 7)
}

const getReportTitle = () => {
  switch (config.value.reportType) {
    case 'weekly':
      return `Laporan Mingguan PPIC: ${config.value.weekRange}`
    case 'monthly':
      return `Laporan Bulanan PPIC: ${config.value.monthRange}`
    case 'quarterly':
      return `Laporan Triwulan PPIC: ${config.value.quarterRange}`
    case 'yearly':
      return `Laporan Tahunan PPIC: ${config.value.yearRange}`
    default:
      return 'Laporan PPIC'
  }
}

const generateReport = async () => {
  if (!validateConfig()) return

  loading.value = true
  try {
    let response
    switch (config.value.reportType) {
      case 'weekly':
        response = await apiService.getPPICWeeklyReport(config.value.weekRange)
        break
      case 'monthly':
        response = await apiService.getPPICMonthlyReport(config.value.monthRange)
        break
      case 'quarterly':
        response = await apiService.getPPICQuarterlyReport(config.value.quarterRange)
        break
      case 'yearly':
        response = await apiService.getPPICYearlyReport(config.value.yearRange)
        break
    }
    reportData.value = response.data
  } catch (error: any) {
    console.error('Error generating PPIC report:', error)
    alert('Gagal generate laporan PPIC: ' + (error.response?.data?.message || error.message))
  } finally {
    loading.value = false
  }
}

const validateConfig = () => {
  if (config.value.reportType === 'weekly' && !config.value.weekRange) {
    alert('Pilih minggu terlebih dahulu')
    return false
  }
  if (config.value.reportType === 'monthly' && !config.value.monthRange) {
    alert('Pilih bulan terlebih dahulu')
    return false
  }
  if (config.value.reportType === 'quarterly' && !config.value.quarterRange) {
    alert('Pilih triwulan terlebih dahulu')
    return false
  }
  if (config.value.reportType === 'yearly' && !config.value.yearRange) {
    alert('Pilih tahun terlebih dahulu')
    return false
  }
  return true
}

const printReport = () => {
  const printContent = document.getElementById('ppicReportContent')
  if (!printContent) return

  const printWindow = window.open('', '_blank')
  printWindow?.document.write(`
    <html>
      <head>
        <title>Laporan PPIC</title>
        <style>
          body { font-family: Arial, sans-serif; margin: 20px; }
          .report-header { display: flex; justify-content: space-between; margin-bottom: 30px; }
          .company-info h2 { margin: 0; color: #1a1a2e; }
          .company-info p { margin: 5px 0; color: #666; }
          .report-info p { margin: 5px 0; text-align: right; }
          .executive-summary { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px; }
          .summary-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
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
          .status-badge.approved { background: #d4edda; color: #155724; }
          .status-badge.pending { background: #fff3cd; color: #856404; }
          .status-badge.draft { background: #f8d7da; color: #721c24; }
          .status-badge.completed { background: #d4edda; color: #155724; }
          .status-badge.in_progress { background: #fff3cd; color: #856404; }
          .status-badge.waiting { background: #f8d7da; color: #721c24; }
          .progress-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
          .progress-item { padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
          .progress-header { display: flex; justify-content: space-between; margin-bottom: 10px; }
          .progress-bar { height: 10px; background: #e0e0e0; border-radius: 5px; overflow: hidden; }
          .progress-fill { height: 100%; background: linear-gradient(90deg, #4caf50, #8bc34a); transition: width 0.3s ease; }
          .efficiency-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
          .efficiency-item { text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 8px; }
          .efficiency-label { display: block; font-size: 0.9rem; color: #666; margin-bottom: 5px; }
          .efficiency-value { display: block; font-size: 1.2rem; font-weight: bold; color: #1a1a2e; }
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
    const response = await apiService.downloadPPICReportPDF({
      reportType: config.value.reportType,
      weekRange: config.value.weekRange,
      monthRange: config.value.monthRange,
      quarterRange: config.value.quarterRange,
      yearRange: config.value.yearRange,
      includeDetails: config.value.includeDetails
    })

    const blob = new Blob([response.data], { type: 'application/pdf' })
    const url = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = url
    link.download = `laporan-ppic-${getReportTitle().toLowerCase().replace(/\s+/g, '-')}-${new Date().toISOString().split('T')[0]}.pdf`
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    window.URL.revokeObjectURL(url)
  } catch (error: any) {
    console.error('Error downloading PPIC PDF:', error)
    alert('Gagal download PDF: ' + (error.response?.data?.message || error.message))
  } finally {
    loading.value = false
  }
}

const downloadExcel = async () => {
  if (!reportData.value) return

  loading.value = true
  try {
    const response = await apiService.downloadPPICReportExcel({
      reportType: config.value.reportType,
      weekRange: config.value.weekRange,
      monthRange: config.value.monthRange,
      quarterRange: config.value.quarterRange,
      yearRange: config.value.yearRange,
      includeDetails: config.value.includeDetails
    })

    const blob = new Blob([response.data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' })
    const url = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = url
    link.download = `laporan-ppic-${getReportTitle().toLowerCase().replace(/\s+/g, '-')}-${new Date().toISOString().split('T')[0]}.xlsx`
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    window.URL.revokeObjectURL(url)
  } catch (error: any) {
    console.error('Error downloading PPIC Excel:', error)
    alert('Gagal download Excel: ' + (error.response?.data?.message || error.message))
  } finally {
    loading.value = false
  }
}

// Helper functions
const getPlanStatusText = (status: string) => {
  const statusMap: { [key: string]: string } = {
    'draft': 'Draft',
    'pending': 'Menunggu Persetujuan',
    'approved': 'Disetujui',
    'rejected': 'Ditolak',
    'completed': 'Selesai'
  }
  return statusMap[status] || status
}

const getOrderStatusText = (status: string) => {
  const statusMap: { [key: string]: string } = {
    'waiting': 'Menunggu',
    'in_progress': 'Sedang Dikerjakan',
    'completed': 'Selesai',
    'cancelled': 'Dibatalkan'
  }
  return statusMap[status] || status
}

const getOperatorName = (order: any) => {
  if (order?.production_results && order.production_results.length > 0) {
    return order.production_results[0].creator?.name || 'Unknown'
  }
  return order?.assigned_user?.name || '-'
}

const getProgress = (order: any) => {
  if (!order) return 0
  if (order.status === 'completed') return 100
  if (order.status === 'in_progress') return 50
  return 0
}

const formatDate = (dateString: string) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('id-ID')
}

const formatDateTime = (dateString: string) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleString('id-ID')
}
</script>

<style scoped>
.ppic-reports {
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

.executive-summary {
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

.status-badge.approved {
  background: #d4edda;
  color: #155724;
}

.status-badge.pending {
  background: #fff3cd;
  color: #856404;
}

.status-badge.draft {
  background: #f8d7da;
  color: #721c24;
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

.progress-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.progress-item {
  padding: 20px;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
}

.progress-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 10px;
}

.progress-title {
  font-weight: 500;
  color: #1a1a1a;
}

.progress-percentage {
  font-weight: bold;
  color: #3b82f6;
}

.progress-bar {
  height: 10px;
  background: #e0e0e0;
  border-radius: 5px;
  overflow: hidden;
}

.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, #4caf50, #8bc34a);
  transition: width 0.3s ease;
}

.efficiency-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
}

.efficiency-item {
  text-align: center;
  padding: 15px;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
}

.efficiency-label {
  display: block;
  font-size: 0.9rem;
  color: #666;
  margin-bottom: 5px;
}

.efficiency-value {
  display: block;
  font-size: 1.2rem;
  font-weight: bold;
  color: #1a1a2e;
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
  .efficiency-grid {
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
