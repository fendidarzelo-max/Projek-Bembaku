import os

img_dir = os.path.join(os.path.dirname(os.path.abspath(__file__)), "static", "img")
os.makedirs(img_dir, exist_ok=True)

# 1. Logo SVG: Elegant Golden Leaf with Forest Green Shield / Emblem
logo_svg = """<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="100" height="100">
  <defs>
    <linearGradient id="leafGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#52B788" />
      <stop offset="50%" stop-color="#2D6A4F" />
      <stop offset="100%" stop-color="#1B4332" />
    </linearGradient>
    <linearGradient id="goldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#F3C68F" />
      <stop offset="50%" stop-color="#C68B59" />
      <stop offset="100%" stop-color="#8F5E33" />
    </linearGradient>
  </defs>
  <rect width="100" height="100" rx="24" fill="#1B4332" />
  <!-- Tobacco Leaf Central -->
  <path d="M50 15 C30 35 25 60 48 85 C52 85 53 85 54 85 C75 60 70 35 50 15 Z" fill="url(#leafGrad)" stroke="#74C69D" stroke-width="1.5" />
  <!-- Leaf Veins -->
  <path d="M50 20 L50 82" stroke="#D8F3DC" stroke-width="2" stroke-linecap="round" />
  <path d="M50 35 Q40 40 34 45" stroke="#D8F3DC" stroke-width="1.5" stroke-linecap="round" />
  <path d="M50 38 Q60 43 66 48" stroke="#D8F3DC" stroke-width="1.5" stroke-linecap="round" />
  <path d="M50 50 Q38 55 33 62" stroke="#D8F3DC" stroke-width="1.5" stroke-linecap="round" />
  <path d="M50 54 Q62 60 67 67" stroke="#D8F3DC" stroke-width="1.5" stroke-linecap="round" />
  <path d="M50 65 Q42 70 38 75" stroke="#D8F3DC" stroke-width="1.5" stroke-linecap="round" />
  <!-- Golden Crown Ring Accent -->
  <circle cx="50" cy="50" r="42" fill="none" stroke="url(#goldGrad)" stroke-width="2" stroke-dasharray="6,4" />
</svg>"""

with open(os.path.join(img_dir, "logo.svg"), "w", encoding="utf-8") as f:
    f.write(logo_svg)

# Helper function to create tobacco leaf illustration SVG with distinct colors
def create_tobacco_svg(name, primary_color, secondary_color, vein_color, bg_gradient_start, bg_gradient_end, tag):
    return f"""<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300" width="100%" height="100%">
  <defs>
    <linearGradient id="bg_{tag}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{bg_gradient_start}" />
      <stop offset="100%" stop-color="{bg_gradient_end}" />
    </linearGradient>
    <linearGradient id="leaf_{tag}" x1="20%" y1="0%" x2="80%" y2="100%">
      <stop offset="0%" stop-color="{primary_color}" />
      <stop offset="100%" stop-color="{secondary_color}" />
    </linearGradient>
    <filter id="shadow_{tag}" x="-10%" y="-10%" width="130%" height="130%">
      <feDropShadow dx="0" dy="8" stdDeviation="12" flood-color="#000000" flood-opacity="0.12" />
    </filter>
  </defs>
  <!-- Background Card Texture -->
  <rect width="400" height="300" rx="16" fill="url(#bg_{tag})" />
  <g opacity="0.06">
    <circle cx="50" cy="50" r="100" fill="#000" />
    <circle cx="350" cy="250" r="120" fill="#000" />
    <path d="M0,150 Q100,50 200,150 T400,150" fill="none" stroke="#000" stroke-width="4" />
  </g>

  <!-- Big Realistic Tobacco Leaf -->
  <g transform="translate(200, 150) rotate(-18) translate(-200, -150)" filter="url(#shadow_{tag})">
    <!-- Leaf Body -->
    <path d="M200,35 C120,70 110,180 185,255 C195,265 205,265 215,255 C290,180 280,70 200,35 Z" 
          fill="url(#leaf_{tag})" stroke="{primary_color}" stroke-width="2" />
    <!-- Leaf Stem -->
    <path d="M200,250 C200,270 202,282 205,285" stroke="{secondary_color}" stroke-width="5" stroke-linecap="round" fill="none"/>
    <!-- Main Vein -->
    <path d="M200,45 C200,120 200,190 200,250" stroke="{vein_color}" stroke-width="4" stroke-linecap="round" fill="none"/>
    <!-- Side Veins -->
    <path d="M200,75 C165,95 140,115 130,130" stroke="{vein_color}" stroke-width="2.5" stroke-linecap="round" fill="none" />
    <path d="M200,85 C235,105 260,125 270,140" stroke="{vein_color}" stroke-width="2.5" stroke-linecap="round" fill="none" />
    <path d="M200,115 C160,135 135,160 132,180" stroke="{vein_color}" stroke-width="2.5" stroke-linecap="round" fill="none" />
    <path d="M200,125 C240,145 265,170 268,190" stroke="{vein_color}" stroke-width="2.5" stroke-linecap="round" fill="none" />
    <path d="M200,160 C170,180 150,205 152,220" stroke="{vein_color}" stroke-width="2" stroke-linecap="round" fill="none" />
    <path d="M200,170 C230,190 250,215 248,230" stroke="{vein_color}" stroke-width="2" stroke-linecap="round" fill="none" />
  </g>

  <!-- Tobacco Cut Ribbons Illustration in Corner -->
  <g opacity="0.4" transform="translate(20, 210)">
    <path d="M0,20 Q20,10 40,25 T80,15" stroke="{primary_color}" stroke-width="2" fill="none" />
    <path d="M5,35 Q30,20 55,38 T95,28" stroke="{secondary_color}" stroke-width="2.5" fill="none" />
    <path d="M10,50 Q40,30 70,55 T110,40" stroke="{primary_color}" stroke-width="2" fill="none" />
  </g>

  <!-- Grade Badge Ribbon -->
  <rect x="20" y="20" width="85" height="26" rx="6" fill="#1B4332" opacity="0.9" />
  <text x="62" y="37" font-family="'Plus Jakarta Sans', sans-serif" font-size="12" font-weight="bold" fill="#D8F3DC" text-anchor="middle">{name}</text>
</svg>"""

varieties = [
    ("virginia_a", "Grade A", "#E9C46A", "#C68B59", "#FFF3B0", "#F4F1DE", "#E2D4C0", "va"),
    ("madura_b", "Grade B", "#A44A1E", "#6E260E", "#DDA15E", "#EFE5DC", "#D8C5B5", "mb"),
    ("jawa_b", "Grade B", "#BC6C25", "#8C4A16", "#DDA15E", "#F8F5F0", "#EAD7C5", "jb"),
    ("virginia_b", "Grade B", "#F4A261", "#B3541E", "#FFE3B3", "#FBF7F0", "#EFE2D3", "vb"),
    ("srinthil_super", "Grade Super", "#432818", "#1A0F08", "#9C6644", "#EAE2B7", "#D4C79B", "ss"),
    ("kasturi_a", "Grade A", "#D4A373", "#9B683B", "#FAEDCD", "#FDFBF7", "#E6D7C3", "ka"),
]

for filename, badge_name, p_col, s_col, v_col, bg_s, bg_e, tag in varieties:
    svg_content = create_tobacco_svg(badge_name, p_col, s_col, v_col, bg_s, bg_e, tag)
    with open(os.path.join(img_dir, f"{filename}.svg"), "w", encoding="utf-8") as f:
        f.write(svg_content)

# Dynamic QRIS SVG with realistic Indonesian National QR standard
qris_svg = """<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 380" width="320" height="380">
  <defs>
    <filter id="shadow_qris" x="-10%" y="-10%" width="120%" height="120%">
      <feDropShadow dx="0" dy="4" stdDeviation="8" flood-color="#000000" flood-opacity="0.08" />
    </filter>
  </defs>
  <!-- Card Base -->
  <rect width="320" height="380" rx="16" fill="#FFFFFF" stroke="#E5E7EB" stroke-width="1.5" filter="url(#shadow_qris)" />
  <!-- Header QRIS -->
  <rect x="0" y="0" width="320" height="60" rx="16" fill="#E11D48" />
  <rect x="0" y="40" width="320" height="20" fill="#E11D48" />
  <text x="160" y="36" font-family="'Plus Jakarta Sans', sans-serif" font-size="22" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="2">QRIS</text>
  <text x="160" y="52" font-family="'Plus Jakarta Sans', sans-serif" font-size="8" font-weight="600" fill="#FEE2E2" text-anchor="middle">PEMBAYARAN DIGITAL INDONESIA</text>
  
  <!-- Merchant Info -->
  <text x="160" y="85" font-family="'Plus Jakarta Sans', sans-serif" font-size="14" font-weight="bold" fill="#111827" text-anchor="middle">TEMBAKU PARTNER INDONESIA</text>
  <text x="160" y="102" font-family="'Plus Jakarta Sans', sans-serif" font-size="10" fill="#6B7280" text-anchor="middle">NMID: ID102024982710349</text>
  
  <!-- Simulated QR Pattern -->
  <g transform="translate(60, 115)">
    <!-- QR Outer Border -->
    <rect width="200" height="200" fill="#FFFFFF" stroke="#D1D5DB" stroke-width="1" rx="8" />
    
    <!-- Corner Finder Patterns -->
    <!-- Top-Left -->
    <rect x="15" y="15" width="45" height="45" fill="#111827" rx="6" />
    <rect x="22" y="22" width="31" height="31" fill="#FFFFFF" rx="4" />
    <rect x="28" y="28" width="19" height="19" fill="#111827" rx="2" />
    
    <!-- Top-Right -->
    <rect x="140" y="15" width="45" height="45" fill="#111827" rx="6" />
    <rect x="147" y="22" width="31" height="31" fill="#FFFFFF" rx="4" />
    <rect x="153" y="28" width="19" height="19" fill="#111827" rx="2" />
    
    <!-- Bottom-Left -->
    <rect x="15" y="140" width="45" height="45" fill="#111827" rx="6" />
    <rect x="22" y="147" width="31" height="31" fill="#FFFFFF" rx="4" />
    <rect x="28" y="153" width="19" height="19" fill="#111827" rx="2" />
    
    <!-- Decorative QR Data Dots -->
    <g fill="#1F2937">
      <rect x="70" y="20" width="8" height="8" /><rect x="85" y="20" width="16" height="8" /><rect x="110" y="20" width="8" height="8" />
      <rect x="70" y="35" width="16" height="8" /><rect x="95" y="35" width="8" height="8" /><rect x="120" y="35" width="12" height="8" />
      <rect x="75" y="50" width="8" height="8" /><rect x="90" y="50" width="20" height="8" />
      
      <rect x="20" y="70" width="8" height="16" /><rect x="35" y="75" width="16" height="8" /><rect x="55" y="70" width="8" height="16" />
      <rect x="70" y="70" width="16" height="16" fill="#1B4332" /><rect x="95" y="75" width="12" height="12" /><rect x="115" y="70" width="16" height="8" /><rect x="140" y="70" width="8" height="16" /><rect x="155" y="75" width="25" height="8" />
      
      <rect x="20" y="95" width="16" height="8" /><rect x="45" y="95" width="8" height="8" /><rect x="60" y="95" width="12" height="8" />
      <!-- Center Emblem -->
      <circle cx="100" cy="100" r="16" fill="#1B4332" stroke="#FFFFFF" stroke-width="2" />
      <path d="M100 89 C94 95 92 102 100 110 C108 102 106 95 100 89 Z" fill="#52B788" />
      
      <rect x="125" y="95" width="16" height="8" /><rect x="150" y="95" width="10" height="16" /><rect x="170" y="95" width="10" height="8" />
      <rect x="20" y="115" width="8" height="12" /><rect x="40" y="115" width="16" height="8" /><rect x="65" y="115" width="8" height="12" /><rect x="80" y="125" width="16" height="8" /><rect x="105" y="125" width="8" height="8" /><rect x="125" y="115" width="12" height="8" /><rect x="145" y="115" width="20" height="8" /><rect x="175" y="115" width="8" height="16" />
      
      <rect x="70" y="145" width="12" height="8" /><rect x="90" y="145" width="16" height="16" /><rect x="115" y="145" width="8" height="8" /><rect x="135" y="145" width="20" height="8" /><rect x="165" y="145" width="15" height="15" />
      <rect x="70" y="170" width="25" height="8" /><rect x="105" y="170" width="8" height="8" /><rect x="120" y="165" width="12" height="12" /><rect x="140" y="170" width="15" height="8" />
    </g>
  </g>
  
  <text x="160" y="340" font-family="'Plus Jakarta Sans', sans-serif" font-size="11" font-weight="600" fill="#374151" text-anchor="middle">Scan dengan BCA, GoPay, OVO, Dana, Mandiri</text>
  <text x="160" y="360" font-family="'Plus Jakarta Sans', sans-serif" font-size="10" fill="#9CA3AF" text-anchor="middle">Verifikasi instan otomatis dalam hitungan detik</text>
</svg>"""

with open(os.path.join(img_dir, "qris_code.svg"), "w", encoding="utf-8") as f:
    f.write(qris_svg)

print("All SVG assets generated successfully!")
