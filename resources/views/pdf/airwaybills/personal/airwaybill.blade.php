<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: 'calibri', sans-serif;
        }
        table tr th {
            font-size: 12pt;
        }
    </style>
</head>
<body>

    @php
    $path = public_path('storage/pdfs/logo.png');
    $mime = mime_content_type($path);
    $base64 = base64_encode(file_get_contents($path));
@endphp

<img style="height: 59.04pt; width: 144.432pt; margin-bottom: 10pt;" src="data:{{ $mime }};base64,{{ $base64 }}" width="150">


    <table style="width: 100%; border: 1px solid black; border-collapse: collapse;">
  <tr>
    <th style="font-size: 12pt; width: 50%; border: 1px solid black; background: black; color: white;">Shipper Information</th>
    <th style="font-size: 12pt; width: 50%; border: 1px solid black; background: black; color: white;">Customer Information</th>
  </tr>
  <tr>
    <!-- Shipper Information column -->
    <td style="border: 1px solid black;">
      <table style="width: 100%; border-collapse: collapse;">
        <tr>
          <td style="padding-left: 5pt; width: 72pt; border-right: 1px solid black;">Name</td>
          <td style="padding-left: 5pt;">Zebtan Collection</td>
        </tr>
      </table>
    </td>
    <td style="border: 1px solid black;">
      <table style="width: 100%; border-collapse: collapse;">
        <tr>
          <td style="padding-left: 5pt; width: 72pt; border-right: 1px solid black;">Name</td>
          <td style="padding-left: 5pt;">{{ $shipment->consignee_name }}</td>
        </tr>
      </table>
    </td>

  </tr>
  <tr>
    <!-- Shipper Information column -->
    <td style="border: 1px solid black;">
      <table style="width: 100%; border-collapse: collapse;">
        <tr>
          <td style="padding-left: 5pt; width: 72pt; border-right: 1px solid black;">Contact No</td>
          <td style="padding-left: 5pt;">03313155722</td>
        </tr>
      </table>
    </td>
    <td style="border: 1px solid black;">
      <table style="width: 100%; border-collapse: collapse;">
        <tr>
          <td style="padding-left: 5pt; width: 72pt; border-right: 1px solid black;">Contact No</td>
          <td style="padding-left: 5pt;">{{ $shipment->consignee_phone }}</td>
        </tr>
      </table>
    </td>

  </tr>
  <tr>
    <!-- Shipper Information column -->
    <td style="border: 1px solid black;">
      <table style="width: 100%; border-collapse: collapse;">
        <tr>
          <td style="padding-left: 5pt; width: 72pt; border-right: 1px solid black;">Address</td>
          <td style="padding-left: 5pt;">Flat no 8, Rehman Manzil, Street no 6, Burns Road, Karachi</td>
        </tr>
      </table>
    </td>
    <td style="border: 1px solid black;">
      <table style="width: 100%; border-collapse: collapse;">
        <tr>
          <td style="padding-left: 5pt; width: 72pt; border-right: 1px solid black;">Address</td>
          <td style="padding-left: 5pt;">{{ $shipment->consignee_address }}</td>
        </tr>
      </table>
    </td>

  </tr>

  <tr>
    <!-- Shipper Information column -->
    <td style="border: 1px solid black;">
      <table style="width: 100%; border-collapse: collapse;">
        <tr>
          <td style="padding-left: 5pt; width: 72pt; border-right: 1px solid black;">City</td>
          <td style="padding-left: 5pt;">Karachi</td>
        </tr>
      </table>
    </td>
    <td style="border: 1px solid black;">
      <table style="width: 100%; border-collapse: collapse;">
        <tr>
          <td style="padding-left: 5pt; width: 72pt; border-right: 1px solid black;">City</td>
          <td style="padding-left: 5pt;">{{ $shipment->destination_city }}</td>
        </tr>
      </table>
    </td>

  </tr>
</table>
<table style="width: 100%; border: 1px solid black; border-collapse: collapse;">
          <tr>
    <th colspan="2" style="font-size: 12pt; width: 100%; border: 1px solid black; background: black; color: white;">
      Shipment Information
    </th>
  </tr>
  <tr>
    <!-- Shipper Information column -->
    <td style="border: 1px solid black;">
      <table style="width: 100%; border-collapse: collapse;">
        <tr>
          <td style="padding-left: 5pt; width: 72pt; border-right: 1px solid black; text-align: right;">Order Ref:</td>
          <td style="padding-left: 5pt; width: 113.04pt; border-right: 1px solid black;">{{ $shipment->order_id }}</td>
        <td style="padding-left: 5pt; width: 65.52pt; border-right: 1px solid black;">No of pcs</td>
          <td style="padding-left: 5pt; width: 58.32pt; border-right: 1px solid black;">{{ $shipment->no_of_pieces }}</td>
        <td style="padding-left: 5pt; width: 87.12pt; border-right: 1px solid black;">Amount</td>
          <td style="padding-left: 5pt; width: 89.28pt; border-right: 1px solid black;">{{ $shipment->cod_amount }}</td>
        </tr>
      </table>
    </td>

  </tr>
</table>

</body>
</html>
