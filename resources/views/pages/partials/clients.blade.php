{{-- Client Logos + Media Mentions - Minimalist Monochrome Auto-Scrolling Marquee --}}
@php
    $marqueeItems = [];

    $clientRows = \App\Models\Setting::where('key', 'like', 'client_%_logo')->get();
    $clientsSorted = [];
    foreach ($clientRows as $row) {
        if (!empty($row->value) && preg_match('/^client_(\d+)_logo$/', $row->key, $m)) {
            $slotNum = (int) $m[1];
            $clientsSorted[$slotNum] = [
                'logo' => $row->value,
                'alt'  => setting("client_{$slotNum}_alt", "Klien HVM Digital"),
                'link' => null,
            ];
        }
    }
    ksort($clientsSorted);
    foreach ($clientsSorted as $item) {
        $marqueeItems[] = $item;
    }

    $mentionRows = \App\Models\Setting::where('key', 'like', 'mention_%_logo')->get();
    $mentionsSorted = [];
    foreach ($mentionRows as $row) {
        if (!empty($row->value) && preg_match('/^mention_(\d+)_logo$/', $row->key, $m)) {
            $slotNum = (int) $m[1];
            $mentionsSorted[$slotNum] = [
                'logo' => $row->value,
                'alt'  => setting("mention_{$slotNum}_alt", "HVM Digital Diliput Media"),
                'link' => setting("mention_{$slotNum}_link", '') ?: null,
            ];
        }
    }
    ksort($mentionsSorted);
    foreach ($mentionsSorted as $item) {
        $marqueeItems[] = $item;
    }

    // Pastikan track cukup panjang agar loop selalu mulus di layar lebar
    $repeatSets = count($marqueeItems) > 0 && count($marqueeItems) < 6 ? 3 : 2;
@endphp

@if(count($marqueeItems) > 0)
    <section class="relative z-10 pt-5 sm:pt-7 pb-1" aria-label="Klien Terpercaya dan Liputan Media HVM Digital">
        <style>
            @keyframes hvm-logo-marquee {
                0%   { transform: translate3d(0, 0, 0); }
                100% { transform: translate3d(-50%, 0, 0); }
            }
            .hvm-marquee-mask {
                -webkit-mask-image: linear-gradient(to right, transparent 0%, black 10%, black 90%, transparent 100%);
                mask-image: linear-gradient(to right, transparent 0%, black 10%, black 90%, transparent 100%);
            }
            .hvm-marquee-track {
                display: flex;
                width: max-content;
                align-items: center;
                animation: hvm-logo-marquee 32s linear infinite;
                will-change: transform;
            }
            .hvm-marquee-wrap:hover .hvm-marquee-track {
                animation-play-state: paused;
            }
            @media (prefers-reduced-motion: reduce) {
                .hvm-marquee-track {
                    animation: none;
                    flex-wrap: wrap;
                    justify-content: center;
                    width: 100%;
                }
            }
        </style>

        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <p class="text-center text-[10px] sm:text-[11px] font-medium tracking-[0.22em] uppercase text-white/75 dark:text-white/45 mb-4 sm:mb-5">
                Dipercaya Klien &amp; Telah Diliput Media
            </p>

            <div class="hvm-marquee-wrap hvm-marquee-mask overflow-hidden w-full">
                <div class="hvm-marquee-track">
                    @for($half = 0; $half < 2; $half++)
                        <div class="flex items-center shrink-0 gap-10 sm:gap-14 md:gap-16 pr-10 sm:pr-14 md:pr-16" @if($half === 1) aria-hidden="true" @endif>
                            @for($r = 0; $r < $repeatSets - 1; $r++)
                                @foreach($marqueeItems as $item)
                                    @if($item['link'])
                                        <a href="{{ $item['link'] }}" target="_blank" rel="noopener noreferrer"
                                           class="flex items-center justify-center shrink-0 h-8 sm:h-10 opacity-85 hover:opacity-100 transition-opacity duration-300"
                                           title="{{ $item['alt'] }}" @if($half === 1) tabindex="-1" @endif>
                                            <img src="{{ get_image_url($item['logo']) }}" alt="{{ $half === 0 ? $item['alt'] : '' }}"
                                                 data-hvm-mono-logo
                                                 class="h-7 sm:h-9 w-auto max-w-[130px] sm:max-w-[155px] object-contain"
                                                 loading="eager" decoding="async" width="140" height="36">
                                        </a>
                                    @else
                                        <div class="flex items-center justify-center shrink-0 h-8 sm:h-10 opacity-85 hover:opacity-100 transition-opacity duration-300">
                                            <img src="{{ get_image_url($item['logo']) }}" alt="{{ $half === 0 ? $item['alt'] : '' }}"
                                                 data-hvm-mono-logo
                                                 class="h-7 sm:h-9 w-auto max-w-[130px] sm:max-w-[155px] object-contain"
                                                 loading="eager" decoding="async" width="140" height="36">
                                        </div>
                                    @endif
                                @endforeach
                            @endfor
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <script>
            (function () {
                const cache = new Map();

                function colorDist(r1, g1, b1, r2, g2, b2) {
                    const dr = r1 - r2, dg = g1 - g2, db = b1 - b2;
                    return Math.sqrt(dr * dr + dg * dg + db * db);
                }

                function toWhiteMonoDataUrl(img) {
                    const natW = img.naturalWidth || 0;
                    const natH = img.naturalHeight || 0;
                    if (!natW || !natH) return null;

                    const maxH = 120;
                    const scale = natH > maxH ? maxH / natH : 1;
                    const w = Math.max(1, Math.round(natW * scale));
                    const h = Math.max(1, Math.round(natH * scale));

                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    const ctx = canvas.getContext('2d', { willReadFrequently: true });
                    ctx.drawImage(img, 0, 0, w, h);

                    let imageData;
                    try {
                        imageData = ctx.getImageData(0, 0, w, h);
                    } catch (e) {
                        return null;
                    }

                    const d = imageData.data;
                    const idx = (x, y) => (y * w + x) * 4;

                    // Sample 4 corners to detect whether background is transparent or solid
                    const corners = [
                        idx(0, 0),
                        idx(w - 1, 0),
                        idx(0, h - 1),
                        idx(w - 1, h - 1),
                    ];
                    let transparentCorners = 0;
                    let sumR = 0, sumG = 0, sumB = 0, opaqueCorners = 0;
                    for (const ci of corners) {
                        if (d[ci + 3] < 32) {
                            transparentCorners++;
                        } else {
                            sumR += d[ci];
                            sumG += d[ci + 1];
                            sumB += d[ci + 2];
                            opaqueCorners++;
                        }
                    }

                    if (transparentCorners >= 2) {
                        // Detect rounded-corner white-card PNGs (transparent corners, solid white interior + colored/dark logo)
                        let opaqueCount = 0;
                        let nearWhiteCount = 0;
                        let coloredCount = 0;
                        for (let i = 0; i < d.length; i += 4) {
                            if (d[i + 3] > 32) {
                                opaqueCount++;
                                if (d[i] > 215 && d[i + 1] > 215 && d[i + 2] > 215) {
                                    nearWhiteCount++;
                                } else {
                                    coloredCount++;
                                }
                            }
                        }
                        const isWhiteCardPng = opaqueCount > 0
                            && (nearWhiteCount / opaqueCount) > 0.55
                            && (coloredCount / opaqueCount) > 0.05;

                        for (let i = 0; i < d.length; i += 4) {
                            const a = d[i + 3];
                            if (a === 0) continue;
                            if (isWhiteCardPng) {
                                const distWhite = colorDist(d[i], d[i + 1], d[i + 2], 255, 255, 255);
                                if (distWhite < 42) {
                                    d[i + 3] = 0;
                                    continue;
                                }
                                if (distWhite < 88) {
                                    const t = (distWhite - 42) / 46;
                                    d[i + 3] = Math.round(a * t);
                                }
                            }
                            d[i] = 255;
                            d[i + 1] = 255;
                            d[i + 2] = 255;
                        }
                    } else if (opaqueCorners > 0) {
                        // Solid background logo (white or colored): flood-fill from borders to remove outer bg
                        const bgR = Math.round(sumR / opaqueCorners);
                        const bgG = Math.round(sumG / opaqueCorners);
                        const bgB = Math.round(sumB / opaqueCorners);

                        const visited = new Uint8Array(w * h);
                        const queue = new Int32Array(w * h);
                        let head = 0, tail = 0;
                        const hardTol = 58;
                        const softTol = 95;

                        function pushIfBg(x, y) {
                            const p = y * w + x;
                            if (visited[p]) return;
                            const pi = p * 4;
                            const a = d[pi + 3];
                            if (a < 32 || colorDist(d[pi], d[pi + 1], d[pi + 2], bgR, bgG, bgB) <= hardTol) {
                                visited[p] = 1;
                                queue[tail++] = p;
                            }
                        }

                        for (let x = 0; x < w; x++) {
                            pushIfBg(x, 0);
                            pushIfBg(x, h - 1);
                        }
                        for (let y = 0; y < h; y++) {
                            pushIfBg(0, y);
                            pushIfBg(w - 1, y);
                        }

                        while (head < tail) {
                            const p = queue[head++];
                            const x = p % w;
                            const y = (p - x) / w;
                            if (x > 0) pushIfBg(x - 1, y);
                            if (x + 1 < w) pushIfBg(x + 1, y);
                            if (y > 0) pushIfBg(x, y - 1);
                            if (y + 1 < h) pushIfBg(x, y + 1);
                        }

                        for (let p = 0; p < w * h; p++) {
                            const pi = p * 4;
                            if (visited[p]) {
                                d[pi + 3] = 0;
                                continue;
                            }
                            if (d[pi + 3] === 0) continue;

                            const dist = colorDist(d[pi], d[pi + 1], d[pi + 2], bgR, bgG, bgB);
                            if (dist < 40) {
                                // Also knock out enclosed background counters (e.g. inside O, A, R, D)
                                d[pi + 3] = 0;
                                continue;
                            }
                            if (dist < softTol) {
                                // Smooth anti-alias fade for pixels close to the background color
                                const t = Math.max(0, (dist - 40) / (softTol - 40));
                                d[pi + 3] = Math.round(d[pi + 3] * t);
                            }
                            d[pi] = 255;
                            d[pi + 1] = 255;
                            d[pi + 2] = 255;
                        }
                    }

                    ctx.putImageData(imageData, 0, 0);
                    return canvas.toDataURL('image/png');
                }

                function processImg(img) {
                    if (img.dataset.hvmMonoDone) return;
                    const originalSrc = img.currentSrc || img.src;
                    if (!originalSrc) return;

                    if (cache.has(originalSrc)) {
                        const cached = cache.get(originalSrc);
                        img.dataset.hvmMonoDone = '1';
                        if (cached) img.src = cached;
                        return;
                    }

                    const run = () => {
                        if (img.dataset.hvmMonoDone) return;
                        if (cache.has(originalSrc)) {
                            const cached = cache.get(originalSrc);
                            img.dataset.hvmMonoDone = '1';
                            if (cached) img.src = cached;
                            return;
                        }
                        const out = toWhiteMonoDataUrl(img);
                        cache.set(originalSrc, out);
                        img.dataset.hvmMonoDone = '1';
                        if (out) {
                            img.src = out;
                        } else {
                            img.style.filter = 'grayscale(1)';
                        }
                    };

                    if (img.complete && img.naturalWidth > 0) {
                        run();
                    } else {
                        img.addEventListener('load', run, { once: true });
                    }
                }

                document.querySelectorAll('img[data-hvm-mono-logo]').forEach(processImg);
            })();
        </script>
    </section>
@endif
