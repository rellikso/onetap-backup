@extends('voyager::master')

@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@stop

@section('page_title', __('voyager::telegram-broadcast.title'))

@section('page_header')
    <h1 class="page-title">
        <i class="voyager-sound"></i>
        {{ __('voyager::telegram-broadcast.title') }}
    </h1>
    {{--@include('voyager::multilingual.language-selector')--}}
@stop

@section('content')
    @include('voyager::alerts')
    <div class="page-content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-bordered">
                    <form method="POST" action="{{ route('voyager.telegram-broadcast') }}" id="customForm">
                        @csrf

                        @if (count($errors) > 0)
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="panel-body">
                            <div class="form-group col-md-12 {{ $errors->has('users') ? 'has-error' : '' }}">
                                <label>{{ __('voyager::telegram-broadcast.users') }}</label>
                                {!! app('voyager')->formField((object)[
                                    'type' => 'select_multiple',
                                    'field' => 'users',
                                    'display_name' => 'Users',
                                    'details' => (object)['options' => $users->pluck('phone', 'tg_id')],
                                ], $dataType, (object)$dataTypeContent) !!}
                            </div>

                            <div class="form-group col-md-12 {{ $errors->has('markdown') ? 'has-error' : '' }}">
                                <label>{{ __('voyager::telegram-broadcast.message') }}</label>
                                {!! app('voyager')->formField((object)[
                                    'type' => 'markdown_editor',
                                    'field' => 'markdown',
                                    'display_name' => 'Markdown Message',
                                    'details' => (object)[],
                                ], $dataType, (object)(object)$dataTypeContent) !!}
                            </div>
                        </div>

                        <div class="panel-footer">
                            <button type="submit" class="btn btn-primary save">{{ __('voyager::telegram-broadcast.send') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        $(function () {
            const $users = $('select[name="users[]"]');
            const $markdown = $('textarea[name="markdown"]');

            const savedUsers = JSON.parse(localStorage.getItem('tgBroadcastUsers') || '[]');
            const savedMarkdown = localStorage.getItem('tgBroadcastMarkdown');

            if (savedUsers.length) $users.val(savedUsers).trigger('change');
            if (savedMarkdown) $markdown.val(savedMarkdown);

            $users.on('change', function () {
                localStorage.setItem('tgBroadcastUsers', JSON.stringify($(this).val()));
            });

            $markdown.on('input', function () {
                localStorage.setItem('tgBroadcastMarkdown', $(this).val());
            });

            $('#customForm').on('submit', function () {
                localStorage.removeItem('tgBroadcastUsers');
                localStorage.removeItem('tgBroadcastMarkdown');
            });

            @if ($isModelTranslatable)
            $('.side-body').multilingual({"editing": true});
            @endif
        });
    </script>
@endsection
