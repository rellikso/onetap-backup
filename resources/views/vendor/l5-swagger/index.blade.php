<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('l5-swagger.documentations.'.$documentation.'.api.title') }}</title>
    <link rel="stylesheet" type="text/css" href="{{ l5_swagger_asset($documentation, 'swagger-ui.css') }}">
    <link rel="icon" type="image/png" href="{{ l5_swagger_asset($documentation, 'favicon-32x32.png') }}" sizes="32x32"/>
    <link rel="icon" type="image/png" href="{{ l5_swagger_asset($documentation, 'favicon-16x16.png') }}" sizes="16x16"/>
    <style>
        html {
            box-sizing: border-box;
            overflow-y: scroll;
        }
        *, *:before, *:after {
            box-sizing: inherit;
        }
        body {
            margin:0;
            background: #fafafa;
        }
        /* Кнопка Logout фиксированная в правом верхнем углу */
        #logout-btn {
            position: fixed;
            top: 10px;
            right: 10px;
            z-index: 9999;
            padding: 8px 12px;
            background-color: #f44336;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
        }
        #logout-btn:hover {
            background-color: #d32f2f;
        }
        @if(config('l5-swagger.defaults.ui.display.dark_mode'))
            /* Твои стили для тёмной темы (можно скопировать из твоего шаблона) */
        @endif
    </style>
</head>

<body @if(config('l5-swagger.defaults.ui.display.dark_mode')) id="dark-mode" @endif>
<div id="swagger-ui"></div>

<script src="{{ l5_swagger_asset($documentation, 'swagger-ui-bundle.js') }}"></script>
<script src="{{ l5_swagger_asset($documentation, 'swagger-ui-standalone-preset.js') }}"></script>
<script>
    window.onload = function() {
        // Build a system
        const ui = SwaggerUIBundle({
            dom_id: '#swagger-ui',
            url: "{!! $urlToDocs !!}",
            operationsSorter: {!! isset($operationsSorter) ? '"' . $operationsSorter . '"' : 'null' !!},
            configUrl: {!! isset($configUrl) ? '"' . $configUrl . '"' : 'null' !!},
            validatorUrl: {!! isset($validatorUrl) ? '"' . $validatorUrl . '"' : 'null' !!},
            oauth2RedirectUrl: "{{ route('l5-swagger.'.$documentation.'.oauth2_callback', [], $useAbsolutePath) }}",

            requestInterceptor: function(request) {
                request.headers['X-CSRF-TOKEN'] = '{{ csrf_token() }}';
                return request;
            },

            presets: [
                SwaggerUIBundle.presets.apis,
                SwaggerUIStandalonePreset
            ],

            plugins: [
                SwaggerUIBundle.plugins.DownloadUrl
            ],

            layout: "StandaloneLayout",
            docExpansion : "{!! config('l5-swagger.defaults.ui.display.doc_expansion', 'none') !!}",
            deepLinking: true,
            filter: {!! config('l5-swagger.defaults.ui.display.filter') ? 'true' : 'false' !!},
            persistAuthorization: "{!! config('l5-swagger.defaults.ui.authorization.persist_authorization') ? 'true' : 'false' !!}",
        });

        window.ui = ui;

        @if(in_array('oauth2', array_column(config('l5-swagger.defaults.securityDefinitions.securitySchemes'), 'type')))
        ui.initOAuth({
            usePkceWithAuthorizationCodeGrant: "{!! (bool)config('l5-swagger.defaults.ui.authorization.oauth2.use_pkce_with_authorization_code_grant') !!}"
        });
        @endif
    };

    const observer = new MutationObserver(() => {
        const start = document.querySelector('button.btn.authorize.unlocked');

        if (start) {
            observer.disconnect();

            start.addEventListener('click', () => {
                startStep();
            });
        }
    });

    observer.observe(document.body, { childList: true, subtree: true });

    function startStep() {
        const startObserver = new MutationObserver(() => {
            const initial = document.querySelector('#api_key_value');

            if (initial) {
                startObserver.disconnect();

                initial.addEventListener('click', () => {
                    prepareLogout();
                });
            }
        });

        startObserver.observe(document.body, { childList: true, subtree: true });
    }

    function prepareLogout() {
        const prepareObserver = new MutationObserver(() => {
            const label = document.querySelector('label[for="api_key_value"]');
            if (label) {
                prepareObserver.disconnect();

                const form = label.closest('form');

                if (form) {
                    const logoutBtn = form.querySelector('button.btn.modal-btn.auth.button[aria-label="Remove authorization"]');

                    if (logoutBtn && !logoutBtn.dataset.logoutBound) {
                        logoutBtn.dataset.logoutBound = 'true';

                        logoutBtn.addEventListener('click', () => {
                            logout();
                        });
                    }
                }
            }
        });

        prepareObserver.observe(document.body, { childList: true, subtree: true });
    }

    function logout() {
        fetch('/logout', {
            method: 'POST',
            credentials: 'include',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            }
        })
            .then(response => {
                if (response.ok) {
                    console.log('Logged out successfully');
                    window.location.reload();
                } else {
                    console.error('Logout failed');
                }
            })
            .catch(() => console.error('Logout error'));
    }
</script>
</body>
</html>
