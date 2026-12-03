@if (app()->getLocale() === 'bn' && !request()->is('checkout*'))
    <style>
        /* Hide Google's own toolbar and tooltips; our EN / বাং switch is the only control */
        .goog-te-banner-frame,
        .goog-te-balloon-frame,
        #goog-gt-tt,
        .skiptranslate iframe {
            display: none !important;
        }

        body {
            top: 0 !important;
        }

        .goog-text-highlight {
            background: none !important;
            box-shadow: none !important;
        }
    </style>

    <div id="google_translate_element" class="notranslate" style="display:none"></div>

    <script>
        (function () {
            document.cookie = 'googtrans=/en/bn; path=/';

            window.googleTranslateElementInit = function () {
                new google.translate.TranslateElement({
                    pageLanguage: 'en',
                    includedLanguages: 'bn',
                    autoDisplay: false
                }, 'google_translate_element');
            };

            var s = document.createElement('script');
            s.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
            s.async = true;
            document.body.appendChild(s);
        })();
    </script>
@else
    <script>
        // English: make sure Google translation is switched off
        (function () {
            var past = 'expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
            document.cookie = 'googtrans=; ' + past;
            document.cookie = 'googtrans=; ' + past + '; domain=' + location.hostname;
        })();
    </script>
@endif