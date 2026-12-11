{{-- AI & Automation Illustration - clean vector SVG without emojis --}}
<style>
.ai-pulse{animation:aiPulse 2.8s ease-in-out infinite}
.ai-orbit{animation:aiOrbit 14s linear infinite;transform-origin:150px 145px}
.ai-float{animation:aiFloat 3.6s ease-in-out infinite}
@keyframes aiPulse{0%,100%{opacity:.45;transform:scale(.96)}50%{opacity:1;transform:scale(1.04)}}
@keyframes aiOrbit{to{transform:rotate(360deg)}}
@keyframes aiFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-9px)}}
</style>
<svg viewBox="0 0 300 290" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full drop-shadow-2xl">
  <ellipse cx="150" cy="272" rx="82" ry="9" fill="#009b4b" opacity=".14"/>
  <g class="ai-orbit">
    <circle cx="150" cy="145" r="96" stroke="#9acb03" stroke-width="1" stroke-opacity=".28" stroke-dasharray="7 6"/>
    <circle cx="150" cy="49" r="5.5" fill="#9acb03"/>
    <circle cx="246" cy="145" r="4.5" fill="#009b4b"/>
    <circle cx="54" cy="145" r="4.5" fill="#7de71e"/>
  </g>
  <g class="ai-float">
    <rect x="65" y="64" width="170" height="162" rx="22" fill="#0a1f12" stroke="#9acb03" stroke-width="1.6" stroke-opacity=".6"/>
    <rect x="75" y="74" width="150" height="32" rx="10" fill="#075749"/>
    <circle cx="92" cy="90" r="6" fill="#9acb03"/>
    <text x="155" y="88" font-size="8.5" fill="white" text-anchor="middle" font-weight="bold">HVM AI ENGINE</text>
    <text x="155" y="99" font-size="6.5" fill="#9acb03" text-anchor="middle">AUTOMATION PIPELINE ACTIVE</text>

    <rect x="82" y="118" width="60" height="44" rx="10" fill="#053d33" stroke="#9acb03" stroke-opacity=".35"/>
    <text x="112" y="135" font-size="7" fill="#9acb03" text-anchor="middle">EFFICIENCY</text>
    <text x="112" y="152" font-size="12" fill="white" text-anchor="middle" font-weight="bold">+70%</text>

    <rect x="158" y="118" width="60" height="44" rx="10" fill="#053d33" stroke="#9acb03" stroke-opacity=".35"/>
    <text x="188" y="135" font-size="7" fill="#9acb03" text-anchor="middle">RESPONSE</text>
    <text x="188" y="152" font-size="12" fill="white" text-anchor="middle" font-weight="bold">24/7</text>

    <path d="M142 140H158" stroke="#9acb03" stroke-width="2" stroke-dasharray="3 2" class="ai-pulse"/>
    <rect x="82" y="174" width="136" height="36" rx="10" fill="#0d1f15" stroke="#9acb03" stroke-opacity=".4"/>
    <circle cx="98" cy="192" r="5" fill="#7de71e" class="ai-pulse"/>
    <rect x="112" y="186" width="88" height="4.5" rx="2.25" fill="white" opacity=".75"/>
    <rect x="112" y="195" width="58" height="4" rx="2" fill="#9acb03" opacity=".6"/>
  </g>
</svg>
