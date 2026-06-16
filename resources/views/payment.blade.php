@extends('layouts.app')

@section('content')
    <h2>Checkout</h2>

    <div class="checkout-box">
        <h3>Product: {{ $product->name }}</h3>
        <p>Price: Rs. {{ number_format($product->price, 2) }}</p>
    </div>

    <form method="POST" action="{{ route('consumer.processPayment', $product->id) }}">
        @csrf
        <div class="form-group">
            <label>Select Payment Method:</label>
            <select name="payment_method" required>
                <option value="card">Credit/Debit Card</option>
                <option value="upi">UPI</option>
                <option value="cash">Cash on Delivery</option>
                <option value="bank">Bank Transfer</option>
            </select>
        </div>

        <div id="card-fields" style="display:none;">
            <input type="text" placeholder="Card Number" name="card_number">
            <input type="text" placeholder="Expiry Date (MM/YY)" name="expiry">
            <input type="text" placeholder="CVV" name="cvv">
        </div>

        <div id="upi-field" style="display:none;">
            <input type="text" placeholder="Enter UPI ID (example@upi)" name="upi_id">
        </div>

        <button type="submit" class="btn-primary">Pay & Place Order</button>
    </form>

    <a href="{{ route('consumer.dashboard') }}">Back to Dashboard</a>

    <script>
        const paymentSelect = document.querySelector("select[name='payment_method']");
        const cardFields = document.getElementById("card-fields");
        const upiField = document.getElementById("upi-field");

        paymentSelect.addEventListener("change", function() {
            cardFields.style.display = this.value === "card" ? "block" : "none";
            upiField.style.display = this.value === "upi" ? "block" : "none";
        });
    </script>
@endsection
