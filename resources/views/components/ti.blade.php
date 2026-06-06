@props(['name'])

@php
    // Strip "ti-" prefix if passed (e.g. "ti-qrcode" → "qrcode")
    $cleanName = str_starts_with($name, 'ti-') ? substr($name, 3) : $name;

    // Filled variant: "star-filled" → filled/star.svg
    if (str_ends_with($cleanName, '-filled')) {
        $file = substr($cleanName, 0, -7);
        $type = 'filled';
    } else {
        $file = $cleanName;
        $type = 'outline';
    }

    $path = base_path("node_modules/@tabler/icons/icons/{$type}/{$file}.svg");
    if (!file_exists($path)) {
        $path = base_path("node_modules/@tabler/icons/icons/outline/{$file}.svg");
    }

    $svg = file_exists($path) ? file_get_contents($path) : '<svg width="1em" height="1em" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"></svg>';

    // Scale with font-size (text-sm, text-xl, etc.)
    $svg = preg_replace('/\s+width="\d+"/', ' width="1em"', $svg);
    $svg = preg_replace('/\s+height="\d+"/', ' height="1em"', $svg);

    // Build merged class: our base classes + any passed class
    $mergedClass = trim('inline-block align-middle shrink-0 ' . ($attributes->get('class') ?? ''));

    // Remove original SVG class and insert merged class
    $svg = preg_replace('/\s+class="[^"]*"/', '', $svg, 1);
    $svg = preg_replace('/<svg/', '<svg class="' . e($mergedClass) . '"', $svg, 1);
@endphp

{!! $svg !!}
