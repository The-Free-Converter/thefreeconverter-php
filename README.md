# The Free Converter (PHP SDK)

[![Packagist Version](https://img.shields.io/packagist/v/thefreeconverter/thefreeconverter.svg)](https://packagist.org/packages/thefreeconverter/thefreeconverter)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](https://opensource.org/licenses/MIT)
[![Website](https://img.shields.io/badge/Website-thefreeconverter.com-success.svg)](https://thefreeconverter.com)

The official PHP client library for [The Free Converter](https://thefreeconverter.com) — a comprehensive suite of 160+ privacy-focused file conversion tools, financial calculators, SEO analyzers, and text utilities.

---

## Online Web Platform & Tool Hubs

Access full-featured, browser-based online tools with zero software installation required:

* 📄 **[PDF & Document Converters](https://thefreeconverter.com/pdf)** — Convert PDF to Word, Excel, JPG, PNG, EPUB, CSV, RTF, TXT, and manage PDF security, merging, splitting, compression, and watermarking.
* 🎵 **[Audio & Video Converters](https://thefreeconverter.com/audio-converters)** — Transcode MP3, WAV, AAC, FLAC, OGG, M4A, OPUS, MP4, and WEBM with high-fidelity acoustic preservation.
* 🖼️ **[Image & Next-Gen Graphic Converters](https://thefreeconverter.com/image-converters)** — Convert WEBP, AVIF, HEIC, PNG, JPG, SVG, and RAW camera DNG formats with optimized lossless and lossy compression.
* 🔍 **[SEO & Webmaster Tools](https://thefreeconverter.com/seo)** — Audit broken links, verify dofollow/nofollow link equity, validate XML sitemaps, extract sitemap URLs, and monitor domain age.
* 💰 **[Financial & Tax Calculators](https://thefreeconverter.com/finance-calculators)** — Calculate mortgage amortization, mortgage overpayment interest savings, crypto capital gains (FIFO/LIFO/HIFO), compound interest, VAT addition/extraction, and GST breakdowns.
* ✍️ **[Text & Markup Utilities](https://thefreeconverter.com/text-tools)** — Format & validate JSON, convert text to JSON arrays, deduplicate large email/URL lists, count words/reading times, and convert Markdown to clean HTML.

---

## Installation

Install the package via Composer:

```bash
composer require thefreeconverter/thefreeconverter
```

---

## Quickstart

```php
use TheFreeConverter\Calculators;
use TheFreeConverter\Formatters;

// Calculate percentage change
$change = Calculators::percentageChange(50, 65);
echo "Percentage Change: +{$change}%\n"; // +30%

// Calculate compound interest
$ci = Calculators::compoundInterest([
    'principal' => 10000,
    'annualRatePercent' => 7.5,
    'years' => 10,
    'compoundingFrequency' => 12,
    'monthlyContribution' => 500,
]);
echo "Future Value: $" . number_format($ci['futureValue'], 2) . "\n";

// Add or extract VAT / GST
$vat = Calculators::vat(120.0, 20.0, 'extract');
echo "Net: \${$vat['netAmount']}, VAT: \${$vat['vatAmount']}\n";

// Fast line deduplication
$unique = Formatters::deduplicateLines(['apple@test.com', 'banana@test.com', 'apple@test.com']);
```

---

## License

This project is licensed under the MIT License — see the LICENSE file for details.
