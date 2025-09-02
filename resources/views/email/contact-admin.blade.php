@extends('email.layouts.mail')

@section('content')

    <div class="body-text">
        <div class="body-greeting" style="font-size:25px ;font-weight:bold; margin-top: 15px; margin-bottom:20px;text-align:center;color:black">Contact Details</div>
    </div>
    <div class="body-table admin-contacts">
        <table>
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
        </table>
    </div>
@endsection
