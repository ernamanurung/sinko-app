<template>
  <span class="status-badge" :class="statusClass">
    {{ statusText }}
  </span>
</template>

<script setup lang="ts">
import { computed } from 'vue'

interface Props {
  status: string
}

const props = defineProps<Props>()

const statusConfig = {
  // PPIC Status (English from database)
  draft: { text: 'Draft', class: 'status-draft', color: '#6c757d' },
  pending: { text: 'Menunggu Persetujuan', class: 'status-pending', color: '#f57c00' },
  approved: { text: 'Disetujui', class: 'status-approved', color: '#2e7d32' },
  rejected: { text: 'Ditolak', class: 'status-rejected', color: '#d32f2f' },
  completed: { text: 'Selesai', class: 'status-completed', color: '#2e7d32' },
  
  // Produksi Status (English from database)
  waiting: { text: 'Menunggu', class: 'status-waiting', color: '#6c757d' },
  in_progress: { text: 'Sedang Dikerjakan', class: 'status-working', color: '#1976d2' },
  completed: { text: 'Selesai', class: 'status-completed', color: '#2e7d32' },
  cancelled: { text: 'Dibatalkan', class: 'status-rejected', color: '#d32f2f' },
  
  // Default
  default: { text: 'Unknown', class: 'status-default', color: '#6c757d' }
}

const statusClass = computed(() => {
  const config = statusConfig[props.status] || statusConfig.default
  return `status-badge ${config.class}`
})

const statusText = computed(() => {
  const config = statusConfig[props.status] || statusConfig.default
  return config.text
})
</script>

<style scoped>
.status-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  position: relative;
  overflow: hidden;
}

.status-badge::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  opacity: 0.1;
  background: currentColor;
}

/* PPIC Status Styles */
.status-draft {
  background: linear-gradient(135deg, #f8f9fa, #e9ecef);
  color: #6c757d;
  border: 1px solid rgba(108, 117, 125, 0.2);
}

.status-pending {
  background: linear-gradient(135deg, #fff3e0, #ffe0b2);
  color: #f57c00;
  border: 1px solid rgba(245, 124, 0, 0.3);
}

.status-approved {
  background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
  color: #2e7d32;
  border: 1px solid rgba(46, 125, 50, 0.3);
}

.status-rejected {
  background: linear-gradient(135deg, #ffebee, #ffcdd2);
  color: #d32f2f;
  border: 1px solid rgba(211, 47, 47, 0.3);
}

.status-processing {
  background: linear-gradient(135deg, #e3f2fd, #bbdefb);
  color: #1976d2;
  border: 1px solid rgba(25, 118, 210, 0.3);
}

/* Produksi Status Styles */
.status-waiting {
  background: linear-gradient(135deg, #f8f9fa, #e9ecef);
  color: #6c757d;
  border: 1px solid rgba(108, 117, 125, 0.2);
}

.status-working {
  background: linear-gradient(135deg, #e3f2fd, #bbdefb);
  color: #1976d2;
  border: 1px solid rgba(25, 118, 210, 0.3);
}

.status-completed {
  background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
  color: #2e7d32;
  border: 1px solid rgba(46, 125, 50, 0.3);
}

.status-default {
  background: linear-gradient(135deg, #f8f9fa, #e9ecef);
  color: #6c757d;
  border: 1px solid rgba(108, 117, 125, 0.2);
}

/* Status indicators */
.status-badge::after {
  content: '';
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: currentColor;
  opacity: 0.8;
}

.status-approved::after,
.status-completed::after {
  background: #4caf50;
}

.status-rejected::after {
  background: #f44336;
}

.status-pending::after,
.status-processing::after,
.status-working::after {
  background: #ff9800;
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% {
    opacity: 0.8;
  }
  50% {
    opacity: 0.4;
  }
}
</style>
