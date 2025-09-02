 
@extends('email.layouts.base')

@section('content')
    
    <div class="body-text">
        <div class="body-greeting">Order Details</div>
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
            <tbody>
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
                    <td>{{ ($order->no_of_pages ?? '-') . ' pages'}}</td>
                </tr>
                <!--<tr>-->
                <!--    <td>Slides</td>-->
                <!--    <td>{{ ($order->no_of_slides ?? '-'). ' slides' }}</td>-->
                <!--</tr>-->
                <!--<tr>-->
                <!--    <td>Posters</td>-->
                <!--    <td>{{ ($order->no_of_posters ?? '-'). ' posters' }}</td>-->
                <!--</tr>-->

                <tr class="total">
                    <th>Total</th>
                    <th>{{ addCurrency($order->total_price) ?? '-' }}</th>
                </tr>
            </tbody>
        </table>
       
    </div>


@endsection
