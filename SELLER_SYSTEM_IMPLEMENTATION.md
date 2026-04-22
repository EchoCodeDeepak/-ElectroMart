# Multi-Vendor Marketplace Implementation Guide

## Overview
Build a comprehensive seller/vendor system with security, analytics, payments, and trust mechanisms.

---

## Phase 1: Core Database & Models (FOUNDATION)

### 1.1 New Database Tables

#### `seller_profiles`
Store seller business information separate from user table.

```sql
CREATE TABLE seller_profiles (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL UNIQUE,
    shop_name VARCHAR(255) NOT NULL,
    shop_slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    logo_path VARCHAR(255),
    banner_path VARCHAR(255),
    category_id BIGINT UNSIGNED,
    city VARCHAR(100),
    state VARCHAR(100),
    country VARCHAR(100),
    phone VARCHAR(20),
    rating DECIMAL(2,1) DEFAULT 0,
    total_reviews INT DEFAULT 0,
    is_verified BOOLEAN DEFAULT FALSE,
    verification_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    business_registration_number VARCHAR(100),
    tax_id VARCHAR(100),
    commission_rate DECIMAL(5,2) DEFAULT 10, -- % commission
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);
```

#### `seller_documents`
Store seller verification documents.

```sql
CREATE TABLE seller_documents (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    seller_id BIGINT UNSIGNED NOT NULL,
    document_type VARCHAR(50), -- 'pan', 'aadhaar', 'gst', 'business_license'
    document_path VARCHAR(255) NOT NULL,
    document_number VARCHAR(100),
    verified_at TIMESTAMP NULL,
    verified_by BIGINT UNSIGNED,
    rejection_reason TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES seller_profiles(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES users(id)
);
```

#### `seller_earnings`
Track seller earnings per order.

```sql
CREATE TABLE seller_earnings (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    seller_id BIGINT UNSIGNED NOT NULL,
    order_id BIGINT UNSIGNED NOT NULL,
    order_item_id BIGINT UNSIGNED,
    gross_amount DECIMAL(10,2), -- Total sale price
    commission_amount DECIMAL(10,2), -- Admin commission
    net_amount DECIMAL(10,2), -- Amount seller gets
    commission_rate DECIMAL(5,2),
    status ENUM('pending', 'processing', 'completed', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES seller_profiles(id),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (order_item_id) REFERENCES order_items(id),
    INDEX idx_seller_date (seller_id, created_at)
);
```

#### `seller_withdrawals`
Payout/withdrawal requests.

```sql
CREATE TABLE seller_withdrawals (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    seller_id BIGINT UNSIGNED NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('requested', 'approved', 'processing', 'completed', 'rejected') DEFAULT 'requested',
    bank_account_holder VARCHAR(255),
    bank_account_number VARCHAR(30),
    bank_ifsc_code VARCHAR(11),
    bank_name VARCHAR(100),
    withdrawal_method ENUM('bank_transfer', 'upi') DEFAULT 'bank_transfer',
    transaction_id VARCHAR(100),
    rejection_reason TEXT,
    requested_at TIMESTAMP,
    approved_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES seller_profiles(id),
    INDEX idx_seller_status (seller_id, status)
);
```

#### `seller_ratings`
Separate from product ratings - for seller performance.

```sql
CREATE TABLE seller_ratings (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    seller_id BIGINT UNSIGNED NOT NULL,
    order_id BIGINT UNSIGNED NOT NULL,
    customer_id BIGINT UNSIGNED NOT NULL,
    rating INT (1-5),
    comment TEXT,
    categories JSON, -- {'communication': 5, 'shipping': 4, 'product_quality': 5}
    is_verified_purchase BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES seller_profiles(id),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (customer_id) REFERENCES users(id),
    UNIQUE KEY (seller_id, order_id)
);
```

#### `seller_activity_logs`
Track seller activities for security and auditing.

```sql
CREATE TABLE seller_activity_logs (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    seller_id BIGINT UNSIGNED NOT NULL,
    action VARCHAR(100), -- 'product_created', 'order_shipped', 'profile_updated'
    model_type VARCHAR(50),
    model_id BIGINT UNSIGNED,
    changes JSON,
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    created_at TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES seller_profiles(id),
    INDEX idx_seller_date (seller_id, created_at)
);
```

#### Update `products` table
```sql
ALTER TABLE products ADD COLUMN approval_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending' AFTER status;
ALTER TABLE products ADD COLUMN rejection_reason TEXT AFTER approval_status;
ALTER TABLE products ADD COLUMN approved_at TIMESTAMP NULL;
ALTER TABLE products ADD COLUMN approved_by BIGINT UNSIGNED;
```

---

## Phase 2: Models & Relationships

### New Models to Create

```php
// app/Models/SellerProfile.php
class SellerProfile extends Model {
    protected $fillable = ['user_id', 'shop_name', 'shop_slug', 'description', ...];
    
    public function user() { return $this->belongsTo(User::class); }
    public function products() { return $this->hasMany(Product::class, 'seller_id'); }
    public function earnings() { return $this->hasMany(SellerEarning::class, 'seller_id'); }
    public function withdrawals() { return $this->hasMany(SellerWithdrawal::class, 'seller_id'); }
    public function ratings() { return $this->hasMany(SellerRating::class, 'seller_id'); }
    public function documents() { return $this->hasMany(SellerDocument::class, 'seller_id'); }
}

// app/Models/SellerEarning.php
class SellerEarning extends Model {
    public function seller() { return $this->belongsTo(SellerProfile::class); }
    public function order() { return $this->belongsTo(Order::class); }
}

// app/Models/SellerWithdrawal.php
class SellerWithdrawal extends Model {
    public function seller() { return $this->belongsTo(SellerProfile::class); }
}

// app/Models/SellerRating.php
class SellerRating extends Model {
    public function seller() { return $this->belongsTo(SellerProfile::class); }
    public function customer() { return $this->belongsTo(User::class, 'customer_id'); }
}

// app/Models/SellerDocument.php
class SellerDocument extends Model {
    public function seller() { return $this->belongsTo(SellerProfile::class); }
}
```

### Update Existing Models

```php
// app/Models/User.php
class User extends Model {
    public function seller() { return $this->hasOne(SellerProfile::class); }
    public function isSeller() { return $this->hasRole('seller'); }
}

// app/Models/Product.php
class Product extends Model {
    public function seller() { 
        return $this->belongsTo(User::class, 'seller_id'); 
    }
    
    public function isApproved() { 
        return $this->approval_status === 'approved'; 
    }
}

// app/Models/Order.php
class Order extends Model {
    public function sellerEarnings() { 
        return $this->hasMany(SellerEarning::class, 'order_id'); 
    }
}
```

---

## Phase 3: Security & Authorization

### New Middleware

```php
// app/Http/Middleware/EnsureSellerAccess.php
- Verify user has seller role
- Check seller profile exists
- Verify seller is not suspended

// app/Http/Middleware/VerifySellerResourceAccess.php
- Ensure seller can only access their own data
- Check seller_id matches authenticated user
```

### Authorization Policies

```php
// app/Policies/SellerPolicy.php
- Can only view/edit own products
- Can only view own orders
- Cannot modify other seller's data
- Authorization checks on every resource

// app/Policies/ProductPolicy.php
- Sellers can edit pending/approved products
- Cannot edit deleted/other sellers products
```

### Permission System

Add these permissions to `config/permissions.php`:

```php
'seller' => [
    'access seller dashboard',
    'manage own products',
    'view own orders',
    'request withdrawal',
    'upload seller documents',
    'edit own profile',
    'send seller messages',
]

'admin_seller' => [
    'view all sellers',
    'verify seller documents',
    'approve seller products',
    'reject seller products',
    'suspend seller',
    'approve seller withdrawals',
    'view seller earnings',
]
```

---

## Phase 4: Features Implementation

### 1. Seller Dashboard (/seller/dashboard)

**Widgets:**
- Total products, Active products, Pending approval
- Total orders (last 30 days)
- Total earnings (last 30 days)
- Pending withdrawal
- Seller rating
- Recent reviews
- Recent orders

**Charts:**
- Sales trend (line chart)
- Order status breakdown (pie)
- Top selling products (bar)

### 2. Product Management

**New Feature:** Product Approval Workflow
```
Seller uploads → Status: pending → Admin reviews → Approved/Rejected
```

Routes:
- `seller/products` - List own products
- `seller/products/create` - Create product
- `seller/products/{id}/edit` - Edit product
- `admin/products/pending` - Admin approval queue
- `admin/products/{id}/approve` - Approve
- `admin/products/{id}/reject` - Reject with reason

### 3. Order Management

**Seller View** (/seller/orders)
- Filter by status (pending, processing, shipped, delivered)
- Update order status
- View customer details (limited)
- Generate invoice
- Track earnings

### 4. Commission System

**How it works:**
1. Order placed → Gross amount captured
2. Commission calculated: `commission = gross_amount * (commission_rate / 100)`
3. Seller earnings: `gross_amount - commission`
4. Payment when order delivered

**Configuration:**
- Admin sets default commission rate
- Can override per seller
- Category-based commission (optional)

### 5. Seller Verification

**Process:**
1. Seller uploads documents (PAN, GST, etc.)
2. Admin reviews and verifies
3. Seller status: pending → approved → active
4. Unverified sellers have limited product upload

### 6. Payout System

**Withdrawal Request:**
1. Seller requests withdrawal (min. amount: ₹100)
2. Request shows total available balance
3. Admin reviews and approves
4. Bank transfer initiated
5. Payment marked completed

**Tracking:**
- Individual withdrawal history
- Payment method options (bank transfer, UPI)
- Automatic deduction of failed transfers

### 7. Seller Ratings & Reviews

**Features:**
- Customers rate sellers after order delivery
- Separate from product reviews
- Categories: Communication, Shipping, Item Quality
- Seller profile shows average rating
- Buyers can see seller ratings on shop page

### 8. Notifications

**Notify Sellers When:**
- New order received
- Order status updated by customer
- Product approved/rejected
- Withdrawal approved
- Earnings milestone
- Review received

---

## Phase 5: Security Checklist

✅ **Data Isolation**
- All seller queries filtered by `seller_id`
- Middleware verifies seller ownership
- Policy authorization on every model

✅ **Validation**
- All input validated on backend
- File uploads validated (type, size)
- Commission rates validated

✅ **Rate Limiting**
- API endpoints rate limited
- Prevent bulk product upload abuse
- Limit withdrawal requests

✅ **Audit Logging**
- Activity logs for all seller actions
- Track product changes
- Monitor withdrawal requests

✅ **Encryption**
- Bank details encrypted in DB
- Sensitive documents password protected
- Tax IDs encrypted

---

## Implementation Priority

**PHASE 1 (WEEK 1):** Foundation
- [ ] Database migrations
- [ ] Models & relationships
- [ ] Update product approval_status column

**PHASE 2 (WEEK 2):** Core Features
- [ ] Seller profile management
- [ ] Seller dashboard
- [ ] Product approval workflow
- [ ] Middleware & policies

**PHASE 3 (WEEK 3):** Payments & Tracking
- [ ] Commission calculation
- [ ] Seller earnings system
- [ ] Withdrawal/payout system
- [ ] Activity logging

**PHASE 4 (WEEK 4):** Polish & Trust
- [ ] Seller verification documents
- [ ] Ratings & reviews
- [ ] Notifications system
- [ ] Security hardening

---

## File Structure

```
app/
  Http/
    Controllers/
      Seller/
        DashboardController.php
        ProductController.php
        OrderController.php
        WithdrawalController.php
        ProfileController.php
      Admin/
        SellerController.php
        SellerVerificationController.php
        SellerWithdrawalController.php
    Middleware/
      EnsureSellerAccess.php
      VerifySellerResourceAccess.php
    Requests/
      Seller/
        StoreProductRequest.php
        UpdateProductRequest.php
    Resources/
      SellerProfileResource.php
      SellerEarningResource.php
  Models/
    SellerProfile.php
    SellerEarning.php
    SellerWithdrawal.php
    SellerRating.php
    SellerDocument.php
  Policies/
    SellerPolicy.php
    ProductPolicy.php
  Services/
    CommissionService.php
    EarningService.php
    WithdrawalService.php

routes/
  seller.php          # All seller routes
  admin-seller.php    # Admin seller management

resources/views/seller/
  dashboard.blade.php
  products/index.blade.php
  products/create.blade.php
  products/edit.blade.php
  orders/index.blade.php
  withdrawals/index.blade.php
  withdrawals/request.blade.php
  profile/index.blade.php

resources/views/admin/
  seller-verification/
  seller-management/
  withdrawals/
```

---

## Key Considerations

1. **Commission Flexibility:** Allow admin to change commission per seller or category
2. **Scalability:** Index seller_id on all queries for performance
3. **Audit Trail:** Log all financial transactions
4. **Compliance:** Store tax documents securely
5. **Communication:** In-app messaging between seller and admin
6. **Transparency:** Show sellers exactly how earnings are calculated
