<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>QR Code - Wellnest Festival 2026 2025</title>
</head>

<body style="font-family: Arial, sans-serif; text-align: center; padding: 20px;">
    <div>
        <p>Thank you for registering as a visitor for the Wellnest Festival 2026 2025.</p>
        <p>Please download this QR Code and present it upon entering the venue.</p>
        @if(isset($qrCid))
            <p>
                <img src="{{ $qrCid }}" alt="QR Code Embed" style="width:300px">
            </p>
        @endif
        <!-- Download Button -->
        {{-- <a href={{ route('visitor.getVisitorQr', ['registrationNumber'=>
            $visitorVisitorQr->visitorOrder->registration_number, 'visitorOrderDetailId' =>
            $visitorVisitorQr->visitor_order_detail_id, 'download' => 1]) }} style="
            display: inline-block;
            background-color: #ffffff;
            color: #007bff;
            padding: 10px 20px;
            text-decoration: none;
            border: 1px solid #007bff;
            border-radius: 6px;
            font-weight: bold;
            margin: 10px 0;
            ">Download QR</a> --}}

        <!-- Ticket Details -->
        <h2 style="margin-block:0px">{{$visitorVisitorQr->visitorOrderDetail->visitorProduct->name}}</h2>
        <p style="font-size: 16px;">{{$visitorVisitorQr->visitorOrderDetail->visitorProduct->description}}</p>
        <p style="font-size: 18px; font-weight: bold;">{{$visitorVisitorQr->visitor->name}}</p>

        <p style="font-size: 14px; margin-top: 10px;">
            Reg. Number: <strong>{{$visitorVisitorQr->visitorOrder->registration_number}}</strong><br>
            QR Number: <strong>{{$visitorVisitorQr->visitorQr->index}}</strong>
        </p>

        <p style="margin-bottom: 0px">📍Jakarta Convention Center</p>
        <p style="margin-top: 0px">🕒 Open Gate :
            {{ \Carbon\Carbon::createFromFormat('H:i:s', $visitorVisitorQr->visitorOrderDetail->visitorProduct->open_gate_time)->format('h:i A') }}
            (WIB – Western Indonesian Time)</p>

    </div>
</body>

</html>
