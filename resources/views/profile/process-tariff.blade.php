<!DOCTYPE html>
<html lang="{{ $locale == 'uk' ? 'ua' : $locale }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('profile.process-tariff') }}</title>
</head>
<body>
    <form id="process-tariff" action="{{ route('profile.create') }}" method="POST">
        @csrf
        <input type="hidden" name="tariff_id" value="{{ $tariffId }}" />
    </form>
    <script src="{{ asset_versioned('/assets/js/jquery.min.js') }}"></script>
    <script type="text/javascript">
        $(function () {
            $('form#process-tariff').submit();
        });
    </script>
</body>
</html>