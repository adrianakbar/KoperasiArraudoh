# Fitur Log Aktivitas (Audit Trail) - Sistem Koperasi

## Overview

Fitur Log Aktivitas (Audit Trail) adalah sistem komprehensif untuk melacak dan mencatat semua aktivitas pengguna di sistem koperasi. Fitur ini mencakup tiga komponen utama:

1. **Riwayat Login** - Mencatat semua aktivitas autentikasi
2. **Riwayat Perubahan Data** - Mencatat semua perubahan data di database
3. **Aktivitas Pengguna** - Mencatat semua aktivitas pengguna di sistem

## Fitur Utama

### 🔐 Riwayat Login
- Login berhasil
- Logout
- Percobaan login gagal
- Deteksi aktivitas mencurigakan
- Informasi browser dan IP address

### 📊 Riwayat Perubahan Data
- Tracking semua operasi CRUD (Create, Read, Update, Delete)
- Menyimpan nilai lama dan baru
- Perbandingan perubahan data
- Filter berdasarkan tabel dan aksi

### 👤 Aktivitas Pengguna
- Akses halaman
- Generasi laporan
- Operasi file
- Perubahan konfigurasi
- Perubahan permission

## Struktur Database

### Tabel `activity_logs`
```sql
- id (bigint, primary key)
- cooperation_id (bigint, foreign key)
- user_id (bigint, foreign key)
- action (varchar 100)
- module (varchar 50)
- description (text)
- ip_address (varchar 45)
- user_agent (text)
- created_at (timestamp)
```

### Tabel `auth_logs`
```sql
- id (bigint, primary key)
- cooperation_id (bigint, foreign key, nullable)
- user_id (bigint, foreign key, nullable)
- ip_address (varchar 45)
- user_agent (text)
- action (enum: login, logout, failed_login)
- created_at (timestamp)
```

### Tabel `data_change_logs`
```sql
- id (bigint, primary key)
- cooperation_id (bigint, foreign key)
- user_id (bigint, foreign key)
- table_name (varchar 50)
- record_id (bigint)
- action (enum: create, update, delete)
- old_values (json)
- new_values (json)
- changed_at (timestamp)
```

## Komponen Sistem

### 1. Service Layer
- **AuditTrailService**: Service utama untuk logging
- Metode: `logAuth()`, `logActivity()`, `logDataChange()`
- Konfigurasi fleksibel melalui config file

### 2. Observer Pattern
- **AuditTrailObserver**: Observer universal untuk semua model
- Otomatis tracking perubahan data
- Exclude model tertentu yang tidak perlu di-track

### 3. Event Listeners
- **AuthenticationListener**: Menangani event autentikasi
- Event: Login, Logout, Failed Login, dll

### 4. Middleware
- **LogUserActivity**: Middleware untuk tracking page access
- Filter route dan user agent tertentu

### 5. Filament Resources
- **ActivityLogResource**: Management log aktivitas
- **AuthLogResource**: Management log autentikasi  
- **DataChangeLogResource**: Management log perubahan data

### 6. Dashboard Widgets
- **AuditTrailStatsWidget**: Statistik audit trail
- **RecentActivitiesWidget**: Aktivitas terbaru

## Konfigurasi

File konfigurasi: `config/audit.php`

### Settings Utama:
```php
// Enable/disable audit trail
'enabled' => true,

// Data retention (hari)
'retention_days' => 90,

// Activity logging options
'activity_logging' => [
    'page_access' => true,
    'data_changes' => true,
    'authentication' => true,
    'file_operations' => true,
    'report_generation' => true,
],

// Excluded models
'excluded_models' => [
    'App\Models\ActivityLog',
    'App\Models\AuthLog',
    'App\Models\DataChangeLog',
],

// Sensitive fields (tidak akan di-log)
'sensitive_fields' => [
    'password',
    'remember_token',
    'api_token',
],
```

## Penggunaan

### Manual Logging
```php
use App\Services\AuditTrailService;

// Log authentication
AuditTrailService::logAuth('login', $userId, $cooperationId);

// Log general activity
AuditTrailService::logActivity(
    'view', 
    'inventory', 
    'Viewed product list'
);

// Log data changes
AuditTrailService::logDataChange($model, 'update');

// Log file operations
AuditTrailService::logFileActivity('upload', 'document.pdf', '/uploads/');

// Log report generation
AuditTrailService::logReportGeneration('sales_report', $parameters);
```

### Automatic Logging
Sistem akan otomatis log:
- Semua perubahan data melalui Observer
- Login/logout melalui Event Listener
- Page access melalui Middleware

## Commands

### 1. Cleanup Old Logs
```bash
php artisan audit:cleanup --days=90
```

### 2. Generate Test Data
```bash
php artisan audit:generate-test-data --count=100
```

## Keamanan & Compliance

### Privacy Protection
- Anonymisasi IP address (opsional)
- Exclude field sensitive
- Filter user agent tertentu

### Security Features
- Deteksi failed login berlebihan
- Tracking suspicious activity
- Immutable audit records

### Compliance
- Minimum retention 30 hari
- Complete audit trail
- GDPR compliant (dengan anonymization)

## Performance Optimization

### Database Indexing
```sql
-- Recommended indexes
CREATE INDEX idx_activity_logs_cooperation_created ON activity_logs(cooperation_id, created_at);
CREATE INDEX idx_auth_logs_cooperation_created ON auth_logs(cooperation_id, created_at);
CREATE INDEX idx_data_change_logs_table_record ON data_change_logs(table_name, record_id);
```

### Cleanup Schedule
Tambahkan ke `app/Console/Kernel.php`:
```php
$schedule->command('audit:cleanup')->monthly();
```

### Queue Processing (Opsional)
Set `AUDIT_QUEUE_LOGGING=true` untuk async processing.

## Monitoring & Alerts

### Dashboard Widgets
- Statistik harian/mingguan
- Failed login alerts
- Suspicious activity detection

### Filament Resources
- Filter dan search advanced
- Export capabilities
- Data comparison tools

## Troubleshooting

### Common Issues

1. **Too many logs**: Adjust retention period atau enable cleanup
2. **Performance impact**: Enable queue processing
3. **Storage space**: Regular cleanup dan archiving

### Debug Mode
Set `AUDIT_TRAIL_ENABLED=false` untuk disable sementara.

## Roadmap

### Planned Features
- [ ] Email notifications untuk suspicious activity
- [ ] Advanced analytics dashboard
- [ ] API audit logging
- [ ] Real-time monitoring
- [ ] Data export/import tools
- [ ] Integration dengan external SIEM

### Version History
- **v1.0**: Initial implementation
- **v1.1**: Dashboard widgets
- **v1.2**: Advanced filtering
- **v1.3**: Performance optimization

## Support

Untuk pertanyaan atau issues, silakan contact developer team atau buat issue di repository.

## License

Proprietary - Sistem Koperasi Internal Use Only
