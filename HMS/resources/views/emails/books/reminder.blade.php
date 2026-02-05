<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: 'Inter', Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #2D3436;
            margin: 0;
            padding: 0;
            background-color: #F8F9FA;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #FFFFFF;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .header {
            background-color: #1E1E1E;
            padding: 40px;
            text-align: center;
        }
        .header h1 {
            color: #FFC107;
            margin: 0;
            font-size: 24px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .content {
            padding: 40px;
        }
        .reminder-badge {
            display: inline-block;
            padding: 6px 16px;
            background: #FFF9DB;
            color: #E67E22;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }
        .book-details {
            background: #F8F9FA;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #FFC107;
        }
        .detail-row {
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
        }
        .detail-label {
            font-weight: bold;
            font-size: 12px;
            color: #636E72;
            text-transform: uppercase;
        }
        .detail-value {
            font-weight: 900;
            font-size: 14px;
        }
        .footer {
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #B2BEC3;
            background: #F8F9FA;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #D63031;
            color: #FFFFFF !important;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 20px;
        }
        .warning {
            font-size: 13px;
            color: #D63031;
            font-weight: bold;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>HMS PLATFORM</h1>
        </div>
        <div class="content">
            <div class="reminder-badge">Due Tomorrow</div>
            
            <p>Hello <strong>{{ $booking->user->name }}</strong>,</p>
            
            <p>This is a friendly reminder that the book you borrowed is due for return by tomorrow.</p>

            <div class="book-details">
                <div class="detail-row">
                    <span class="detail-label">Resource</span>
                    <span class="detail-value">{{ $booking->bookable->title ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Due Date</span>
                    <span class="detail-value" style="color: #D63031;">{{ $booking->end_time->format('M d, Y') }}</span>
                </div>
            </div>

            <p class="warning">Please return the book to the library or extend the loan period online to avoid late fees.</p>
            
            <a href="{{ config('app.url') }}/user/my-books" class="btn">Manage Borrowings</a>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} HMS Platform. All rights reserved.
        </div>
    </div>
</body>
</html>
