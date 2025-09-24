# Copilot Instructions - Koperasi Ar-Raudhoh System

## Project Architecture

This is a **Laravel 12 + Filament v3** cooperative management system with **multi-panel architecture** and comprehensive audit trails. The system uses a **unified login** that redirects users to role-specific panels:

- `/admin` - Full system administration
- `/anggota` - Member savings management 
- `/bendahara` - Treasurer financial operations
- `/kepalayayasan` - Foundation head reports-only access

### Key Architectural Patterns

**Multi-Panel Filament Structure**: Each role has its own `PanelProvider` in `app/Providers/Filament/`:
- `AdminPanelProvider.php` - Complete CRUD access to all resources
- `AnggotaPanelProvider.php` - Limited to savings transactions 
- `BendaharaPanelProvider.php` - Financial operations and inventory
- `KepalayayasanPanelProvider.php` - Read-only reports access
- `LoginPanelProvider.php` - Unified authentication entry point

**Custom Authentication Flow**: The `CustomLoginResponse` class (`app/Http/Responses/`) handles role-based redirects after login using `UserRole` and `Roles` models to determine destination panels.

**Audit Trail System**: Comprehensive logging with three components:
- `AuthLog` - Login/logout activities with IP tracking
- `DataChangeLog` - All CRUD operations with old/new values
- `ActivityLog` - User actions and system events

## Core Domain Models

**Financial Core**: `SavingsTransaction`, `Loan`, `LoanPayment`, `Expense`, `CashFlow`
**Inventory**: `Product`, `Purchase`, `Sale`, `StockMovementLog`, `StockAdjustment` 
**Membership**: `User`, `UserRole`, `Cooperation`, `ShuDistribution`
**System**: `SystemSetting`, `Roles`, `Permissions`

## Development Workflows

**Testing**: Use the custom bash scripts for rapid testing:
```bash
./test_audit_simple.sh    # Audit trail functionality
./test_login_redirect.sh  # Multi-role login flow  
./test_reports.sh         # Report generation
./test_stock.sh           # Inventory operations
```

**Database**: MySQL with `db_koperasi_arroudhoh` database. Migration files follow chronological naming with business domain prefixes.

**Asset Building**: Vite with TailwindCSS v4. Run `npm run dev` for development, `npm run build` for production.

## Critical Conventions

**Role-Based Resource Access**: Resources are distributed across panels - don't add admin-only resources to member panels. Check existing `PanelProvider` configurations.

**Audit Trail Integration**: All model changes trigger `DataChangeLog` entries. Use observers in `app/Observers/` for automatic logging.

**Report Architecture**: Complex reports are Filament Pages (`app/Filament/Pages/`) with export capabilities. Follow the pattern in `FinancialReport.php` for period filtering and PDF generation.

**Stock Management**: All inventory changes must create `StockMovementLog` entries with proper `reference_type` and `reference_id` linking.

**Multi-Cooperation Support**: The system supports multiple cooperations - always filter by `cooperation_id` in queries and respect data isolation.

## Testing Patterns

**Comprehensive Test Suite**: 85+ test methods across 8 test files in `tests/Feature/Reports/`. Follow existing patterns for:
- Period-based filtering 
- Role-based access restrictions
- Export functionality validation
- Data isolation between cooperations

**Custom Test Commands**: Use `php artisan tinker` for quick model testing. Test configuration is in `phpunit.xml` with proper test database setup.

## Integration Points

**PDF Generation**: Uses `barryvdh/laravel-dompdf` for report exports
**Excel Export**: `maatwebsite/excel` for spreadsheet generation  
**File Storage**: Public disk for uploads, configured in `config/filament.php`

When working with reports, always verify export functionality and respect the role-based access patterns established in the documentation files (`*_DOCUMENTATION.md`).