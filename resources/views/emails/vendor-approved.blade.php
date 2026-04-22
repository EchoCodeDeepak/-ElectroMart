<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Congratulations! Your Vendor Request Has Been Approved</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #10b981; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f8fafc; padding: 30px; border-radius: 0 0 8px 8px; }
        .button { display: inline-block; background: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 20px 0; }
        .credentials { background: #fef3c7; border: 1px solid #f59e0b; padding: 15px; border-radius: 6px; margin: 20px 0; }
        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Congratulations!</h1>
            <p>Your vendor request has been approved</p>
        </div>

        <div class="content">
            <h2>Hello {{ $vendorRequest->name }},</h2>

            <p>Great news! Your application to become a seller on <strong>ElectroMart</strong> has been approved. You can now start selling your products on our platform.</p>

            @if($password)
            <div class="credentials">
                <h3>Your Account Credentials:</h3>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Password:</strong> {{ $password }}</p>
                <p style="color: #dc2626; font-weight: bold;">⚠️ Please change your password after first login for security.</p>
            </div>
            @endif

            <h3>What you can do now:</h3>
            <ul>
                <li>Access your seller dashboard</li>
                <li>Add and manage your products</li>
                <li>Track your sales and orders</li>
                <li>View analytics and reports</li>
            </ul>

            <div style="text-align: center;">
                <a href="{{ url('/login') }}" class="button">Login to Your Seller Account</a>
            </div>

            <p>If you have any questions or need assistance, please don't hesitate to contact our support team.</p>

            <p>Happy selling!</p>
            <p><strong>The ElectroMart Team</strong></p>
        </div>

        <div class="footer">
            <p>This email was sent to {{ $vendorRequest->email }} because you applied to become a seller on ElectroMart.</p>
            <p>&copy; 2024 ElectroMart. All rights reserved.</p>
        </div>
    </div>
</body>
</html>