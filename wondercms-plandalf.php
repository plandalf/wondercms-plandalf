<?php

use PlandalfWonder\Markup;

if (!isset($this) || !($this instanceof Wcms)) {
    return;
}

require_once __DIR__ . '/Markup.php';

$config = $this->get('config');
$settings = $config->plandalf ?? null;
$host = $settings->host ?? 'admin.plandalf.dev';
$host = is_string($host) && Markup::host($host) ? $host : 'admin.plandalf.dev';
$mode = ($settings->mode ?? '') === 'test' ? 'test' : 'live';
$every = ($settings->every ?? false) === true;

if ($this->loggedIn) {
    if (isset($_POST['savePlandalf']) && is_string($_POST['token'] ?? null) && $this->verifyFormActions()) {
        $input = is_string($_POST['shopHost'] ?? null) ? strtolower(trim($_POST['shopHost'])) : '';
        if (Markup::host($input)) {
            $this->set('config', 'plandalf', (object) [
                'host' => $input,
                'mode' => ($_POST['shopMode'] ?? '') === 'test' ? 'test' : 'live',
                'every' => ($_POST['shopEvery'] ?? '') === '1',
            ]);
            $this->alert('success', 'Plandalf settings saved.');
        } else {
            $this->alert('danger', 'Enter a shop host ending in .plandalf.dev.');
        }
        $this->redirect();
    }

    $this->addListener('settings', function (array $args) use ($host, $mode, $every): array {
        $token = htmlspecialchars($this->getToken(), ENT_QUOTES);
        $test = $mode === 'test' ? ' selected' : '';
        $checked = $every ? ' checked' : '';
        $css = '#plandalf,#plandalf *{font-variant:normal!important;text-transform:none!important;'
            . 'letter-spacing:normal!important;color:#222!important;text-shadow:none!important}'
            . '#plandalf{font:15px/1.5 sans-serif!important;text-align:left;margin:0 0 2em}'
            . '#plandalf *{font-size:15px!important}'
            . '#plandalf summary{display:list-item;cursor:pointer;font-weight:bold}'
            . '#plandalf label{display:block;margin:.8em 0}'
            . '#plandalf input[name=shopHost],#plandalf select{display:block;box-sizing:border-box;width:100%;'
            . 'height:auto;padding:.5em;border:1px solid #888;border-radius:4px;background:white!important}'
            . '#plandalf button{width:auto;padding:.6em 1em;border:0;border-radius:4px;'
            . 'background:#12645d!important;color:white!important}'
            . '#plandalf h4{margin:1.5em 0 .5em;font-weight:bold}'
            . '#plandalf code{font-family:monospace!important;font-size:13px!important;padding:.1em .3em;'
            . 'background:#e6e6e6!important}';
        $panel = '<details id="plandalf"><summary>Plandalf settings</summary><style>' . $css . '</style><form method="post">'
            . '<input type="hidden" name="token" value="' . $token . '">'
            . '<label>Shop host <input required name="shopHost" value="' . htmlspecialchars($host) . '"></label>'
            . '<label>Default mode <select name="shopMode"><option value="live">Live</option>'
            . '<option value="test"' . $test . '>Test</option></select></label>'
            . '<label><input type="checkbox" name="shopEvery" value="1"' . $checked . '> Load on every page</label>'
            . '<button type="submit" name="savePlandalf" value="1">Save Plandalf settings</button></form>'
            . Markup::help() . '</details>';
        $anchor = '<div role="tabpanel" class="tab-pane" id="plugins">';
        $args[0] = str_replace($anchor, $anchor . $panel, $args[0]);
        return $args;
    });

    // Never replace the editable source with generated HTML when an editor saves the page.
    $this->addListener('page', function (array $args) use ($mode): array {
        if ($args[1] === 'content') {
            $preview = Markup::expand($args[0], $mode, true);
            if (preg_match_all('/Hidden until you add a valid (?:Checkout link|timer slug)\./', $preview, $errors)) {
                $args[0] .= '<p>' . implode(' ', array_unique($errors[0])) . '</p>';
            }
        }
        return $args;
    });
    return;
}

if ($this->currentPage === $config->login) {
    return;
}

$loaded = false;
$this->addListener('page', function (array $args) use ($host, $mode, &$loaded): array {
    if ($args[1] === 'content') {
        $args[0] = $loaded ? Markup::expand($args[0], $mode, false)
            : Markup::page($args[0], $host, $mode, false, false);
        $loaded = str_contains($args[0], '/js/plandalf-sdk.js') || $loaded;
    }
    return $args;
});
$this->addListener('js', function (array $args) use ($host, $mode, $every, &$loaded): array {
    if ($every && !$loaded) {
        $args[0] = Markup::page($args[0], $host, $mode, true, false);
        $loaded = true;
    }
    return $args;
});
