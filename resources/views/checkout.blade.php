<x-app-layout>
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-6">Checkout</h1>
                
                <!-- Book Info -->
                <div class="flex items-center mb-8 pb-8 border-b">
                    <div class="w-32 h-44 bg-gray-200 rounded overflow-hidden flex-shrink-0">
                        @if($book->cover_image)
                            <img src="{{ \Illuminate\Support\Str::startsWith($book->cover_image, ['http://', 'https://']) ? $book->cover_image : Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="ml-6">
                        <h2 class="text-2xl font-bold text-gray-900">{{ $book->title }}</h2>
                        <p class="text-gray-600">by {{ $book->author->name }}</p>
                        <div class="mt-4">
                            <span class="text-3xl font-bold text-indigo-600">
                                Rp {{ number_format($book->price, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold mb-4">Order Summary</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Order ID:</span>
                            <span class="font-medium">{{ $transaction->order_id }}</span>
                        </div>
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Book Price:</span>
                            <span class="font-medium">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t pt-2 mt-2">
                            <div class="flex justify-between">
                                <span class="font-bold">Total:</span>
                                <span class="font-bold text-indigo-600">Rp {{ number_format($transaction->gross_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Button -->
                <button id="pay-button" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-8 rounded-lg text-lg transition-colors">
                    Proceed to Payment
                </button>

                <p class="text-center text-sm text-gray-500 mt-4">
                    Secure payment powered by Midtrans
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Midtrans Snap -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $clientKey }}"></script>
<script type="text/javascript">
    document.getElementById('pay-button').onclick = function(){
        // Hide button to prevent double click
        this.disabled = true;
        this.innerHTML = 'Processing...';
        
        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result){
                window.location.href = '{{ route("payment.success") }}?order_id={{ $transaction->order_id }}';
            },
            onPending: function(result){
                window.location.href = '{{ route("payment.success") }}?order_id={{ $transaction->order_id }}';
            },
            onError: function(result){
                window.location.href = '{{ route("payment.failed") }}?order_id={{ $transaction->order_id }}';
            },
            onClose: function(){
                document.getElementById('pay-button').disabled = false;
                document.getElementById('pay-button').innerHTML = 'Proceed to Payment';
            }
        });
    };
</script>
</x-app-layout>
