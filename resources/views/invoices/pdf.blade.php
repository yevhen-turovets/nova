<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            max-width: 90%;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
        }

        .details, .items {
            width: 100%;
            margin-bottom: 20px;
        }

        .details th, .items th {
            text-align: left;
        }

        .details td, .items td {
            padding: 5px;
        }

        .items th, .items td {
            border-bottom: 1px solid #ddd;
        }


        .details th {
            width: 30%;
        }

        .details td {
            width: 70%;
        }

        .details th, .details td {
            text-align: left;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Invoice #{{ $invoice->invoice_number }}</h1>
    <p>Issue Date: {{ $invoice->issue_date->format('Y-m-d') }}</p>
</div>
<h2 class="mb-4">Store</h2>
<table class="details">
    <tr>
        <th>Name:</th>
        <td>{{ $invoice->order->brand->business_name}}</td>
    </tr>
    <tr>
        <th>Address:</th>
        <td>
            @php
                $address = '';
                $address .= $invoice->order?->brand?->company_address ? $invoice->order->brand->company_address . ', ' : '';
                $address .= $invoice->order?->brand?->city?->name ? $invoice->order->brand->city->name . ', ' : '';
                $address .= $invoice->order?->brand?->country?->name ?? '';


            @endphp

            {{ rtrim($address, ', ') }}
        </td>
    </tr>
    <tr>
        <th>Tax Id:</th>
        <td>{{ $invoice->order->brand->tax_id}}</td>
    </tr>
    <tr>
        <th>Website:</th>
        <td>{{ $invoice->order->brand->business_website}}</td>
    </tr>
    <tr>
        <th>Contact Number:</th>
        <td>{{ $invoice->order->brand->contact_number}}</td>
    </tr>
</table>
<h2 class="mb-4">Customer</h2>
<table class="details">
    <tr>
        <th>Full Name:</th>
        <td>{{ $invoice->order->customer->first_name }} {{ $invoice->order->customer->last_name }}</td>
    </tr>
    <tr>
        <th>Email:</th>
        <td>{{ $invoice->order->customer->email }}</td>
    </tr>
    <tr>
        <th>Billing Address:</th>
        <td>
            @php
                $address = '';
                $address .= $invoice->order?->customer?->billing_address ? trim($invoice->order->customer->billing_address) . ', ' : '';
                $address .= $invoice->order?->customer?->city ? $invoice->order->customer->city . ', ' : '';
                $address .= $invoice->order?->customer?->countryData?->name ?? '';
            @endphp

            {{ rtrim($address, ', ') }}
        </td>
    </tr>
    <tr>
        <th>Postal Code:</th>
        <td>{{ $invoice->order->customer->post_code }}</td>
    </tr>
</table>
<h2 class="mb-4">Order Details</h2>
<table class="items">
    <thead>
    <tr>
        <th>Product</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Customization Options</th>
        <th>Total</th>
    </tr>
    </thead>
    <tbody>
    @foreach($products as $product)
        <tr>
            <td>{{ $product['name'] }}</td>
            <td>{{ $product['quantity'] }}</td>
            <td>{{App\Helpers\CurrencyFormatter::formatPrice($product['product_price'], config('app.instance_currency'))}}</td>
            @if(count($product['customizations']) > 0)
                <td>
                    <ul style="font-family: sans-serif; font-size: 10px; font-weight: normal; margin-bottom: 15px; list-style: none; padding: 0; margin: 0;">
                        @foreach($product['customizations'] as $name => $price)
                            <li>{{$name}}
                                ({{App\Helpers\CurrencyFormatter::formatPrice($price, config('app.instance_currency'))}}
                                )
                            </li>
                        @endforeach
                    </ul>
                </td>
            @else
                <td>-</td>
            @endif
            <td>{{App\Helpers\CurrencyFormatter::formatPrice($product['total_price'], config('app.instance_currency'))}}</td>
        </tr>
    @endforeach
    </tbody>
</table>
<h2 class="mb-4">Order Summary</h2>
<table class="details">
    <tr>
        <th>Subtotal Amount:</th>
        <td>{{App\Helpers\CurrencyFormatter::formatPrice($invoice->order->subtotal_price, config('app.instance_currency'))}}</td>
    </tr>
    <tr>
        <th>Tax Amount ({{$invoice->order->tax}}%):</th>
        @if($invoice->order->tax_amount > 0)
            <td>{{App\Helpers\CurrencyFormatter::formatPrice($invoice->order->tax_amount, config('app.instance_currency'))}}</td>
        @else
            <td>-</td>
        @endif
    </tr>
    <tr>
        <th>Shipping Fee Amount:</th>
        <td>{{App\Helpers\CurrencyFormatter::formatPrice($invoice->order->deliveryMethod->price, config('app.instance_currency'))}}</td>
    </tr>
    <tr>
        <th>Discount Amount:</th>
        @if($invoice->order->discount_amount > 0)
            <td>
                {{App\Helpers\CurrencyFormatter::formatPrice($invoice->order->discount_amount, config('app.instance_currency')) }}</td>
        @else
            <td>-</td>
        @endif
    </tr>
    <tr>
        <th>Total Amount:</th>
        <td>{{App\Helpers\CurrencyFormatter::formatPrice($invoice->order->total_amount, config('app.instance_currency'))}}</td>
    </tr>
</table>
</body>
</html>
