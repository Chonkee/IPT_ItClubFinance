<!DOCTYPE html>
<html>
<head>
    <title>Dues Receipt</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #1f2937; padding-bottom: 20px; margin-bottom: 30px; }
        .content { background: #f8fafc; padding: 30px; border-radius: 8px; }
        .receipt { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .amount { font-size: 24px; font-weight: bold; color: #059669; text-align: center; margin: 20px 0; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="header">
        <h1>IT Club Dues Receipt</h1>
    </div>

    <div class="content">
        <div class="receipt">
            <p>Dear {{ $memberName }},</p>

            <p>This is to confirm receipt of your dues payment.</p>

            <div class="amount">
                PHP {{ number_format($amount, 2) }}
            </div>

            <p><strong>Receipt ID:</strong> #{{ $receiptId }}</p>
            <p><strong>Payment Date:</strong> {{ $date }}</p>

            <p>Thank you for your continued support of the IT Club!</p>

            <p>Best regards,<br>
            IT Club Treasurer</p>
        </div>
    </div>

    <div class="footer">
        IT Club Finance System | {{ now()->format('Y') }}
    </div>
</body>
</html>
