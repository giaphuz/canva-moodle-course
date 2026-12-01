# Đóng gói SCORM 1.2 và tạo ảnh huy hiệu / ảnh bìa khóa học (PNG) bằng PyMuPDF.
import os, zipfile, math, pymupdf

ROOT = os.path.dirname(os.path.abspath(__file__))
OUT = os.path.join(ROOT, 'out'); os.makedirs(OUT, exist_ok=True)
FONT = r'C:\Windows\Fonts\arialbd.ttf'
FONT_R = r'C:\Windows\Fonts\arial.ttf'

PKGS = {
    'tkdv': ('CANVA_TKDV', 'Bài tự kiểm tra đầu vào: bạn đang ở mức nào?'),
    'lab': ('CANVA_LAB4', 'Phòng lab 4 nguyên tắc nhìn'),
    'game': ('CANVA_GAME', 'Thám tử thiết kế'),
}
MANIFEST = '''<?xml version="1.0" encoding="UTF-8"?>
<manifest identifier="{ident}" version="1.0"
  xmlns="http://www.imsproject.org/xsd/imscp_rootv1p1p2"
  xmlns:adlcp="http://www.adlnet.org/xsd/adlcp_rootv1p2"
  xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
  xsi:schemaLocation="http://www.imsproject.org/xsd/imscp_rootv1p1p2 imscp_rootv1p1p2.xsd http://www.imsglobal.org/xsd/imsmd_rootv1p2p1 imsmd_rootv1p2p1.xsd http://www.adlnet.org/xsd/adlcp_rootv1p2 adlcp_rootv1p2.xsd">
  <metadata><schema>ADL SCORM</schema><schemaversion>1.2</schemaversion></metadata>
  <organizations default="ORG-{ident}">
    <organization identifier="ORG-{ident}">
      <title>{title}</title>
      <item identifier="ITEM-{ident}" identifierref="RES-{ident}" isvisible="true">
        <title>{title}</title>
        {mastery}
      </item>
    </organization>
  </organizations>
  <resources>
    <resource identifier="RES-{ident}" type="webcontent" adlcp:scormtype="sco" href="index.html">
      <file href="index.html"/><file href="scorm12.js"/><file href="designs.js"/><file href="style.css"/>
    </resource>
  </resources>
</manifest>
'''

def build_scorm():
    for key, (ident, title) in PKGS.items():
        path = os.path.join(OUT, f'scorm_{key}.zip')
        with zipfile.ZipFile(path, 'w', zipfile.ZIP_DEFLATED) as z:
            mastery = '<adlcp:masteryscore>70</adlcp:masteryscore>' if key == 'tkdv' else ''
            z.writestr('imsmanifest.xml', MANIFEST.format(ident=ident, title=title, mastery=mastery))
            z.write(os.path.join(ROOT, 'scorm', key, 'index.html'), 'index.html')
            for f in ('scorm12.js', 'designs.js', 'style.css'):
                z.write(os.path.join(ROOT, 'scorm', 'common', f), f)
        print('scorm', path, os.path.getsize(path))

def hexrgb(h):
    h = h.lstrip('#'); return tuple(int(h[i:i + 2], 16) / 255 for i in (0, 2, 4))

def badge(fname, line1, line2, c1, c2, symbol):
    doc = pymupdf.open(); pg = doc.new_page(width=300, height=300)
    sh = pg.new_shape()
    # hexagon-ish ribbon badge
    cx, cy, r = 150, 140, 112
    pts = [pymupdf.Point(cx + r * math.cos(math.radians(a)), cy + r * math.sin(math.radians(a))) for a in range(-90, 270, 60)]
    sh.draw_polyline(pts + [pts[0]]); sh.finish(fill=hexrgb(c1), color=hexrgb(c1))
    pts2 = [pymupdf.Point(cx + (r - 14) * math.cos(math.radians(a)), cy + (r - 14) * math.sin(math.radians(a))) for a in range(-90, 270, 60)]
    sh.draw_polyline(pts2 + [pts2[0]]); sh.finish(color=(1, 1, 1), width=3)
    sh.draw_circle(pymupdf.Point(cx, cy - 22), 38); sh.finish(fill=hexrgb(c2), color=hexrgb(c2))
    sh.draw_rect(pymupdf.Rect(40, 222, 260, 266)); sh.finish(fill=hexrgb(c2), color=hexrgb(c2))
    sh.commit()
    pg.insert_font(fontname='ab', fontfile=FONT); pg.insert_font(fontname='sy', fontfile=r'C:\Windows\Fonts\seguisym.ttf')
    pg.insert_textbox(pymupdf.Rect(95, cy - 52, 205, cy + 20), symbol, fontname=('sy' if '★' in symbol else 'ab'), fontsize=(28 if '★' in symbol else 34), color=hexrgb(c1), align=1)
    pg.insert_textbox(pymupdf.Rect(48, cy + 28, 252, cy + 72), line1, fontname='ab', fontsize=(13 if len(line1) > 16 else 15), color=(1, 1, 1), align=1)
    pg.insert_textbox(pymupdf.Rect(40, 230, 260, 262), line2, fontname='ab', fontsize=12, color=hexrgb(c1), align=1)
    pix = pg.get_pixmap(dpi=96, alpha=False)
    path = os.path.join(OUT, fname); pix.save(path); print('badge', path)

def course_image():
    doc = pymupdf.open(); pg = doc.new_page(width=800, height=450)
    sh = pg.new_shape()
    sh.draw_rect(pg.rect); sh.finish(fill=hexrgb('#1f3a5f'), color=hexrgb('#1f3a5f'))
    sh.draw_circle(pymupdf.Point(640, 210), 150); sh.finish(fill=hexrgb('#2a6f97'), color=hexrgb('#2a6f97'))
    sh.draw_circle(pymupdf.Point(690, 150), 70); sh.finish(fill=hexrgb('#f2a541'), color=hexrgb('#f2a541'))
    for i, (x, y, w, h, c) in enumerate([(560, 250, 120, 150, '#f6f4ef'), (600, 280, 80, 14, '#1f3a5f'), (600, 304, 60, 8, '#2a9d8f'), (600, 320, 70, 8, '#2a9d8f')]):
        sh.draw_rect(pymupdf.Rect(x, y, x + w, y + h)); sh.finish(fill=hexrgb(c), color=hexrgb(c))
    sh.draw_rect(pymupdf.Rect(60, 300, 330, 352)); sh.finish(fill=hexrgb('#f2a541'), color=hexrgb('#f2a541'))
    sh.commit()
    pg.insert_font(fontname='ab', fontfile=FONT); pg.insert_font(fontname='ar', fontfile=FONT_R)
    pg.insert_text((60, 110), 'CLB EDTECH BÁCH KHOA', fontname='ab', fontsize=18, color=hexrgb('#f2c14e'))
    pg.insert_text((60, 180), 'Canva Thực Chiến', fontname='ab', fontsize=54, color=(1, 1, 1))
    pg.insert_text((60, 235), 'Từ mẫu có sẵn đến sản phẩm của riêng bạn', fontname='ar', fontsize=24, color=(1, 1, 1))
    pg.insert_text((76, 334), '4 module · 10 bài · SCORM', fontname='ab', fontsize=16, color=hexrgb('#1f3a5f'))
    pix = pg.get_pixmap(dpi=96, alpha=False); path = os.path.join(OUT, 'course_image.png'); pix.save(path); print('img', path)

if __name__ == '__main__':
    build_scorm()
    badge('badge_m0.png', 'Con mắt thiết kế', 'MODULE 0', '#2a6f97', '#f2c14e', '👁' if False else 'M0')
    badge('badge_m1.png', 'Poster Maker', 'MODULE 1', '#e76f51', '#ffe8d6', 'M1')
    badge('badge_m2.png', 'Slide gọn mắt', 'MODULE 2', '#2a9d8f', '#e9f5f3', 'M2')
    badge('badge_m3.png', 'Kể chuyện bằng số liệu', 'MODULE 3', '#6d597a', '#f1e8f5', 'M3')
    badge('badge_done.png', 'Hoàn thành khóa học', 'CANVA THỰC CHIẾN', '#1f3a5f', '#f2a541', '★')
    badge('badge_star.png', 'Thiết kế xuất sắc', 'TỪ 85 ĐIỂM', '#b8860b', '#fff3c4', '★★')
    course_image()
