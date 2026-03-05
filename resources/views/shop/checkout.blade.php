@extends('layouts.app', ['title' => 'Checkout'])

@section('content')
<div class="grid grid-2 fade-in">
    <div class="card">
        <h1 class="h1">Checkout</h1>
        <p class="muted">Confirm your delivery details.</p>

        <form method="POST" action="{{ route('checkout.place') }}" class="form">
            @csrf

            <label class="label">Name</label>
            <input class="input" type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required>
            @error('customer_name') <div class="error">{{ $message }}</div> @enderror

            <label class="label">Phone (optional)</label>
            <input class="input" type="text" name="customer_phone" value="{{ old('customer_phone') }}">

            <label class="label">Address</label>
            <input class="input" type="text" name="customer_address" value="{{ old('customer_address') }}" required>
            @error('customer_address') <div class="error">{{ $message }}</div> @enderror

            <label class="label">Notes (optional)</label>
            <textarea class="input" name="notes" rows="3">{{ old('notes') }}</textarea>

            <button class="btn btn-wide" type="submit">Place Order</button>
        </form>
    </div>

    <div class="card">
        <h2 class="h2">Order Summary</h2>
        <div class="summary">
            @foreach($items as $it)
                <div class="summary-row">
                    <div>
                        <div class="t-title">{{ $it['product']->name }}</div>
                        <div class="muted">Qty: {{ $it['qty'] }}</div>
                    </div>
                    <div class="t-money">₱{{ number_format($it['line_total'], 2) }}</div>
                </div>
            @endforeach
        </div>

        <div class="summary-total">
            <div class="muted">Total</div>
            <div class="price">₱{{ number_format($totals['grand_total'], 2) }}</div>
        </div>

        <div class="muted" style="margin-top:10px">
            (Demo app) Payment is not processed — order is saved as <b>pending</b>.
        </div>
    </div>
</div>
@endsection
