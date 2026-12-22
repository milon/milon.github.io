<script>
    (function() {
        var hosts = [];

        document.querySelectorAll('pre code.language-mermaid').forEach(function(code) {
            var pre = code.parentNode;
            var host = document.createElement('div');
            host.className = 'mermaid-wrap';
            host.setAttribute('data-source', code.textContent);
            var fallback = document.createElement('pre');
            fallback.className = 'mermaid-fallback';
            var fallbackCode = document.createElement('code');
            fallbackCode.textContent = code.textContent;
            fallback.appendChild(fallbackCode);
            host.appendChild(fallback);
            pre.parentNode.replaceChild(host, pre);
            hosts.push(host);
        });

        if (!hosts.length) return;

        var loading = null;
        var booted = false;
        var themeObserver = null;

        function cssVar(name) {
            return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
        }

        function draw() {
            mermaid.initialize({
                startOnLoad: false,
                theme: 'base',
                securityLevel: 'strict',
                // Mermaid copies this over the per-element actor, message and note
                // families, so one value covers the whole diagram.
                fontFamily: cssVar('--mono-font'),
                themeVariables: {
                    background: cssVar('--paper-2'),
                    primaryColor: cssVar('--paper-3'),
                    primaryTextColor: cssVar('--ink'),
                    primaryBorderColor: cssVar('--rule'),
                    lineColor: cssVar('--ink-3'),
                    secondaryColor: cssVar('--paper-2'),
                    tertiaryColor: cssVar('--paper'),
                    actorBkg: cssVar('--paper-3'),
                    actorBorder: cssVar('--rule'),
                    actorTextColor: cssVar('--ink'),
                    actorLineColor: cssVar('--ink-4'),
                    signalColor: cssVar('--ink-2'),
                    signalTextColor: cssVar('--ink'),
                    labelBoxBkgColor: cssVar('--paper-3'),
                    labelBoxBorderColor: cssVar('--rule'),
                    labelTextColor: cssVar('--ink'),
                    noteBkgColor: cssVar('--paper-3'),
                    noteTextColor: cssVar('--ink'),
                    noteBorderColor: cssVar('--rule'),
                    activationBkgColor: cssVar('--paper-3'),
                    activationBorderColor: cssVar('--ink-4')
                }
            });

            hosts.forEach(function(host) {
                host.innerHTML = '';
                var diagram = document.createElement('div');
                diagram.className = 'mermaid';
                diagram.textContent = host.getAttribute('data-source');
                host.appendChild(diagram);
            });

            mermaid.run({ querySelector: '.mermaid-wrap .mermaid' });
        }

        function boot() {
            if (booted) {
                draw();
                return;
            }
            booted = true;

            // 0xProto is font-display: swap, and mermaid measures label widths to
            // size the boxes and space the participants. Measuring against the
            // fallback would leave the layout wrong once the real font swaps in.
            if (document.fonts && document.fonts.ready) document.fonts.ready.then(draw);
            else draw();

            themeObserver = new MutationObserver(function(records) {
                for (var i = 0; i < records.length; i++) {
                    if (records[i].attributeName === 'data-theme') {
                        draw();
                        return;
                    }
                }
            });
            themeObserver.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['data-theme']
            });
        }

        function loadMermaid() {
            if (window.mermaid) return Promise.resolve();
            if (loading) return loading;

            loading = new Promise(function(resolve, reject) {
                var script = document.createElement('script');
                script.src = '/assets/js/mermaid.min.js';
                script.async = true;
                script.onload = resolve;
                script.onerror = reject;
                document.head.appendChild(script);
            });

            return loading;
        }

        function start() {
            loadMermaid().then(boot).catch(function() {
                loading = null;
            });
        }

        function observe() {
            if (!('IntersectionObserver' in window)) {
                start();
                return;
            }

            var observer = new IntersectionObserver(function(entries) {
                for (var i = 0; i < entries.length; i++) {
                    if (entries[i].isIntersecting) {
                        observer.disconnect();
                        start();
                        return;
                    }
                }
            }, { rootMargin: '240px 0px' });

            hosts.forEach(function(host) {
                observer.observe(host);
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', observe);
        } else {
            observe();
        }
    })();
</script>
