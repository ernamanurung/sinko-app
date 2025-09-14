# 🏭 Sinko Manufacturing Management System

Sistem manajemen manufaktur yang komprehensif untuk mengelola rencana produksi, order produksi, dan laporan produksi dengan role-based access control.

## 📋 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi](#-instalasi)
- [Konfigurasi](#-konfigurasi)
- [Menjalankan Aplikasi](#-menjalankan-aplikasi)
- [Struktur Project](#-struktur-project)
- [API Documentation](#-api-documentation)
- [User Roles](#-user-roles)
- [Troubleshooting](#-troubleshooting)

## 🚀 Fitur Utama

### 👥 **Role-Based Access Control**
- **Manager** - Dashboard lengkap, laporan produksi, manajemen user
- **PPIC Staff** - Manajemen produk, rencana produksi, laporan PPIC
- **Production Staff** - Order produksi, progress tracking, quality control

### 📊 **Modul PPIC (Production Planning & Inventory Control)**
- ✅ Manajemen Produk (CRUD)
- ✅ Rencana Produksi (Create, Read, Update, Delete)
- ✅ Persetujuan Rencana (Approve/Reject)
- ✅ Laporan PPIC Periodik (Mingguan/Bulanan/Triwulan/Tahunan)

### 🏭 **Modul Produksi**
- ✅ Order Produksi (Read, Start, Complete)
- ✅ Progress Tracking Real-time
- ✅ Quality Control dengan Validasi
- ✅ Operator Tracking
- ✅ Laporan Produksi (PDF/Excel)

### 📈 **Dashboard & Laporan**
- ✅ Dashboard Manager Dinamis
- ✅ Laporan Produksi Periodik
- ✅ Analisis Efisiensi
- ✅ Export PDF & Excel

## 🛠 Teknologi yang Digunakan

### **Backend (Laravel)**
- **Laravel 12** - PHP Framework
- **Laravel Sanctum** - API Authentication
- **MySQL** - Database
- **Eloquent ORM** - Database Management
- **Carbon** - Date/Time Manipulation

### **Frontend (Vue.js)**
- **Vue 3** - JavaScript Framework
- **Composition API** - Vue 3 Features
- **Vue Router** - Client-side Routing
- **Axios** - HTTP Client
- **TypeScript** - Type Safety
- **Vite** - Build Tool

### **UI/UX**
- **Lucide Vue Next** - Icon Library
- **Custom CSS** - Styling
- **Responsive Design** - Mobile Friendly

## 💻 Persyaratan Sistem

### **Server Requirements**
- **PHP** >= 8.2
- **Composer** >= 2.0
- **MySQL** >= 8.0
- **Node.js** >= 18.0
- **NPM** >= 8.0

### **Development Environment**
- **XAMPP** (Recommended)
- **VS Code** (Recommended)
- **Git** (Version Control)

## 📦 Instalasi

### **1. Clone Repository**
```bash
git clone <repository-url>
cd Sinko
```

### **2. Backend Setup (Laravel)**
```bash
# Masuk ke folder backend
cd backend

# Install dependencies
composer install

# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate

# Generate Sanctum key
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# Run migrations
php artisan migrate

# Seed database (optional)
php artisan db:seed
```

### **3. Frontend Setup (Vue.js)**
```bash
# Masuk ke folder frontend
cd frontend

# Install dependencies
npm install
```

## ⚙️ Konfigurasi

### **1. Database Configuration**
Edit file `backend/.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sinko_manufacturing
DB_USERNAME=root
DB_PASSWORD=
```

### **2. Frontend API Configuration**
Edit file `frontend/src/services/api.ts`:
```typescript
const API_BASE_URL = 'http://localhost:8000/api'
```

### **3. CORS Configuration**
Edit file `backend/config/cors.php`:
```php
'allowed_origins' => ['http://localhost:5173'],
```

## 🚀 Menjalankan Aplikasi

### **1. Start Backend Server**
```bash
# Masuk ke folder backend
cd backend

# Start Laravel server
php artisan serve
```
Backend akan berjalan di: `http://localhost:8000`

### **2. Start Frontend Server**
```bash
# Masuk ke folder frontend (terminal baru)
cd frontend

# Start development server
npm run dev
```
Frontend akan berjalan di: `http://localhost:5173`

### **3. Access Application**
Buka browser dan akses: `http://localhost:5173`

## 📁 Struktur Project

```
Sinko/
├── backend/                 # Laravel Backend
│   ├── app/
│   │   ├── Http/Controllers/    # API Controllers
│   │   ├── Models/              # Eloquent Models
│   │   └── ...
│   ├── database/
│   │   ├── migrations/          # Database Migrations
│   │   └── seeders/             # Database Seeders
│   ├── routes/
│   │   └── api.php              # API Routes
│   ├── config/                  # Configuration Files
│   ├── vendor/                  # Composer Dependencies
│   └── .env                     # Environment Variables
├── frontend/                # Vue.js Frontend
│   ├── src/
│   │   ├── pages/               # Vue Pages
│   │   │   ├── PPIC/            # PPIC Module Pages
│   │   │   ├── Produksi/        # Production Module Pages
│   │   │   └── Dashboard.vue    # Manager Dashboard
│   │   ├── components/          # Vue Components
│   │   ├── services/            # API Services
│   │   ├── router/              # Vue Router
│   │   └── composables/         # Vue Composables
│   ├── node_modules/            # NPM Dependencies
│   └── package.json             # NPM Configuration
└── README.md                # Documentation
```

## 🔌 API Documentation

### **Authentication Endpoints**
```
POST /api/login              # User Login
GET  /api/user               # Get Current User
POST /api/logout             # User Logout
```

### **PPIC Endpoints**
```
GET    /api/products                    # Get Products
POST   /api/products                    # Create Product
GET    /api/products/{id}               # Get Product
PUT    /api/products/{id}               # Update Product
DELETE /api/products/{id}               # Delete Product

GET    /api/production-plans            # Get Production Plans
POST   /api/production-plans            # Create Production Plan
GET    /api/production-plans/{id}       # Get Production Plan
PUT    /api/production-plans/{id}       # Update Production Plan
DELETE /api/production-plans/{id}       # Delete Production Plan
POST   /api/production-plans/{id}/approve # Approve Plan
POST   /api/production-plans/{id}/reject  # Reject Plan
```

### **Production Endpoints**
```
GET    /api/production-orders           # Get Production Orders
GET    /api/production-orders/{id}      # Get Production Order
POST   /api/production-orders/{id}/start    # Start Production
POST   /api/production-orders/{id}/complete # Complete Production

GET    /api/production-results          # Get Production Results
POST   /api/production-results          # Create Production Result
```

### **Report Endpoints**
```
GET  /api/production-reports/weekly     # Weekly Production Report
GET  /api/production-reports/monthly    # Monthly Production Report
POST /api/production-reports/download/pdf   # Download PDF Report
POST /api/production-reports/download/excel # Download Excel Report

GET  /api/ppic-reports/weekly           # Weekly PPIC Report
GET  /api/ppic-reports/monthly          # Monthly PPIC Report
GET  /api/ppic-reports/quarterly        # Quarterly PPIC Report
GET  /api/ppic-reports/yearly           # Yearly PPIC Report
POST /api/ppic-reports/download/pdf     # Download PPIC PDF
POST /api/ppic-reports/download/excel   # Download PPIC Excel
```

## 👥 User Roles

### **Manager**
- ✅ Dashboard lengkap dengan statistik real-time
- ✅ Akses semua laporan produksi
- ✅ Download laporan PDF/Excel
- ✅ Monitoring semua modul

### **PPIC Staff**
- ✅ Manajemen produk (CRUD)
- ✅ Rencana produksi (CRUD)
- ✅ Persetujuan rencana
- ✅ Laporan PPIC periodik
- ✅ Download laporan PPIC

### **Production Staff**
- ✅ View order produksi
- ✅ Start/Complete production
- ✅ Quality control
- ✅ Progress tracking
- ✅ Laporan produksi

## 🔧 Troubleshooting

### **Backend Issues**

#### **1. Composer Install Error**
```bash
# Clear composer cache
composer clear-cache

# Reinstall dependencies
composer install --no-cache
```

#### **2. Database Connection Error**
```bash
# Check database configuration
php artisan config:clear

# Test database connection
php artisan tinker
# DB::connection()->getPdo();
```

#### **3. Migration Error**
```bash
# Reset migrations
php artisan migrate:reset
php artisan migrate

# Or rollback and migrate
php artisan migrate:rollback
php artisan migrate
```

### **Frontend Issues**

#### **1. NPM Install Error**
```bash
# Clear npm cache
npm cache clean --force

# Delete node_modules and reinstall
rm -rf node_modules
npm install
```

#### **2. API Connection Error**
- Check if backend server is running
- Verify API_BASE_URL in `api.ts`
- Check CORS configuration

#### **3. Build Error**
```bash
# Clear Vite cache
npm run build -- --force

# Or delete .vite folder
rm -rf .vite
npm run dev
```

### **Common Issues**

#### **1. Port Already in Use**
```bash
# Kill process on port 8000 (Backend)
netstat -ano | findstr :8000
taskkill /PID <PID> /F

# Kill process on port 5173 (Frontend)
netstat -ano | findstr :5173
taskkill /PID <PID> /F
```

#### **2. Permission Denied**
```bash
# Give full permission to storage folder
chmod -R 775 backend/storage
chmod -R 775 backend/bootstrap/cache
```

## 📞 Support

Jika mengalami masalah atau butuh bantuan:

1. **Check Logs**
   - Backend: `backend/storage/logs/laravel.log`
   - Frontend: Browser Console

2. **Common Solutions**
   - Restart both servers
   - Clear cache
   - Check database connection
   - Verify environment configuration

3. **Development Tips**
   - Use `php artisan serve --host=0.0.0.0` for network access
   - Use `npm run dev -- --host` for network access
   - Check `.env` file configuration

## 📄 License

This project is licensed under the MIT License.


