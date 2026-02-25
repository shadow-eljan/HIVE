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
        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }
        .status-approved { background: #E3FCEF; color: #006644; }
        .status-rejected { background: #FFEBE6; color: #BF2600; }
        .status-handover { background: #EAE6FF; color: #403294; }
        
        .book-details {
            background: #F8F9FA;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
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
            background-color: #1E1E1E;
            color: #FFFFFF !important;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>HMS PLATFORM</h1>
        </div>
        <div class="content">
            <div class="status-badge status-{{ $statusAction }}">
                {{ $statusAction }}
            </div>
            
            <p>Hello <strong>{{ $booking->user->name }}</strong>,</p>
            
            @if($statusAction === 'approved')
                <p>Your booking request for the following resource has been <strong>approved</strong>.</p>
            @elseif($statusAction === 'rejected')
                <p>Unfortunately, your booking request for the following resource has been <strong>rejected</strong>.</p>
            @elseif($statusAction === 'handover')
                <p>Physical handover confirmed! You have successfully checked out the resource.</p>
            @endif

            <div class="book-details">
                <div class="detail-row">
                    <span class="detail-label">Resource</span>
                    <span class="detail-value">{{ $booking->bookable->title ?? 'N/A' }}</span>
                </div>
                @if($booking->start_time)
                <div class="detail-row">
                    <span class="detail-label">Start Date</span>
                    <span class="detail-value">{{ $booking->start_time->format('M d, Y') }}</span>
                </div>
                @endif
                @if($booking->end_time)
                <div class="detail-row">
                    <span class="detail-label">End Date</span>
                    <span class="detail-value">{{ $booking->end_time->format('M d, Y') }}</span>
                </div>
                @endif
            </div>

            <p>If you have any questions, please contact the library administration.</p>
            
            <a href="{{ config('app.url') }}/user/dashboard" class="btn">View Dashboard</a>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} HMS Platform. All rights reserved.
        </div>
    </div>
</body>
</html>
