<div id="payment-details-container" class="mt-4 space-y-6">
    <x-payment-details-section method="kpay" title="Scan this KPay QR code to donate:"
        qrImage="{{ asset('images/kpay-qr.jpg') }}" :showUpload="true" />

    <x-payment-details-section method="wavepay" title="Scan this Wavepay QR code to donate:"
        qrImage="{{ asset('images/wavepay-qr.jpg') }}" :showUpload="true" />

    {{-- <x-payment-details-section method="cash" title="" :showUpload="false" />

            <x-payment-details-section method="bank" title="" :showUpload="false" /> --}}

</div>
