# Phase 2: Quick Reference & Quick Start Guide

## 🚀 Quick Start - Getting Started with Phase 2

### 1. Database Setup
```bash
php artisan migrate
php artisan db:seed
```

### 2. Create Test Seller Account
```bash
# Via artisan command or registration
# Assign 'seller' role to user
php artisan tinker
> $user = User::find(1);
> $user->assignRole('seller');
```

### 3. Access Seller Dashboard
```
URL: http://localhost/electro-mart/seller/dashboard
Username: seller@example.com
Password: password
```

### 4. Admin Panel
```
URL: http://localhost/electro-mart/admin/dashboard
Username: admin@example.com
Password: password
```

---

## 📋 Controller Mapping Quick Reference

### SELLER CONTROLLERS

| Controller | Routes | Key Methods |
|-----------|--------|-------------|
| **DashboardController** | `/seller/dashboard` | index(), getStats(), getChartData() |
| **ProductController** | `/seller/products/*` | index(), store(), update(), delete() |
| **OrderController** | `/seller/orders/*` | index(), show(), updateStatus() |
| **EarningsController** | `/seller/earnings/*` | index(), reports(), getData() |
| **WithdrawalController** | `/seller/withdrawals/*` | index(), store(), show() |
| **ProfileController** | `/seller/profile/*` | show(), update(), uploadDocument() |

### ADMIN CONTROLLERS

| Controller | Routes | Key Methods |
|-----------|--------|-------------|
| **ProductApprovalController** | `/admin/products/*` | index(), approve(), reject() |
| **SellerManagementController** | `/admin/sellers/*` | index(), verify(), toggleStatus() |
| **WithdrawalApprovalController** | `/admin/withdrawals/*` | index(), approve(), reject() |

---

## 🔑 Key Route Groups

### For Sellers (Authenticated + Seller Role)
```
/seller/dashboard
/seller/products
/seller/orders
/seller/earnings
/seller/withdrawals
/seller/profile
```

### For Admins (Authenticated + Admin Role)
```
/admin/products/pending
/admin/sellers
/admin/withdrawals
```

---

## 📁 File Structure Created

```
app/Http/Controllers/
├── Seller/
│   ├── DashboardController.php
│   ├── ProductController.php
│   ├── OrderController.php
│   ├── EarningsController.php
│   ├── WithdrawalController.php
│   └── ProfileController.php
└── Admin/
    ├── ProductApprovalController.php
    ├── SellerManagementController.php
    └── WithdrawalApprovalController.php

app/Http/Requests/Seller/
├── StoreProductRequest.php
├── UpdateProductRequest.php
├── UpdateProfileRequest.php
└── WithdrawalRequest.php

resources/views/
├── seller/
│   ├── layout.blade.php
│   ├── dashboard.blade.php
│   ├── products/
│   │   ├── index.blade.php
│   │   └── create.blade.php
│   ├── orders/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── earnings/
│   │   └── index.blade.php
│   ├── withdrawals/
│   │   ├── index.blade.php
│   │   └── request.blade.php
│   └── profile/
│       ├── show.blade.php
│       ├── edit.blade.php
│       ├── bank-details.blade.php
│       └── documents.blade.php
└── admin/
    └── sellers/
    └── products/
    └── withdrawals/
```

---

## 🔐 Security Measures Implemented

✅ **Authentication & Authorization**
- Laravel Sanctum for API auth
- Role-based access control (Spatie)
- Resource ownership verification
- Policy-based authorization

✅ **Data Protection**
- Form request validation
- CSRF protection
- File upload validation
- Sensitive data encryption

✅ **Audit & Logging**
- Activity logging for all seller actions
- IP address tracking
- Change history with before/after
- Admin actions tracked

---

## 📊 Main Features Checklist

**Dashboard**
- [x] Statistics cards (products, orders, earnings, balance)
- [x] Chart.js charts (sales trend, order status, top products)
- [x] Recent orders table
- [x] Seller rating display

**Products**
- [x] Create/edit/delete products
- [x] Image management (upload, delete, set primary)
- [x] Approval status tracking
- [x] Search & filter

**Orders**
- [x] View seller's orders
- [x] Update fulfillment status
- [x] Generate invoices
- [x] Track earnings per order

**Earnings**
- [x] Dashboard summary
- [x] Monthly/yearly reports
- [x] Commission breakdown
- [x] Chart data API

**Withdrawals**
- [x] Request withdrawal form
- [x] History tracking
- [x] Bank details management
- [x] Status indicators

**Profile**
- [x] Edit shop information
- [x] Upload logo & banner
- [x] Manage bank details
- [x] Upload verification documents

**Admin**
- [x] Product approval queue
- [x] Seller verification
- [x] Account activation/deactivation
- [x] Document verification
- [x] Withdrawal approvals

---

## 🎯 Usage Workflow

### Seller Workflow
```
1. Login to seller dashboard
   ↓
2. Create product & upload images
   ↓
3. Submit for approval (pending)
   ↓
4. Admin reviews & approves
   ↓
5. Product appears in store
   ↓
6. Customer orders product
   ↓
7. Seller updates order status
   ↓
8. Order delivered → Earnings credited
   ↓
9. Seller requests withdrawal
   ↓
10. Admin approves withdrawal
   ↓
11. Amount transferred to bank
```

### Admin Workflow
```
1. Login to admin dashboard
   ↓
2. Review pending products
   ↓
3. Approve/reject products
   ↓
4. Review seller registrations
   ↓
5. Verify seller documents
   ↓
6. Activate/deactivate sellers
   ↓
7. Review withdrawal requests
   ↓
8. Approve/reject withdrawals
   ↓
9. Process payments
```

---

## 🔧 Configuration & Setup

### Environment Variables Needed
```
COMMISSION_PERCENTAGE=10
MIN_WITHDRAWAL_AMOUNT=100
MAX_WITHDRAWAL_AMOUNT=100000
BANK_TRANSFER_PROCESSING_DAYS=3
```

### Services Integration
- Laravel Mail (email notifications)
- File Storage (images, documents)
- Database (MySQL 8.0+)

---

## 📞 Common API Endpoints

### GET Requests
```
GET /seller/dashboard/stats
GET /seller/earnings/data?days=30
GET /seller/orders
GET /seller/withdrawals
GET /admin/sellers
GET /admin/products/pending
```

### POST Requests
```
POST /seller/products
POST /seller/withdrawals
POST /seller/profile/documents
POST /admin/products/{id}/approve
POST /admin/sellers/{id}/verify
POST /admin/withdrawals/{id}/approve
```

---

## 🐛 Debugging Tips

**Enable Query Logging:**
```php
DB::enableQueryLog();
// ... code ...
dd(DB::getQueryLog());
```

**Check Authorization:**
```php
auth()->user()->hasRole('seller');
auth()->user()->can('create', Product::class);
```

**Test Form Requests:**
```php
php artisan tinker
> $request = StoreProductRequest::create([...]);
> $request->validated();
```

---

## 📈 Performance Optimization

**Eager Loading (Already implemented):**
```php
Product::with('images', 'seller', 'category')->get();
Order::with('user', 'orderItems.product').get();
```

**Caching Recommendations:**
```php
Cache::remember('seller_stats_'.$sellerId, 3600, function() {
    // Calculate stats
});
```

**Database Indexing:**
```sql
CREATE INDEX seller_products ON products(seller_id);
CREATE INDEX order_seller ON order_items(product_id);
```

---

## 📱 Responsive Design

All views use Bootstrap 5 grid system:
- Mobile-first approach
- Flexible sidebar (collapses on mobile)
- Touch-friendly buttons
- Readable typography

---

## 🔄 State Management

### User Roles
```
1. Customer - Browse & buy products
2. Seller - Manage products & earnings
3. Admin - Manage sellers & approvals
```

### Order Status Flow
```
Placed → Confirmed → Processing → Packed → Shipped → Out for Delivery → Delivered
```

### Product Approval Status
```
Pending → Approved / Rejected
```

### Withdrawal Status
```
Requested → Approved/Rejected → Processing → Completed
```

---

## 🎓 Learning Resources

**Key Documentation:**
- [PHASE1_FOUNDATION.md](PHASE1_FOUNDATION.md) - Database & models
- [PHASE2_IMPLEMENTATION_COMPLETE.md](PHASE2_IMPLEMENTATION_COMPLETE.md) - Detailed implementation
- [PERMISSION_RBAC_README.md](PERMISSION_RBAC_README.md) - Authorization system

**Laravel Resources:**
- [Laravel Authorization](https://laravel.com/docs/authorization)
- [Form Requests](https://laravel.com/docs/validation#form-request-validation)
- [Blade Templating](https://laravel.com/docs/blade)

---

## ✅ Testing Checklist

### Unit Tests
- [ ] Form validation requests
- [ ] Commission calculations
- [ ] Authorization policies

### Feature Tests
- [ ] Seller product creation
- [ ] Admin product approval
- [ ] Withdrawal request flow

### Integration Tests
- [ ] Dashboard stats calculation
- [ ] Earnings summary
- [ ] Notification sending

---

## 🚨 Important Notes

1. **Database Migrations**
   - All Phase 1 migrations required
   - Run: `php artisan migrate`

2. **File Storage**
   - Link public storage: `php artisan storage:link`
   - Set proper permissions: `chmod -R 775 storage/app/public`

3. **Session Management**
   - Driver: file/database/redis
   - Timeout: Configure in .env

4. **Email Configuration**
   - Set MAIL_* environment variables
   - Test with: `Mail::raw('test', fn($m) => $m->to('test@example.com'))`

5. **Timezone**
   - Set APP_TIMEZONE in .env
   - Verify database timezone matches

---

## 📞 Support & Next Steps

**Phase 2 is now 100% complete!**

### Next Phase (Phase 3) Includes:
- Email notifications
- Scheduled tasks
- Advanced reporting
- Mobile API endpoints

### Getting Help:
- Check error logs: `storage/logs/`
- Enable debug mode: `APP_DEBUG=true` in .env
- Review model relationships
- Test routes individually

---

**Last Updated:** 2024
**Phase Status:** ✅ COMPLETE
**Ready for:** Testing & Phase 3 Implementation
