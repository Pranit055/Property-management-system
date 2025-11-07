<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Razorpay Payment Integration</title>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
  <button type="button" id="payButton">Pay Now</button>

  <script>
    document.getElementById('payButton').onclick = function (e) {
      // Razorpay payment options
      var options = {
        "key": "rzp_test_0UMsjYgsVFPp5e", // Replace with your Razorpay test key
        "amount": "50000", // Amount in paise (50000 paise = 500 INR)
        "currency": "INR",
        "name": "Your Company Name",
        "description": "Test Transaction",
        "handler": function (response) {
          // Payment successful, send data to server
          const paymentDetails = {
            payment_id: response.razorpay_payment_id,
            status: "Success",
            amount: 500
          };

          fetch('save_payment.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(paymentDetails)
          })
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              alert("Payment recorded successfully!");
            } else {
              alert("Error recording payment: " + data.message);
            }
          })
          .catch(err => {
            console.error("Error:", err);
            alert("An error occurred while recording the payment.");
          });
        },
        "theme": {
          "color": "#3399cc"
        }
      };

      var rzp1 = new Razorpay(options);
      rzp1.open();
      e.preventDefault();
    };
  </script>
</body>
</html>
