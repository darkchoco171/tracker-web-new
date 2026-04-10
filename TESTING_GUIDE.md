# Panduan Testing Fitur Tracker Web

## Persiapan Testing
1. Pastikan server berjalan di `http://localhost:8080`
2. Login sebagai admin/user yang sudah terdaftar
3. Pastikan database sudah ter-migrate dengan benar

## 1. Testing Modul Member

### Create Member
1. Buka menu Member → Add New
2. Isi form dengan data:
   - Name: "Test Member"
   - Email: "test@example.com"
   - Phone: "08123456789"
   - Address: "Jl. Test No. 123"
3. Klik Save
4. **Expected**: Member berhasil disimpan, redirect ke list member

### Read Member
1. Buka menu Member → List
2. **Expected**: Tampil daftar member dengan data yang baru dibuat
3. Klik tombol View pada member yang baru dibuat
4. **Expected**: Tampil detail member

### Update Member
1. Dari list member, klik tombol Edit
2. Ubah data member (misal: nama menjadi "Test Member Updated")
3. Klik Save
4. **Expected**: Data member berhasil diupdate

### Delete Member
1. Dari list member, klik tombol Delete
2. Konfirmasi delete
3. **Expected**: Member berhasil dihapus dari list

## 2. Testing Modul Task

### Create Task
1. Buka menu Task → Add New
2. Isi form dengan data:
   - Title: "Test Task"
   - Description: "Ini adalah task untuk testing"
   - Priority: "High"
   - Status: "Pending"
   - Due Date: Pilih tanggal besok
3. Klik Save
4. **Expected**: Task berhasil disimpan

### Read Task
1. Buka menu Task → List
2. **Expected**: Tampil daftar task dengan task baru
3. Klik tombol View
4. **Expected**: Tampil detail task

### Update Task
1. Klik tombol Edit pada task
2. Ubah status menjadi "In Progress"
3. Klik Save
4. **Expected**: Status task berhasil diupdate

### Delete Task
1. Klik tombol Delete
2. Konfirmasi delete
3. **Expected**: Task berhasil dihapus

## 3. Testing Modul Reminder

### Create Reminder
1. Buka menu Reminder → Add New
2. Isi form dengan data:
   - Title: "Test Reminder"
   - Message: "Ini adalah reminder untuk testing"
   - Reminder Date: Pilih tanggal besok
   - Reminder Time: Pilih waktu
3. Klik Save
4. **Expected**: Reminder berhasil disimpan

### Read/Update/Delete Reminder
- Lakukan testing serupa seperti Task

## 4. Testing Modul Pomodoro

### Create Pomodoro Session
1. Buka menu Pomodoro → Add New
2. Isi form dengan data:
   - Task: Pilih task yang sudah dibuat
   - Duration: 25 (menit)
   - Break Duration: 5 (menit)
3. Klik Save
4. **Expected**: Session pomodoro berhasil dibuat

### Testing Timer Functionality
1. Dari list pomodoro, klik tombol Start
2. **Expected**: Timer mulai berjalan
3. Test pause dan resume
4. **Expected**: Timer bisa di-pause dan resume

## 5. Testing Modul Timer

### Create Timer
1. Buka menu Timer → Add New
2. Isi form dengan data:
   - Title: "Test Timer"
   - Duration: 60 (menit)
   - Description: "Timer untuk testing"
3. Klik Save
4. **Expected**: Timer berhasil dibuat

### Testing Timer Controls
1. Klik tombol Start
2. **Expected**: Timer mulai berjalan
3. Test pause, resume, dan stop
4. **Expected**: Semua kontrol berfungsi

## 6. Testing Modul Report

### Generate Report
1. Buka menu Report → Add New
2. Pilih periode laporan
3. Pilih tipe laporan (Task, Timer, dll)
4. Klik Generate
5. **Expected**: Laporan berhasil dibuat dan ditampilkan

## 7. Testing Validasi dan Error Handling

### Test Required Fields
1. Coba submit form kosong
2. **Expected**: Muncul pesan error validasi

### Test Unique Constraints
1. Coba buat member dengan email yang sudah ada
2. **Expected**: Muncul pesan error "Email sudah terdaftar"

### Test Foreign Key Constraints
1. Coba hapus member yang masih memiliki task
2. **Expected**: Muncul pesan error atau mencegah delete

## 8. Testing Performance

### Test dengan Data Banyak
1. Buat beberapa data dummy (10-20 records)
2. Test pagination di list view
3. **Expected**: Loading cepat, pagination berfungsi

### Test Search/Filter
1. Gunakan fitur search di list view
2. **Expected**: Hasil pencarian akurat dan cepat

## Checklist Testing

- [ ] Member CRUD berfungsi
- [ ] Task CRUD berfungsi
- [ ] Reminder CRUD berfungsi
- [ ] Pomodoro CRUD berfungsi
- [ ] Timer CRUD berfungsi
- [ ] Report generation berfungsi
- [ ] Validasi form berfungsi
- [ ] Error handling berfungsi
- [ ] Pagination berfungsi
- [ ] Search/Filter berfungsi
- [ ] Unique constraints berfungsi
- [ ] Foreign key constraints berfungsi

## Troubleshooting

Jika ada error, cek:
1. Log error di `writable/logs/`
2. Database connection
3. File permissions
4. Session data

## Catatan Penting

- Pastikan semua ID fields menggunakan nama yang benar (task_id, reminder_id, dll)
- Test delete operations dengan hati-hati
- Backup database sebelum testing extensive
- Dokumentasikan semua bug yang ditemukan 