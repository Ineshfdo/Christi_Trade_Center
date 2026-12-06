@php($themeEnabled = $themeEnabled ?? true)
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
<link rel="icon" type="image/png" sizes="64x64" href="{{ asset('logo.png') }}?v=2">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icons/icon-192.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
<link rel="manifest" href="{{ asset('manifest.json') }}?v=2">
<meta name="theme-color" id="ctc-theme-color" content="{{ $themeEnabled ? '#111815' : '#ffffff' }}">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Christi">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
