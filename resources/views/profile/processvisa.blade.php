<!DOCTYPE html>
<html lang="{{ $locale == 'uk' ? 'ua' : $locale }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('profile.processvisa') }}</title>
</head>
<body>
    <form id="processvisa" action="{!! $processUrl !!}" method="POST">
        @foreach($invoiceData as $key => $invoiceParam)
            @if(is_array($invoiceParam))
                @foreach($invoiceParam as $key2 => $invoiceParam2)
                    <input type="hidden" name="{{ $key }}[{{ $key2 }}]" value="{{ $invoiceParam2 }}" />
                @endforeach
            @else
                <input type="hidden" name="{{ $key }}" value="{{ $invoiceParam }}" />
            @endif
        @endforeach
    </form>
    <script src="{{ asset_versioned('/assets/js/jquery.min.js') }}"></script>
    <script type="text/javascript">
        $(function () {
            $('form#processvisa').submit();
        });
    </script>
</body>
</html>