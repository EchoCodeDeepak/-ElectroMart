# Updated AuthController Example

This is an example of how to update the AuthController to use the new Form Request validation classes. Apply this pattern to all your controllers.

## Before (Without Form Request Validation)

```php
public function register(Request $request)
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
        'password' => ['required', Rules\Password::defaults(), 'confirmed'],
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    $user->assignRole('user');
    return redirect(route('login'))->with('success', 'Account created! Please login.');
}
```

## After (With Form Request Validation)

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Requests\Common\LoginRequest;
use App\Http\Requests\Common\RegisterRequest;
use App\Http\Requests\Common\UpdateProfileRequest;
use App\Http\Requests\Common\ChangePasswordRequest;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLogin()
    {
        return view('login');
    }

    /**
     * Handle login with automatic validation via LoginRequest
     */
    public function login(LoginRequest $request)
    {
        // LoginRequest already validated the data
        $credentials = $request->validated();
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Redirect based on user role
            if (Auth::user()->can('access_admin_dashboard')) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended(route('home'));
        }

        // Return error if authentication fails
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show registration form
     */
    public function showRegister()
    {
        return view('register');
    }

    /**
     * Handle registration with automatic validation via RegisterRequest
     */
    public function register(RegisterRequest $request)
    {
        // RegisterRequest already validated the data
        $validated = $request->validated();

        // Create user with validated data
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
        ]);

        // Assign role based on registration choice
        $user->assignRole($validated['role']);

        return redirect(route('login'))->with('success', 'Account created! Please login to continue.');
    }

    /**
     * Logout user
     */
    public function logout(\Illuminate\Http\Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out.');
    }

    /**
     * Show user profile
     */
    public function profile()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    /**
     * Show change password form
     */
    public function showChangePassword()
    {
        return view('profile.change-password');
    }

    /**
     * Update profile with automatic validation via UpdateProfileRequest
     */
    public function updateProfile(UpdateProfileRequest $request)
    {
        // UpdateProfileRequest already validated the data
        $validated = $request->validated();

        $user = Auth::user();
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Change password with automatic validation via ChangePasswordRequest
     */
    public function changePassword(ChangePasswordRequest $request)
    {
        // ChangePasswordRequest already validated the data
        $validated = $request->validated();

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.edit')->with('success', 'Password changed successfully.');
    }
}
```

## Key Changes

### ✅ Import Form Request Classes
```php
use App\Http\Requests\Common\LoginRequest;
use App\Http\Requests\Common\RegisterRequest;
use App\Http\Requests\Common\UpdateProfileRequest;
use App\Http\Requests\Common\ChangePasswordRequest;
```

### ✅ Use Form Request in Method Signature
```php
// Before
public function login(Request $request)

// After
public function login(LoginRequest $request)
```

### ✅ Use $request->validated()
```php
// Before
$request->validate([...]);
$user = User::create($request->all());

// After
$validated = $request->validated();
$user = User::create($validated);
```

### ✅ Remove Inline Validation Logic
```php
// All validation is now in the Form Request class
// No need for $request->validate([...]) in controller
```

## Benefits

1. **Cleaner Controllers** - Validation logic is separated
2. **Reusable Rules** - Same validation in multiple places
3. **Type Safety** - IDE can autocomplete validated properties
4. **DRY Principle** - Don't repeat validation rules
5. **Easier Testing** - Test validation separately from controller logic
6. **Security** - Automatic CSRF protection and authorization checks

## Template for Other Controllers

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;

class UserController extends Controller
{
    public function store(StoreUserRequest $request)
    {
        // ValidationAutomatically handled by StoreUserRequest
        $validated = $request->validated();
        
        $user = User::create($validated);
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully');
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        // Validation automatically handled by UpdateUserRequest
        $validated = $request->validated();
        
        $user->update($validated);
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully');
    }
}
```

## Form Request Class Template

Create new Form Request classes for any form:

```php
<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ValidationRules;

class StoreRoleRequest extends FormRequest
{
    use ValidationRules;

    public function authorize(): bool
    {
        // Check user has permission
        return auth()->check() && auth()->user()->hasPermission('create role');
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:roles,name',
            'description' => 'nullable|string|max:500',
            'permissions' => 'required|array|min:1',
            'permissions.*' => 'exists:permissions,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The role name is required.',
            'name.unique' => 'This role name already exists.',
            'permissions.required' => 'Please select at least one permission.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim($this->name),
        ]);
    }
}
```

## Checklist for Migration

- [ ] Create Form Request class for each form
- [ ] Update controller method to use Form Request
- [ ] Use `$request->validated()` instead of `$request->all()`
- [ ] Remove inline `$request->validate()` calls
- [ ] Test the form validation
- [ ] Check error messages are user-friendly
- [ ] Verify server-side validation works
- [ ] Verify client-side validation works

---

**That's it!** Follow this pattern for all your controllers and you'll have a clean, maintainable, and secure validation system.
