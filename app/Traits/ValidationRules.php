<?php

namespace App\Traits;

trait ValidationRules
{
    public static function name(): array
    {
        return ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'];
    }

    public static function nameOptional(): array
    {
        return ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z\s]*$/'];
    }

    public static function email(): array
    {
        return ['required', 'email', 'max:255'];
    }

    public static function emailUnique(?string $ignoreId = null): array
    {
        $rules = ['required', 'email', 'max:255'];
        if ($ignoreId) {
            $rules[] = 'unique:users,email,' . $ignoreId;
        } else {
            $rules[] = 'unique:users,email';
        }
        return $rules;
    }

    public static function phone(): array
    {
        return ['required', 'string', 'digits:10', 'regex:/^[0-9]{10}$/'];
    }

    public static function phoneOptional(): array
    {
        return ['nullable', 'string', 'digits:10', 'regex:/^[0-9]{10}$/'];
    }

    public static function password(): array
    {
        return ['required', 'string', 'min:8', 'confirmed'];
    }

    public static function passwordStrong(): array
    {
        return [
            'required',
            'string',
            'min:8',
            'confirmed',
            'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/'
        ];
    }

    public static function price(): array
    {
        return ['required', 'numeric', 'min:0.01', 'max:9999999.99'];
    }

    public static function priceOptional(): array
    {
        return ['nullable', 'numeric', 'min:0', 'max:9999999.99'];
    }

    public static function quantity(): array
    {
        return ['required', 'integer', 'min:1', 'max:10000'];
    }

    public static function description(): array
    {
        return ['required', 'string', 'min:10', 'max:5000'];
    }

    public static function descriptionOptional(): array
    {
        return ['nullable', 'string', 'max:5000'];
    }

    public static function imageFile(int $maxSize = 2048): array
    {
        return ['nullable', 'image', 'max:' . $maxSize, 'mimes:jpeg,jpg,png,webp'];
    }

    public static function imageFiles(int $maxSize = 2048, int $maxCount = 5): array
    {
        return ['nullable', 'array', 'max:' . $maxCount];
    }

    public static function imageFilesEach(int $maxSize = 2048): array
    {
        return ['image', 'max:' . $maxSize, 'mimes:jpeg,jpg,png,webp'];
    }

    public static function documentFile(): array
    {
        return ['nullable', 'file', 'max:5120', 'mimes:pdf,doc,docx,jpg,jpeg,png'];
    }

    public static function slug(): array
    {
        return ['required', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'];
    }

    public static function title(): array
    {
        return ['required', 'string', 'max:255'];
    }

    public static function status(): array
    {
        return ['required', 'in:active,inactive'];
    }

    public static function getAllRules(): array
    {
        return [
            'name' => self::name(),
            'name_optional' => self::nameOptional(),
            'email' => self::email(),
            'email_unique' => self::emailUnique(),
            'phone' => self::phone(),
            'phone_optional' => self::phoneOptional(),
            'password' => self::password(),
            'password_strong' => self::passwordStrong(),
            'price' => self::price(),
            'price_optional' => self::priceOptional(),
            'quantity' => self::quantity(),
            'description' => self::description(),
            'description_optional' => self::descriptionOptional(),
            'image' => self::imageFile(),
            'image_multiple' => self::imageFiles(),
            'document' => self::documentFile(),
            'slug' => self::slug(),
            'title' => self::title(),
            'status' => self::status(),
        ];
    }

    public static function getCustomMessages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'name.max' => 'The name cannot exceed 255 characters.',
            'name.regex' => 'The name can only contain letters and spaces.',
            'name_optional.regex' => 'This field can only contain letters and spaces.',
            
            'email.required' => 'The email field is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'The email cannot exceed 255 characters.',
            'email.unique' => 'This email is already registered.',
            
            'phone.required' => 'The phone number field is required.',
            'phone.digits' => 'The phone number must be exactly 10 digits.',
            'phone.regex' => 'The phone number can only contain digits.',
            'phone_optional.digits' => 'The phone number must be exactly 10 digits.',
            'phone_optional.regex' => 'The phone number can only contain digits.',
            
            'password.required' => 'The password field is required.',
            'password.min' => 'The password must be at least 8 characters long.',
            'password.confirmed' => 'The password confirmation does not match.',
            'password.regex' => 'The password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
            
            'password_strong.required' => 'The password field is required.',
            'password_strong.min' => 'The password must be at least 8 characters long.',
            'password_strong.confirmed' => 'The password confirmation does not match.',
            'password_strong.regex' => 'The password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
            
            'price.required' => 'The price field is required.',
            'price.numeric' => 'The price must be a valid number.',
            'price.min' => 'The price must be greater than 0.',
            
            'quantity.required' => 'The quantity field is required.',
            'quantity.integer' => 'The quantity must be a whole number.',
            'quantity.min' => 'The quantity must be at least 1.',
            
            'description.required' => 'The description field is required.',
            'description.min' => 'The description must be at least 10 characters.',
            'description.max' => 'The description cannot exceed 5000 characters.',
            
            'image.image' => 'The file must be an image.',
            'image.max' => 'The image cannot exceed 2MB.',
            'image.mimes' => 'Only JPEG, JPG, PNG, and WebP formats are allowed.',
            
            'image_multiple.max' => 'You can upload maximum 5 images.',
            
            'document.max' => 'The file cannot exceed 5MB.',
            'document.mimes' => 'Only PDF, DOC, DOCX, JPG, JPEG, and PNG formats are allowed.',
            
            'slug.required' => 'The slug field is required.',
            'slug.regex' => 'The slug can only contain lowercase letters, numbers, and hyphens.',
            
            'title.required' => 'The title field is required.',
            'title.max' => 'The title cannot exceed 255 characters.',
            
            'status.in' => 'The selected status is invalid.',
        ];
    }
}