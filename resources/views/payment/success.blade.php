<x-app-layout>
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8 text-center">
        <div class="mb-6">
            @if(($status ?? 'pending') == 'settlement')
                <svg class="mx-auto h-16 w-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            @else
                <svg class="mx-auto h-16 w-16 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            @endif
        </div>
        
        @if(($status ?? 'pending') == 'settlement')
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h1>
            <p class="text-gray-600 mb-8">Your purchase has been completed successfully.</p>
        @else
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Payment Pending</h1>
            <p class="text-gray-600 mb-8">We are waiting for your payment confirmation. Please complete the payment.</p>
        @endif
       
        <div class="space-y-3">
            @if(($status ?? 'pending') == 'settlement')
                <a href="{{ route('my-collection') }}" class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg transition-colors">
                    Go to My Collection
                </a>
            @else
                <a href="{{ request()->fullUrl() }}" class="block w-full bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-3 px-6 rounded-lg transition-colors">
                    Check Payment Status
                </a>
                <p class="text-xs text-gray-500 mt-2">Clicked Check Status after you have paid.</p>
            @endif
            
            <a href="{{ route('home') }}" class="block w-full border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium py-3 px-6 rounded-lg transition-colors">
                Continue Shopping
            </a>
        </div>
    </div>
</div>
</x-app-layout>
