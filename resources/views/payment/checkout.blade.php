<!DOCTYPE html>
<html>
<head>
    <title>Processing Payment</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
<script>
    var options = {
        "key": "{{ $key }}",
        "amount": "{{ $order['amount'] }}",
        "currency": "INR",
        "name": "Employee Verification",
        "description": "Search Complaints",
        "order_id": "{{ $order['id'] }}",
        "handler": function (response) {
            fetch("{{ route('complaints.payment.success') }}", {
                method: 'POST',
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(response)
            }).then(res => res.text())
              .then(html => document.write(html));
        }
    };
    var rzp = new Razorpay(options);
    rzp.open();
</script>
</body>
</html>
