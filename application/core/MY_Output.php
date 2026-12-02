<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Add CSRF tokens to rendered POST forms and configure same-origin
 * AJAX/fetch requests without changing individual legacy views.
 */
class MY_Output extends CI_Output
{
    public function _display($output = '')
    {
        if ($output === '') {
            $output = $this->final_output;
        }

        if (
            is_string($output)
            && $output !== ''
            && config_item('csrf_protection')
            && (stripos($output, '<html') !== false || stripos($output, '<form') !== false)
        ) {
            $CI =& get_instance();

            if (isset($CI->security)) {
                $tokenName = $CI->security->get_csrf_token_name();
                $tokenHash = $CI->security->get_csrf_hash();

                $safeName = htmlspecialchars($tokenName, ENT_QUOTES, 'UTF-8');
                $safeHash = htmlspecialchars($tokenHash, ENT_QUOTES, 'UTF-8');
                $tokenInput = '<input type="hidden" name="' . $safeName
                    . '" value="' . $safeHash . '" data-csrf-token="1">';

                $baseUrl = (string) config_item('base_url');
                $baseHost = parse_url($baseUrl, PHP_URL_HOST);
                $baseScheme = parse_url($baseUrl, PHP_URL_SCHEME);
                $basePort = parse_url($baseUrl, PHP_URL_PORT);

                $output = preg_replace_callback(
                    '/(<form\b[^>]*>)(.*?)(<\/form\s*>)/is',
                    function ($matches) use ($tokenName, $tokenInput, $baseHost, $baseScheme, $basePort) {
                        if (!preg_match('/\bmethod\s*=\s*(["\']?)post\1(?:\s|>)/i', $matches[1])) {
                            return $matches[0];
                        }

                        $existingTokenPattern = '/\bname\s*=\s*(["\'])'
                            . preg_quote($tokenName, '/')
                            . '\1/i';

                        if (preg_match($existingTokenPattern, $matches[2])) {
                            return $matches[0];
                        }

                        if (preg_match(
                            '/\baction\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))/i',
                            $matches[1],
                            $actionMatch
                        )) {
                            $action = '';
                            if (isset($actionMatch[1]) && $actionMatch[1] !== '') {
                                $action = $actionMatch[1];
                            } elseif (isset($actionMatch[2]) && $actionMatch[2] !== '') {
                                $action = $actionMatch[2];
                            } elseif (isset($actionMatch[3])) {
                                $action = $actionMatch[3];
                            }

                            $action = trim(html_entity_decode($action, ENT_QUOTES, 'UTF-8'));
                            $actionHost = parse_url($action, PHP_URL_HOST);
                            $actionScheme = parse_url($action, PHP_URL_SCHEME);

                            if ($actionHost !== null) {
                                if (
                                    $baseHost === null
                                    || strcasecmp($actionHost, $baseHost) !== 0
                                ) {
                                    return $matches[0];
                                }

                                if (
                                    $actionScheme !== null
                                    && ($baseScheme === null || strcasecmp($actionScheme, $baseScheme) !== 0)
                                ) {
                                    return $matches[0];
                                }

                                $effectiveScheme = $actionScheme !== null ? $actionScheme : $baseScheme;
                                $defaultPort = (strtolower((string) $effectiveScheme) === 'https') ? 443 : 80;
                                $actionPort = parse_url($action, PHP_URL_PORT);
                                $effectiveBasePort = $basePort !== null ? $basePort : $defaultPort;
                                $effectiveActionPort = $actionPort !== null ? $actionPort : $defaultPort;

                                if ((int) $effectiveActionPort !== (int) $effectiveBasePort) {
                                    return $matches[0];
                                }
                            } elseif (
                                $actionScheme !== null
                                && $baseScheme !== null
                                && strcasecmp($actionScheme, $baseScheme) !== 0
                            ) {
                                return $matches[0];
                            }
                        }

                        return $matches[1] . $tokenInput . $matches[2] . $matches[3];
                    },
                    $output
                );

                $tokenNameJson = json_encode(
                    $tokenName,
                    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
                );
                $tokenHashJson = json_encode(
                    $tokenHash,
                    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
                );

                $csrfScript = '<script>(function () {
                    "use strict";

                    var tokenName = ' . $tokenNameJson . ';
                    var tokenValue = ' . $tokenHashJson . ';

                    function addTokenToForm(form) {
                        if (!form || String(form.method).toUpperCase() !== "POST") {
                            return;
                        }

                        try {
                            if (window.URL && new URL(form.action || window.location.href, window.location.href).origin !== window.location.origin) {
                                return;
                            }
                        } catch (error) {
                            return;
                        }

                        if (form.elements && form.elements.namedItem(tokenName)) {
                            return;
                        }

                        var input = document.createElement("input");
                        input.type = "hidden";
                        input.name = tokenName;
                        input.value = tokenValue;
                        input.setAttribute("data-csrf-token", "1");
                        form.appendChild(input);
                    }

                    document.addEventListener("submit", function (event) {
                        addTokenToForm(event.target);
                    }, true);

                    if (window.jQuery && typeof window.jQuery.ajaxPrefilter === "function") {
                        window.jQuery.ajaxPrefilter(function (options, originalOptions, jqXHR) {
                            var method = String(options.type || options.method || "GET").toUpperCase();
                            if (method !== "POST") {
                                return;
                            }

                            try {
                                var requestUrl = new URL(options.url || window.location.href, window.location.href);
                                if (requestUrl.origin === window.location.origin) {
                                    jqXHR.setRequestHeader("X-CSRF-Token", tokenValue);
                                }
                            } catch (error) {
                                // Invalid or non-browser URLs are left unchanged.
                            }
                        });
                    }

                    if (typeof window.fetch === "function" && window.URL && window.Headers) {
                        var originalFetch = window.fetch.bind(window);

                        window.fetch = function (input, init) {
                            var isRequest = typeof window.Request === "function" && input instanceof window.Request;
                            var method = String(
                                (init && init.method) || (isRequest ? input.method : "GET")
                            ).toUpperCase();
                            var requestUrlValue = isRequest ? input.url : input;

                            if (method !== "POST") {
                                return originalFetch(input, init);
                            }

                            try {
                                var requestUrl = new URL(requestUrlValue, window.location.href);
                                if (requestUrl.origin !== window.location.origin) {
                                    return originalFetch(input, init);
                                }

                                var options = init ? Object.assign({}, init) : {};
                                var inheritedHeaders = isRequest ? input.headers : undefined;
                                var headers = new Headers(options.headers || inheritedHeaders || {});
                                headers.set("X-CSRF-Token", tokenValue);
                                options.headers = headers;

                                return originalFetch(input, options);
                            } catch (error) {
                                return originalFetch(input, init);
                            }
                        };
                    }
                })();</script>';

                if (stripos($output, '</body>') !== false) {
                    $output = preg_replace('/<\/body\s*>/i', $csrfScript . '</body>', $output, 1);
                } elseif (stripos($output, '<html') !== false) {
                    $output .= $csrfScript;
                }
            }
        }

        parent::_display($output);
    }
}
