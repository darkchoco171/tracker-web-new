# Panduan Migration Database

## Migration yang Telah Dibuat

### 1. **AddUniqueConstraintsToMembersMigration**
- Menambahkan UNIQUE constraint untuk `username` dan `email` di tabel `tbl_members`
- Mencegah duplikasi username dan email

### 2. **AddIndexesForPerformanceMigration**
- Menambahkan index untuk meningkatkan performa query
- Index pada foreign key dan field yang sering digunakan untuk filtering/sorting

### 3. **AddForeignKeyConstraintsMigration**
- Menambahkan foreign key constraints untuk menjaga integritas data
- Cascade delete/update untuk relasi antar tabel

### 4. **AddDataValidationConstraintsMigration**
- Menambahkan NOT NULL constraints untuk field wajib
- Menambahkan default values untuk field tertentu

## Cara Menjalankan Migration

### 1. **Jalankan Semua Migration**
```bash
php spark migrate
```

### 2. **Jalankan Migration Tertentu**
```bash
php spark migrate --path app/Database/Migrations/2025-01-15-000001_AddUniqueConstraintsToMembersMigration.php
```

### 3. **Rollback Migration**
```bash
php spark migrate:rollback
```

### 4. **Refresh Migration (Rollback + Migrate)**
```bash
php spark migrate:refresh
```

## Struktur Database Setelah Migration

### **Tabel tbl_members**
```sql
CREATE TABLE tbl_members (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    fullname VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    role VARCHAR(50) NOT NULL DEFAULT 'pengunjung',
    created_at DATETIME,
    updated_at DATETIME
);
```

### **Tabel tbl_tasks**
```sql
CREATE TABLE tbl_tasks (
    tasks_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    priority VARCHAR(50) NOT NULL DEFAULT 'Medium',
    deadline DATE NULL,
    created_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES tbl_members(user_id) ON DELETE CASCADE,
    INDEX idx_tasks_user_created (user_id, created_at)
);
```

### **Tabel tbl_reminders**
```sql
CREATE TABLE tbl_reminders (
    reminder_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    remind_at DATETIME NOT NULL,
    is_sent TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES tbl_members(user_id) ON DELETE CASCADE,
    INDEX idx_reminders_user_remind (user_id, remind_at),
    INDEX idx_reminders_is_sent (is_sent)
);
```

### **Tabel tbl_pomodoro_sessions**
```sql
CREATE TABLE tbl_pomodoro_sessions (
    pomodoro_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    task_id INT,
    session_start DATETIME,
    session_end DATETIME,
    completed TINYINT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES tbl_members(user_id) ON DELETE CASCADE,
    FOREIGN KEY (task_id) REFERENCES tbl_tasks(tasks_id) ON DELETE CASCADE,
    INDEX idx_pomodoro_user_session (user_id, session_start),
    INDEX idx_pomodoro_task (task_id)
);
```

### **Tabel tbl_reports**
```sql
CREATE TABLE tbl_reports (
    report_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    period VARCHAR(100),
    generated_at DATETIME,
    file_name VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES tbl_members(user_id) ON DELETE CASCADE,
    INDEX idx_reports_user_generated (user_id, generated_at)
);
```

### **Tabel tbl_timers**
```sql
CREATE TABLE tbl_timers (
    timer_id INT PRIMARY KEY AUTO_INCREMENT,
    task_id INT,
    start_time DATETIME,
    end_time DATETIME,
    duration INT,
    method VARCHAR(50),
    created_at DATETIME,
    FOREIGN KEY (task_id) REFERENCES tbl_tasks(tasks_id) ON DELETE CASCADE,
    INDEX idx_timers_task_created (task_id, created_at)
);
```

### **Tabel tbl_notifications**
```sql
CREATE TABLE tbl_notifications (
    notifications_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    message TEXT,
    is_read TINYINT DEFAULT 0,
    created_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES tbl_members(user_id) ON DELETE CASCADE,
    INDEX idx_notifications_user_read (user_id, is_read)
);
```

## Manfaat Setelah Migration

### 1. **Integritas Data**
- Mencegah duplikasi username/email
- Foreign key constraints menjaga relasi data
- NOT NULL constraints mencegah data kosong

### 2. **Performa Query**
- Index pada foreign key mempercepat JOIN
- Index pada field yang sering di-filter/sort
- Composite index untuk query yang kompleks

### 3. **Keamanan**
- Cascade delete/update otomatis
- Validasi data di level database
- Mencegah orphaned records

## Troubleshooting

### **Error: Duplicate Entry**
Jika ada error duplicate entry saat menjalankan migration:
1. Cek apakah ada data duplikat di database
2. Bersihkan data duplikat terlebih dahulu
3. Jalankan migration lagi

### **Error: Foreign Key Constraint**
Jika ada error foreign key:
1. Pastikan tabel parent sudah ada
2. Pastikan data di tabel child valid
3. Update data yang tidak valid terlebih dahulu

### **Error: Column Cannot Be Null**
Jika ada error NOT NULL:
1. Update data yang NULL terlebih dahulu
2. Atau gunakan default value yang sesuai 