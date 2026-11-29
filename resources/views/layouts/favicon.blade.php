@if(isset($app_setting) && $app_setting->logo_aplikasi)
    @php
        $faviconUrl = asset('storage/pengaturan/' . $app_setting->logo_aplikasi) . '?v=' . optional($app_setting->updated_at)->timestamp;
        $faviconExt = strtolower(pathinfo($app_setting->logo_aplikasi, PATHINFO_EXTENSION));
        $faviconMime = ($faviconExt === 'jpg' || $faviconExt === 'jpeg') ? 'image/jpeg' : 'image/png';
    @endphp
    <link rel="icon" type="{{ $faviconMime }}" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" type="{{ $faviconMime }}" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
@endif

