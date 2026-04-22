<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Vendor Request Update - ElectroMart</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #ef4444; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f8fafc; padding: 30px; border-radius: 0 0 8px 8px; }
        .reason { background: #fef2f2; border: 1px solid #fecaca; padding: 15px; border-radius: 6px; margin: 20px 0; }
        .button { display: inline-block; background: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 20px 0; }
        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Vendor Request Update</h1>
        </div>

        <div class="content">
            <h2>Hello {{ $vendorRequest->name }},</h2>

            <p>Thank you for your interest in becoming a seller on <strong>ElectroMart</strong>. After careful review, we regret to inform you that your vendor application has not been approved at this time.</p>

            @if($vendorRequest->admin_notes)
            <div class="reason">
                <h3>Reason for Decision:</h3>
                <p>{{ $vendorRequest->admin_notes }}</p>
            </div>
            @endif

            <p>We appreciate your interest in our platform and encourage you to consider reapplying in the future. You might find the following suggestions helpful:</p>

            <ul>
                <li>Ensure your business information is complete and detailed</li>
                <li>Provide specific information about the products you plan to sell</li>
                <li>Include relevant experience or qualifications</li>
                <li>Make sure all contact information is accurate</li>
            </ul>

            <p>If you have questions about this decision or would like to reapply, please contact our support team.</p>

            <div style="text-align: center;">
                <a href="{{ url('/become-seller') }}" class="button">Apply Again</a>
            </div>

            <p>Thank you for considering ElectroMart as your selling platform.</p>
            <p><strong>The ElectroMart Team</strong></p>
        </div>

        <div class="footer">
            <p>This email was sent to {{ $vendorRequest->email }} because you applied to become a seller on ElectroMart.</p>
            <p>&copy; 2024 ElectroMart. All rights reserved.</p>
        </div>
    </div>
</body>
</html>