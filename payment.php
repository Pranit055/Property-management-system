<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Checkout - Ganesh General Store</title>
  <style>
    body { font-family: Arial; margin: 0; padding: 0; background: #f7f7f7; }
    .container { max-width: 800px; margin: 30px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
    h2 { color: #333; }
    .order-summary, .payment-form { margin-bottom: 20px; }
    .summary-item { display: flex; justify-content: space-between; margin-bottom: 10px; }
    .total { font-weight: bold; }
    input[type="text"], input[type="email"], input[type="number"] {
      width: 100%; padding: 10px; margin-top: 5px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;
    }
    button { background: #2e8b57; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: #256a45; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Checkout - Ganesh General Store</h2>

    <!-- Order Summary -->
    <div class="order-summary">
      <h3>🛒 Order Summary</h3>
      <div class="summary-item"><span>Rice (5kg)</span><span>₹500</span></div>
      <div class="summary-item"><span>Oil (1L)</span><span>₹150</span></div>
      <div class="summary-item"><span>Soap (2 pcs)</span><span>₹80</span></div>
      <div class="summary-item total"><span>Total</span><span>₹730</span></div>
    </div>

    <!-- Payment Form -->
    <div class="payment-form">
      <h3>💳 Payment Details</h3>
      <form onsubmit="submitOrder(event)">
        <label>Full Name</label>
        <input type="text" placeholder="Enter your name" required />

        <label>Email</label>
        <input type="email" placeholder="Enter your email" required />

        <label>Address</label>
        <input type="text" placeholder="Shipping address" required />

        <label>Card Number</label>
        <input type="number" placeholder="XXXX-XXXX-XXXX-XXXX" required />

        <label>Expiry Date</label>
        <input type="text" placeholder="MM/YY" required />

        <label>CVV</label>
        <input type="number" placeholder="123" required />

        <button type="submit">Place Order</button>
      </form>
    </div>
  </div>

  <script>
    function submitOrder(e) {
      e.preventDefault();
      alert("✅ Thank you! Your order has been placed successfully at Ganesh General Store.");
    }
  </script>
</body>
</html>
