<?php

use PlandalfWonder\Markup;

require __DIR__ . '/../Markup.php';

$check = function (bool $ok): void {
    if (!$ok) {
        throw new RuntimeException('Check failed on line ' . debug_backtrace()[0]['line']);
    }
};

$host = 'shop.plandalf.dev';
$tags = '<p>[plandalf-checkout link=“https://example.com/c/a-b_1/?x=2” label=&quot;A &amp; B&quot;'
    . ' frame="bottom" size="compact" align="center" class="" timer="end"]</p>'
    . '[plandalf-embed link=test mode=live]<p>[plandalf-timer timer=abc frame=bar]</p></body>';
$linked = '<p>[plandalf-embed link="<a href="https://example.org/x">https://example.org/x</a>"]</p>';
$check(str_starts_with(Markup::expand($linked, 'live', false), '<div '));
$html = Markup::page($tags, $host, 'test', false, false);
foreach (
    ['present="a-b_1"', 'A &amp; B', 'frame="bottom"', 'size="compact"', 'text-align: center',
    'apply-promo="end"', 'mount="test"', 'mode="live"', 'mode="test"', 'promo="abc"', 'frame="bar"'] as $needle
) {
    $check(str_contains($html, $needle));
}
$check(!str_contains($html, '<p>') && !str_contains($html, 'class=""'));
$check(Markup::page($html, $host, 'live', true, false) === $html && substr_count($html, 'sdk.js') === 1);
$check(Markup::page('</body>', $host, 'live', false, false) === '</body>');
$check(str_contains(Markup::page('</body>', $host, 'live', true, false), 'script async'));
foreach (['evil.org', 'x.plandalf.dev.evil', 'a".plandalf.dev', '-x.plandalf.dev', 'plandalf.dev'] as $bad) {
    $check(!str_contains(Markup::page($tags, $bad, 'live', true, false), 'sdk.js'));
}
foreach (['checkout', 'embed link="bad link"', 'timer timer="../a"', 'checkout link="x'] as $bad) {
    $tag = "<p>[plandalf-$bad]</p>";
    $check(Markup::expand($tag, 'live', false) === '');
    $check(str_contains(Markup::expand($tag, 'live', true), 'Hidden'));
}
$bad = Markup::render('checkout', [
    'link' => 'x', 'label' => '<img>', 'class' => '" onclick="', 'timer' => 'a b', 'frame' => 'bad',
]);
$check(!preg_match('/<img|class=""|apply-promo|frame="bad"/', $bad));
echo "Parser and markup checks passed\n";
