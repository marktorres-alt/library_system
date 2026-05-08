<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overdue Book Notification - Destiny Library</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: white;
            padding: 30px;
            border-radius: 10px 10px 0 0;
            text-align: center;
        }
        .content {
            background: white;
            padding: 30px;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .alert {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .info-box {
            background-color: #f0f9ff;
            border: 1px solid #bae6fd;
            color: #075985;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .fine-amount {
            font-size: 24px;
            font-weight: bold;
            color: #dc2626;
            text-align: center;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 14px;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #1e3a8a;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            margin-top: 20px;
        }
        .btn:hover {
            background-color: #1e40af;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📚 Destiny Library System</h1>
        <p>Overdue Book Notification</p>
    </div>

    <div class="content">
        <p>Dear <strong>{{ $borrowing->member->name }},</strong></p>
        
        <div class="alert">
            <strong>⚠️ Important Notice:</strong> You have an overdue book that needs to be returned as soon as possible.
        </div>

        <h3>📖 Book Details</h3>
        <table style="width: 100%; border-collapse: collapse; margin: 15px 0;">
            <tr>
                <td style="padding: 8px; font-weight: bold;">Title:</td>
                <td style="padding: 8px;">{{ $borrowing->book->title }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; font-weight: bold;">Author:</td>
                <td style="padding: 8px;">{{ $borrowing->book->author }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; font-weight: bold;">Borrow Date:</td>
                <td style="padding: 8px;">{{ $borrowing->borrow_date->format('F j, Y') }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; font-weight: bold;">Due Date:</td>
                <td style="padding: 8px; color: #dc2626; font-weight: bold;">{{ $borrowing->due_date->format('F j, Y') }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; font-weight: bold;">Days Overdue:</td>
                <td style="padding: 8px; color: #dc2626; font-weight: bold;">{{ $daysOverdue }} days</td>
            </tr>
        </table>

        <div class="fine-amount">
            💰 Current Fine: ₱{{ number_format($fineAmount, 2) }}
        </div>

        <div class="info-box">
            <strong>ℹ️ Fine Information:</strong>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Fine rate: ₱10.00 per day</li>
                <li>Fine increases daily until the book is returned</li>
                <li>Please return the book to stop accumulating fines</li>
            </ul>
        </div>

        <p><strong>📧 What to do next:</strong></p>
        <ol style="margin: 10px 0; padding-left: 20px;">
            <li>Return the overdue book to the library as soon as possible</li>
            <li>Pay any accumulated fines at the circulation desk</li>
            <li>Contact the library if you have any questions or concerns</li>
        </ol>

        <div style="text-align: center; margin: 30px 0;">
            <a href="#" class="btn">Contact Library</a>
        </div>

        <p><strong>📞 Library Contact Information:</strong></p>
        <ul style="margin: 10px 0; padding-left: 20px;">
            <li>📍 Address: 123 Library Street, City, Country</li>
            <li>📞 Phone: (123) 456-7890</li>
            <li>📧 Email: library@destiny.edu</li>
            <li>🕒 Hours: Monday-Friday 8AM-6PM, Saturday 9AM-5PM</li>
        </ul>
    </div>

    <div class="footer">
        <p>This is an automated message from Destiny Library System.</p>
        <p>If you believe this message was sent in error, please contact the library staff.</p>
        <p>© {{ date('Y') }} Destiny Library. All rights reserved.</p>
    </div>
</body>
</html>
