
@component('mail::message')
   <!-- Logo -->
<div style="text-align: center; margin-bottom: 20px;">
    <img src="{{ asset('images/givemm.png') }}" alt="{{ config('app.name') }}" width="60">
</div>

<!-- Header -->
<div style="background-color: #ffffff; color: #ffffff; padding: 20px 30px; border-radius: 8px; text-align: center;">
    <h1 style="margin: 0; font-size: 24px;">🎯 Your Campaign<br>Has Been Reviewed!</h1>
</div>

<!-- Greeting -->
<p style="margin-top: 20px;">Hi <strong>{{ $campaign->user->name }}</strong>,</p>
<p>We've reviewed your campaign titled:</p>

<!-- Campaign Title -->
<div style="background-color: #f4a825; color: #0D1B2A; padding: 12px 20px; border-radius: 8px; font-weight: bold; text-align: center;">
    “{{ $campaign->title }}”
</div>

<!-- Status -->
<h2 style="color: #f4a825; margin-top: 30px;">Current Status</h2>
<div style="background-color: #1B263B; padding: 10px 16px; border-radius: 6px; display: inline-block;">
    <strong style="color: #ffffff;">Status: {{ strtoupper($campaign->status->name) }}</strong>
</div>

{{-- Admin Remark --}}
@if (!empty($campaign->remark))
<div style="margin-top: 16px;">
    <strong>💬 Admin Remark:</strong>
    <p style="margin: 6px 0 0;">{{ $campaign->remark }}</p>
</div>
@endif

<!-- Next Steps -->
<h2 style="color: #f4a825; margin-top: 30px;">What You Can Do Next</h2>
<ul style="padding-left: 20px;">
    <li>Share your campaign with your community.</li>
    <li>Make updates or review your fundraising goals.</li>
    <li>Contact us if you have questions or need support.</li>
</ul>

<!-- Buttons -->
<div style="text-align: center; margin: 30px 0;">
    <a href="{{ route('campaigns.show', $campaign->id) }}" style="background-color: #34c38f; padding: 12px 24px; color: #ffffff; text-decoration: none; border-radius: 6px; margin-right: 10px; display: inline-block;">
        📄 View Your Campaign
    </a>
    <a href="{{ route('welcome') }}" style="background-color: #3478f6; padding: 12px 24px; color: #ffffff; text-decoration: none; border-radius: 6px; display: inline-block;">
        🏠 Go to Homepage
    </a>
</div>

<!-- Footer -->
<p style="text-align: center;">
    Thanks for being a part of the <strong>{{ config('app.name') }}</strong> family!<br>
    If you have questions, contact us at
    <a href="mailto:support@givemm.com" style="color: #f4a825;">support@givemm.com</a>
</p>

@slot('footer')
<div style="text-align: center; font-size: 12px; color: #999999;">
    © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
</div>
@endslot
@endcomponent






