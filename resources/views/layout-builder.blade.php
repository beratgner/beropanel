@extends('layouts.main')

@section('title', 'Layout Builder')

@section('css')
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <!-- Layout Builder Styles -->
    @if(\App\Helpers\ViteHelper::manifestExists())
        @vite(['resources/css/layout-builder.css'])
    @else
        <!-- Fallback: Load CSS directly if manifest is missing -->
        <style>
            /* Basic fallback styles for Layout Builder */
            .layout-builder { font-family: 'Inter', system-ui, sans-serif; }
            .layout-builder h-screen { height: 100vh; }
            .layout-builder .bg-gray-50 { background-color: #f9fafb; }
            .layout-builder .flex { display: flex; }
            .layout-builder .w-80 { width: 20rem; }
            .layout-builder .bg-white { background-color: white; }
            .layout-builder .border-r { border-right: 1px solid #e5e7eb; }
            .layout-builder .border-gray-200 { border-color: #e5e7eb; }
            .layout-builder .flex-col { flex-direction: column; }
            .layout-builder .p-4 { padding: 1rem; }
            .layout-builder .border-b { border-bottom: 1px solid #e5e7eb; }
            .layout-builder .text-lg { font-size: 1.125rem; }
            .layout-builder .font-semibold { font-weight: 600; }
            .layout-builder .text-gray-900 { color: #111827; }
            .layout-builder .text-sm { font-size: 0.875rem; }
            .layout-builder .text-gray-500 { color: #6b7280; }
            .layout-builder .space-y-3 > * + * { margin-top: 0.75rem; }
            .layout-builder .w-full { width: 100%; }
            .layout-builder .bg-blue-600 { background-color: #2563eb; }
            .layout-builder .text-white { color: white; }
            .layout-builder .px-4 { padding-left: 1rem; padding-right: 1rem; }
            .layout-builder .py-2 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
            .layout-builder .rounded-lg { border-radius: 0.5rem; }
            .layout-builder .hover\:bg-blue-700:hover { background-color: #1d4ed8; }
            .layout-builder .disabled\:opacity-50:disabled { opacity: 0.5; }
            .layout-builder .disabled\:cursor-not-allowed:disabled { cursor: not-allowed; }
            .layout-builder .transition-colors { transition-property: color, background-color, border-color; transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); transition-duration: 150ms; }
            .layout-builder .bg-green-600 { background-color: #16a34a; }
            .layout-builder .hover\:bg-green-700:hover { background-color: #15803d; }
            .layout-builder .bg-red-600 { background-color: #dc2626; }
            .layout-builder .hover\:bg-red-700:hover { background-color: #b91c1c; }
            .layout-builder .flex-1 { flex: 1 1 0%; }
            .layout-builder .items-center { align-items: center; }
            .layout-builder .justify-center { justify-content: center; }
            .layout-builder .bg-gray-100 { background-color: #f3f4f6; }
            .layout-builder .p-8 { padding: 2rem; }
            .layout-builder .relative { position: relative; }
            .layout-builder .w-\[430px\] { width: 430px; }
            .layout-builder .h-\[932px\] { height: 932px; }
            .layout-builder .bg-black { background-color: #000; }
            .layout-builder .rounded-\[60px\] { border-radius: 60px; }
            .layout-builder .p-2 { padding: 0.5rem; }
            .layout-builder .shadow-2xl { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
            .layout-builder .w-full { width: 100%; }
            .layout-builder .h-full { height: 100%; }
            .layout-builder .bg-white { background-color: white; }
            .layout-builder .rounded-\[52px\] { border-radius: 52px; }
            .layout-builder .overflow-hidden { overflow: hidden; }
            .layout-builder .overflow-y-auto { overflow-y: auto; }
            .layout-builder .h-12 { height: 3rem; }
            .layout-builder .flex { display: flex; }
            .layout-builder .justify-between { justify-content: space-between; }
            .layout-builder .px-6 { padding-left: 1.5rem; padding-right: 1.5rem; }
            .layout-builder .pt-2 { padding-top: 0.5rem; }
            .layout-builder .space-x-1 > * + * { margin-left: 0.25rem; }
            .layout-builder .w-1 { width: 0.25rem; }
            .layout-builder .h-1 { height: 0.25rem; }
            .layout-builder .bg-black { background-color: #000; }
            .layout-builder .rounded-full { border-radius: 9999px; }
            .layout-builder .text-black { color: #000; }
            .layout-builder .font-semibold { font-weight: 600; }
            .layout-builder .w-6 { width: 1.5rem; }
            .layout-builder .h-3 { height: 0.75rem; }
            .layout-builder .border { border-width: 1px; }
            .layout-builder .border-black { border-color: #000; }
            .layout-builder .rounded-sm { border-radius: 0.125rem; }
            .layout-builder .h-\[calc\(100\%-48px\)\] { height: calc(100% - 48px); }
            .layout-builder .h-full { height: 100%; }
            .layout-builder .text-center { text-align: center; }
            .layout-builder .text-gray-400 { color: #9ca3af; }
            .layout-builder .w-16 { width: 4rem; }
            .layout-builder .h-16 { height: 4rem; }
            .layout-builder .mx-auto { margin-left: auto; margin-right: auto; }
            .layout-builder .mb-4 { margin-bottom: 1rem; }
            .layout-builder .bg-gray-100 { background-color: #f3f4f6; }
            .layout-builder .rounded-full { border-radius: 9999px; }
            .layout-builder .flex { display: flex; }
            .layout-builder .justify-center { justify-content: center; }
            .layout-builder .w-8 { width: 2rem; }
            .layout-builder .h-8 { height: 2rem; }
            .layout-builder .text-sm { font-size: 0.875rem; }
            .layout-builder .space-y-0 > * + * { margin-top: 0; }
            .layout-builder .space-y-0 > * + * { margin-top: 0; }
            .layout-builder .group { position: relative; }
            .layout-builder .ring-2 { box-shadow: 0 0 0 2px; }
            .layout-builder .ring-blue-500 { box-shadow: 0 0 0 2px #3b82f6; }
            .layout-builder .absolute { position: absolute; }
            .layout-builder .-top-2 { top: -0.5rem; }
            .layout-builder .-right-2 { right: -0.5rem; }
            .layout-builder .z-10 { z-index: 10; }
            .layout-builder .space-x-1 > * + * { margin-left: 0.25rem; }
            .layout-builder .w-6 { width: 1.5rem; }
            .layout-builder .h-6 { height: 1.5rem; }
            .layout-builder .bg-red-500 { background-color: #ef4444; }
            .layout-builder .text-white { color: white; }
            .layout-builder .rounded-full { border-radius: 9999px; }
            .layout-builder .flex { display: flex; }
            .layout-builder .items-center { align-items: center; }
            .layout-builder .justify-center { justify-content: center; }
            .layout-builder .hover\:bg-red-600:hover { background-color: #dc2626; }
            .layout-builder .transition-colors { transition-property: color, background-color, border-color; transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); transition-duration: 150ms; }
            .layout-builder .w-3 { width: 0.75rem; }
            .layout-builder .h-3 { height: 0.75rem; }
            .layout-builder .inset-0 { top: 0; right: 0; bottom: 0; left: 0; }
            .layout-builder .bg-blue-500 { background-color: #3b82f6; }
            .layout-builder .bg-opacity-0 { background-color: rgba(59, 130, 246, 0); }
            .layout-builder .group-hover\:bg-opacity-10:hover { background-color: rgba(59, 130, 246, 0.1); }
            .layout-builder .transition-all { transition-property: all; transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); transition-duration: 150ms; }
            .layout-builder .duration-200 { transition-duration: 200ms; }
            .layout-builder .pointer-events-none { pointer-events: none; }
            .layout-builder .bottom-0 { bottom: 0; }
            .layout-builder .left-0 { left: 0; }
            .layout-builder .right-0 { right: 0; }
            .layout-builder .h-20 { height: 5rem; }
            .layout-builder .border-t { border-top-width: 1px; }
            .layout-builder .border-gray-200 { border-color: #e5e7eb; }
            .layout-builder .justify-around { justify-content: space-around; }
            .layout-builder .w-80 { width: 20rem; }
            .layout-builder .border-l { border-left-width: 1px; }
            .layout-builder .flex-col { flex-direction: column; }
            .layout-builder .overflow-y-auto { overflow-y: auto; }
            .layout-builder .text-lg { font-size: 1.125rem; }
            .layout-builder .font-semibold { font-weight: 600; }
            .layout-builder .text-gray-900 { color: #111827; }
            .layout-builder .text-sm { font-size: 0.875rem; }
            .layout-builder .text-gray-500 { color: #6b7280; }
            .layout-builder .space-y-4 > * + * { margin-top: 1rem; }
            .layout-builder .space-y-3 > * + * { margin-top: 0.75rem; }
            .layout-builder .w-full { width: 100%; }
            .layout-builder .bg-blue-600 { background-color: #2563eb; }
            .layout-builder .text-white { color: white; }
            .layout-builder .px-4 { padding-left: 1rem; padding-right: 1rem; }
            .layout-builder .py-2 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
            .layout-builder .rounded-lg { border-radius: 0.5rem; }
            .layout-builder .hover\:bg-blue-700:hover { background-color: #1d4ed8; }
            .layout-builder .disabled\:opacity-50:disabled { opacity: 0.5; }
            .layout-builder .disabled\:cursor-not-allowed:disabled { cursor: not-allowed; }
            .layout-builder .transition-colors { transition-property: color, background-color, border-color; transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); transition-duration: 150ms; }
            .layout-builder .bg-green-600 { background-color: #16a34a; }
            .layout-builder .hover\:bg-green-700:hover { background-color: #15803d; }
            .layout-builder .bg-red-600 { background-color: #dc2626; }
            .layout-builder .hover\:bg-red-700:hover { background-color: #b91c1c; }
            .layout-builder .flex { display: flex; }
            .layout-builder .items-center { align-items: center; }
            .layout-builder .justify-between { justify-content: space-between; }
            .layout-builder .text-sm { font-size: 0.875rem; }
            .layout-builder .font-medium { font-weight: 500; }
            .layout-builder .text-gray-700 { color: #374151; }
            .layout-builder .relative { position: relative; }
            .layout-builder .inline-flex { display: inline-flex; }
            .layout-builder .h-6 { height: 1.5rem; }
            .layout-builder .w-11 { width: 2.75rem; }
            .layout-builder .items-center { align-items: center; }
            .layout-builder .rounded-full { border-radius: 9999px; }
            .layout-builder .transition-colors { transition-property: color, background-color, border-color; transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); transition-duration: 150ms; }
            .layout-builder .bg-blue-600 { background-color: #2563eb; }
            .layout-builder .bg-gray-200 { background-color: #e5e7eb; }
            .layout-builder .inline-block { display: inline-block; }
            .layout-builder .h-4 { height: 1rem; }
            .layout-builder .w-4 { width: 1rem; }
            .layout-builder .transform { transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y)); }
            .layout-builder .rounded-full { border-radius: 9999px; }
            .layout-builder .bg-white { background-color: white; }
            .layout-builder .transition-transform { transition-property: transform; transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); transition-duration: 150ms; }
            .layout-builder .translate-x-6 { transform: translateX(1.5rem); }
            .layout-builder .translate-x-1 { transform: translateX(0.25rem); }
            .layout-builder .flex-1 { flex: 1 1 0%; }
            .layout-builder .overflow-y-auto { overflow-y: auto; }
            .layout-builder .p-4 { padding: 1rem; }
            .layout-builder .text-sm { font-size: 0.875rem; }
            .layout-builder .font-medium { font-weight: 500; }
            .layout-builder .text-gray-900 { color: #111827; }
            .layout-builder .mb-3 { margin-bottom: 0.75rem; }
            .layout-builder .space-y-2 > * + * { margin-top: 0.5rem; }
            .layout-builder .bg-white { background-color: white; }
            .layout-builder .border { border-width: 1px; }
            .layout-builder .border-gray-200 { border-color: #e5e7eb; }
            .layout-builder .rounded-lg { border-radius: 0.5rem; }
            .layout-builder .p-3 { padding: 0.75rem; }
            .layout-builder .cursor-move { cursor: move; }
            .layout-builder .hover\:border-blue-300:hover { border-color: #93c5fd; }
            .layout-builder .hover\:shadow-md:hover { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); }
            .layout-builder .transition-all { transition-property: all; transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); transition-duration: 150ms; }
            .layout-builder .duration-200 { transition-duration: 200ms; }
            .layout-builder .flex { display: flex; }
            .layout-builder .items-center { align-items: center; }
            .layout-builder .space-x-3 > * + * { margin-left: 0.75rem; }
            .layout-builder .w-10 { width: 2.5rem; }
            .layout-builder .h-10 { height: 2.5rem; }
            .layout-builder .bg-blue-50 { background-color: #eff6ff; }
            .layout-builder .rounded-lg { border-radius: 0.5rem; }
            .layout-builder .flex { display: flex; }
            .layout-builder .items-center { align-items: center; }
            .layout-builder .justify-center { justify-content: center; }
            .layout-builder .w-5 { width: 1.25rem; }
            .layout-builder .h-5 { height: 1.25rem; }
            .layout-builder .text-blue-600 { color: #2563eb; }
            .layout-builder .flex-1 { flex: 1 1 0%; }
            .layout-builder .min-w-0 { min-width: 0; }
            .layout-builder .text-sm { font-size: 0.875rem; }
            .layout-builder .font-medium { font-weight: 500; }
            .layout-builder .text-gray-900 { color: #111827; }
            .layout-builder .truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .layout-builder .text-xs { font-size: 0.75rem; }
            .layout-builder .text-gray-500 { color: #6b7280; }
            .layout-builder .truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        </style>
    @endif
@endsection

@section('page-title')
    <h3>{{ __('Layout Builder') }}</h3>
@endsection

@section('content')
    @if(!\App\Helpers\ViteHelper::manifestExists())
        {!! \App\Helpers\ViteHelper::getFallbackWarning() !!}
    @endif
    
    <div id="layout-builder-app"></div>
@endsection

@section('js')
    @if(\App\Helpers\ViteHelper::manifestExists())
        @vite(['resources/js/app.js', 'resources/css/layout-builder.css'])
        <script>
            console.log('✅ Vite manifest exists, loading assets...');
            console.log('✅ App.js should be loaded');
            console.log('✅ LayoutBuilder component should mount to #layout-builder-app');
        </script>
    @else
        <!-- Fallback: Load JS directly if manifest is missing -->
        <script>
            console.warn('❌ Vite manifest not found. Layout Builder may not work properly.');
            console.log('To fix this, run: npm run build');
        </script>
    @endif
    
    <script>
        console.log('🔍 DOM loaded, checking for #layout-builder-app...');
        document.addEventListener('DOMContentLoaded', function() {
            const appDiv = document.querySelector('#layout-builder-app');
            console.log('🔍 #layout-builder-app found:', !!appDiv);
            if (appDiv) {
                console.log('🔍 #layout-builder-app content:', appDiv.innerHTML);
            }
        });
    </script>
@endsection
