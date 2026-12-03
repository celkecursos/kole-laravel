<?php

namespace Celke\Kole;

/**
 * The texts kole.js shows (theme, density, menu search, confirmation, password, copy…), in the
 * app's language. <x-kole::initial-theme> prints them as <script type="application/json" id="kl-messages">
 * (data, not code: it works with a strict CSP) and resources/js/messages.js reads them.
 */
class Messages
{
    /** JS key => translation key. */
    public const JS = [
        'lightTheme' => 'kole::messages.common.lightTheme',
        'darkTheme' => 'kole::messages.common.darkTheme',
        'density' => 'kole::messages.appShell.currentDensity',
        'compact' => 'kole::messages.appShell.compact',
        'comfortable' => 'kole::messages.appShell.comfortable',
        'spacious' => 'kole::messages.appShell.spacious',
        'collapseMenu' => 'kole::messages.appShell.collapseMenu',
        'expandMenu' => 'kole::messages.appShell.expandMenu',
        'searchFound' => 'kole::messages.search.found',
        'searchNothing' => 'kole::messages.search.nothing',
        'searchMenu' => 'kole::messages.search.menu',
        'searchOverflow' => 'kole::messages.search.overflow',
        'confirmTitle' => 'kole::blade.confirm.title',
        'confirm' => 'kole::messages.common.confirm',
        'cancel' => 'kole::messages.common.cancel',
        'showPassword' => 'kole::messages.password.show',
        'hidePassword' => 'kole::messages.password.hide',
        'copyFailed' => 'kole::messages.common.copyFailed',
        'clipboardBlocked' => 'kole::messages.common.clipboardBlocked',
        'codeCopied' => 'kole::messages.codeBlock.copied',
        'copyCode' => 'kole::messages.codeBlock.copy',
        'showAmounts' => 'kole::messages.money.show',
        'hideAmounts' => 'kole::messages.money.hide',
        // whole groups (fields.js): msg('validation.invalidCpf'), msg('password.strength', …)
        'common' => 'kole::messages.common',
        'validation' => 'kole::messages.validation',
        'password' => 'kole::messages.password',
        'passwordMismatch' => 'kole::blade.password.mismatch',
        'attachment' => 'kole::messages.attachment',
        'picklist' => 'kole::messages.picklist',
        'search' => 'kole::messages.search',
        'dragBoard' => 'kole::messages.dragBoard',
        'message' => 'kole::messages.message',
        'join' => 'kole::blade.join',
        'download' => 'kole::blade.viewer.download',
        'videoPlayer' => 'kole::messages.videoPlayer',
    ];

    /** @return array<string, string|array> */
    public static function forJs(): array
    {
        return array_map(function (string $key) {
            $text = __($key);

            return is_array($text) ? $text : (string) $text;
        }, self::JS);
    }

    /** The JSON (safe inside a <script> element: <, >, & and quotes are escaped). */
    public static function json(): string
    {
        return json_encode(self::forJs(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    }
}
