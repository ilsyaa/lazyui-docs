<?php

use LazyUI\Support\TiptapDocument;

it('preserves safe document typography, tables, and page breaks while stripping xss', function () {
    $dirty = '<h1 style="text-align: center">Agreement</h1>'
        .'<p><span style="font-family: Inter, sans-serif; font-size: 16px; color: #2563eb">Safe text</span></p>'
        .'<p style="background: url(javascript:alert(1))">Bad CSS</p>'
        .'<script>alert(1)</script>'
        .'<hr data-page-break="true">'
        .'<table><tr><th>Item</th><td>Value</td></tr></table>';

    $clean = TiptapDocument::sanitize($dirty);

    expect($clean)
        ->toContain('<h1 style="text-align: center">Agreement</h1>')
        ->toContain('font-family: Inter, sans-serif')
        ->toContain('font-size: 16px')
        ->toContain('color: #2563eb')
        ->toContain('<hr data-page-break="true">')
        ->toContain('<table>')
        ->not->toContain('<script')
        ->not->toContain('javascript:')
        ->not->toContain('url(');
});

it('exposes standard page formats and font sizes', function () {
    expect(TiptapDocument::PAGE_FORMATS)->toHaveKeys(['A4', 'Letter', 'Legal', 'A5']);
    expect(TiptapDocument::FONT_SIZES)->toContain(12, 16, 24, 36);
});
