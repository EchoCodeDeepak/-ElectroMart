# Form Validation System Documentation

## Overview

This comprehensive form validation system provides:
- **Server-side validation** using Laravel Form Request classes
- **Client-side validation** using centralized JavaScript
- **Real-time input restriction** to prevent invalid characters
- **Consistent styling** using Blade components
- **Error handling** with Bootstrap styling
- **Security** through dual validation (client + server)

---

## 1. Form Request Classes

### Location
- Admin forms: `app/Http/Requests/Admin/*`
- Seller forms: `app/Http/Requests/Seller/*`
- Common forms: `app/Http/Requests/Common/*`

### Available Form Request Classes

#### User Management
- `StoreUserRequest` - Create new user
- `UpdateUserRequest` - Update existing user

#### Category Management
- `StoreCategoryRequest` - Create new category
- `UpdateCategoryRequest` - Update existing category

#### Product Management
- `StoreProductRequest` - Create new product
- `UpdateProductRequest` - Update existing product

#### Common Forms
- `RegisterRequest` - User registration
- `LoginRequest` - User login
- `UpdateProfileRequest` - Update user profile
- `ChangePasswordRequest` - Change password

#### Hero Banners
- `StoreHeroBannerRequest` - Create hero banner

### Usage Example

```php
// In your controller
use App\Http\Requests\Admin\StoreUserRequest;

public function store(StoreUserRequest $request)
{
    // Request is already validated
    $validated = $request->validated();
    
    // Create user with validated data
    User::create($validated);
    
    return redirect()->route('admin.users.index')->with('success', 'User created successfully');
}
```

---

## 2. Validation Rules Reference

### Common Rules Available

```php
use App\Traits\ValidationRules;

// In Form Request class
use ValidationRules;

public function rules()
{
    return [
        'name' => 'required|string|max:255|regex:/^[a-zA-Z\s]*$/',
        'email' => 'required|email|max:255|unique:users,email',
        'phone' => 'required|digits:10|regex:/^[0-9]{10}$/',
        'password' => 'required|string|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]*$/',
        'price' => 'required|numeric|min:0.01|max:999999.99',
        'quantity' => 'required|integer|min:1|max:10000',
        'file_image' => 'required|file|mimes:jpeg,jpg,png|max:2048',
        'file_document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
    ];
}
```

### Validation Rules Breakdown

| Field | Rules | Explanation |
|-------|-------|-------------|
| Name | `regex:/^[a-zA-Z\s]*$/` | Only letters (a-z, A-Z) and spaces |
| Email | `email` | Valid email format |
| Phone | `digits:10` | Exactly 10 digits, no special chars |
| Price | `numeric`, `min:0.01` | Must be number greater than 0 |
| Password | `min:8`, `confirmed` | Min 8 chars, must match confirmation |
| File Images | `mimes:jpeg,jpg,png`, `max:2048` | JPG/PNG only, max 2MB |
| File Docs | `mimes:pdf,doc,docx`, `max:5120` | PDF/DOC only, max 5MB |

---

## 3. Blade Components

### Form Input Component

```blade
<x-form-input
    name="name"
    label="Full Name"
    type="text"
    placeholder="Enter your full name"
    validation="name"
    required
    help="Only letters and spaces allowed"
/>
```

**Parameters:**
- `name` - Input field name
- `label` - Display label
- `type` - Input type (text, email, password, number, etc.)
- `placeholder` - Placeholder text
- `value` - Initial value
- `validation` - Client-side validation type (name, email, phone, price, etc.)
- `required` - Boolean, makes field required
- `readonly` - Boolean, makes field read-only
- `disabled` - Boolean, disables field
- `help` - Help text shown below field

### Form Select Component

```blade
<x-form-select
    name="role"
    label="User Role"
    :options="['admin' => 'Administrator', 'seller' => 'Seller', 'customer' => 'Customer']"
    validation="required"
    required
    help="Select the user's role"
/>
```

### Form File Component

```blade
<x-form-file
    name="avatar"
    label="Profile Picture"
    accept="image/*"
    maxSize="2048"
    help="JPG or PNG image, max 2MB"
/>
```

### Form Textarea Component

```blade
<x-form-input
    name="description"
    label="Description"
    type="textarea"
    placeholder="Enter description"
    validation="description"
    required
    rows="5"
    help="Maximum 5000 characters"
/>
```

---

## 4. Complete Form Examples

### Example 1: Create User Form

```blade
@extends('admin.layout')

@section('content')
<div class="container-fluid py-5">
    <div class="row mb-4">
        <div class="col">
            <h2 class="h3 fw-bold">Create New User</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.users.store') }}" method="POST" class="validated-form">
                        @csrf

                        <x-form-input
                            name="name"
                            label="Full Name"
                            type="text"
                            placeholder="John Doe"
                            validation="name"
                            required
                            help="Only letters and spaces allowed"
                        />

                        <x-form-input
                            name="email"
                            label="Email Address"
                            type="email"
                            placeholder="john@example.com"
                            validation="email"
                            required
                            help="Valid email address (must be unique)"
                        />

                        <x-form-input
                            name="phone"
                            label="Phone Number"
                            type="tel"
                            placeholder="1234567890"
                            validation="phone"
                            required
                            help="10 digit phone number"
                        />

                        <x-form-select
                            name="role"
                            label="User Role"
                            :options="['admin' => 'Administrator', 'seller' => 'Seller', 'customer' => 'Customer']"
                            required
                        />

                        <x-form-input
                            name="password"
                            label="Password"
                            type="password"
                            placeholder="••••••••"
                            validation="password"
                            required
                            help="Min 8 chars: uppercase, lowercase, number, special char"
                        />

                        <x-form-input
                            name="password_confirmation"
                            label="Confirm Password"
                            type="password"
                            placeholder="••••••••"
                            required
                        />

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create User
                            </button>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
```

### Example 2: Create Product Form

```blade
@extends('seller.layout')

@section('content')
<div class="container-fluid py-5">
    <div class="row mb-4">
        <div class="col">
            <h2 class="h3 fw-bold">Create New Product</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data" class="validated-form">
                        @csrf

                        <x-form-input
                            name="name"
                            label="Product Name"
                            type="text"
                            placeholder="Enter product name"
                            required
                        />

                        <x-form-select
                            name="category_id"
                            label="Category"
                            :options="$categories->pluck('name', 'id')->toArray()"
                            required
                        />

                        <x-form-input
                            name="price"
                            label="Price (₹)"
                            type="number"
                            step="0.01"
                            min="0"
                            placeholder="1000.00"
                            validation="price"
                            required
                            help="Price must be greater than 0"
                        />

                        <x-form-input
                            name="stock"
                            label="Stock Quantity"
                            type="number"
                            placeholder="100"
                            validation="quantity"
                            required
                        />

                        <x-form-input
                            name="description"
                            label="Description"
                            type="textarea"
                            placeholder="Enter product description"
                            required
                            rows="5"
                            help="Maximum 5000 characters"
                        />

                        <x-form-file
                            name="images"
                            label="Product Images"
                            accept="image/jpeg,image/png"
                            maxSize="2048"
                            multiple
                            required
                            help="JPG or PNG images, max 2MB each"
                        />

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Product
                            </button>
                            <a href="{{ route('seller.products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
```

### Example 3: Registration Form

```blade
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <h2 class="h3 fw-bold mb-4">Create Account</h2>

                    <form action="{{ route('register') }}" method="POST" class="validated-form">
                        @csrf

                        <x-form-input
                            name="name"
                            label="Full Name"
                            type="text"
                            placeholder="John Doe"
                            validation="name"
                            required
                        />

                        <x-form-input
                            name="email"
                            label="Email Address"
                            type="email"
                            placeholder="john@example.com"
                            validation="email"
                            required
                        />

                        <x-form-input
                            name="phone"
                            label="Phone Number"
                            type="tel"
                            placeholder="1234567890"
                            validation="phone"
                            required
                        />

                        <x-form-select
                            name="role"
                            label="Account Type"
                            :options="['customer' => 'Customer', 'seller' => 'Seller']"
                            required
                        />

                        <x-form-input
                            name="password"
                            label="Password"
                            type="password"
                            placeholder="••••••••"
                            validation="password"
                            required
                        />

                        <x-form-input
                            name="password_confirmation"
                            label="Confirm Password"
                            type="password"
                            placeholder="••••••••"
                            required
                        />

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            Create Account
                        </button>

                        <p class="text-center mt-3">
                            Already have an account? <a href="{{ route('login') }}">Login here</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
```

---

## 5. JavaScript Validation API

### Include in Layout Files

```blade
<!-- At the end of your layout file, before closing </body> -->
<script src="{{ asset('js/form-validation.js') }}"></script>
```

### Available Methods

#### Validate Single Field
```javascript
validateField('#email');  // Returns true/false
```

#### Validate Entire Form
```javascript
validateForm('#myForm');  // Returns true/false
```

#### Get Form Status
```javascript
const status = getFormStatus('#myForm');
if (status.isValid) {
    // All fields are valid
} else {
    console.log('Empty fields:', status.emptyFields);
}
```

#### Manual Field Validation
```javascript
const field = document.getElementById('name');
window.formValidator.validateField(field);
window.formValidator.restrictInput(field);
```

---

## 6. Controller Implementation

### Example Controller with Form Request

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Store a newly created user
     */
    public function store(StoreUserRequest $request)
    {
        // Data is already validated
        $validated = $request->validated();
        
        // Create user
        $user = User::create($validated);
        
        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully');
    }

    /**
     * Update the specified user
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        // Data is already validated
        $validated = $request->validated();
        
        // Update user
        $user->update($validated);
        
        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User updated successfully');
    }
}
```

---

## 7. Error Handling

### Display Validation Errors

The Blade components automatically display errors:

```blade
<!-- Errors are shown below each field -->
<x-form-input name="email" label="Email" />

<!-- The component will display any error message from the request -->
```

### Bootstrap Styling

- Invalid fields are highlighted with red border (`is-invalid`)
- Valid fields are highlighted with green border (`is-valid`)
- Error messages appear in red below the field
- Help text appears in gray below the field

---

## 8. Security Best Practices

✅ **Always use Form Request classes** - Never validate directly in controllers

✅ **Never rely only on client-side validation** - Attackers can bypass JavaScript

✅ **Use `@csrf`** - Protect against CSRF attacks in all forms

✅ **Validate file uploads** - Check type, size, and mime types

✅ **Sanitize input** - Use `prepareForValidation()` to clean data

✅ **Use Authorization policies** - Check user permissions in Form Request `authorize()` method

---

## 9. Quick Reference

### Validation Types Available (for `data-validation` attribute)

- `name` - Letters and spaces only
- `email` - Valid email format
- `phone` - 10 digits only
- `price` - Numeric, decimal allowed, must be > 0
- `quantity` - Whole numbers only
- `password` - Strong password (8+ chars, uppercase, lowercase, number, special char)
- `url` - Valid URL format

### File Upload Rules

- **Images**: `.jpg`, `.jpeg`, `.png`, max 2MB
- **Documents**: `.pdf`, `.doc`, `.docx`, `.jpg`, `.jpeg`, `.png`, max 5MB

---

## 10. Integration Checklist

- [ ] Include form validation JavaScript in layout
- [ ] Use Form Request classes in all controllers
- [ ] Use Blade components for consistent form styling
- [ ] Add `data-validation` attributes to form inputs
- [ ] Add `class="validated-form"` to form elements
- [ ] Handle `@error` directives in components (already done)
- [ ] Test validation both client-side and server-side
- [ ] Check error messages are user-friendly

---

## Support

For issues or questions:
1. Check that Form Request class is being used
2. Verify JavaScript is included in layout
3. Ensure Blade components are registered in AppServiceProvider
4. Check browser console for JavaScript errors
5. Review server logs for validation errors
