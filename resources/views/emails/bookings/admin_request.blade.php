<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Booking Request – HMS</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: #f5f0e8; font-family: 'Segoe UI', Arial, sans-serif; color: #2d2416; }
        .wrapper { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #FFB300 0%, #FF8F00 100%); padding: 36px 40px; }
        .header-icon { width: 52px; height: 52px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 16px; }
        .header h1 { font-size: 22px; font-weight: 700; color: #fff; letter-spacing: -0.3px; margin-bottom: 4px; }
        .header p { font-size: 14px; color: rgba(255,255,255,0.8); }
        .body { padding: 36px 40px; }
        .label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #9d8a5e; margin-bottom: 6px; }
        .value { font-size: 15px; font-weight: 600; color: #2d2416; }
        .detail-row { margin-bottom: 20px; }
        .divider { border: none; border-top: 1px solid #f0e8d8; margin: 24px 0; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge-seat { background: #FFF3CD; color: #856404; }
        .badge-table { background: #D4EDDA; color: #155724; }
        .badge-book { background: #D1ECF1; color: #0c5460; }
        .cta-wrapper { text-align: center; margin-top: 32px; }
        .cta-btn { display: inline-block; background: linear-gradient(135deg, #FFB300 0%, #FF8F00 100%); color: #fff; text-decoration: none; font-weight: 700; font-size: 15px; padding: 14px 36px; border-radius: 10px; letter-spacing: 0.2px; }
        .footer { background: #f5f0e8; padding: 20px 40px; text-align: center; }
        .footer p { font-size: 12px; color: #9d8a5e; }
        .member-card { background: #fdf8f0; border: 1px solid #f0e8d8; border-radius: 12px; padding: 20px 24px; margin-bottom: 24px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media (max-width: 480px) { .info-grid { grid-template-columns: 1fr; } .body, .header { padding: 24px 20px; } }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Header -->
        <div class="header">
            <div class="header-icon">
                <svg width="24" height="24" fill="none" stroke="#fff" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </div>
            <h1>New Booking Request</h1>
            <p>A member has submitted a request that requires your attention.</p>
        </div>

        <!-- Body -->
        <div class="body">

            @php
                $booking = $booking;
                $user    = $booking->user;
                $bookable = $booking->bookable;

                $typeClass = class_basename($booking->bookable_type);

                if ($typeClass === 'Seat') {
                    $typeLabel  = 'Seat Booking';
                    $itemName   = 'Seat S' . ($bookable->seat_number ?? '?');
                    $badgeClass = 'badge-seat';
                } elseif ($typeClass === 'CoworkingTable') {
                    $typeLabel  = 'Table Booking';
                    $itemName   = 'Table ' . ($bookable->table_number ?? '?');
                    $badgeClass = 'badge-table';
                } else {
                    $typeLabel  = 'Book Borrow';
                    $itemName   = $bookable->title ?? 'Book';
                    $badgeClass = 'badge-book';
                }
            @endphp

            <!-- Member Card -->
            <div class="member-card">
                <div class="label" style="margin-bottom:12px;">Requested by</div>
                <div class="info-grid">
                    <div class="detail-row" style="margin-bottom:0;">
                        <div class="label">Name</div>
                        <div class="value">{{ $user->name }}</div>
                    </div>
                    <div class="detail-row" style="margin-bottom:0;">
                        <div class="label">Email</div>
                        <div class="value" style="word-break:break-all;">{{ $user->email }}</div>
                    </div>
                </div>
            </div>

            <hr class="divider">

            <!-- Booking Details -->
            <div class="detail-row">
                <div class="label">Request Type</div>
                <span class="badge {{ $badgeClass }}">{{ $typeLabel }}</span>
            </div>

            <div class="detail-row">
                <div class="label">Item</div>
                <div class="value">{{ $itemName }}</div>
            </div>

            <div class="info-grid">
                <div class="detail-row" style="margin-bottom:0;">
                    <div class="label">Start</div>
                    <div class="value">{{ $booking->start_time->format('M d, Y – g:i A') }}</div>
                </div>
                <div class="detail-row" style="margin-bottom:0;">
                    <div class="label">End</div>
                    <div class="value">{{ $booking->end_time->format('M d, Y – g:i A') }}</div>
                </div>
            </div>

            <!-- CTA -->
            <div class="cta-wrapper">
                <a href="{{ route('admin.bookings') }}" class="cta-btn">Review This Request</a>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>You are receiving this email because you have enabled <strong>New Booking Request Emails</strong> in your HMS profile preferences.</p>
            <p style="margin-top:6px;">You can disable this at any time from your <a href="{{ route('profile.show') }}" style="color:#FF8F00;">Profile &rarr; Preferences</a>.</p>
        </div>
    </div>
</body>
</html>
