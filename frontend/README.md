# Sinko Frontend

Frontend aplikasi Sinko - Sistem Informasi Produksi dan PPIC

## Struktur Proyek

```
frontend/src/
├── components/          # Komponen yang dapat digunakan kembali
│   └── StatusBadge.vue  # Badge untuk menampilkan status
├── pages/               # Halaman-halaman aplikasi
│   ├── Dashboard.vue    # Dashboard utama
│   ├── PPIC/            # Modul PPIC
│   │   ├── RencanaList.vue   # Daftar rencana produksi
│   │   └── RencanaForm.vue   # Form buat/edit rencana
│   └── Produksi/        # Modul Produksi
│       ├── OrderList.vue     # Daftar order produksi
│       └── OrderDetail.vue   # Detail order produksi
├── router/              # Konfigurasi routing
│   └── index.ts        # Router Vue Router
├── services/            # Service untuk API
│   └── api.ts          # Service API
├── App.vue             # Komponen utama aplikasi
└── main.ts             # Entry point aplikasi
```

## Fitur yang Sudah Dibuat

### 🏠 Dashboard
- Overview statistik PPIC dan Produksi
- Quick actions untuk aksi cepat
- Recent activities feed
- Responsive design

### 📋 Modul PPIC
- **RencanaList**: Daftar rencana produksi dengan filter dan pencarian
- **RencanaForm**: Form untuk membuat/edit rencana produksi
- Status workflow: Dibuat → Menunggu Persetujuan → Disetujui/Ditolak → Diproses
- Approval system untuk manager
- Material requirements management

### 🏭 Modul Produksi
- **OrderList**: Daftar order produksi dengan progress tracking
- **OrderDetail**: Detail lengkap order dengan timeline dan hasil produksi
- Status workflow: Menunggu → Sedang Dikerjakan → Selesai
- Progress tracking dengan visual progress bar
- Quality control dan reject tracking
- Material usage monitoring

### 🎨 UI/UX Features
- Modern, clean design dengan Material Design principles
- Responsive layout untuk desktop dan mobile
- Sidebar navigation dengan collapsible menu
- Status badges dengan color coding
- Loading states dan error handling
- Form validation dan user feedback

## Teknologi yang Digunakan

- **Vue 3** dengan Composition API
- **TypeScript** untuk type safety
- **Vue Router 4** untuk routing
- **Axios** untuk HTTP requests
- **CSS Grid & Flexbox** untuk layout
- **Responsive Design** dengan mobile-first approach

## Cara Menjalankan

1. Install dependencies:
   ```bash
   npm install
   ```

2. Jalankan development server:
   ```bash
   npm run dev
   ```

3. Build untuk production:
   ```bash
   npm run build
   ```

## Status Pengembangan

✅ **Selesai:**
- Struktur dasar aplikasi
- Dashboard dengan statistik
- Modul PPIC lengkap
- Modul Produksi lengkap
- Routing dan navigasi
- Responsive design
- Status management system

🔄 **Perlu Integrasi:**
- API backend integration
- Authentication system
- Real-time data updates
- File upload untuk dokumen
- Print/export functionality

## Catatan Pengembangan

- Semua data saat ini menggunakan mock data
- Perlu integrasi dengan backend API
- Form validation perlu disesuaikan dengan business rules
- Error handling perlu diperkuat
- Testing belum diimplementasikan