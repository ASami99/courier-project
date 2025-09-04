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
    dd($path);
    $mime = mime_content_type($path);
    $base64 = base64_encode(file_get_contents($path));
@endphp

<img src="data:{{ $mime }};base64,{{ $base64 }}" width="150">
    <img src="/storage/pdfs/logo.png" width="150">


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
          <td style="padding-left: 5pt;">Marwa Kamdar</td>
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
          <td style="padding-left: 5pt;">03212061198</td>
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
          <td style="padding-left: 5pt;">99/2,street 5,khayaban e seher,phase 6,dha,</td>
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
          <td style="padding-left: 5pt;">Karachi</td>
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
          <td style="padding-left: 5pt; width: 113.04pt; border-right: 1px solid black;">18060851</td>
        <td style="padding-left: 5pt; width: 65.52pt; border-right: 1px solid black;">No of pcs</td>
          <td style="padding-left: 5pt; width: 58.32pt; border-right: 1px solid black;">1</td>
        <td style="padding-left: 5pt; width: 87.12pt; border-right: 1px solid black;">Amount</td>
          <td style="padding-left: 5pt; width: 89.28pt; border-right: 1px solid black;">1,000</td>
        </tr>
      </table>
    </td>

  </tr>
</table>

</body>
</html>
