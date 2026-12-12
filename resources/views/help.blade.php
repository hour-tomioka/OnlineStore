<x-app-layout>
    <x-slot:title>Help</x-slot:title>

    <h1 class="h4 mb-1"><i class="bi bi-question-circle"></i> Help</h1>
    <p class="text-muted mb-4">Answers to the most common questions about shopping at {{ config('app.name') }}.</p>

    @php
        $questions = [
            'How do I place an order?' => 'Add products to your cart, open the cart and click "Proceed to checkout". You need an account to check out: if you are not signed in you will be asked to sign in first, and your cart stays as it was.',
            'How much is shipping?' => 'Shipping is free on every order. The total you see at checkout is the subtotal minus any promo code discount.',
            'How do promo codes work?' => 'Type the code in the cart and click "Apply". One code per order. Some codes need a minimum order, expire on a date or can only be used a limited number of times; the cart tells you why a code can\'t be used.',
            'A product says "Only N left" or "Out of stock".' => 'Stock is checked again when you place the order. If someone else bought the last items first, your order is not placed and the cart tells you how many are left.',
            'Where can I see my orders?' => 'Open "My orders" in the menu. Click an order to see its products, the prices you paid and the delivery address.',
            'How do I change my name, email or password?' => 'Open "Settings" in the menu (you need to be signed in).',
        ];
    @endphp

    <div class="accordion mb-4" id="help-faq">
        @foreach ($questions as $question => $answer)
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#help-{{ $loop->index }}" aria-expanded="false" aria-controls="help-{{ $loop->index }}">
                        {{ $question }}
                    </button>
                </h2>
                <div id="help-{{ $loop->index }}" class="accordion-collapse collapse" data-bs-parent="#help-faq">
                    <div class="accordion-body text-muted">{{ $answer }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- What each order status means (same labels and colours as the order pages) --}}
    <div class="card">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">What does my order status mean?</h2>
            <dl class="row mb-0">
                @foreach (\App\Enums\OrderStatus::cases() as $status)
                    <dt class="col-4 col-md-2 mb-2"><x-order-status-badge :status="$status" /></dt>
                    <dd class="col-8 col-md-10 mb-2">{{ $status->description() }}</dd>
                @endforeach
            </dl>
        </div>
    </div>
</x-app-layout>
