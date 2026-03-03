<?php require __DIR__ . '/../layout/header.php'; ?>

<?php
$bookingId = $_SESSION['booking_id'] ?? null;
if (!$bookingId): ?>
    <div style="text-align: center; padding: 5rem;">No active booking. <a href="<?= BASE_URL ?>/rooms">Browse rooms</a></div>
    <?php require __DIR__ . '/../layout/footer.php';
    return; ?>
<?php endif; ?>

<!-- Stripe.js -->
<script src="https://js.stripe.com/v3/"></script>

<section class="booking-step" style="padding: 7rem 5rem;">
    <div class="container" style="max-width: 600px;">
        <div class="sec-label">
            <div class="sec-label-line"></div>
            <span>SECURE CHECKOUT</span>
        </div>
        <h2 class="sec-title">Payment <em>details</em></h2>

        <div id="payment-message" style="display: none; background: #fee; color: #c00; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;"></div>

        <form id="payment-form">
            <div id="card-element" style="background: white; padding: 1rem; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 1.5rem;">
                <!-- Stripe Elements will create the card field here -->
            </div>
            <button id="submit-button" class="btn-hero-primary" style="width: 100%;">
                <span id="button-text">Pay now</span>
            </button>
        </form>
        <p style="text-align: center; margin-top: 1rem; font-size: 0.9rem;">You will be charged <strong>$<span id="amount-display"></span></strong></p>
    </div>
</section>

<script>
    const stripe = Stripe('<?= STRIPE_PUBLIC ?>');
    const elements = stripe.elements();
    const cardElement = elements.create('card', {
        style: {
            base: {
                fontSize: '16px',
                color: '#1e1e1e',
                '::placeholder': {
                    color: '#8a7f74'
                }
            }
        }
    });
    cardElement.mount('#card-element');

    const form = document.getElementById('payment-form');
    const submitButton = document.getElementById('submit-button');
    const messageDiv = document.getElementById('payment-message');

    // Fetch client secret from your server
    fetch('<?= BASE_URL ?>/api/create-payment-intent', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                showMessage(data.error);
                submitButton.disabled = true;
            } else {
                const clientSecret = data.clientSecret;
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    setLoading(true);
                    stripe.confirmCardPayment(clientSecret, {
                        payment_method: {
                            card: cardElement
                        }
                    }).then(result => {
                        if (result.error) {
                            showMessage(result.error.message);
                            setLoading(false);
                        } else {
                            if (result.paymentIntent.status === 'succeeded') {
                                // Redirect to confirmation page
                                window.location.href = '<?= BASE_URL ?>/booking/confirmation?id=<?= $bookingId ?>';
                            }
                        }
                    });
                });
            }
        });

    function showMessage(msg) {
        messageDiv.style.display = 'block';
        messageDiv.textContent = msg;
    }

    function setLoading(isLoading) {
        submitButton.disabled = isLoading;
        submitButton.textContent = isLoading ? 'Processing…' : 'Pay now';
    }
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>