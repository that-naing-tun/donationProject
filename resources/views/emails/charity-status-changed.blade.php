{{-- @component('mail::message')
# Charity Status Update

Hello {{ $charity->name }},

We would like to inform you that the status of your charity registration has been **updated**.

@component('mail::panel')
**New Status:** {{ ucfirst($charity->status->name) }}
@endcomponent

@if($remark)
### Remarks from the Admin
> {{ $charity->$remark }}
@endif

You can log in to your dashboard to view more details and manage your charity profile.

@component('mail::button', ['url' => route('charities.show', $charity->id)])
Go to Dashboard
@endcomponent

If you have any questions, feel free to reply to this email.

Thanks,
{{ config('app.name') }} Team
@endcomponent --}}
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta charset="UTF-8">
  <title>Charity Status Update</title>
</head>
<body style="margin:0; padding:0; font-family: 'Segoe UI', sans-serif; background-color:#f4f4f4;">
  <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f4f4f4; padding: 40px 0;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" border="0" style="background:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
          <tr>
            <td style="background-color:#2d3748; padding: 20px; text-align:center;">
              <h1 style="color:#ffffff; margin:0; font-size:24px;">Givemm</h1>
            </td>
          </tr>
          <tr>
            <td style="padding:30px;">
              <h2 style="margin:0 0 10px; color:#2d3748;">Charity Status Updated</h2>
              <p style="color:#4a5568; font-size:16px; line-height:1.5;">
                Hello <strong>{{ $charity->name }}</strong>,
              </p>
              <p style="color:#4a5568; font-size:16px; line-height:1.5;">
                Your charity <strong>{{ $charity->name }}</strong> has been <strong style="color:#3182ce;">{{ ucfirst($charity->status->name) }}</strong>.
              </p>

              @if (!empty($charity->remark))
              <div style="margin-top:20px; padding:15px; background-color:#edf2f7; border-left:4px solid #3182ce; color:#2d3748;">
                <p style="margin:0;"><strong>Admin Remark:</strong> {{ $charity->remark }}</p>
              </div>
              @endif

              <p style="margin-top:30px; color:#4a5568; font-size:16px;">
                If you have any questions or need further assistance, feel free to contact us.
              </p>

              <p style="margin-top:30px; color:#a0aec0; font-size:14px;">
                — The Givemm Team
              </p>
            </td>
          </tr>
         <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('welcome') }}" style="background-color: #3478f6; padding: 12px 24px; color: #ffffff; text-decoration: none; border-radius: 6px; display: inline-block;">
                🏠 Go to Homepage
            </a>
        </div>
          <tr>
            <td style="background-color:#f7fafc; padding: 20px; text-align:center; font-size:13px; color:#a0aec0;">
              &copy; {{ date('Y') }} Givemm. All rights reserved.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
