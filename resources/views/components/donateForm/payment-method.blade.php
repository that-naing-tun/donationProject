<fieldset>
    <legend class="text-sm font-semibold text-gray-700 mb-3">Payment Method <span class="text-red-500">*</span>
    </legend>
    <div class="grid grid-cols-2 gap-4 text-gray-700 text-sm">
        @php
            $paymentMethods = [
                // 'cash' => [
                //     'label' => 'Cash',
                //     'img' => 'https://cdn-icons-png.flaticon.com/512/1041/1041870.png',
                // ],
                'kpay' => ['label' => 'KPay', 'img' => asset('images/kbzpay.png')],
                'wavepay' => ['label' => 'Wavepay', 'img' => asset('images/wavepay.png')],
                // 'bank' => [
                //     'label' => 'Bank',
                //     'img' => 'https://cdn-icons-png.flaticon.com/512/3135/3135706.png',
                // ],
            ];
        @endphp

        @foreach ($paymentMethods as $key => $method)
            <x-payment-method-radio :value="$key" :label="$method['label']" :img="$method['img']" :checked="old('method', 'cash') === $key" />
        @endforeach
    </div>
    <x-input-error :messages="$errors->get('method')" class="mt-1" />
</fieldset>
