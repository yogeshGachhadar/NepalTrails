@component('mail::layout')

{{-- Empty header removes Laravel logo --}}
@slot('header')
@endslot

{{-- Body --}}
<div class="text-center mb-4" style="font-size: 24px; font-weight: bold;">
    <span style="color: #000;">Nepal</span>
    <span style="color: #1ec6b6;">Trails</span>
</div>

# Hello!

You are receiving this email because we received a **password reset request** for your account.

@component('mail::button', ['url' => $actionUrl, 'color' => 'primary'])
Reset Password
@endcomponent

Thanks,<br>
**NepalTrails Team**

{{-- Optional footer --}}
@slot('footer')
@endslot

@endcomponent
