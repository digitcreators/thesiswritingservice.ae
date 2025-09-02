@extends('email.layouts.mail')

@section('content')
    @if ($data['flag'] == true)
        <p>Hello!</p>
        <p style="font-weight:bold ;font-size:20px">{{ $order->name }}</p>
        <p>Greetings From {{ config('app.name') }}</p>
        <p>Your Account has been created successfully the following are your login credentials.</p>

        <p style="font-size:25px ;font-bold ;margin-bottom:20px;text-align:center;color:black">Account Details</p>
        <div class="body-table">
            <table >
                <tbody>
                    <tr>
                        <td style="border: 2px solid black;">Email</td>
                        <td style="border: 2px solid black;">{{ $order->email ?? '-' }}</td>
                    </tr>

                    <tr>
                        <td style="border: 2px solid black;">Password</td>
                        <td style="border: 2px solid black;">{{ $data['password'] ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="login-now" style="text-align:center">
            <a href="{{ route('login') }}" target="_blank" 
                style="margin-top:2% ; box-sizing: border-box;display: inline-block; padding-right: 12px; padding-left: 12px; padding-top: 4px; padding-bottom: 4px;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #ffffff; background-color: #192e49; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;font-size: 16px;">
                <span style="display:block;padding:10px 20px;line-height:120%;">Login</span>
            </a>
        </div>
    @endif

    <div class="body-text">
        <p style="font-size:25px ;font-bold ;margin-bottom:20px;text-align:center;color:black">Order Details</p>
       <p>This email is to confirm your order details. We will send you another email as soon as it complete.</p> 
    </div>

    <div class="body-table">
        <table>
            <tbody>
                <tr class="item">
                    <th colspan="2" style="text-align: left;">Client’s Information:</th>
                </tr>
                <tr>
                    <td>Name</td>
                    <td>{{ $order->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>{{ $order->email ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Phone</td>
                    <td>{{ $order->phone ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Country</td>
                    <td>{{ $order->country ?? '-' }}</td>
                </tr>
            </tbody>
        </table>
        <table>
            <tbody class="order-form">
                <tr class="item">
                    <th colspan="2" style="text-align: left;">Order’s Information:</th>
                </tr>
                <tr>
                    <td>Order ID</td>
                    <td>{{ '#' . $order->id }}</td>
                </tr>
                <tr>
                    <td>Topic</td>
                    <td>{{ $order->paper_topic ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Paper Type</td>
                    <td>{{ $order->type_of_paper ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Deadline</td>
                    <td>{{ $order->deadline ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Reference Style</td>
                    <td>{{ $order->reference_style ?? '-' }}</td>
                </tr>
                <tr>
                    <td>References</td>
                    <td>{{ ($order->no_of_references ?? '-') . ' refrences' }}</td>
                </tr>
                <tr>
                    <td>Subject</td>
                    <td>{{ $order->subject ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Level</td>
                    <td>{{ $order->academic ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Pages </td>
                    <td>{{ ($order->no_of_pages ?? '-') . ' pages' }}</td>
                </tr>
                <!--<tr>-->
                <!--    <td>Slides</td>-->
                <!--    <td>{{ ($order->no_of_slides ?? '-') . ' slides' }}</td>-->
                <!--</tr>-->
                <!--<tr>-->
                <!--    <td>Posters</td>-->
                <!--    <td>{{ ($order->no_of_posters ?? '-') . ' posters' }}</td>-->
                <!--</tr>-->

                <tr class="total">
                    <th>Total</th>
                    <th>{{ addCurrency($order->total_price) ?? '-' }}</th>
                </tr>
            </tbody>
        </table>
        <br>
        <div class="pay-now" style="text-align:center">
            <a href="{{ route('invoice', ['reference' => $data['invoice']->ref_no]) }}" target="_blank" class="v-button"
                style="margin-top:1% ; box-sizing: border-box;display: inline-block; padding-right: 12px; padding-left: 12px; padding-top: 4px; padding-bottom: 4px;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #ffffff; background-color: #2c6861; border-radius: 4px;-webkit-border-radius: 4px; -moz-border-radius: 4px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;font-size: 16px;">
                <span style="display:block;padding:10px 20px;line-height:120%;">Pay Now</span>
            </a>
        </div>
    </div>

    <div class="body-text bottom-text">

        <p class="text-center">Thank You for giving us the opportunity to work with you. If you have any questions in the meantime, you can contact
        us at <br /> Whatsapp <a href="https://api.whatsapp.com/send?phone=971522505702"
            target="_blank">+971522505702</a>.</p>

    </div>
@endsection
