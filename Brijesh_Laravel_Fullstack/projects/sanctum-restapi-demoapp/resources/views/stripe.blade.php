<script src="https://js.stripe.com/v3/"></script>

<form id="payment-form" action="/stripe-post" method="POST">
    @csrf

    <input type="text" name="customer_name" placeholder="Full Name" class="form-control" required>
    <br>
    <input type="email" name="email" placeholder="Email" class="form-control" required>
     <br/>
    <input type="text" name="address_line1" placeholder="Address Line 1" required class="form-control">
    <br/>
    <input type="text" name="city" placeholder="City" required class="form-control">
    <br>
    <input type="text" name="state" placeholder="State" required class="form-control">
    <br>
    <input type="text" name="postal_code" placeholder="Postal Code" required class="form-control">
    <br>

    <input type="text" name="country_code" placeholder="Country Code (e.g. US)" required class="form-control">

    <br>

    <div id="card-element"></div>
    <button type="submit">Pay Now</button>
</form>

<script>
    const stripe = Stripe("{{ env('STRIPE_KEY') }}");
    const elements = stripe.elements();
    const card = elements.create('card');
    card.mount('#card-element');

    const form = document.getElementById('payment-form');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const {error, paymentMethod} = await stripe.createPaymentMethod({
            type: 'card',
            card: card,
        });

        if (error) {
            alert(error.message);
            return;
        }

        // attach the paymentMethod.id to form POST
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'payment_method';
        input.value = paymentMethod.id;
        form.appendChild(input);

        form.submit();
    });
</script>
