<!DOCTYPE html>
<html lang="{{ $locale == 'uk' ? 'ua' : $locale }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('profile.process3ds') }}</title>
</head>
<body>
    <form id="process3ds" action="{!! $d3AcsUrl !!}" method="POST">
        <input type="hidden" name="PaReq" value="{{ $PaReq }}" />
        <input type="hidden" name="MD" value="{{ $MD }}" />
        <input type="hidden" name="TermUrl" value="{!! $TempUrl !!}" />
    </form>
    <script src="{{ asset_versioned('/assets/js/jquery.min.js') }}"></script>
    <script type="text/javascript">
        $(function () {
            $('form#process3ds').submit();
        });
    </script>
</body>
</html>