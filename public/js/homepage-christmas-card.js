(function () {
    'use strict';

    const stage = document.getElementById('christmas-stage');
    const svg = document.getElementById('christmas-scene');
    if (!stage || !svg) {
        return;
    }

    const NS = 'http://www.w3.org/2000/svg';
    const W = 1600;
    const H = 900;
    let seed = 1617;
    const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
    const pick = (a) => a[Math.floor(rnd() * a.length)];
    const layer = (id) => document.getElementById(id);

    function el(tag, attrs, parent) {
        const e = document.createElementNS(NS, tag);
        for (const k in attrs) {
            e.setAttribute(k, attrs[k]);
        }
        parent.appendChild(e);
        return e;
    }

    function house(parent, x, baseY, w, bodyH, n, sh, wall, fillLit) {
        const top = baseY - bodyH;
        const sw = w / (2 * n);
        const left = [];
        for (let i = 0; i < n; i++) {
            left.push([x + i * sw, top - i * sh]);
            left.push([x + (i + 1) * sw, top - i * sh]);
        }
        left.push([x + n * sw, top - n * sh]);
        const mirror = left.map(([px, py]) => [2 * (x + w / 2) - px, py]).reverse().slice(1);
        const roof = [...left, ...mirror];
        const pts = [[x, baseY], ...roof, [x + w, baseY]];
        el('path', { d: 'M' + pts.map((p) => p.join(',')).join('L') + 'Z', fill: wall }, parent);
        el('path', {
            d: 'M' + roof.map((p) => p.join(',')).join('L'),
            fill: 'none', stroke: '#f7fbff', 'stroke-width': 7, 'stroke-linejoin': 'round', 'stroke-linecap': 'round', opacity: .95,
        }, parent);
        const cols = Math.max(2, Math.floor(w / 42));
        const rows = bodyH > 150 ? 3 : 2;
        const gx = w / cols;
        const gy = bodyH / (rows + 1.2);
        for (let r = 0; r < rows; r++) {
            for (let c = 0; c < cols; c++) {
                const cx = x + gx * (c + .5);
                const cy = top + gy * (r + .7);
                if (r === rows - 1 && c === Math.floor(cols / 2)) {
                    continue;
                }
                const lit = rnd() < .55;
                el('rect', { x: cx - 6, y: cy - 10, width: 12, height: 20, rx: 6, fill: lit ? fillLit : '#2a2540', opacity: lit ? .95 : .8 }, parent);
                el('line', { x1: cx, y1: cy - 10, x2: cx, y2: cy + 10, stroke: wall, 'stroke-width': 1.6, opacity: .7 }, parent);
            }
        }
        const dx = x + w / 2;
        el('path', { d: `M${dx - 9},${baseY} V${baseY - 30} Q${dx},${baseY - 46} ${dx + 9},${baseY - 30} V${baseY} Z`, fill: '#3b2420' }, parent);
    }

    function fir(parent, x, baseY, h, dark) {
        const g = el('g', {}, parent);
        for (let i = 0; i < 4; i++) {
            const tierY = baseY - h * (i / 4.2);
            const tw = h * (0.42 - i * 0.07);
            el('path', { d: `M${x},${tierY - h * .42} L${x - tw},${tierY} L${x + tw},${tierY} Z`, fill: dark }, g);
            el('path', { d: `M${x},${tierY - h * .42} L${x - tw * .55},${tierY - h * .1} L${x + tw * .05},${tierY - h * .18} Z`, fill: '#e8f0fb', opacity: .85 }, g);
        }
        el('rect', { x: x - 4, y: baseY, width: 8, height: 14, fill: '#2b1f1e' }, g);
    }

    function lamp(parent, x, baseY) {
        el('rect', { x: x - 2.5, y: baseY - 90, width: 5, height: 90, fill: '#1a1f33' }, parent);
        el('circle', { cx: x, cy: baseY - 96, r: 70, fill: 'url(#christmas-lampGlow)' }, parent);
        el('rect', { x: x - 7, y: baseY - 106, width: 14, height: 16, rx: 3, fill: '#ffe2a0' }, parent);
    }

    function arch(parent, cx, yb, ww, hh, fill) {
        const x = cx - ww / 2;
        const r = ww / 2;
        const top = yb - hh;
        el('path', { d: `M${x},${yb} V${top + r} A${r},${r} 0 0 1 ${x + ww},${top + r} V${yb} Z`, fill }, parent);
    }

    function kosciol(parent, cx, baseY) {
        const brick = '#c98466';
        const brickDark = '#9b5a44';
        const slate = '#2d4a6e';
        const gold = '#ffd27a';
        const trim = '#e0b25a';
        const snow = '#f7fbff';
        const nY = baseY - 150;
        [-1, 1].forEach((s) => {
            const tx = cx + s * 98;
            const tw = 60;
            const ty = baseY - 300;
            el('rect', { x: tx - tw / 2, y: ty, width: tw, height: 300, fill: brick }, parent);
            el('rect', { x: tx + tw / 2 - 8, y: ty, width: 8, height: 300, fill: brickDark }, parent);
            el('rect', { x: tx - tw / 2 - 4, y: ty + 40, width: tw + 8, height: 6, fill: brickDark }, parent);
            el('rect', { x: tx - tw / 2 - 4, y: ty - 4, width: tw + 8, height: 8, fill: snow }, parent);
            arch(parent, tx, ty + 96, 16, 50, gold);
            arch(parent, tx, ty + 180, 16, 50, gold);
            el('path', { d: `M${tx - 30},${ty} C${tx - 30},${ty - 40} ${tx - 8},${ty - 54} ${tx},${ty - 100} C${tx + 8},${ty - 54} ${tx + 30},${ty - 40} ${tx + 30},${ty} Z`, fill: slate }, parent);
            el('path', { d: `M${tx - 22},${ty - 52} Q${tx},${ty - 68} ${tx + 22},${ty - 52}`, fill: 'none', stroke: snow, 'stroke-width': 6, 'stroke-linecap': 'round' }, parent);
            el('line', { x1: tx, y1: ty - 100, x2: tx, y2: ty - 124, stroke: trim, 'stroke-width': 3 }, parent);
            el('line', { x1: tx - 8, y1: ty - 112, x2: tx + 8, y2: ty - 112, stroke: trim, 'stroke-width': 3 }, parent);
        });
        el('rect', { x: cx - 28, y: nY - 190, width: 56, height: 130, fill: brick }, parent);
        el('rect', { x: cx + 20, y: nY - 190, width: 8, height: 130, fill: brickDark }, parent);
        arch(parent, cx, nY - 120, 18, 46, gold);
        el('path', { d: `M${cx - 28},${nY - 190} C${cx - 28},${nY - 230} ${cx - 8},${nY - 246} ${cx},${nY - 292} C${cx + 8},${nY - 246} ${cx + 28},${nY - 230} ${cx + 28},${nY - 190} Z`, fill: slate }, parent);
        el('line', { x1: cx, y1: nY - 292, x2: cx, y2: nY - 318, stroke: trim, 'stroke-width': 3 }, parent);
        el('line', { x1: cx - 8, y1: nY - 306, x2: cx + 8, y2: nY - 306, stroke: trim, 'stroke-width': 3 }, parent);
        house(parent, cx - 105, baseY, 210, 150, 3, 14, brick, gold);
        el('rect', { x: cx - 105, y: baseY - 150, width: 210, height: 5, fill: brickDark }, parent);
        el('rect', { x: cx - 40, y: baseY - 4, width: 80, height: 4, fill: brickDark }, parent);
    }

    function build() {
        const sky = layer('christmas-sky');
        for (let i = 0; i < 90; i++) {
            el('circle', { cx: rnd() * W, cy: rnd() * 430, r: rnd() * 1.6 + .4, fill: '#fff', opacity: .3 + rnd() * .6 }, sky);
        }
        el('circle', { cx: 1330, cy: 170, r: 150, fill: 'url(#christmas-moonGlow)' }, sky);
        el('circle', { cx: 1330, cy: 170, r: 52, fill: '#fff6dc' }, sky);
        el('circle', { cx: 1316, cy: 160, r: 9, fill: '#eadbb8', opacity: .6 }, sky);
        el('circle', { cx: 1344, cy: 186, r: 6, fill: '#eadbb8', opacity: .5 }, sky);
        el('rect', { x: 0, y: 560, width: W, height: 340, fill: 'url(#christmas-horizon)' }, sky);

        const far = layer('christmas-far');
        el('path', { d: 'M0,640 C180,560 300,600 470,585 C640,570 760,520 930,560 C1090,596 1200,540 1380,572 C1480,590 1560,575 1600,580 V900 H0Z', fill: '#4b5f8a' }, far);
        el('path', { d: 'M0,640 C180,560 300,600 470,585 C640,570 760,520 930,560 C1090,596 1200,540 1380,572 C1480,590 1560,575 1600,580 V600 C1480,596 1380,596 1260,560 C1120,520 1000,540 900,545 C760,556 640,578 470,600 C300,620 180,600 0,660Z', fill: '#eef4fc', opacity: .9 }, far);
        for (let x = 40; x < 1600; x += 36 + rnd() * 30) {
            const h = 40 + rnd() * 50;
            const w = 26 + rnd() * 18;
            el('path', { d: `M${x},640 V${640 - h} L${x + w / 2},${640 - h - 18} L${x + w},${640 - h} V640Z`, fill: '#2a3a63' }, far);
            if (rnd() < .5) {
                el('rect', { x: x + w / 2 - 2.5, y: 640 - h + 14, width: 5, height: 8, fill: '#ffd27a', opacity: .8 }, far);
            }
        }

        const mid = layer('christmas-mid');
        const wallCols = ['#9b5a44', '#c1875a', '#d9bf95', '#7e4a3c', '#b8a07e', '#a2654c'];
        const litCols = ['#ffd27a', '#ffc766', '#ffe0a0'];
        for (let x = -10; x < 1600;) {
            const w = 64 + rnd() * 34;
            const bodyH = 105 + rnd() * 50;
            const n = rnd() < .5 ? 2 : 3;
            house(mid, x, 712, w, bodyH, n, 10 + rnd() * 6, pick(wallCols), pick(litCols));
            x += w + 3 + rnd() * 4;
        }
        const front = layer('christmas-front');
        let fx = -10;
        while (fx < 1600) {
            const w = 60 + rnd() * 30;
            house(front, fx, 790, w, 110 + rnd() * 50, 2, 10, pick(wallCols), '#ffcf70');
            fx += w + 8 + rnd() * 14;
        }

        kosciol(layer('christmas-tower'), 880, 716);
        layer('christmas-tower').setAttribute('transform', 'translate(880 716) scale(0.8) translate(-880 -716)');

        const frontTrees = [[70, 820, 190], [190, 848, 120], [1470, 818, 200], [1550, 850, 140], [1380, 856, 110]];
        frontTrees.forEach(([x, y, h]) => fir(front, x, y, h, '#1c3a4a'));
        el('path', { d: 'M0,722 C260,704 520,730 800,716 C1080,702 1340,728 1600,712 V900 H0Z', fill: 'url(#christmas-ground)' }, front);
        el('path', { d: 'M0,745 C300,721 620,761 900,739 C1150,721 1400,753 1600,735 V900 H0Z', fill: '#ffffff' }, front);

        const lamps = layer('christmas-lamps');
        lamp(lamps, 430, 742);
        lamp(lamps, 1180, 742);
        for (let i = 0; i < 9; i++) {
            el('ellipse', { cx: 600 + i * 26, cy: 878 - (i % 2) * 6, rx: 5, ry: 3, fill: '#b9c8de', opacity: .8 }, lamps);
        }
    }
    build();

    function syncViewBox() {
        const mobile = window.matchMedia('(max-width: 767.98px)').matches;
        svg.setAttribute('viewBox', mobile ? '0 180 1600 720' : '0 300 1600 450');
    }
    syncViewBox();

    const cv = document.getElementById('christmas-snow');
    const ctx = cv.getContext('2d');
    let flakes = [];
    let baseFlakes = 120;
    let snowBoost = 0;
    let boostId = 0;
    let bursts = [];
    let cw = 0;
    let ch = 0;
    let dpr = 1;

    function resize() {
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        cw = stage.clientWidth;
        ch = stage.clientHeight;
        cv.width = cw * dpr;
        cv.height = ch * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        const target = Math.round(Math.min(260, Math.max(90, cw * ch / 5200)));
        baseFlakes = target;
        while (flakes.length < target) {
            flakes.push(newFlake(true));
        }
        flakes.length = target;
        syncViewBox();
    }

    function newFlake(anywhere, x, y, burst) {
        const depth = Math.random();
        return {
            x: x ?? Math.random() * cw,
            y: y ?? (anywhere ? Math.random() * ch : -10),
            r: (0.8 + depth * 3.2) * (cw / 1200 + .3),
            vy: (0.35 + depth * 1.1) * (cw / 1200 + .3) + (burst ? Math.random() * 2.5 : 0),
            vx: burst ? (Math.random() - .5) * 5 : 0,
            ph: Math.random() * Math.PI * 2,
            sp: 0.4 + Math.random() * 0.8,
            a: .45 + depth * .5,
        };
    }

    const t0 = performance.now();
    function frame(now) {
        const t = (now - t0) / 1000;
        const want = Math.round(baseFlakes * (1 + 0.9 * snowBoost));
        while (flakes.length < want) {
            flakes.push(newFlake(false));
        }
        if (flakes.length > want) {
            flakes.length = want;
        }
        const wind = Math.sin(t * .18) * .6 + .3;
        ctx.clearRect(0, 0, cw, ch);
        for (const f of flakes) {
            f.y += f.vy;
            f.x += Math.sin(t * f.sp + f.ph) * .5 + wind * .35 + f.vx;
            f.vx *= .985;
            if (f.y - f.r > ch || f.x < -10 || f.x > cw + 10) {
                Object.assign(f, newFlake(false));
            }
            ctx.beginPath();
            ctx.fillStyle = `rgba(255,255,255,${f.a})`;
            ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
            ctx.fill();
        }
        bursts = bursts.filter((f) => {
            f.y += f.vy;
            f.x += Math.sin(t * f.sp + f.ph) * .5 + wind * .35 + f.vx;
            f.vx *= .985;
            ctx.beginPath();
            ctx.fillStyle = `rgba(255,255,255,${f.a})`;
            ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
            ctx.fill();
            return f.y - f.r < ch && f.x > -10 && f.x < cw + 10;
        });
        requestAnimationFrame(frame);
    }
    resize();
    window.addEventListener('resize', resize);
    requestAnimationFrame(frame);

    const BPM = 92;
    const BEAT = 60 / BPM;
    const BAR = 3 * BEAT;
    const LOOP = 8 * BAR;
    const mtof = (m) => 440 * Math.pow(2, (m - 69) / 12);
    const SONG = [
        { c: 'G', bass: 43, pad: [55, 59, 62], mel: [[74, 1.5], [76, .5], [74, 1]] },
        { c: 'G', bass: 43, pad: [55, 59, 62], mel: [[71, 2], [67, 1]] },
        { c: 'C', bass: 36, pad: [48, 52, 55], mel: [[74, 1.5], [76, .5], [74, 1]] },
        { c: 'G', bass: 43, pad: [55, 59, 62], mel: [[71, 2], [67, 1]] },
        { c: 'D', bass: 38, pad: [50, 54, 57], mel: [[79, 1.5], [77, .5], [76, 1]] },
        { c: 'G', bass: 43, pad: [55, 59, 62], mel: [[72, 2], [74, 1]] },
        { c: 'C', bass: 36, pad: [48, 52, 55], mel: [[71, 1.5], [69, .5], [67, 1]] },
        { c: 'G', bass: 43, pad: [55, 59, 62], mel: [[67, 3]] },
    ];

    let actx = null;
    let master = null;
    let noiseBuf = null;
    let timer = null;
    let nextLoop = 0;
    let playing = false;
    let chimeOut = null;
    let chimeQueue = 0;
    let reverbIn = null;
    let audioHeldByPage = false;
    let pageBlurred = false;

    function tone(freq, start, dur, type, vol, attack, parent) {
        const o = actx.createOscillator();
        o.type = type;
        o.frequency.value = freq;
        const g = actx.createGain();
        g.gain.setValueAtTime(0.0001, start);
        g.gain.exponentialRampToValueAtTime(vol, start + attack);
        g.gain.exponentialRampToValueAtTime(0.0001, start + dur);
        o.connect(g).connect(parent);
        o.start(start);
        o.stop(start + dur + 0.05);
    }

    function makeNoise() {
        const b = actx.createBuffer(1, actx.sampleRate * .2, actx.sampleRate);
        const d = b.getChannelData(0);
        for (let i = 0; i < d.length; i++) {
            d[i] = Math.random() * 2 - 1;
        }
        return b;
    }

    function pageAllowsSound() {
        return document.visibilityState === 'visible' && !pageBlurred;
    }

    function pausePump() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    function resumePump() {
        if (!playing || timer || !actx || actx.state !== 'running') {
            return;
        }
        pump();
        timer = setInterval(pump, 250);
    }

    function syncPageAudio() {
        if (!actx) {
            return;
        }
        if (!pageAllowsSound()) {
            chimeQueue = 0;
            pausePump();
            audioHeldByPage = true;
            if (actx.state === 'running') {
                actx.suspend();
            }
            return;
        }
        if (audioHeldByPage || (playing && actx.state !== 'running')) {
            audioHeldByPage = false;
            actx.resume().then(() => {
                resumePump();
            });
        }
    }

    function clickChime() {
        if (!actx || !pageAllowsSound()) {
            return;
        }
        if (actx.state !== 'running') {
            chimeQueue = Math.min(chimeQueue + 1, 5);
            return;
        }
        const t = actx.currentTime + 0.01;
        if (!chimeOut) {
            chimeOut = actx.createGain();
            chimeOut.gain.value = .7;
            chimeOut.connect(actx.destination);
        }
        if (!noiseBuf) {
            noiseBuf = makeNoise();
        }
        const src = actx.createBufferSource();
        src.buffer = noiseBuf;
        const bp = actx.createBiquadFilter();
        bp.type = 'bandpass';
        bp.frequency.value = 3200;
        bp.Q.value = 2;
        const g = actx.createGain();
        g.gain.setValueAtTime(.5, t);
        g.gain.exponentialRampToValueAtTime(0.0001, t + .03);
        src.connect(bp).connect(g).connect(chimeOut);
        src.start(t);
        src.stop(t + .04);
        [2093, 2637, 3136, 4186].forEach((f, i) => tone(f, t + .02 + i * .06, 1.5, 'sine', .13 - i * .02, .004, chimeOut));
    }

    function bell(m, s, d) {
        tone(mtof(m), s, d * 1.7, 'triangle', .2, .008, master);
        tone(mtof(m) * 2, s, d * .6, 'sine', .04, .004, master);
    }

    function shaker(s, vol) {
        const src = actx.createBufferSource();
        src.buffer = noiseBuf;
        const bp = actx.createBiquadFilter();
        bp.type = 'bandpass';
        bp.frequency.value = 7500;
        bp.Q.value = 1.2;
        const g = actx.createGain();
        g.gain.setValueAtTime(vol, s);
        g.gain.exponentialRampToValueAtTime(0.0001, s + 0.06);
        src.connect(bp).connect(g).connect(master);
        src.start(s);
        src.stop(s + 0.08);
    }

    function makeReverb() {
        const len = actx.sampleRate * 2.8;
        const b = actx.createBuffer(2, len, actx.sampleRate);
        for (let ch = 0; ch < 2; ch++) {
            const d = b.getChannelData(ch);
            for (let i = 0; i < len; i++) {
                d[i] = (Math.random() * 2 - 1) * Math.pow(1 - i / len, 3);
            }
        }
        const c = actx.createConvolver();
        c.buffer = b;
        const w = actx.createGain();
        w.gain.value = .4;
        c.connect(w).connect(actx.destination);
        return c;
    }

    function strings(freq, s, d, vol) {
        const o = actx.createOscillator();
        o.type = 'sawtooth';
        o.frequency.value = freq;
        o.detune.value = (Math.random() - .5) * 12;
        const f = actx.createBiquadFilter();
        f.type = 'lowpass';
        f.frequency.setValueAtTime(600, s);
        f.frequency.linearRampToValueAtTime(1400, s + d * .5);
        f.frequency.linearRampToValueAtTime(700, s + d);
        const g = actx.createGain();
        g.gain.setValueAtTime(.0001, s);
        g.gain.exponentialRampToValueAtTime(vol, s + .5);
        g.gain.exponentialRampToValueAtTime(.0001, s + d);
        o.connect(f).connect(g).connect(master);
        o.start(s);
        o.stop(s + d + .05);
    }

    function pluck(freq, s, vol) {
        tone(freq, s, .5, 'triangle', vol, .004, master);
    }

    function flute(m, s, d) {
        const o = actx.createOscillator();
        const vib = actx.createOscillator();
        const vg = actx.createGain();
        o.type = 'sine';
        o.frequency.value = mtof(m);
        vib.frequency.value = 5.2;
        vg.gain.value = 5;
        vib.connect(vg).connect(o.frequency);
        const g = actx.createGain();
        g.gain.setValueAtTime(.0001, s);
        g.gain.exponentialRampToValueAtTime(.09, s + .12);
        g.gain.setValueAtTime(.09, s + d * .8);
        g.gain.exponentialRampToValueAtTime(.0001, s + d);
        o.connect(g).connect(master);
        o.start(s);
        vib.start(s);
        o.stop(s + d + .05);
        vib.stop(s + d + .05);
    }

    function celesta(m, s, d) {
        tone(mtof(m), s, d * .9, 'sine', .05, .002, master);
        tone(mtof(m) * 2, s, d * .3, 'sine', .012, .002, master);
    }

    function scheduleLoop(start) {
        SONG.forEach((bar, bi) => {
            const bs = start + bi * BAR;
            bar.pad.forEach((m) => strings(mtof(m), bs, BAR * 1.05, .028));
            bar.pad.forEach((m) => tone(mtof(m), bs, BAR * 1.05, 'sine', .035, .35, master));
            tone(mtof(bar.bass), bs, BAR * .95, 'sine', .22, .02, master);
            [1, 2].forEach((k) => bar.pad.forEach((m) => pluck(mtof(m + 12), bs + k * BEAT, .05)));
            [0, 1, 2].forEach((k) => shaker(bs + k * BEAT, k === 0 ? .05 : .025));
            let mt = bs;
            bar.mel.forEach(([m, beats]) => {
                bell(m, mt, beats * BEAT * .95);
                flute(m, mt, beats * BEAT * .95);
                celesta(m + 12, mt, beats * BEAT * .9);
                mt += beats * BEAT;
            });
        });
    }

    function pump() {
        while (nextLoop < actx.currentTime + 1.2) {
            scheduleLoop(nextLoop);
            nextLoop += LOOP;
        }
    }

    function startMusic() {
        actx = actx || new (window.AudioContext || window.webkitAudioContext)();
        if (pageAllowsSound()) {
            actx.resume();
        }
        master = actx.createGain();
        master.gain.setValueAtTime(0, actx.currentTime);
        master.gain.linearRampToValueAtTime(.75, actx.currentTime + 1.5);
        master.connect(actx.destination);
        if (!reverbIn) {
            reverbIn = makeReverb();
        }
        master.connect(reverbIn);
        noiseBuf = noiseBuf || makeNoise();
        nextLoop = actx.currentTime + .25;
        playing = true;
        if (pageAllowsSound()) {
            pump();
            timer = setInterval(pump, 250);
        } else {
            syncPageAudio();
        }
    }

    function stopMusic() {
        playing = false;
        pausePump();
        const now = actx.currentTime;
        const m = master;
        m.gain.cancelScheduledValues(now);
        m.gain.setValueAtTime(m.gain.value, now);
        m.gain.linearRampToValueAtTime(0, now + .6);
        setTimeout(() => m.disconnect(), 800);
    }

    stage.addEventListener('click', (e) => {
        if (e.target.closest('.sound')) {
            return;
        }
        clickChime();
        const r = stage.getBoundingClientRect();
        const x = e.clientX - r.left;
        const y = e.clientY - r.top;
        for (let i = 0; i < 60; i++) {
            bursts.push(newFlake(false, x, y, true));
        }
    });

    const fake = document.createElement('div');
    fake.className = 'fake-cursor';
    fake.innerHTML = '<svg viewBox="0 0 24 24"><path d="M4 2 L4 19 L8.6 14.8 L11.6 21.6 L14.4 20.4 L11.4 13.6 L17.6 13.6 Z" fill="#ffffff" stroke="#111" stroke-width="1.4" stroke-linejoin="round"/></svg>';
    stage.appendChild(fake);
    const klik = document.createElement('div');
    klik.className = 'klik-tag';
    klik.textContent = 'klik';
    stage.appendChild(klik);
    const wait = (ms) => new Promise((r) => setTimeout(r, ms));
    function introSpot() {
        return { x: 0.12 + Math.random() * 0.74, y: 0.14 + Math.random() * 0.66 };
    }
    let introBusy = false;
    let lastUser = Date.now();
    document.addEventListener('pointerdown', () => { lastUser = Date.now(); }, { passive: true });

    function boostSnow() {
        const my = ++boostId;
        const started = performance.now();
        const up = 1500;
        const hold = 4000;
        const down = 3000;
        const step = () => {
            if (my !== boostId) {
                return;
            }
            const t = performance.now() - started;
            if (t < up) {
                snowBoost = t / up;
            } else if (t < up + hold) {
                snowBoost = 1;
            } else if (t < up + hold + down) {
                snowBoost = 1 - (t - up - hold) / down;
            } else {
                snowBoost = 0;
                return;
            }
            requestAnimationFrame(step);
        };
        step();
    }

    function burstAt(x, y) {
        for (let i = 0; i < 60; i++) {
            bursts.push(newFlake(false, x, y, true));
        }
    }

    async function runIntro() {
        if (introBusy) {
            return;
        }
        introBusy = true;
        while (actx && actx.state !== 'running') {
            await wait(250);
        }
        await wait(1200);
        const w = stage.clientWidth;
        const h = stage.clientHeight;
        fake.style.left = (0.5 * w) + 'px';
        fake.style.top = (0.9 * h) + 'px';
        fake.classList.add('show');
        for (let i = 0; i < 5; i++) {
            const p = introSpot();
            fake.style.left = p.x * w + 'px';
            fake.style.top = p.y * h + 'px';
            await wait(950);
            fake.classList.add('press');
            burstAt(p.x * w, p.y * h);
            clickChime();
            klik.style.left = p.x * w + 'px';
            klik.style.top = p.y * h + 'px';
            klik.classList.add('show');
            await wait(140);
            fake.classList.remove('press');
            await wait(760);
            klik.classList.remove('show');
            await wait(260);
        }
        fake.classList.remove('show');
        introBusy = false;
        boostSnow();
    }

    const btn = document.getElementById('christmas-sound');
    const label = document.getElementById('christmas-soundLabel');
    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        if (playing) {
            stopMusic();
            btn.classList.remove('on');
            btn.setAttribute('aria-pressed', 'false');
            label.textContent = 'Włącz melodię';
        } else {
            startMusic();
            btn.classList.add('on');
            btn.setAttribute('aria-pressed', 'true');
            label.textContent = 'Wycisz melodię';
        }
    });

    function prepareAudio() {
        actx = actx || new (window.AudioContext || window.webkitAudioContext)();
        const unlock = () => {
            if (!pageAllowsSound()) {
                return;
            }
            if (actx.state !== 'running') {
                actx.resume();
            }
            if (actx.state === 'running') {
                ['pointerdown', 'keydown', 'touchstart', 'wheel'].forEach((ev) => document.removeEventListener(ev, unlock));
                if (chimeQueue) {
                    for (let i = 0; i < chimeQueue; i++) {
                        setTimeout(clickChime, i * 420);
                    }
                    chimeQueue = 0;
                }
            }
        };
        ['pointerdown', 'keydown', 'touchstart', 'wheel'].forEach((ev) => document.addEventListener(ev, unlock, { passive: true }));
        document.addEventListener('visibilitychange', syncPageAudio);
        window.addEventListener('blur', () => {
            pageBlurred = true;
            syncPageAudio();
        });
        window.addEventListener('focus', () => {
            pageBlurred = false;
            syncPageAudio();
        });
        window.addEventListener('pagehide', () => {
            pageBlurred = true;
            syncPageAudio();
        });
        window.addEventListener('pageshow', () => {
            pageBlurred = false;
            syncPageAudio();
        });
        syncPageAudio();
    }

    const houseWins = [...document.querySelectorAll('#christmas-mid rect[rx="6"], #christmas-front rect[rx="6"]')]
        .map((node) => ({ el: node, base: node.getAttribute('fill'), on: false }));
    setInterval(() => {
        for (let k = 0; k < 5; k++) {
            const w = houseWins[Math.floor(Math.random() * houseWins.length)];
            if (!w) {
                continue;
            }
            w.on = !w.on;
            w.el.setAttribute('fill', w.on ? '#ffd27a' : w.base);
        }
    }, 380);

    const lampGlows = [...document.querySelectorAll('#christmas-lamps circle[fill="url(#christmas-lampGlow)"]')];
    const lampHeads = [...document.querySelectorAll('#christmas-lamps rect[fill="#ffe2a0"]')];
    function flickerLamp() {
        const i = Math.floor(Math.random() * lampGlows.length);
        const g = lampGlows[i];
        const h = lampHeads[i];
        if (!g || !h) {
            return;
        }
        const seq = [0.15, 0.9, 0.3, 1, 0.5, 1];
        let k = 0;
        const step = () => {
            if (k >= seq.length) {
                g.style.opacity = '';
                h.style.opacity = '';
                return;
            }
            g.style.opacity = h.style.opacity = seq[k++];
            setTimeout(step, 80 + Math.random() * 110);
        };
        step();
    }
    setInterval(() => {
        if (Math.random() < 0.75) {
            flickerLamp();
        }
    }, 2400);

    prepareAudio();
    runIntro();
    setInterval(() => {
        if (Date.now() - lastUser >= 60000) {
            runIntro();
        }
    }, 60000);
})();
