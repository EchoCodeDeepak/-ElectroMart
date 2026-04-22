@extends('layouts.app')

@section('title', 'Unauthorized Access')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-slate-50">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <div class="w-24 h-24 mx-auto bg-red-100 rounded-full flex items-center justify-center">
                <i class="fas fa-lock text-red-500 text-4xl"></i>
            </div>
        </div>
        
        <h1 class="text-3xl font-bold text-slate-900 mb-3">
            403 - Unauthorized Access
        </h1>
        
        <p class="text-slate-600 mb-8">
            {{ isset($message) ? $message : 'You do not have permission to access this area.' }}
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('home') }}" class="btn-primary px-8 py-3 rounded-lg">
                <i class="fas fa-home mr-2"></i> Go to Home
            </a>
            <a href="{{ url()->previous() }}" class="btn-secondary px-8 py-3 rounded-lg">
                <i class="fas fa-arrow-left mr-2"></i> Go Back
            </a>
        </div>
    </div>
</div>
@endsection