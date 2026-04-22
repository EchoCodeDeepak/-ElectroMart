# Form Validation - Quick Setup & Integration Guide

## 📋 What's Included

✅ **Centralized Validation Trait** - Reusable validation rules across the application
✅ **Form Request Classes** - Server-side validation for all forms
✅ **JavaScript Validation** - Real-time client-side input restriction
✅ **Blade Components** - Consistent form field styling with error display  
✅ **Complete Documentation** - Comprehensive examples and best practices

---

## 🚀 Quick Setup

### Step 1: Include JavaScript in Layout Files

Add this script tag to the **bottom** of your layout files (before closing `</body>`):

```blade
<!-- app/resources/views/layouts/app.blade.php -->
<script src="{{ asset('js/form-validation.js') }}"></script>

<!-- app/resources/views/admin/layout.blade.php -->
<script src="{{ asset('js/form-validation.js') }}"></script>

<!-- app/resources/views/seller/layout.blade.php -->
<script src="{{ asset('js/form-validation.js') }}"></script>
```

### Step 2: Update Your Controllers

Replace your controller methods with ones that use Form Request classes:

#### Before (Without Validation):
```php
public function store(Request $request)
{
    // No validation!
    User::create($request->all());
    return redirect()->back();
}
```

#### After (With Validation):
```php
use App\Http\Requests\Admin\StoreUserRequest;

public function store(StoreUserRequest $request)
{
    // Automatically validated!
    User::create($request->validated());
    return redirect()->route('admin.users.index')->with('success', 'User created successfully');
}
```

### Step 3: Update Your Forms

Use Blade components or add `data-validation` attributes:

```blade
<!-- Using Blade Components -->
<x-form-input
    name="email"
    label="Email"
    type="email"
    validation="email"
    required
/>

<!-- Or Manual with data-validation -->
<input 
    type="text"
    name="name"
    data-validation="name"
    class="form-control"
    required
>
```

### Step 4: Add `validated-form` Class to Form Tag

```blade
<form action="{{ route('admin.users.store') }}" method="POST" class="validated-form">
    @csrf
    <!-- form fields -->
</form>
```

---

## 📁 File Structure

```
app/
├── Http/
│   └── Requests/
│       ├── Admin/                    # Admin form requests
│       │   ├── StoreUserRequest.php
│       │   ├── UpdateUserRequest.php
│       │   ├── StoreCategoryRequest.php
│       │   ├── UpdateCategoryRequest.php
│       │   ├── StoreProductRequest.php
│       │   ├── UpdateProductRequest.php
│       │   └── StoreHeroBannerRequest.php
│       ├── Common/                   # Common form requests
│       │   ├── RegisterRequest.php
│       │   ├── LoginRequest.php
│       │   ├── UpdateProfileRequest.php
│       │   └── ChangePasswordRequest.php
│       └── Seller/
│           ├── StoreProductRequest.php
│           ├── UpdateProductRequest.php
│           ├── UpdateProfileRequest.php
│           └── WithdrawalRequest.php
├── Traits/
│   └── ValidationRules.php           # Centralized validation rules
└── ...

resources/
├── views/
│   ├── components/
│   │   ├── form-input.blade.php     # Reusable input component
│   │   ├── form-select.blade.php    # Reusable select component
│   │   └── form-file.blade.php      # Reusable file input component
│   ├── register.blade.php            # Updated with validation
│   ├── login.blade.php               # Updated with validation
│   └── ...
└── ...

public/
└── js/
    └── form-validation.js            # Client-side validation script
```

---

## 🎯 Validation Types Reference

### Available Data Validation Types

| Type | Pattern | Example |
|------|---------|---------|
| `name` | Letters & spaces only | `<input data-validation="name">` |
| `email` | Valid email format | `<input data-validation="email">` |
| `phone` | 10 digits only | `<input data-validation="phone">` |
| `price` | Positive number | `<input data-validation="price">` |
| `quantity` | Whole number | `<input data-validation="quantity">` |
| `password` | 8+ chars, requires uppercase, lowercase, number, special char | `<input data-validation="password">` |
| `url` | Valid URL format | `<input data-validation="url">` |

---

## 💻 Complete Controller Examples

### Example 1: Admin User Controller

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
        try {
            $user = User::create($request->validated());
            
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User created successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create user: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified user
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        try {
            $user->update($request->validated());
            
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update user: ' . $e->getMessage());
        }
    }
}
```

### Example 2: Seller Product Controller

```php
<?php

namespace App\Http\Controllers\Seller;

use App\Http\Requests\Seller\StoreProductRequest;
use App\Http\Requests\Seller\UpdateProductRequest;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Store a new product
     */
    public function store(StoreProductRequest $request)
    {
        try {
            $validated = $request->validated();
            $validated['seller_id'] = auth()->id();
            
            $product = Product::create($validated);
            
            // Handle image uploads
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('products', 'public');
                    $product->images()->create(['path' => $path]);
                }
            }
            
            return redirect()
                ->route('seller.products.index')
                ->with('success', 'Product created successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create product: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified product
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        try {
            $product->update($request->validated());
            
            return redirect()
                ->route('seller.products.index')
                ->with('success', 'Product updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update product: ' . $e->getMessage());
        }
    }
}
```

---

## 🔐 Security Checklist

- [ ] Use Form Request classes in all controllers
- [ ] Never validate directly in controllers with `Request::all()`
- [ ] Always use `@csrf` in forms
- [ ] Check user permissions in Form Request `authorize()` method
- [ ] Validate file uploads (type, size, mime type)
- [ ] Sanitize user input in `prepareForValidation()` method
- [ ] Use `$request->validated()` to get only validated data
- [ ] Test validation both client-side and server-side
- [ ] Never trust client-side validation alone

---

## 🐛 Troubleshooting

### Form validation not working?

1. **Check JavaScript is loaded**
   ```blade
   <!-- Open browser console (F12) and check for errors -->
   <!-- Should see: "Form validation initialized" -->
   ```

2. **Verify form has `validated-form` class**
   ```blade
   <form class="validated-form">  <!-- ✅ Correct -->
   <form>                          <!-- ❌ Wrong -->
   ```

3. **Ensure inputs have `data-validation` attribute**
   ```blade
   <input data-validation="email">  <!-- ✅ Correct -->
   <input>                          <!-- ❌ Won't validate -->
   ```

4. **Check Form Request is being used**
   ```php
   // In your controller
   public function store(StoreUserRequest $request)  // ✅ Correct
   public function store(Request $request)           // ❌ No validation
   ```

### Validation errors not showing?

1. **Check error messages are displayed**
   ```blade
   @error('email')
       <div class="invalid-feedback d-block">{{ $message }}</div>
   @enderror
   ```

2. **Ensure `@csrf` is in form**
   ```blade
   <form method="POST">
       @csrf  <!-- ✅ Required -->
   </form>
   ```

### Phone number validation not working?

The phone validation expects exactly 10 digits. Update the regex in `ValidationRules.php` if needed:

```php
// For India (10 digits)
'phone' => 'required|digits:10|regex:/^[0-9]{10}$/',

// For US (10 digits with + prefix)
'phone' => 'required|regex:/^\+?1?\d{10}$/',
```

---

## 📚 Next Steps

1. **Review Form Request classes** - Check examples in `app/Http/Requests/`
2. **Update all controllers** - Follow the examples provided
3. **Update all forms** - Use Blade components or add `data-validation` attributes
4. **Test thoroughly** - Test both client-side and server-side validation
5. **Monitor error logs** - Check `storage/logs/laravel.log` for validation errors

---

## 📖 Full Documentation

See `FORM_VALIDATION_GUIDE.md` for:
- Detailed validation rules
- Blade component API
- JavaScript validation API
- Complete form examples
- Best practices

---

## 🆘 Need Help?

1. Check the documentation files in the project root
2. Review example forms in `resources/views/`
3. Check Form Request classes in `app/Http/Requests/`
4. Review browser console for JavaScript errors
5. Check Laravel logs: `storage/logs/laravel.log`
