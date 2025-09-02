@extends('email.layouts.mail')

@section('content')

    <div class="body-text">
        <div class="body-greeting" style="font-size:20px ;font-weight:bold ;margin-bottom:20px;text-align:center;color:black">Hi, {{ $contact->name }}</div>
        <p>Thank you for reaching out! We have successfully received your query. Please make sure the following details are
        correct.</p>
    </div>
    <div class="body-table">
        <table style="width: 100%">
            <tbody>
                <tr class="item">
                    <th colspan="2" style="text-align: left; padding: 10px; border-bottom: 1px solid rgba(0, 0, 0, 0.2);">Client’s Information:</th>
                </tr>
                <tr>
                    <td style="padding: 10px;">Name</td>
                    <td style="padding: 10px;">{{ $contact->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px;">Subject</td>
                    <td style="padding: 10px;">{{ $contact->subject ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px;">Email</td>
                    <td style="padding: 10px;">{{ $contact->email ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px;">Phone</td>
                    <td style="padding: 10px;">{{ $contact->phone ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px;">Details</td>
                    <td style="padding: 10px;">{{ $contact->details ?? '-' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="body-text bottom-text">
        <p class="text-center">Thank You for giving us the opportunity to work with you.</p>
    </div>
@endsection
