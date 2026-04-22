# Cart Icon Dropdown Fix Plan

## Approved Plan Steps:
1. **Clear route cache** - `php artisan route:clear && php artisan config:clear && php artisan cache:clear`
2. **[EDIT] Add route name** to api.php for /api/cart
3. **Test** /api/cart endpoint
4. **Verify** dropdown loads data on cart icon click
5. **Complete** - test full flow

**Status: Steps 1-2 complete. Route exists (api/cart -> cartItems). Next: Verify endpoint response & dropdown**
