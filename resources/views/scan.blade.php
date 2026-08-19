@extends('layouts.app')
@section('title', 'Scan QR Code')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-title">Scan QR Code</div>
            <p class="page-subtitle">Arahkan kamera ke QR Code pada buku</p>
        </div>
    </div>

    <div class="card" style="max-width: 500px; text-align: center;">
        <div id="reader" style="width: 100%;"></div>
        <p id="scan-status" style="font-size: 13px; color: rgba(12,26,58,0.5); margin-top: 12px;"></p>
    </div>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        const statusText = document.getElementById('scan-status');
        function onScanSuccess(decodedText) {
            statusText.innerText = 'QR terdeteksi, mengarahkan...';
            html5QrcodeScanner.clear();
            window.location.href = decodedText;
        }
        const html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
        html5QrcodeScanner.render(onScanSuccess);
    </script>
@endsection