@php($enabled = $enabled ?? true)
@if ($enabled)
    <script>
        (function () {
            function applyTheme(theme) {
                var isDark = theme === 'dark';
                document.documentElement.classList.toggle('dark', isDark);
                document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
                var metaTheme = document.querySelector('meta[name="theme-color"]');
                if (metaTheme) {
                    metaTheme.setAttribute('content', isDark ? '#111815' : '#ffffff');
                }
                return isDark;
            }
            try {
                applyTheme(localStorage.getItem('ctc_theme') === 'light' ? 'light' : 'dark');
            } catch (e) {
                applyTheme('dark');
            }
            window.ctcSetTheme = function (theme) {
                var next = theme === 'light' ? 'light' : 'dark';
                try {
                    localStorage.setItem('ctc_theme', next);
                } catch (e) {}
                var isDark = applyTheme(next);
                window.dispatchEvent(new CustomEvent('ctc-theme-changed', {
                    detail: { dark: isDark, theme: next }
                }));
            };
            window.ctcToggleTheme = function () {
                var isCurrentlyDark = document.documentElement.classList.contains('dark');
                window.ctcSetTheme(isCurrentlyDark ? 'light' : 'dark');
            };
            window.addEventListener('storage', function (e) {
                if (e.key === 'ctc_theme') {
                    var isDark = applyTheme(e.newValue === 'light' ? 'light' : 'dark');
                    window.dispatchEvent(new CustomEvent('ctc-theme-changed', {
                        detail: { dark: isDark, theme: isDark ? 'dark' : 'light' }
                    }));
                }
            });
        })();
    </script>
@else
    <script>
        (function () {
            document.documentElement.classList.remove('dark');
            document.documentElement.style.colorScheme = 'light';
        })();
    </script>
@endif
