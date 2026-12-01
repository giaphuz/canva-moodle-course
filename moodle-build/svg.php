<?php
// Inline SVG illustrations (Trước / Sau) for lesson pages. Rendered by the browser, so Vietnamese text is fine.
// Each function returns an <svg> string, 300x380 portrait or 400x225 landscape.

function cv_svg_wrap($w, $h, $body, $label = '') {
    return "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 $w $h' width='100%' role='img' aria-label='" . htmlspecialchars($label, ENT_QUOTES) . "' style='max-width:{$w}px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.12);background:#fff'>$body</svg>";
}

// ---------- Poster (dùng cho 0.2, 1.1, TKĐV) ----------
function cv_poster_bad() {
    $b = "<rect width='300' height='380' fill='#ff4fa3'/>
    <text x='14' y='40' font-family='Comic Sans MS,cursive' font-size='19' fill='#ffff00'>CLB TRUYỀN THÔNG TUYỂN THÀNH VIÊN</text>
    <text x='60' y='78' font-family='Times New Roman,serif' font-size='15' fill='#00e5ff'>Bạn yêu thích thiết kế? Bạn muốn</text>
    <text x='22' y='98' font-family='Impact,sans-serif' font-size='15' fill='#2b2b2b'>học hỏi? Hãy tham gia ngay với chúng tôi!!!</text>
    <rect x='35' y='118' width='240' height='120' fill='#7c4dff'/><circle cx='95' cy='170' r='26' fill='#ffd600'/><rect x='150' y='150' width='100' height='70' fill='#00c853'/>
    <text x='8' y='262' font-family='Arial' font-size='11' fill='#fff'>Quyền lợi: được đào tạo kỹ năng, tham gia sự kiện, có giấy chứng nhận, kết bạn, đi</text>
    <text x='8' y='277' font-family='Arial' font-size='11' fill='#fff'>chơi, học thiết kế, quay dựng, viết bài, làm sự kiện lớn và nhiều thứ khác nữa...</text>
    <text x='120' y='305' font-family='Brush Script MT,cursive' font-size='14' fill='#ffeb3b'>Hạn đăng ký: 30/12</text>
    <text x='30' y='330' font-family='Courier New' font-size='12' fill='#00e5ff'>Liên hệ: fb.com/clbtruyenthong</text>
    <text x='170' y='366' font-family='Georgia' font-size='13' fill='#212121'>ĐĂNG KÝ NGAY!!!</text>";
    return cv_svg_wrap(300, 380, $b, 'Poster chưa đạt: nhiều font, nhiều màu, không căn lề, chữ dày đặc');
}
function cv_poster_good() {
    $b = "<rect width='300' height='380' fill='#f6f4ef'/>
    <rect x='0' y='0' width='300' height='170' fill='#1f3a5f'/>
    <circle cx='232' cy='88' r='52' fill='#f2a541'/><rect x='196' y='120' width='72' height='40' rx='6' fill='#f6f4ef' opacity='.9'/>
    <text x='24' y='52' font-family='Montserrat,Arial,sans-serif' font-size='12' fill='#f2a541' font-weight='700' letter-spacing='2'>CLB TRUYỀN THÔNG</text>
    <text x='24' y='92' font-family='Montserrat,Arial,sans-serif' font-size='30' fill='#fff' font-weight='800'>TUYỂN</text>
    <text x='24' y='126' font-family='Montserrat,Arial,sans-serif' font-size='30' fill='#fff' font-weight='800'>THÀNH VIÊN</text>
    <text x='24' y='206' font-family='Arial,sans-serif' font-size='13' fill='#1f3a5f' font-weight='700'>Bạn nhận được gì?</text>
    <g font-family='Arial,sans-serif' font-size='12' fill='#333'>
      <circle cx='30' cy='228' r='4' fill='#f2a541'/><text x='42' y='232'>Học thiết kế, quay dựng từ A đến Z</text>
      <circle cx='30' cy='252' r='4' fill='#f2a541'/><text x='42' y='256'>Làm sự kiện thật cho 2.000+ sinh viên</text>
      <circle cx='30' cy='276' r='4' fill='#f2a541'/><text x='42' y='280'>Chứng nhận hoạt động cuối kỳ</text></g>
    <rect x='24' y='308' width='150' height='40' rx='20' fill='#f2a541'/>
    <text x='99' y='333' font-family='Arial,sans-serif' font-size='13' fill='#1f3a5f' font-weight='700' text-anchor='middle'>ĐĂNG KÝ TRƯỚC 30/12</text>
    <text x='276' y='333' font-family='Arial,sans-serif' font-size='10' fill='#777' text-anchor='end'>fb.com/clbtruyenthong</text>";
    return cv_svg_wrap(300, 380, $b, 'Poster đạt: 2 font, 3 màu, căn lề trái, một điểm nhấn');
}

// ---------- Thẻ / thiệp đơn giản (0.1) ----------
function cv_card_bad() {
    $b = "<rect width='400' height='225' fill='#fff'/>
    <text x='120' y='50' font-family='Georgia' font-size='22' fill='#c2185b'>Chúc mừng sinh nhật</text>
    <rect x='20' y='80' width='90' height='90' fill='#90caf9' transform='rotate(8 65 125)'/>
    <text x='150' y='110' font-family='Arial' font-size='13' fill='#333'>Gửi Lan,</text>
    <text x='175' y='135' font-family='Arial' font-size='13' fill='#333'>chúc bạn tuổi mới thật vui!</text>
    <text x='140' y='190' font-family='Comic Sans MS' font-size='12' fill='#7b1fa2'>Từ: Minh</text>
    <circle cx='360' cy='40' r='18' fill='#ffeb3b'/><circle cx='372' cy='200' r='12' fill='#ffeb3b'/>";
    return cv_svg_wrap(400, 225, $b, 'Thiệp chưa đạt: các phần tử lệch nhau, không nhóm, xoay ngẫu nhiên');
}
function cv_card_good() {
    $b = "<rect width='400' height='225' fill='#fff8f0'/>
    <rect x='24' y='24' width='140' height='177' rx='10' fill='#f8b4c4'/><circle cx='94' cy='96' r='34' fill='#fff'/><rect x='64' y='140' width='60' height='8' rx='4' fill='#fff'/>
    <line x1='190' y1='24' x2='190' y2='201' stroke='#f0d7c9' stroke-dasharray='3 4'/>
    <text x='210' y='70' font-family='Georgia,serif' font-size='22' fill='#b23a5a' font-weight='700'>Chúc mừng</text>
    <text x='210' y='98' font-family='Georgia,serif' font-size='22' fill='#b23a5a' font-weight='700'>sinh nhật!</text>
    <text x='210' y='134' font-family='Arial,sans-serif' font-size='13' fill='#444'>Gửi Lan, chúc bạn tuổi mới</text>
    <text x='210' y='154' font-family='Arial,sans-serif' font-size='13' fill='#444'>thật vui và nhiều năng lượng.</text>
    <text x='210' y='190' font-family='Arial,sans-serif' font-size='12' fill='#888'>Minh</text>";
    return cv_svg_wrap(400, 225, $b, 'Thiệp đạt: căn theo đường gióng, nhóm hợp lý, khoảng cách đều');
}

// ---------- Chữ trên ảnh (1.2) ----------
function cv_photo_bg($id) {
    return "<defs><linearGradient id='sky$id' x1='0' y1='0' x2='0' y2='1'><stop offset='0' stop-color='#ffb347'/><stop offset='1' stop-color='#ff6f61'/></linearGradient></defs>
    <rect width='300' height='380' fill='url(#sky$id)'/>
    <g opacity='.85'><circle cx='60' cy='300' r='30' fill='#5d4037'/><circle cx='120' cy='290' r='34' fill='#4e342e'/><circle cx='190' cy='300' r='30' fill='#6d4c41'/><circle cx='250' cy='292' r='34' fill='#3e2723'/>
    <rect x='0' y='300' width='300' height='80' fill='#3e2723'/></g>
    <g fill='#fff' opacity='.9'><rect x='30' y='60' width='6' height='160'/><rect x='264' y='60' width='6' height='160'/><rect x='30' y='60' width='240' height='14'/></g>
    <g fill='#fff59d'><circle cx='60' cy='110' r='6'/><circle cx='100' cy='150' r='5'/><circle cx='150' cy='105' r='7'/><circle cx='210' cy='140' r='5'/><circle cx='240' cy='100' r='6'/><circle cx='130' cy='190' r='5'/><circle cx='180' cy='200' r='6'/></g>";
}
function cv_photo_bad() {
    $b = cv_photo_bg('a') . "<rect x='238' y='330' width='20' height='40' fill='#90a4ae'/>
    <text x='150' y='175' font-family='Arial' font-size='26' fill='#ffe082' text-anchor='middle' font-weight='700'>ĐÊM NHẠC</text>
    <text x='150' y='205' font-family='Arial' font-size='26' fill='#ffe082' text-anchor='middle' font-weight='700'>MÙA ĐÔNG</text>
    <text x='150' y='250' font-family='Arial' font-size='12' fill='#ffccbc' text-anchor='middle'>19h00 • 20/12 • Sân C2</text>";
    return cv_svg_wrap(300, 380, $b, 'Chữ chìm vào ảnh nhiều chi tiết, còn vật thừa ở góc');
}
function cv_photo_good() {
    $b = cv_photo_bg('b') . "<rect x='0' y='0' width='300' height='150' fill='#1a1a2e' opacity='.72'/>
    <text x='24' y='62' font-family='Montserrat,Arial,sans-serif' font-size='32' fill='#fff' font-weight='800'>ĐÊM NHẠC</text>
    <text x='24' y='100' font-family='Montserrat,Arial,sans-serif' font-size='32' fill='#ffd166' font-weight='800'>MÙA ĐÔNG</text>
    <text x='24' y='128' font-family='Arial,sans-serif' font-size='13' fill='#fff'>19h00 • 20/12 • Sân C2</text>";
    return cv_svg_wrap(300, 380, $b, 'Đã xóa vật thừa, thêm lớp mờ, tiêu đề tương phản đọc rõ từ xa');
}

// ---------- Tiêu đề chữ (1.3) ----------
function cv_title_bad() {
    $b = "<rect width='400' height='225' fill='#e3f2fd'/>
    <text x='200' y='100' font-family='Arial' font-size='22' fill='#64b5f6' text-anchor='middle'>Hội thảo khởi nghiệp sinh viên 2027</text>
    <text x='200' y='130' font-family='Arial' font-size='14' fill='#90caf9' text-anchor='middle'>Diễn giả, quà tặng, networking và nhiều hoạt động</text>";
    return cv_svg_wrap(400, 225, $b, 'Tiêu đề nhỏ, nhạt, không có điểm nhấn');
}
function cv_title_good() {
    $b = "<rect width='400' height='225' fill='#0d1b2a'/>
    <text x='28' y='70' font-family='Arial,sans-serif' font-size='13' fill='#7fdbca' letter-spacing='3' font-weight='700'>HỘI THẢO SINH VIÊN 2027</text>
    <text x='24' y='132' font-family='Impact,Arial Black,sans-serif' font-size='64' fill='#fff'>KHỞI</text>
    <text x='182' y='132' font-family='Impact,Arial Black,sans-serif' font-size='64' fill='#ffb703'>NGHIỆP</text>
    <rect x='28' y='150' width='60' height='5' fill='#ffb703'/>
    <text x='28' y='185' font-family='Arial,sans-serif' font-size='13' fill='#cfd8dc'>Diễn giả • Quà tặng • Networking</text>";
    return cv_svg_wrap(400, 225, $b, 'Chữ làm điểm nhấn: cỡ lớn, tương phản, một từ khóa đổi màu');
}

// ---------- Xuất file & đổi cỡ (1.4) ----------
function cv_resize_svg() {
    $box = function ($x, $y, $w, $h, $label, $sub) {
        return "<rect x='$x' y='$y' width='$w' height='$h' rx='6' fill='#1f3a5f'/><rect x='" . ($x + 6) . "' y='" . ($y + 6) . "' width='" . ($w - 12) . "' height='" . round($h * .35) . "' rx='3' fill='#f2a541'/>
        <text x='" . ($x + $w / 2) . "' y='" . ($y + $h + 16) . "' font-family='Arial' font-size='11' fill='#333' text-anchor='middle' font-weight='700'>$label</text>
        <text x='" . ($x + $w / 2) . "' y='" . ($y + $h + 30) . "' font-family='Arial' font-size='10' fill='#777' text-anchor='middle'>$sub</text>";
    };
    $b = "<rect width='400' height='225' fill='#fff'/>" .
        $box(18, 30, 84, 118, 'Poster in A4', 'PDF Print, CMYK, bleed') .
        $box(124, 50, 98, 98, 'Bài đăng', '1080×1080 PNG') .
        $box(244, 22, 64, 126, 'Story', '1080×1920, vùng an toàn') .
        "<circle cx='356' cy='100' r='34' fill='#1f3a5f'/><circle cx='356' cy='92' r='14' fill='#f2a541'/>
        <text x='356' y='164' font-family='Arial' font-size='11' fill='#333' text-anchor='middle' font-weight='700'>Avatar</text>
        <text x='356' y='178' font-family='Arial' font-size='10' fill='#777' text-anchor='middle'>ảnh tròn, chữ to</text>
        <text x='200' y='212' font-family='Arial' font-size='11' fill='#1f3a5f' text-anchor='middle'>Một thiết kế gốc → nhiều kích thước bằng Đổi cỡ (Resize) / Magic Switch</text>";
    return cv_svg_wrap(400, 225, $b, 'Một poster đổi thành bản in, bài đăng, story và avatar');
}

// ---------- Slide (2.1) ----------
function cv_slide_bad() {
    $lines = '';
    $txt = ['Giới thiệu đề tài nghiên cứu về hành vi sử dụng mạng xã hội', 'của sinh viên năm nhất tại các trường đại học khu vực Hà Nội', 'trong bối cảnh chuyển đổi số, với mục tiêu tìm hiểu thời gian', 'sử dụng, mục đích sử dụng, ảnh hưởng đến kết quả học tập và', 'đề xuất giải pháp giúp sinh viên sử dụng hiệu quả hơn. Phương', 'pháp: khảo sát 300 sinh viên, phỏng vấn sâu 12 sinh viên...'];
    foreach ($txt as $i => $t) { $lines .= "<text x='20' y='" . (78 + $i * 20) . "' font-family='Times New Roman' font-size='12' fill='#222'>$t</text>"; }
    $b = "<rect width='400' height='225' fill='#fff'/><text x='20' y='40' font-family='Times New Roman' font-size='18' fill='#000' font-weight='700'>1. Giới thiệu đề tài nghiên cứu</text>$lines";
    return cv_svg_wrap(400, 225, $b, 'Slide chưa đạt: đoạn văn dài, nhiều ý trong một slide');
}
function cv_slide_good() {
    $b = "<rect width='400' height='225' fill='#fdfcf8'/>
    <rect x='0' y='0' width='10' height='225' fill='#2a9d8f'/>
    <text x='34' y='52' font-family='Arial,sans-serif' font-size='12' fill='#2a9d8f' font-weight='700' letter-spacing='2'>CÂU HỎI NGHIÊN CỨU</text>
    <text x='34' y='96' font-family='Arial,sans-serif' font-size='26' fill='#264653' font-weight='800'>Sinh viên năm nhất</text>
    <text x='34' y='128' font-family='Arial,sans-serif' font-size='26' fill='#264653' font-weight='800'>lướt mạng bao lâu mỗi ngày?</text>
    <text x='34' y='172' font-family='Arial,sans-serif' font-size='13' fill='#555'>Khảo sát 300 sinh viên • Phỏng vấn sâu 12 sinh viên</text>
    <circle cx='350' cy='60' r='26' fill='#e9c46a'/><text x='350' y='67' font-family='Arial' font-size='18' fill='#264653' text-anchor='middle' font-weight='800'>?</text>";
    return cv_svg_wrap(400, 225, $b, 'Slide đạt: một thông điệp, phân cấp rõ, nhiều khoảng trắng');
}

// ---------- Biểu đồ (2.2) ----------
function cv_chart_bad() {
    $cols = ['#e53935', '#8e24aa', '#1e88e5', '#43a047', '#fdd835', '#fb8c00'];
    $v = [42, 55, 61, 58, 73, 80]; $bars = '';
    foreach ($v as $i => $h) { $x = 40 + $i * 55; $bars .= "<rect x='$x' y='" . (190 - $h * 1.8) . "' width='36' height='" . ($h * 1.8) . "' fill='{$cols[$i]}'/><text x='" . ($x + 18) . "' y='" . (185 - $h * 1.8) . "' font-size='9' text-anchor='middle' font-family='Arial'>$h,0%</text>"; }
    $b = "<rect width='400' height='225' fill='#eceff1'/>" . "<g stroke='#bbb'>" . implode('', array_map(fn($y) => "<line x1='30' y1='$y' x2='380' y2='$y'/>", [40, 70, 100, 130, 160, 190])) . "</g>$bars<text x='200' y='22' font-family='Arial' font-size='11' text-anchor='middle'>Biểu đồ số liệu tỉ lệ sinh viên sử dụng Canva qua các năm 2021-2026 (%)</text>";
    return cv_svg_wrap(400, 225, $b, 'Biểu đồ chưa đạt: 6 màu, lưới dày, không có thông điệp');
}
function cv_chart_good() {
    $v = [42, 55, 61, 58, 73, 80]; $bars = '';
    foreach ($v as $i => $h) { $x = 40 + $i * 55; $c = $i == 5 ? '#e76f51' : '#b8c4cc'; $bars .= "<rect x='$x' y='" . (200 - $h * 1.6) . "' width='36' height='" . ($h * 1.6) . "' rx='3' fill='$c'/><text x='" . ($x + 18) . "' y='215' font-size='10' fill='#777' text-anchor='middle' font-family='Arial'>" . (2021 + $i) . "</text>"; }
    $b = "<rect width='400' height='225' fill='#fff'/>$bars
    <text x='28' y='30' font-family='Arial,sans-serif' font-size='17' fill='#264653' font-weight='800'>80% sinh viên đã dùng Canva</text>
    <text x='28' y='48' font-family='Arial,sans-serif' font-size='11' fill='#777'>tăng gần gấp đôi sau 5 năm (số liệu minh họa)</text>
    <text x='313' y='" . (200 - 80 * 1.6 - 8) . "' font-family='Arial' font-size='14' fill='#e76f51' text-anchor='middle' font-weight='800'>80%</text>";
    return cv_svg_wrap(400, 225, $b, 'Biểu đồ đạt: một màu nhấn, tiêu đề là thông điệp, bỏ lưới thừa');
}

// ---------- CV (3.1) ----------
function cv_cv_bad() {
    $b = "<rect width='300' height='380' fill='#fff'/>
    <text x='150' y='34' font-family='Brush Script MT,cursive' font-size='24' fill='#6a1b9a' text-anchor='middle'>Nguyễn Văn An</text>
    <rect x='20' y='48' width='260' height='4' fill='#ff4081'/>
    <text x='20' y='74' font-family='Arial' font-size='11' fill='#333'>Sở thích: đọc sách, nghe nhạc, du lịch, chơi game, nấu ăn</text>
    <text x='20' y='94' font-family='Times New Roman' font-size='13' fill='#d32f2f'>HỌC VẤN</text>
    <text x='20' y='110' font-family='Arial' font-size='10' fill='#333'>THPT ABC (2020-2023), Đại học Bách khoa Hà Nội (2023-nay)</text>
    <text x='160' y='134' font-family='Courier New' font-size='13' fill='#1976d2'>KỸ NĂNG</text>
    <text x='30' y='152' font-family='Arial' font-size='10' fill='#333'>Word ★★★★★ Excel ★★★★ Canva ★★★★★ Tiếng Anh ★★★</text>
    <text x='60' y='180' font-family='Georgia' font-size='13' fill='#388e3c'>Kinh nghiệm</text>
    <g font-family='Arial' font-size='10' fill='#333'><text x='20' y='198'>Thành viên CLB, tham gia nhiều hoạt động, hỗ trợ tổ chức sự kiện,</text><text x='20' y='212'>viết bài, chụp ảnh, thiết kế poster, làm slide, quản lý fanpage...</text></g>
    <text x='20' y='240' font-family='Arial' font-size='10' fill='#333'>Mục tiêu: mong muốn được làm việc trong môi trường năng động</text>
    <text x='20' y='364' font-family='Arial' font-size='9' fill='#999'>(còn trang 2...)</text>";
    return cv_svg_wrap(300, 380, $b, 'CV chưa đạt: thứ tự lộn xộn, nhiều font, thiếu kết quả cụ thể');
}
function cv_cv_good() {
    $b = "<rect width='300' height='380' fill='#fff'/>
    <rect x='0' y='0' width='96' height='380' fill='#264653'/><circle cx='48' cy='54' r='28' fill='#e9c46a'/>
    <g font-family='Arial,sans-serif' fill='#fff'><text x='14' y='112' font-size='9' font-weight='700' letter-spacing='1'>LIÊN HỆ</text><text x='14' y='128' font-size='8'>an.nv@email.com</text><text x='14' y='142' font-size='8'>09xx xxx xxx</text>
    <text x='14' y='172' font-size='9' font-weight='700' letter-spacing='1'>KỸ NĂNG</text><text x='14' y='188' font-size='8'>Canva, Figma cơ bản</text><text x='14' y='202' font-size='8'>Excel (pivot)</text><text x='14' y='216' font-size='8'>Tiếng Anh B2</text></g>
    <text x='112' y='42' font-family='Arial,sans-serif' font-size='18' fill='#264653' font-weight='800'>Nguyễn Văn An</text>
    <text x='112' y='58' font-family='Arial,sans-serif' font-size='10' fill='#2a9d8f'>Thực tập sinh Thiết kế truyền thông</text>
    <g font-family='Arial,sans-serif'><text x='112' y='92' font-size='10' fill='#264653' font-weight='700'>KINH NGHIỆM</text>
    <text x='112' y='108' font-size='9' fill='#333' font-weight='700'>Ban Truyền thông, CLB EdTech • 2024–nay</text>
    <text x='112' y='122' font-size='8.5' fill='#555'>• Thiết kế 40+ poster, tương tác fanpage +35%</text>
    <text x='112' y='136' font-size='8.5' fill='#555'>• Dựng bộ nhận diện cho 3 sự kiện 500+ người</text>
    <text x='112' y='170' font-size='10' fill='#264653' font-weight='700'>HỌC VẤN</text>
    <text x='112' y='186' font-size='9' fill='#333'>ĐH Bách khoa Hà Nội • 2023–2027</text>
    <text x='112' y='200' font-size='8.5' fill='#555'>CPA 3.4/4.0</text>
    <text x='112' y='234' font-size='10' fill='#264653' font-weight='700'>DỰ ÁN</text>
    <text x='112' y='250' font-size='8.5' fill='#555'>• Khóa học Canva trên Moodle (nhóm 12 người)</text></g>";
    return cv_svg_wrap(300, 380, $b, 'CV đạt: một trang, thứ tự theo mức quan trọng, có con số');
}

// ---------- Infographic (3.2) ----------
function cv_info_bad() {
    $b = "<rect width='300' height='380' fill='#fffde7'/>
    <text x='20' y='30' font-family='Arial' font-size='14' fill='#e65100'>Tác hại của thiếu ngủ</text>
    <circle cx='240' cy='70' r='30' fill='#81d4fa'/><text x='30' y='70' font-family='Arial' font-size='10'>Giảm tập trung 40%</text>
    <rect x='120' y='110' width='70' height='50' fill='#f48fb1'/><text x='20' y='140' font-family='Times New Roman' font-size='12'>Tăng cân</text>
    <text x='200' y='190' font-family='Arial' font-size='10'>Dễ cáu gắt</text><rect x='30' y='200' width='60' height='60' fill='#a5d6a7'/>
    <text x='110' y='240' font-family='Comic Sans MS' font-size='11'>Ngủ đủ 7-9 tiếng/ngày</text>
    <circle cx='70' cy='320' r='24' fill='#ffcc80'/><text x='150' y='310' font-family='Arial' font-size='10'>Hệ miễn dịch yếu</text>
    <text x='120' y='350' font-family='Arial' font-size='9'>Nguồn: ?</text>";
    return cv_svg_wrap(300, 380, $b, 'Infographic chưa đạt: không có luồng đọc, thiếu nguồn');
}
function cv_info_good() {
    $row = function ($y, $n, $t, $d) {
        return "<circle cx='40' cy='$y' r='16' fill='#2a9d8f'/><text x='40' y='" . ($y + 5) . "' font-family='Arial' font-size='14' fill='#fff' text-anchor='middle' font-weight='800'>$n</text>
        <text x='68' y='" . ($y - 2) . "' font-family='Arial,sans-serif' font-size='12' fill='#264653' font-weight='700'>$t</text>
        <text x='68' y='" . ($y + 13) . "' font-family='Arial,sans-serif' font-size='9.5' fill='#666'>$d</text>";
    };
    $b = "<rect width='300' height='380' fill='#fff'/><rect width='300' height='86' fill='#264653'/>
    <text x='24' y='38' font-family='Arial,sans-serif' font-size='11' fill='#e9c46a' font-weight='700' letter-spacing='2'>SỨC KHỎE SINH VIÊN</text>
    <text x='24' y='66' font-family='Arial,sans-serif' font-size='20' fill='#fff' font-weight='800'>Thiếu ngủ lấy đi gì?</text>
    <line x1='40' y1='126' x2='40' y2='300' stroke='#cfe8e5' stroke-width='3'/>" .
    $row(126, 1, 'Tập trung giảm', 'khó ghi nhớ bài giảng buổi sáng') .
    $row(184, 2, 'Cảm xúc thất thường', 'dễ cáu gắt, lo âu hơn') .
    $row(242, 3, 'Miễn dịch yếu đi', 'dễ ốm vào mùa thi') .
    $row(300, 4, 'Giải pháp: ngủ 7–9 giờ', 'đặt giờ ngủ cố định, tắt màn hình trước 30 phút') .
    "<text x='24' y='360' font-family='Arial' font-size='8.5' fill='#999'>Nguồn: (ghi nguồn số liệu thật khi làm bài) • Số liệu minh họa</text>";
    return cv_svg_wrap(300, 380, $b, 'Infographic đạt: luồng đọc từ trên xuống, đánh số, biểu tượng nhất quán');
}

function cv_pair($bad, $good, $badnote, $goodnote) {
    return "<div class='cv-pair'><figure><div class='cv-tag cv-tag-bad'>TRƯỚC / CHƯA ĐẠT</div>$bad<figcaption>$badnote</figcaption></figure>"
        . "<figure><div class='cv-tag cv-tag-good'>SAU / ĐẠT</div>$good<figcaption>$goodnote</figcaption></figure></div>";
}
