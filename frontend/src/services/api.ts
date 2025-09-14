import axios from 'axios'

// Create axios instance with base configuration
const api = axios.create({
  baseURL: 'http://localhost:8000/api',
  timeout: 10000,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
  },
})

// Token management
const getToken = () => localStorage.getItem('access_token')
const setToken = (token: string) => localStorage.setItem('access_token', token)
const removeToken = () => localStorage.removeItem('access_token')

// Request interceptor
api.interceptors.request.use(
  (config) => {
    console.log('Making API request:', config.method?.toUpperCase(), config.url)
    
    // Add authorization header if token exists
    const token = getToken()
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    
    return config
  },
  (error) => {
    console.error('Request error:', error)
    return Promise.reject(error)
  }
)

// Response interceptor
api.interceptors.response.use(
  (response) => {
    console.log('API response:', response.status, response.data)
    return response
  },
  (error) => {
    console.error('Response error:', error.response?.status, error.response?.data)
    
    // Handle 401 unauthorized - redirect to login
    if (error.response?.status === 401) {
      removeToken()
      localStorage.removeItem('user')
      window.location.href = '/login'
    }
    
    return Promise.reject(error)
  }
)

// API methods
export const apiService = {
  // Authentication
  login: (email: string, password: string) => 
    api.post('/login', { email, password }),
  
  logout: () => api.post('/logout'),
  
  getMe: () => api.get('/user'),
  
  // Products
  getProducts: () => api.get('/products'),
  getProduct: (id: string) => api.get(`/products/${id}`),
  createProduct: (data: any) => api.post('/products', data),
  updateProduct: (id: string, data: any) => api.put(`/products/${id}`, data),
  deleteProduct: (id: string) => api.delete(`/products/${id}`),
  
  // Production Plans (PPIC)
  getProductionPlans: () => api.get('/production-plans'),
  getProductionPlan: (id: string) => api.get(`/production-plans/${id}`),
  createProductionPlan: (data: any) => api.post('/production-plans', data),
  updateProductionPlan: (id: string, data: any) => api.put(`/production-plans/${id}`, data),
  deleteProductionPlan: (id: string) => api.delete(`/production-plans/${id}`),
  submitProductionPlan: (id: string) => api.post(`/production-plans/${id}/submit`),
  submitProductionPlanForApproval: (id: string) => api.post(`/production-plans/${id}/submit`),
  approveRejectProductionPlan: (id: string, data: any) => api.post(`/production-plans/${id}/approve-reject`, data),
  
  // Production Orders
  getProductionOrders: () => api.get('/production-orders'),
  getProductionOrder: (id: string) => api.get(`/production-orders/${id}`),
  createProductionOrder: (data: any) => api.post('/production-orders', data),
  updateProductionOrder: (id: string, data: any) => api.put(`/production-orders/${id}`, data),
  deleteProductionOrder: (id: string) => api.delete(`/production-orders/${id}`),
  startProductionOrder: (id: string) => api.post(`/production-orders/${id}/start`),
  completeProductionOrder: (id: string, data: any) => api.post(`/production-orders/${id}/complete`, data),
  
  // Production Reports
  getWeeklyProductionReport: (weekRange: string) => api.get(`/production-reports/weekly?week=${weekRange}`),
  getMonthlyProductionReport: (monthRange: string) => api.get(`/production-reports/monthly?month=${monthRange}`),
  downloadProductionReportPDF: (params: any) => api.post('/production-reports/download/pdf', params, { responseType: 'blob' }),
  downloadProductionReportExcel: (params: any) => api.post('/production-reports/download/excel', params, { responseType: 'blob' }),
  
  // PPIC Reports
  getPPICWeeklyReport: (weekRange: string) => api.get(`/ppic-reports/weekly?week=${weekRange}`),
  getPPICMonthlyReport: (monthRange: string) => api.get(`/ppic-reports/monthly?month=${monthRange}`),
  getPPICQuarterlyReport: (quarterRange: string) => api.get(`/ppic-reports/quarterly?quarter=${quarterRange}`),
  getPPICYearlyReport: (yearRange: string) => api.get(`/ppic-reports/yearly?year=${yearRange}`),
  downloadPPICReportPDF: (params: any) => api.post('/ppic-reports/download/pdf', params, { responseType: 'blob' }),
  downloadPPICReportExcel: (params: any) => api.post('/ppic-reports/download/excel', params, { responseType: 'blob' }),
  getProductionReports: (params: any) => api.get('/production-orders/reports', { params }),
  
  // Production Logs
  getProductionLogs: (params?: any) => api.get('/production-logs', { params }),
  getProductionLog: (id: string) => api.get(`/production-logs/${id}`),
  createProductionLog: (data: any) => api.post('/production-logs', data),
  updateProductionLog: (id: string, data: any) => api.put(`/production-logs/${id}`, data),
  deleteProductionLog: (id: string) => api.delete(`/production-logs/${id}`),
  getOrderLogs: (orderId: string) => api.get(`/production-orders/${orderId}/logs`),
  getLogsByAction: (action: string) => api.get(`/production-logs/action/${action}`),

  // Production Results
  getProductionResults: (params?: any) => api.get('/production-results', { params }),
  getProductionResult: (id: string) => api.get(`/production-results/${id}`),
  createProductionResult: (data: any) => api.post('/production-results', data),
  updateProductionResult: (id: string, data: any) => api.put(`/production-results/${id}`, data),
  deleteProductionResult: (id: string) => api.delete(`/production-results/${id}`),
  getOrderResults: (orderId: string) => api.get(`/production-orders/${orderId}/results`),
  
  // Token management
  getToken,
  setToken,
  removeToken,
}

export default api
