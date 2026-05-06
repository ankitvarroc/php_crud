<h2>Payment Receipt</h2>

<hr>

<p><strong>Name:</strong> {{ $survey->name }}</p>
<p><strong>Email:</strong> {{ $survey->email }}</p>
<p><strong>Mobile:</strong> {{ $survey->mobile }}</p>

<p><strong>Payment ID:</strong> {{ $survey->payment_id }}</p>
<p><strong>Status:</strong> {{ $survey->status }}</p>

<p><strong>QR URL:</strong> {{ $survey->qr_code ?? 'Not available' }}</p>

<hr>

<p>Thank you for your payment 🙏</p>