# Seller System - Architecture & Data Flow

## 🏗️ System Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                         SELLER SYSTEM                            │
└─────────────────────────────────────────────────────────────────┘

                              USERS
                           ┌─────────┐
                           │ Auth    │
                           │ User    │
                           │ Seller? │
                           └────┬────┘
                                │
                    ┌───────────┼───────────┐
                    │           │           │
              ┌─────▼─────┐ ┌──▼────────┐ ┌▼──────────┐
              │  Customer │ │  Admin    │ │  SELLER   │
              │  (Buyer)  │ │ (Reviewer)│ │ (Vendor)  │
              └───────────┘ └───────────┘ └─────┬─────┘
                                                │
                                  ┌─────────────┼─────────────┐
                                  │             │             │
                            ┌─────▼──────┐ ┌──▼──────┐ ┌──▼──────┐
                            │ Dashboard  │ │Products │ │ Orders  │
                            └────────────┘ └─────────┘ └─────────┘
```

---

## 📊 Data Model Relationships

```sql
SELLERS (Multi-vendor)
│
├─ seller_profiles (1:1 with users)
│   ├─ products (1:many)
│   │   ├─ product_images
│   │   ├─ reviews (customer ratings)
│   │   └─ order_items
│   │       └─ orders
│   │
│   ├─ seller_earnings (1:many)
│   │   ├─ orders (commission tracking)
│   │   └─ order_items
│   │
│   ├─ seller_withdrawals (1:many)
│   │   └─ payout tracking
│   │
│   ├─ seller_ratings (1:many)
│   │   ├─ customers
│   │   └─ orders
│   │
│   ├─ seller_documents (1:many)
│   │   └─ verification files
│   │
│   └─ seller_activity_logs (1:many)
│       └─ audit trail
```

---

## 💰 Commission Flow Diagram

```
CUSTOMER ORDER
      │
      ▼
┌─────────────────────┐
│  ORDER PLACED       │
│  Gross: ₹1000       │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────────────────────┐
│  CREATE SELLER_EARNINGS RECORD      │
│  Status: PENDING                    │
│  gross_amount: 1000                 │
│  commission_rate: 10%               │
└──────────┬──────────────────────────┘
           │
           ▼
   ┌───────────────────────────┐
   │ Commission Calculation    │
   │ 1000 × (10/100) = 100     │
   │ Net: 1000 - 100 = 900     │
   └───────────┬───────────────┘
               │
         ┌─────┴─────┐
         │           │
    ┌────▼───────┐ ┌─▼──────────┐
    │  SELLER    │ │  PLATFORM  │
    │  Gets: 900 │ │ Gets: 100  │
    └────────────┘ └────────────┘
         │
   [Order Processing]
   [Order Shipped]
         │
         ▼
┌─────────────────────────┐
│  ORDER DELIVERED        │
│  seller_earnings status │
│  → COMPLETED            │
└──────────┬──────────────┘
           │
           ▼
    ┌──────────────────┐
    │ EARNINGS READY   │
    │ FOR WITHDRAWAL   │
    │ Balance: 900     │
    └──────────────────┘
           │
           ▼
    [Seller Requests Payout]
           │
           ▼
┌─────────────────────────┐
│ WITHDRAWAL CREATED      │
│ Amount: 900             │
│ Status: REQUESTED       │
└──────────┬──────────────┘
           │
           ▼
[Admin Approves/Rejects]
           │
         ┌─┴────────────┐
         │              │
    ┌────▼────┐    ┌────▼────┐
    │APPROVED │    │ REJECTED │
    └────┬────┘    └──────────┘
         │
         ▼
┌─────────────────────────┐
│ PROCESSING              │
│ Bank Transfer in flight │
└──────────┬──────────────┘
           │
           ▼
┌─────────────────────────┐
│ COMPLETED               │
│ Seller receives ₹900    │
│ Transaction ID logged   │
└─────────────────────────┘
```

---

## 🔐 Security & Authorization Layer

```
REQUEST INCOMING
      │
      ▼
┌──────────────────────────┐
│ MIDDLEWARE: auth         │
│ User authenticated?      │
└────────┬─────────────────┘
         │
    ┌────┴─── YES
    │
    ▼
┌──────────────────────────┐
│ MIDDLEWARE: seller.access│
│ Has seller role?         │
│ Seller profile exists?   │
│ Seller is active?        │
└────────┬─────────────────┘
         │
    ┌────┴─── YES
    │
    ▼
┌──────────────────────────────┐
│ MIDDLEWARE: seller.resource  │
│ Accessing own resource?      │
│ seller_id matches?           │
│ Product belongs to seller?   │
└────────┬─────────────────────┘
         │
    ┌────┴─── YES
    │
    ▼
┌──────────────────────────────┐
│ POLICY: Authorization check  │
│ update() - Can edit?         │
│ delete() - Can delete?       │
│ viewEarnings() - Own data?   │
└────────┬─────────────────────┘
         │
    ┌────┴─── AUTHORIZED
    │
    ▼
┌──────────────────────┐
│ CONTROLLER ACTION    │
│ (Data already        │
│ filtered by seller)  │
└──────────────────────┘
```

---

## 📱 Seller Dashboard Data Flow

```
┌──────────────────────┐
│  Seller Loads Page   │
│  /seller/dashboard   │
└──────────┬───────────┘
           │
        ┌──┴────────────────────────────┐
        │                               │
    ┌───▼────────────┐          ┌──────▼────────┐
    │ DashboardCtlr  │          │ AuthCheck     │
    │ index()        │          │ seller.access │
    └───┬────────────┘          └───────────────┘
        │
        ├─ Get stats()
        │  ├─ Total products
        │  ├─ Active products
        │  ├─ Pending approval
        │  ├─ Total orders
        │  ├─ Pending orders
        │  ├─ Earnings (this month)
        │  ├─ Available balance
        │  └─ Seller rating
        │
        └─ Return view with data
           │
           ▼
        DASHBOARD RENDERED
        ├─ Stats widgets
        ├─ Recent orders list
        ├─ Charts
        │  ├─ Sales trend
        │  ├─ Order status breakdown
        │  └─ Top selling products
        └─ Action buttons
           ├─ Add product
           ├─ View orders
           ├─ Request withdrawal
           └─ View profile
```

---

## 🛒 Product Lifecycle

```
1. SELLER CREATES PRODUCT
   │
   ├─ Store in database
   ├─ approval_status = 'pending'
   ├─ Log activity: product_created
   └─ Send email to admin
        │
        │
2. ADMIN REVIEWS PRODUCT
   │
   ├─ View in admin.products.pending
   ├─ Check images, info, pricing
   └─ Approve or Reject
        │
        ├─── APPROVE
        │    ├─ Set approval_status = 'approved'
        │    ├─ Set approved_at = now()
        │    ├─ Set approved_by = admin_id
        │    ├─ Send email to seller
        │    └─ Product now visible to customers
        │
        └─── REJECT
             ├─ Set approval_status = 'rejected'
             ├─ Set rejection_reason = "..."
             ├─ Send email to seller with reason
             └─ Seller can edit and resubmit
        │
        │
3. SELLER CAN MANAGE
   │
   ├─ Edit (if pending or approved)
   ├─ Disable (enable/disable status)
   ├─ Delete (only if pending/rejected)
   ├─ Upload images
   ├─ View earnings
   └─ View product analytics
        │
        │
4. CUSTOMER BUYS
   │
   ├─ Add to cart
   ├─ Checkout
   └─ Order created
        │
        │
5. SELLER FULFILLS
   │
   ├─ View order in seller.orders
   ├─ Update status: processing → shipped → delivered
   ├─ Earnings move from pending → completed
   ├─ Log activity for each update
   └─ Available for withdrawal
```

---

## 👥 User Roles & Permissions Matrix

```
┌──────────────────┬───────────┬────────┬──────────┐
│ Feature          │ Customer  │ Seller │  Admin   │
├──────────────────┼───────────┼────────┼──────────┤
│ Create product   │     ✗     │   ✓    │    ✓     │
│ Edit own product │     ✗     │   ✓    │    ✓     │
│ View own orders  │     ✓     │   ✓    │    ✓     │
│ View all orders  │     ✗     │   ✗    │    ✓     │
│ Rate seller      │     ✓     │   ✗    │    ✗     │
│ Approve product  │     ✗     │   ✗    │    ✓     │
│ View earnings    │     ✗     │   ✓    │    ✓     │
│ Request withdrawal│     ✗     │   ✓    │    ✗     │
│ Approve withdrawal│     ✗     │   ✗    │    ✓     │
│ Verify documents │     ✗     │   ✗    │    ✓     │
│ Suspend seller   │     ✗     │   ✗    │    ✓     │
│ View audit logs  │     ✗     │   ✓    │    ✓     │
└──────────────────┴───────────┴────────┴──────────┘
```

---

## 📈 Earnings Calculation Logic

```python
// Event: Order Placed
order_items = order.items
FOR each order_item:
    seller = product.seller
    seller_profile = SellerProfile.find_by_user_id(seller.id)
    
    gross_amount = order_item.price * order_item.quantity
    commission_rate = seller_profile.commission_rate
    commission_amount = gross_amount * (commission_rate / 100)
    net_amount = gross_amount - commission_amount
    
    CREATE SellerEarning:
        seller_id = seller_profile.id
        order_id = order.id
        order_item_id = order_item.id
        gross_amount = gross_amount
        commission_amount = commission_amount
        net_amount = net_amount
        commission_rate = commission_rate
        status = "pending"

// Event: Order Delivered
UPDATE SellerEarning
    status = "completed"
    WHERE order_id = order.id

// Query: Available Balance
available_balance = 
    SUM(seller_earnings.net_amount WHERE status="completed")
    - SUM(seller_withdrawals.amount WHERE status IN ["approved","processing","completed"])
```

---

## 🔄 Withdrawal Request Flow

```
SELLER REQUESTS WITHDRAWAL
      │
      ▼
┌─────────────────────────┐
│ Check Requirements      │
│ ✓ Seller verified?      │
│ ✓ Seller active?        │
│ ✓ Balance >= min (₹100) │
│ ✓ Bank details filled?  │
└────────┬────────────────┘
         │
    ┌────┴─ ALL OK
    │
    ▼
┌─────────────────────────────────┐
│ CREATE seller_withdrawal RECORD │
│ Amount: User Input              │
│ Status: REQUESTED               │
│ requested_at: NOW               │
└────────┬────────────────────────┘
         │
         ▼
    ADMIN DASHBOARD
    [Pending Withdrawals Queue]
         │
         ├─────────────────────┐
         │                     │
    ┌────▼────────┐       ┌────▼─────┐
    │   APPROVE   │       │  REJECT   │
    └────┬────────┘       └────┬──────┘
         │                     │
         ▼                     ▼
    status = APPROVED   status = REJECTED
    approved_at = NOW   rejection_reason = "..."
         │                     │
         ▼                     ▼
   [Manual Process]      [Notify Seller]
   Update: Processing
         │
         ▼
   Bank Transfer Initiated
   Update: PROCESSING
   status = PROCESSING
         │
         ▼
   [External Bank Processing]
   [May take 1-5 days]
         │
         ▼
   Transfer Confirmed
   Update: COMPLETED
   transaction_id = "TXN123456"
   completed_at = NOW
         │
         ▼
   [Email Confirmation to Seller]
```

---

## 📊 Audit Log Trail Example

```
Activity Log Entry
────────────────────────────────────
Date: 2026-04-10 15:30:45
Seller: John Electronics
Action: product_created
Model: Product #125
IP Address: 192.168.1.45
User Agent: Mozilla/5.0...
Changes: {
    "name": "iPhone 15 Pro",
    "price": "79999.00",
    "stock": "50",
    "category_id": "3"
}

────────────────────────────────────
Date: 2026-04-10 16:45:20
Seller: John Electronics
Action: product_updated
Model: Product #125
Changes: {
    "stock": ["50", "45"],
    "updated_at": "2026-04-10 16:45:20"
}

────────────────────────────────────
Date: 2026-04-11 08:20:00
Seller: John Electronics
Action: order_shipped
Model: Order #1045
Changes: {
    "status": ["processing", "shipped"],
    "tracking_number": "TRACK123456"
}

────────────────────────────────────
Date: 2026-04-15 14:00:00
Seller: John Electronics
Action: withdrawal_requested
Model: SellerWithdrawal #320
Changes: {
    "amount": "5000.00",
    "bank": "HDFC Bank",
    "account": "**** **** **** 1234"
}
```

---

## 🎯 Key Design Principles

### 1. **Data Isolation**
- Every query filters by seller_id or user_id
- Middleware verify ownership before action
- Policies authorize at the gate level

### 2. **Commission Accuracy**
- Calculated at order placement (immutable)
- Commission rate stored with earning record
- No mid-calculation rate changes

### 3. **Audit Trail**
- All financial actions logged
- IP & User-Agent captured
- Changes tracked (before/after)

### 4. **Scalability**
- Indexed queries: seller_id, created_at
- Soft deletes for order history
- Materialized views for analytics (future)

### 5. **Security**
- Middleware protect routes
- Policies authorize actions
- Input validation on backend
- Sensitive data encrypted (recommendations)

---

## 📋 File Cross-Reference

```
migrations/*.php
├─ create_seller_profiles_table
├─ create_seller_documents_table
├─ create_seller_earnings_table
├─ create_seller_withdrawals_table
├─ create_seller_ratings_table
├─ create_seller_activity_logs_table
└─ add_approval_to_products_table

Models/
├─ SellerProfile.php
├─ SellerEarning.php
├─ SellerWithdrawal.php
├─ SellerRating.php
├─ SellerDocument.php
├─ SellerActivityLog.php
├─ User.php (updated)
├─ Product.php (updated)
└─ Order.php (updated)

Middleware/
├─ EnsureSellerAccess.php
└─ VerifySellerResourceOwnership.php

Policies/
├─ ProductPolicy.php
└─ SellerPolicy.php

Services/
├─ CommissionService.php
└─ SellerAuditService.php

Routes/
└─ seller.php
```

---

Last Updated: April 10, 2026
Status: Foundation Architecture Complete
