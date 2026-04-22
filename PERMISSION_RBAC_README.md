# Permission-Based RBAC System

## Overview

The application now uses a scalable permission-based Role-Based Access Control (RBAC) system instead of hardcoded roles in routes. This allows for fine-grained access control and easy scalability.

## Key Components

### 1. Custom Permission Middleware
- **Middleware**: `PermissionMiddleware` (`has_permission` alias)
- **Location**: `app/Http/Middleware/PermissionMiddleware.php`
- **Function**: Checks if the authenticated user has any of the specified permissions

### 2. Permission Configuration
- **File**: `config/permissions.php`
- **Structure**: Permissions are organized in groups with names and labels
- **Groups**:
  - Dashboard
  - Users Management
  - Roles Management
  - Products Management
  - Orders Management
  - Categories Management
  - Hero Banner Management
  - Vendor Requests Management
  - Seller Dashboard

### 3. Route Protection
Routes are now protected using permission-based middleware instead of role-based middleware:

```php
// Old way (hardcoded roles)
Route::middleware('role:admin|manager|Seller')->group(function () {
    // routes
});

// New way (permission-based)
Route::middleware('has_permission:view dashboard,create product')->group(function () {
    // routes
});
```

## Permission Assignment

### Admin Role
- Has ALL permissions
- Can access all admin functionality

### Seller Role
- `view dashboard` - Access to dashboard
- `access seller dashboard` - Seller-specific dashboard features
- `manage own products` - Seller-specific product management
- `view products`, `create product`, `edit product`, `delete product` - Product CRUD operations
- `view orders` - View orders

### Customer Role
- `view products` - Browse products
- `view orders` - View their own orders

### User Role
- `view products` - Basic product browsing

## Usage Examples

### Adding New Permissions
1. Add to `config/permissions.php`:
```php
'New Feature' => [
    ['name' => 'view new feature', 'label' => 'View New Feature'],
    ['name' => 'manage new feature', 'label' => 'Manage New Feature'],
],
```

2. Update `RoleSeeder.php` to assign permissions to roles

3. Use in routes:
```php
Route::middleware('has_permission:view new feature')->get('/new-feature', [Controller::class, 'index']);
```

### Checking Permissions in Controllers/Views
```php
// In controller
if (auth()->user()->hasPermissionTo('create product')) {
    // Allow creation
}

// In Blade template
@if(auth()->user()->hasPermissionTo('manage users'))
    <a href="{{ route('admin.users.index') }}">Manage Users</a>
@endif
```

## Benefits

1. **Scalability**: Easy to add new permissions without changing route middleware
2. **Granular Control**: Fine-grained permissions for specific actions
3. **Maintainability**: No hardcoded role checks in routes
4. **Flexibility**: Users can have multiple roles with different permission combinations
5. **Backward Compatibility**: Existing functionality preserved while enabling future expansion

## Migration Notes

- All existing admin routes now use permission-based access
- Seller routes use the same permission system
- Dashboard shows role-specific content based on permissions
- No breaking changes to existing user experience</content>
<parameter name="filePath">c:\xampp\htdocs\clustor_internship\hero_section_e-commerce\electro-mart\PERMISSION_RBAC_README.md