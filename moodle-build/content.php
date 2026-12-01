<?php
// Nội dung khóa học Canva (dữ liệu). Bám tab LEARNING MAP, BÀI HỌC NHỎ, ĐỀ BÀI CUỐI KHÓA của file kế hoạch v2.3.
// Tên công cụ theo giao diện tiếng Việt, tên tiếng Anh trong ngoặc. ĐỘI NỘI DUNG CẦN KIỂM TRA LẠI trên giao diện Canva hiện tại.
require_once(__DIR__ . '/svg.php');

$COURSE_INFO = [
    'fullname' => 'Canva Thực Chiến: Từ mẫu có sẵn đến sản phẩm của riêng bạn',
    'shortname' => 'CANVA-EDTECH-01',
    'category' => 'CLB EdTech Bách Khoa',
    'summary' => '<p><strong>Khóa học Canva theo sản phẩm</strong> của CLB EdTech Bách Khoa dành cho học sinh, sinh viên đã từng mở Canva nhưng sản phẩm còn nhiều chữ, rối, giống người khác và tốn thời gian chỉnh. '
        . 'Mỗi bài dạy bạn làm <em>một sản phẩm thật</em> (poster, bài đăng, slide, CV, infographic) và <em>lý do</em> đằng sau từng lựa chọn thiết kế. '
        . '4 module, 10 bài học 12 phút, 1 bài tự kiểm tra đầu vào, 3 học liệu tương tác chuẩn SCORM, thử thách cuối khóa có huy hiệu.</p>',
];

// Mỗi bài: id, module, title, minutes, product, objective (Sự thực hiện + Bối cảnh + Tiêu chuẩn), bloom, dave,
// connect (tình huống neo), poll (câu hỏi kết nối), concepts [[tên, giải thích]], pair (hàm svg), tools, segments (mục lục video),
// steps [[bước, tiêu chuẩn, lưu ý]], memo [3 ý], mistake, action (cam kết), next, pro (ghi chú Pro),
// info/demo/appo (Lesson Mapping), quiz (GIFT), assign [đề, sản phẩm nộp, câu tự giải thích]
$LESSONS = [];

$LESSONS['0.1'] = [
    'module' => 0, 'title' => 'Thao tác nền: từ mẫu có sẵn đến file hoàn chỉnh', 'minutes' => 12,
    'product' => 'Một thẻ hoặc thiệp đơn giản mang tên và thông tin của bạn',
    'objective' => 'Từ một mẫu thiệp có sẵn trên Canva, bạn tìm, chọn, căn, nhóm, lưu và tải về được một thiệp mang thông tin của mình, <strong>các phần tử thẳng hàng theo đường gióng và tải về đúng định dạng PNG</strong>, trong khoảng 15 phút.',
    'bloom' => 'Vận dụng', 'dave' => 'Thao tác (làm theo hướng dẫn)',
    'connect' => 'Tối nay là sinh nhật bạn thân. Bạn mở Canva, chọn được một mẫu thiệp rất đẹp, nhưng vừa kéo thử ảnh thì cả bố cục xô lệch, chữ chạy ra ngoài, và bạn không biết làm sao đưa ảnh ra sau chữ.',
    'poll' => 'Bạn đã từng mất hơn 10 phút chỉ để “kéo cho thẳng hàng” một thiết kế chưa? Ghi nhanh vào sổ: thao tác nào làm bạn mất thời gian nhất?',
    'concepts' => [
        ['Thứ tự làm việc: Đặt → Căn → Nhóm → Xuất', 'Đặt phần tử vào đúng vùng trước, rồi mới căn chỉnh, nhóm những gì đi cùng nhau, cuối cùng mới xuất file. Làm ngược thứ tự là nguồn gốc của “kéo mãi không thẳng”.'],
        ['Lớp (Layers)', 'Mỗi phần tử nằm trên một lớp. Lớp trên che lớp dưới. Khóa lớp nền để không kéo nhầm khi chọn nhiều phần tử phía trên.'],
        ['Thước kẻ và đường gióng (Rulers & Guides)', 'Đường gióng là “đường ray” vô hình giúp mọi phần tử bám vào cùng một lề. Mắt người nhận ra sự lệch vài pixel rất nhanh.'],
    ],
    'pair' => ['cv_card_bad', 'cv_card_good', 'Phần tử lệch, xoay ngẫu nhiên, không có lề chung.', 'Căn theo một đường gióng, nhóm ảnh và chữ, khoảng cách đều.'],
    'tools' => 'Tìm mẫu (Templates), Vị trí (Position) → Lớp (Layers), Khóa (Lock), Thước kẻ và đường gióng (Rulers and guides), Nhóm (Group), Tải xuống (Download)',
    'segments' => ['Đoạn 1: Tìm và chọn mẫu phù hợp', 'Đoạn 2: Lớp (Layers): đưa lên trước, ra sau, khóa lớp', 'Đoạn 3: Thước kẻ (Rulers) và đường gióng (Guides)', 'Đoạn 4: Nhóm đối tượng (Group) và phím tắt cơ bản', 'Đoạn 5: Lưu và tải về'],
    'steps' => [
        ['Tìm mẫu thiệp bằng từ khóa cụ thể (ví dụ “thiệp sinh nhật tối giản”)', 'Mẫu có bố cục rõ, ít chi tiết thừa', 'Lọc theo loại thiết kế trước khi lọc theo màu'],
        ['Mở Vị trí → Lớp, khóa lớp nền', 'Kéo chọn nhiều phần tử không làm nền dịch chuyển', 'Biểu tượng ổ khóa trên thanh công cụ phía trên'],
        ['Bật thước kẻ, kéo 1 đường gióng dọc làm lề trái', 'Mọi khối chữ bám cùng một lề', 'Phím tắt hiển thị thước: Shift + R (kiểm tra lại trên máy bạn)'],
        ['Chọn ảnh và khung chữ đi cùng nhau, nhấn Nhóm', 'Di chuyển cả cụm không làm lệch khoảng cách', 'Ctrl + G để nhóm'],
        ['Thay tên, lời chúc bằng nội dung của bạn', 'Không còn chữ mẫu tiếng Anh hoặc chữ giả', 'Giữ tối đa 2 font như mẫu'],
        ['Tải xuống PNG', 'File mở được, chữ không vỡ', 'Đặt tên file có nghĩa, ví dụ thiep_sinhnhat_Lan.png'],
    ],
    'memo' => ['Đặt → Căn → Nhóm → Xuất.', 'Khóa lớp nền trước khi chọn nhiều phần tử.', 'Một đường gióng chung tạo cảm giác “chuyên nghiệp” ngay.'],
    'mistake' => 'Kéo từng phần tử bằng mắt mà không bật đường gióng; quên khóa nền nên kéo lệch cả bố cục.',
    'action' => 'Trong tuần này, dùng đúng thứ tự Đặt → Căn → Nhóm → Xuất cho một thiết kế bạn đang cần làm.',
    'next' => 'Bài 0.2. Bốn nguyên tắc nhìn',
    'pro' => 'Các thao tác trong bài dùng được với tài khoản Canva miễn phí.',
    'info' => 'Thứ tự Đặt–Căn–Nhóm–Xuất; khái niệm lớp, đường gióng', 'demo' => 'Quay thao tác trên mẫu thiệp, nói ra lý do mỗi lần căn', 'appo' => 'Thiệp của chính học viên, tải PNG',
    'quiz' => [
        '::0.1-1:: Bạn muốn chọn nhiều chữ phía trên mà không làm ảnh nền bị kéo theo. Cách nhanh nhất là gì? {
=Khóa lớp ảnh nền trước khi kéo chọn #Đúng. Khóa lớp nền giúp mọi thao tác chọn nhiều không làm nền dịch chuyển.
~Chọn từng chữ một bằng chuột #Được nhưng chậm, và vẫn dễ lỡ tay kéo nền.
~Xóa ảnh nền rồi thêm lại sau #Mất công và dễ làm hỏng bố cục mẫu.
~Phóng to trang lên 200% #Phóng to không ngăn việc chọn nhầm nền.}',
        '::0.1-2:: Sắp xếp đúng thứ tự làm việc được dạy trong bài. {
=Đặt → Căn → Nhóm → Xuất #Đúng thứ tự.
~Căn → Đặt → Xuất → Nhóm #Căn trước khi đặt vào vùng sẽ phải căn lại.
~Nhóm → Đặt → Căn → Xuất #Nhóm sớm khiến khó chỉnh từng phần tử.
~Xuất → Đặt → Căn → Nhóm #Xuất là bước cuối.}',
        '::0.1-3:: Nhóm (Group) các phần tử giúp di chuyển cả cụm mà vẫn giữ nguyên khoảng cách giữa chúng. {T #Đúng. Đây là lý do nên nhóm ảnh và chú thích đi cùng nhau.}',
    ],
    'assign' => ['Làm một thiệp hoặc thẻ đơn giản từ mẫu, thay bằng tên và thông tin của bạn.', 'File PNG của thiệp (hoặc dán link Canva chế độ Xem).', 'Bạn đã đặt đường gióng ở đâu và vì sao?'],
];

$LESSONS['0.2'] = [
    'module' => 0, 'title' => 'Bốn nguyên tắc nhìn: phân cấp, căn lề, khoảng trắng, màu và font', 'minutes' => 12,
    'product' => 'Một poster mẫu có lỗi được bạn sửa thành bản tốt (so sánh trước và sau)',
    'objective' => 'Với một poster mẫu có lỗi cho sẵn, bạn chỉ ra được ít nhất <strong>4 lỗi theo 4 nguyên tắc</strong> và sửa thành bản mới đạt <strong>từ 3/4 tiêu chí</strong> của phiếu hướng dẫn, trong khoảng 20 phút.',
    'bloom' => 'Phân tích → Vận dụng', 'dave' => 'Thao tác',
    'connect' => 'Poster tuyển thành viên CLB bạn làm bị góp ý “rối mắt quá”. Bạn đồng ý nhưng không biết sửa từ đâu: đổi màu? đổi font? bớt chữ?',
    'poll' => 'Nhìn poster “Trước” bên dưới trong 5 giây. Bạn nhớ được thông tin gì đầu tiên? Có phải là thứ quan trọng nhất không?',
    'concepts' => [
        ['Phân cấp thị giác (Hierarchy)', 'Một thứ to nhất (tiêu đề), một nhóm vừa (nội dung chính), một nhóm nhỏ (chú thích). Người xem đọc theo thứ tự kích thước và độ đậm.'],
        ['Căn lề (Alignment)', 'Mọi khối bám vào một vài đường thẳng chung. Căn trái thường dễ đọc hơn căn giữa cho đoạn nhiều dòng.'],
        ['Khoảng trắng (White space)', 'Khoảng trống không phải chỗ “phí”: nó tách nhóm thông tin và cho mắt nghỉ. Chừa lề an toàn quanh mép.'],
        ['Màu và font', 'Bảng 3–4 màu (1 nền, 1 chữ, 1–2 nhấn) và tối đa 2 font (1 tiêu đề, 1 nội dung). Màu nhấn dành cho điều quan trọng nhất.'],
    ],
    'pair' => ['cv_poster_bad', 'cv_poster_good', '6 font, 7 màu, căn lung tung, không có điểm nhấn.', '2 font, 3 màu, căn trái, tiêu đề là điểm nhấn duy nhất.'],
    'tools' => 'Không thêm công cụ mới: dùng lại thước kẻ, đường gióng, Lớp (Layers); thêm bảng màu tài liệu (Document colors)',
    'segments' => ['Đoạn 1: Phân cấp thị giác', 'Đoạn 2: Căn lề bằng thước kẻ và đường gióng', 'Đoạn 3: Khoảng trắng', 'Đoạn 4: Bảng màu 3–4 màu và tối đa 2 font', 'Đoạn 5: Sửa poster lỗi, so sánh trước và sau'],
    'steps' => [
        ['Khoanh 1 thông tin quan trọng nhất, phóng to thành tiêu đề', 'Nhìn 5 giây là đọc được tiêu đề', 'Tiêu đề thường gấp 2–3 lần cỡ chữ nội dung'],
        ['Chọn 1 lề trái chung, căn mọi khối theo lề đó', 'Không còn khối “lơ lửng”', 'Dùng đường gióng, không căn bằng mắt'],
        ['Xóa chữ thừa, gom thông tin thành 3 ý ngắn', 'Mỗi ý không quá 1 dòng', 'Chuyển chi tiết sang chú thích hoặc link'],
        ['Thu bảng màu về 3–4 màu, font về tối đa 2', 'Đếm được ≤ 4 màu, ≤ 2 font', 'Lấy màu từ ảnh chính để hài hòa'],
        ['Chừa lề an toàn quanh mép', 'Không chữ nào sát mép', 'Khoảng 5% chiều rộng là đủ cho poster'],
    ],
    'memo' => ['Một điểm nhấn trên một trang.', 'Căn theo đường gióng, không căn bằng mắt.', '3–4 màu, tối đa 2 font.'],
    'mistake' => 'Sửa bằng cách thêm hiệu ứng (đổ bóng, viền) thay vì bớt; căn giữa mọi thứ.',
    'action' => 'Mở lại một thiết kế cũ của bạn, đếm số màu và số font. Nếu vượt 4 màu, 2 font: sửa ngay.',
    'next' => 'Bài 1.1. Poster tuyển thành viên',
    'pro' => 'Không cần Canva Pro.',
    'info' => '4 nguyên tắc nhìn và ví dụ trước–sau', 'demo' => 'Sửa poster lỗi từng nguyên tắc một, có nói to suy nghĩ', 'appo' => 'Poster đã sửa và 1 câu giải thích lựa chọn',
    'quiz' => [
        '::0.2-1:: Khi một thiết kế rối mắt, hai yếu tố nào nên ưu tiên chỉnh đầu tiên? {
=Phân cấp thị giác và căn lề #Đúng. Có phân cấp và lề chung thì thiết kế đã “dễ đọc” hơn hẳn, trước khi tính đến màu.
~Hiệu ứng đổ bóng và viền chữ #Thêm hiệu ứng thường làm rối hơn.
~Đổi sang mẫu khác hoàn toàn #Có thể, nhưng bạn sẽ gặp lại lỗi cũ nếu chưa hiểu nguyên tắc.
~Tăng độ bão hòa màu #Màu đậm hơn không giải quyết thứ tự đọc.}',
        '::0.2-2:: Ghép mỗi nguyên tắc với dấu hiệu nhận biết. {
=Phân cấp thị giác -> Nhìn 5 giây biết đọc gì trước
=Căn lề -> Các khối bám cùng một đường thẳng
=Khoảng trắng -> Nhóm thông tin tách nhau rõ, chữ không sát mép
=Màu và font -> Không quá 4 màu, không quá 2 font}',
        '::0.2-3:: Khoảng trắng là phần diện tích bị lãng phí, nên lấp đầy bằng hình trang trí để poster “đầy đặn”. {F #Sai. Khoảng trắng giúp tách nhóm và cho mắt nghỉ; lấp đầy làm tăng tải nhận thức.}',
    ],
    'assign' => ['Tải poster mẫu có lỗi (trong file mẫu), sửa theo 4 nguyên tắc.', 'Ảnh poster TRƯỚC và SAU đặt cạnh nhau (PNG).', 'Bạn đã sửa lỗi nào đầu tiên, và vì sao?'],
];

$LESSONS['1.1'] = [
    'module' => 1, 'title' => 'Poster tuyển thành viên: từ mẫu thành bản của riêng bạn', 'minutes' => 12,
    'product' => 'Poster tuyển thành viên CLB của bạn, không giống bản gốc',
    'objective' => 'Từ một mẫu poster có sẵn, bạn tạo được poster tuyển thành viên cho CLB của mình mà <strong>người xem không nhận ra mẫu gốc</strong> (đổi ít nhất bố cục ảnh, bảng màu và font), vẫn giữ đủ 4 nguyên tắc nhìn.',
    'bloom' => 'Vận dụng', 'dave' => 'Thao tác → Chính xác',
    'connect' => 'Cả trường đang dùng chung một mẫu poster tuyển thành viên nổi tiếng. Poster của CLB bạn đăng lên bị lẫn giữa chục poster giống hệt.',
    'poll' => 'Bạn có nhận ra một mẫu Canva “quen mặt” khi lướt mạng không? Nhờ dấu hiệu nào?',
    'concepts' => [
        ['Giữ khung, thay da', 'Giữ lại cái tốt của mẫu (lưới, phân cấp) nhưng thay ảnh, màu, font và thứ tự khối.'],
        ['Màu lấy từ ảnh', 'Chọn ảnh CLB trước, rồi lấy 2–3 màu từ chính ảnh làm bảng màu: poster tự nhiên hài hòa.'],
        ['Phối font', 'Một font tiêu đề có cá tính, một font nội dung dễ đọc, cùng hỗ trợ tiếng Việt.'],
    ],
    'pair' => ['cv_poster_bad', 'cv_poster_good', 'Dùng nguyên mẫu, thêm chữ đến khi đầy.', 'Giữ lưới, thay ảnh–màu–font, thông tin gom 3 ý.'],
    'tools' => 'Thành phần (Elements), Văn bản (Text) → phối font, Kho tài nguyên thương hiệu (Asset Hub / Brand), Lớp, Nhóm, đường gióng',
    'segments' => ['Đoạn 1: Danh mục Thành phần (Elements)', 'Đoạn 2: Chọn và phối font', 'Đoạn 3: Kho tài nguyên (Asset Hub)', 'Đoạn 4: Thay ảnh, lấy màu từ ảnh, hoàn thiện'],
    'steps' => [
        ['Chọn mẫu có lưới rõ, ít chữ', 'Nhìn ra được các vùng chính', 'Tránh mẫu quá nhiều trang trí'],
        ['Thay ảnh bằng ảnh CLB của bạn', 'Ảnh rõ, có chủ thể', 'Chỉ dùng ảnh bạn có quyền dùng'],
        ['Lấy 2–3 màu từ ảnh làm bảng màu', 'Bảng màu ≤ 4 màu', 'Dùng công cụ chọn màu (eyedropper)'],
        ['Đổi cặp font tiêu đề – nội dung', 'Tối đa 2 font, hiển thị đúng dấu tiếng Việt', 'Kiểm tra chữ “ữ, ặ, ỗ” trước khi chốt'],
        ['Đổi vị trí ít nhất một khối lớn', 'Người khác không nhận ra mẫu gốc', 'Ví dụ: chuyển ảnh từ trên xuống dưới'],
    ],
    'memo' => ['Giữ khung, thay da.', 'Màu lấy từ ảnh.', 'Kiểm tra dấu tiếng Việt của font.'],
    'mistake' => 'Chỉ thay chữ, giữ nguyên mọi thứ khác; chọn font đẹp nhưng lỗi dấu.',
    'action' => 'Làm poster cho một hoạt động thật của CLB hoặc lớp bạn trong tháng này.',
    'next' => 'Bài 1.2. Poster sự kiện: biến một tấm ảnh thành điểm nhấn',
    'pro' => 'Một số thành phần và font có biểu tượng vương miện cần Canva Pro; có thể thay bằng thành phần miễn phí tương tự.',
    'info' => 'Giữ khung thay da, màu từ ảnh, phối font', 'demo' => 'Biến mẫu thành poster CLB, so với bản gốc', 'appo' => 'Poster CLB của học viên',
    'quiz' => [
        '::1.1-1:: Làm sao để poster làm từ mẫu không giống bản gốc mà vẫn giữ được bố cục tốt? {
=Giữ lưới và phân cấp của mẫu, thay ảnh, bảng màu, font và đổi vị trí ít nhất một khối lớn #Đúng: “giữ khung, thay da”.
~Chỉ thay chữ trong mẫu #Người xem vẫn nhận ra mẫu.
~Thêm thật nhiều thành phần trang trí #Làm rối và mất phân cấp.
~Đổi toàn bộ sang căn giữa #Không làm mẫu khác đi, còn dễ khó đọc.}',
        '::1.1-2:: Cách chọn bảng màu nhanh và hài hòa nhất cho một poster có ảnh chủ đạo là: {
=Lấy 2–3 màu từ chính tấm ảnh #Đúng, màu tự nhiên ăn khớp với ảnh.
~Chọn màu yêu thích của bạn #Có thể không hợp ảnh.
~Dùng 7 màu cầu vồng cho vui mắt #Quá nhiều màu, mất điểm nhấn.}',
        '::1.1-3:: Trước khi chốt font, bạn cần kiểm tra font đó hiển thị đúng dấu tiếng Việt. {T #Đúng. Nhiều font đẹp bị lỗi dấu như ữ, ặ, ỗ.}',
    ],
    'assign' => ['Làm poster tuyển thành viên cho CLB (hoặc lớp) của bạn từ một mẫu.', 'Poster PNG + ảnh chụp mẫu gốc để đối chiếu.', 'Bạn đã giữ gì và thay gì so với mẫu? Vì sao?'],
];

$LESSONS['1.2'] = [
    'module' => 1, 'title' => 'Poster sự kiện: biến một tấm ảnh thành điểm nhấn', 'minutes' => 12,
    'product' => 'Poster sự kiện dùng một ảnh làm điểm nhấn, chữ đọc rõ trên ảnh',
    'objective' => 'Từ một ảnh sự kiện cho sẵn, bạn làm được poster có <strong>tiêu đề đọc rõ khi thu nhỏ bằng màn hình điện thoại</strong>, đã dọn vật thừa trong ảnh, đạt ít nhất 3/4 tiêu chí của phiếu hướng dẫn, trong 20 phút.',
    'bloom' => 'Vận dụng', 'dave' => 'Thao tác → Chính xác',
    'connect' => 'Ảnh chụp đêm nhạc rất đẹp, nhưng đặt tiêu đề lên là chữ chìm mất, góc ảnh còn chai nước và dây điện. Poster phải đăng trước 9 giờ tối nay.',
    'poll' => 'Bạn thường làm gì khi chữ khó đọc trên ảnh? Viết ra cách bạn hay dùng, rồi so với 3 cách trong bài.',
    'concepts' => [
        ['Tương phản', 'Chữ sáng trên nền tối hoặc ngược lại. Nếu ảnh nhiều chi tiết, thêm lớp mờ (hình chữ nhật đặt độ trong suốt) dưới chữ.'],
        ['Bớt chi tiết thừa', 'Xóa vật thừa hoặc làm mờ vùng sau chữ. Mắt cần một vùng “yên tĩnh” để đọc.'],
        ['Một điểm nhấn', 'Ảnh là điểm nhấn thì chữ phải gọn; chữ là điểm nhấn thì ảnh lùi về làm nền.'],
    ],
    'pair' => ['cv_photo_bad', 'cv_photo_good', 'Chữ chìm vào vùng ảnh nhiều chi tiết, còn vật thừa.', 'Xóa vật thừa, thêm lớp mờ, tiêu đề tương phản.'],
    'tools' => 'Sửa ảnh (Edit photo): Điều chỉnh, Bộ lọc, Đổ bóng; Xóa nền (Background Remover), Xóa Magic (Magic Eraser), Tách lớp Magic (Magic Grab), Chỉnh sửa Magic (Magic Edit), Mở rộng Magic (Magic Expand), Magic Media; app: Frame Maker, Image Blender, Light Lab, Choppy Crop, Transform Image',
    'segments' => ['Đoạn 1: Sửa ảnh cơ bản (Điều chỉnh, Bộ lọc, Đổ bóng)', 'Đoạn 2: Canva AI cho ảnh (Xóa nền, Xóa Magic, Tách lớp, Chỉnh sửa, Mở rộng, Magic Media)', 'Đoạn 3: App xử lý ảnh (Frame Maker, Image Blender, Light Lab, Choppy Crop, Transform Image)', 'Đoạn 4: Đặt chữ đọc được trên ảnh, đặt chữ sau chủ thể bằng Lớp'],
    'steps' => [
        ['Xóa vật thừa bằng Xóa Magic', 'Không còn vật thừa nhìn thấy được', 'Quét cọ vừa đủ, bấm Xóa'],
        ['Chỉnh sáng, tương phản hoặc bộ lọc nhẹ', 'Ảnh không cháy sáng, không quá tối', 'Đừng dùng bộ lọc quá mạnh'],
        ['Đặt tiêu đề vào vùng ảnh đơn giản nhất', 'Chữ không nằm trên mặt người, chi tiết nhỏ', 'Nếu không có vùng trống: dùng Mở rộng Magic'],
        ['Thêm hình chữ nhật dưới chữ, độ trong suốt 60–70%', 'Tiêu đề nổi rõ', 'Màu lớp mờ lấy từ ảnh'],
        ['Thu nhỏ cửa sổ bằng cỡ điện thoại để kiểm tra', 'Vẫn đọc được tiêu đề', 'Đây là bài kiểm tra 5 giây'],
    ],
    'memo' => ['Xóa vật thừa trước khi đặt chữ.', 'Chữ phải tương phản với nền.', 'Mỗi poster một điểm nhấn.'],
    'mistake' => 'Đặt chữ thẳng lên vùng nhiều chi tiết; dùng viền chữ dày thay vì lớp mờ.',
    'action' => 'Lần tới đăng ảnh sự kiện, kiểm tra 5 giây trên điện thoại trước khi đăng.',
    'next' => 'Bài 1.3. Chữ làm điểm nhấn',
    'pro' => 'Xóa nền (Background Remover), Xóa Magic (Magic Eraser) và các công cụ Magic khác cần Canva Pro.',
    'info' => 'Tương phản, bớt chi tiết, một điểm nhấn', 'demo' => 'Dọn ảnh, thêm lớp mờ, kiểm tra trên cỡ điện thoại', 'appo' => 'Poster sự kiện của học viên',
    'quiz' => [
        '::1.2-1:: Có những cách nào để chữ vẫn đọc rõ khi đặt trên một tấm ảnh nhiều chi tiết? {
~%50%Thêm lớp mờ (hình chữ nhật trong suốt) dưới chữ #Đúng một phần.
~%50%Chuyển chữ sang vùng ảnh đơn giản hoặc mở rộng ảnh để tạo vùng trống #Đúng một phần.
~%-50%Tăng cỡ chữ lên tối đa và giữ nguyên vị trí #Chữ to nhưng vẫn chìm vào chi tiết.
~%-50%Thêm thật nhiều hiệu ứng viền và đổ bóng #Làm rối và khó đọc hơn.}',
        '::1.2-2:: Kiểm tra nhanh nhất để biết tiêu đề poster “đọc được” là: {
=Thu nhỏ poster bằng cỡ màn hình điện thoại xem có đọc được trong 5 giây không #Đúng.
~Phóng to 200% để soi chi tiết #Phóng to không mô phỏng cách người xem lướt.
~Hỏi xem font có đẹp không #Đẹp chưa chắc dễ đọc.}',
        '::1.2-3:: Xóa vật thừa trong ảnh nên làm trước khi đặt chữ. {T #Đúng. Dọn ảnh trước giúp bạn chọn được vị trí đặt chữ tốt nhất.}',
    ],
    'assign' => ['Làm poster sự kiện từ ảnh sự kiện của bạn (hoặc ảnh mẫu trong file).', 'Poster PNG + ảnh gốc chưa xử lý.', 'Bạn đã làm gì để tiêu đề đọc rõ trên ảnh?'],
];

$LESSONS['1.3'] = [
    'module' => 1, 'title' => 'Chữ làm điểm nhấn: tiêu đề poster nổi bật', 'minutes' => 12,
    'product' => 'Tiêu đề poster nổi bật làm bằng chữ',
    'objective' => 'Bạn tạo được tiêu đề poster dùng chữ làm điểm nhấn, <strong>đọc được từ khoảng cách 3 mét</strong> (hoặc khi thu nhỏ còn 25%), dùng tối đa 2 font và 1 màu nhấn.',
    'bloom' => 'Vận dụng → Sáng tạo', 'dave' => 'Chính xác',
    'connect' => 'Sự kiện không có ảnh đẹp nào. Cả poster chỉ có chữ, và bạn sợ nó trông nhàm như một tờ thông báo.',
    'poll' => 'Nghĩ về một poster chỉ có chữ mà bạn vẫn nhớ. Điều gì làm nó nổi bật?',
    'concepts' => [
        ['Chữ cũng là hình', 'Kích thước, độ đậm, khoảng cách chữ biến một từ thành “hình ảnh” chính của poster.'],
        ['Một từ khóa', 'Chọn một từ mang thông điệp, làm nó to hoặc đổi màu; phần còn lại lùi xuống.'],
        ['Đọc được từ xa', 'Font đậm, nét rõ, ít chữ trên một dòng, tương phản cao.'],
    ],
    'pair' => ['cv_title_bad', 'cv_title_good', 'Tiêu đề nhỏ, nhạt, cả câu dài một dòng.', 'Một từ khóa to, đổi màu; phụ đề nhỏ phía dưới.'],
    'tools' => 'App xử lý chữ: Typecraft (uốn cong, bóp méo chữ), TypeStudio (biến tấu kiểu chữ), DepthText (chữ 3D); Hiệu ứng chữ (Text effects), Khoảng cách chữ (Spacing)',
    'segments' => ['Đoạn 1: Typecraft: uốn cong, bóp méo chữ', 'Đoạn 2: TypeStudio: biến tấu kiểu chữ', 'Đoạn 3: DepthText: chữ 3D cho tiêu đề chính', 'Đoạn 4: Nguyên tắc chữ làm điểm nhấn, đọc từ xa'],
    'steps' => [
        ['Viết tiêu đề ≤ 5 từ, chọn 1 từ khóa', 'Có một từ mang thông điệp chính', 'Bỏ từ thừa như “chương trình”, “sự kiện”'],
        ['Phóng to từ khóa, font đậm', 'Từ khóa chiếm vùng lớn nhất', 'Font dày nét đọc tốt từ xa'],
        ['Áp 1 hiệu ứng chữ (cong, 3D) cho từ khóa', 'Hiệu ứng không làm khó đọc', 'Chỉ dùng hiệu ứng cho 1 từ'],
        ['Thêm phụ đề nhỏ (ngày, nơi)', 'Phân cấp rõ 2–3 mức', 'Phụ đề nhỏ hơn ít nhất 3 lần'],
        ['Thu nhỏ 25% kiểm tra', 'Vẫn đọc được từ khóa', 'Hoặc đứng lùi xa màn hình 3 mét'],
    ],
    'memo' => ['Chữ cũng là hình.', 'Một từ khóa, một màu nhấn.', 'Hiệu ứng cho 1 từ, không cho cả câu.'],
    'mistake' => 'Áp hiệu ứng 3D cho cả đoạn; dùng font viết tay mảnh cho tiêu đề cần đọc từ xa.',
    'action' => 'Rút gọn tiêu đề sự kiện sắp tới của bạn còn ≤ 5 từ.',
    'next' => 'Bài 1.4. Xuất file và đổi cỡ',
    'pro' => 'Một số app chữ có tính năng giới hạn với tài khoản miễn phí; kiểm tra trước khi dạy.',
    'info' => 'Chữ là hình, từ khóa, đọc từ xa', 'demo' => 'Dựng tiêu đề bằng 3 app chữ', 'appo' => 'Tiêu đề poster của học viên',
    'quiz' => [
        '::1.3-1:: Một tiêu đề poster cần đáp ứng điều kiện nào để đọc được từ xa? {
=Ít chữ, font đậm nét rõ, tương phản cao với nền #Đúng.
~Font viết tay mảnh cho thật nghệ thuật #Nét mảnh khó đọc từ xa.
~Câu dài đầy đủ thông tin #Càng dài càng khó đọc lướt.
~Màu chữ gần giống màu nền cho hài hòa #Thiếu tương phản.}',
        '::1.3-2:: Hiệu ứng chữ 3D nên áp dụng cho: {
=Một từ khóa của tiêu đề #Đúng, giữ một điểm nhấn.
~Toàn bộ nội dung poster #Quá tải, khó đọc.
~Phần chú thích nhỏ #Chú thích nên đơn giản.}',
        '::1.3-3:: Phụ đề (ngày, nơi tổ chức) nên cùng cỡ với tiêu đề để người xem không bỏ sót. {F #Sai. Cùng cỡ thì mất phân cấp; phụ đề nên nhỏ hơn rõ rệt.}',
    ],
    'assign' => ['Làm tiêu đề cho poster sự kiện bằng chữ làm điểm nhấn.', 'PNG tiêu đề (hoặc poster) ở cỡ gốc và bản thu nhỏ 25%.', 'Từ khóa bạn chọn là gì, vì sao?'],
];

$LESSONS['1.4'] = [
    'module' => 1, 'title' => 'Xuất file và đổi cỡ: từ một poster ra bản in, bài đăng và story', 'minutes' => 12,
    'product' => 'Bộ 4 file từ một poster: bản in, bài đăng, story, avatar',
    'objective' => 'Từ poster đã làm ở bài 1.1–1.3, bạn xuất được <strong>đúng chuẩn cho in (PDF Print) và cho đăng (PNG)</strong>, và đổi thành bài đăng, story, avatar mà <strong>không chữ nào rơi ra ngoài vùng an toàn</strong>.',
    'bloom' => 'Vận dụng', 'dave' => 'Chính xác',
    'connect' => 'Poster in ra bị mất chữ ở mép, còn bản đăng story thì tiêu đề bị che bởi thanh trả lời. Cùng một thiết kế mà mỗi nơi một lỗi.',
    'poll' => 'Bạn đã từng gửi file đi in mà kết quả khác màn hình chưa? Khác ở đâu?',
    'concepts' => [
        ['RGB cho màn hình, CMYK cho in', 'Màn hình phát sáng (RGB); máy in pha mực (CMYK). Xuất đúng hệ màu để màu in không bị lệch quá nhiều.'],
        ['Lề xén (Bleed) và dấu cắt (Crop marks)', 'Phần nền kéo ra ngoài mép để khi xén không lộ viền trắng; chữ phải nằm trong vùng an toàn.'],
        ['Kích thước theo nơi dùng', 'Bài đăng vuông 1080×1080, story dọc 1080×1920 có vùng an toàn trên dưới, avatar bị cắt tròn.'],
    ],
    'pair' => ['cv_resize_svg', null, 'Một thiết kế gốc đổi thành nhiều kích thước.', ''],
    'tools' => 'Tải xuống (Download): PNG, SVG nền trong suốt, PDF Print, CMYK, Lề xén (Bleed), Dấu cắt (Crop marks); Đổi cỡ (Resize) và Magic Switch',
    'segments' => ['Đoạn 1: Xuất file kỹ thuật số (RGB, PNG, SVG nền trong suốt)', 'Đoạn 2: Xuất file in ấn (CMYK, PDF Print, Bleed, Crop marks)', 'Đoạn 3: Đổi cỡ (Resize) và Magic Switch', 'Đoạn 4: Kích thước theo nền tảng, vùng an toàn, avatar'],
    'steps' => [
        ['Bật hiển thị lề xén, kéo nền ra hết lề', 'Nền phủ kín vùng lề xén', 'Chữ cách mép ít nhất 3 mm'],
        ['Tải xuống PDF Print, chọn dấu cắt và lề xén', 'File PDF có dấu cắt', 'CMYK có thể cần Pro'],
        ['Đổi cỡ sang bài đăng vuông', 'Không phần tử nào bị cắt', 'Sắp xếp lại khối, không kéo méo'],
        ['Đổi cỡ sang story, chừa vùng an toàn trên và dưới', 'Tiêu đề không bị thanh trả lời che', 'Khoảng 250 px trên và dưới'],
        ['Làm avatar: giữ chữ to ở giữa', 'Đọc được khi cắt tròn', 'Bỏ chữ nhỏ'],
    ],
    'memo' => ['Chọn chuẩn xuất theo nơi dùng.', 'Chữ trong vùng an toàn, nền tràn lề xén.', 'Đổi cỡ xong phải sắp xếp lại, không kéo méo.'],
    'mistake' => 'Gửi file PNG đi in; đổi cỡ xong không kiểm tra lại vùng an toàn của story.',
    'action' => 'Lưu sẵn 4 kích thước (in, post, story, avatar) cho poster CLB của bạn.',
    'next' => 'Module 2. Bài 2.1. Bộ 8 slide',
    'pro' => 'Đổi cỡ (Resize), Magic Switch, SVG nền trong suốt và CMYK cần Canva Pro.',
    'info' => 'RGB/CMYK, bleed, crop marks, kích thước nền tảng', 'demo' => 'Xuất và đổi cỡ một poster thành 4 bản', 'appo' => 'Bộ 4 file của học viên',
    'quiz' => [
        '::1.4-1:: Khác biệt giữa xuất PNG (RGB) và PDF Print (CMYK) là gì, mỗi loại dùng khi nào? {
=PNG (RGB) cho màn hình và mạng xã hội; PDF Print (CMYK) cho in ấn #Đúng.
~PNG cho in vì nét hơn, PDF cho mạng xã hội #Ngược lại.
~Hai loại giống nhau, chỉ khác dung lượng #Khác hệ màu và mục đích.}',
        '::1.4-2:: Ghép kích thước với nơi dùng. {
=Bài đăng vuông -> 1080×1080
=Story -> 1080×1920
=Poster in -> A4 hoặc A3 kèm lề xén}',
        '::1.4-3:: Khi đổi cỡ sang story, cần chừa vùng an toàn ở trên và dưới để giao diện ứng dụng không che chữ. {T #Đúng.}',
    ],
    'assign' => ['Từ poster của bạn, xuất bản in và đổi thành bài đăng, story, avatar.', '4 file (PDF Print + 3 PNG) nén thành 1 file ZIP, hoặc link Canva.', 'Bạn đã sắp xếp lại gì khi đổi sang story?'],
];

$LESSONS['2.1'] = [
    'module' => 2, 'title' => 'Bộ 8 slide: biến đề cương thành bài thuyết trình', 'minutes' => 12,
    'product' => 'Bộ 8 slide từ đề cương môn học của bạn',
    'objective' => 'Từ một đề cương chữ dài, bạn làm được <strong>bộ 8 slide, mỗi slide một thông điệp</strong>, chữ nội dung ≥ 24pt, tối đa 2 font, rồi trình chiếu và xuất PDF, PPTX.',
    'bloom' => 'Vận dụng', 'dave' => 'Chính xác',
    'connect' => 'Thứ Hai thuyết trình nhóm. Đề cương 3 trang Word đã xong, nhóm bảo bạn “chuyển sang Canva cho đẹp”. Bạn định dán từng đoạn vào slide.',
    'poll' => 'Bạn nhớ được bao nhiêu chữ trên slide của một bài thuyết trình gần nhất mình nghe? Vì sao?',
    'concepts' => [
        ['Mỗi slide một thông điệp', 'Viết thông điệp thành một câu làm tiêu đề slide; mọi thứ khác trên slide phục vụ câu đó.'],
        ['Làm tay một slide trước', 'Tự dựng slide mẫu để hiểu bố cục, rồi mới dùng Magic Design để tăng tốc và so sánh, tránh “đi tắt” giao hết cho AI.'],
        ['Đọc được trên điện thoại', 'Tiêu đề ≥ 36pt, nội dung ≥ 24pt, tối đa 5–6 dòng.'],
    ],
    'pair' => ['cv_slide_bad', 'cv_slide_good', 'Dán nguyên đoạn văn, chữ nhỏ.', 'Một câu hỏi làm thông điệp, nhiều khoảng trắng.'],
    'tools' => 'Bài thuyết trình (Presentations), Thiết kế Magic (Magic Design), Trình chiếu (Present), Chế độ người thuyết trình (Presenter view), Trình chiếu và ghi lại (Present and record), Chia sẻ liên kết, mã QR, tải PDF và PPTX',
    'segments' => ['Đoạn 1: Presentations; làm tay một slide', 'Đoạn 2: Magic Design để so sánh và tăng tốc', 'Đoạn 3: Dùng lại thước kẻ, đường gióng, phối font', 'Đoạn 4: Trình chiếu (Present, Presenter view, Present and record)', 'Đoạn 5: Chia sẻ liên kết, mã QR; xuất PDF và PPTX'],
    'steps' => [
        ['Viết 8 thông điệp (8 câu) từ đề cương', 'Mỗi câu ≤ 12 từ', 'Làm trên giấy trước khi mở Canva'],
        ['Làm tay slide 1 làm mẫu (lưới, font, màu)', 'Có phân cấp và lề chung', 'Lưu bảng màu và font dùng lại'],
        ['Dùng Magic Design tạo phương án, so với slide tự làm', 'Giữ phương án tốt hơn theo 4 nguyên tắc', 'Không nhận nguyên kết quả AI'],
        ['Hoàn thiện 7 slide còn lại theo slide mẫu', 'Bố cục lặp lại tạo nhịp', 'Nhân bản slide (Ctrl + D) rồi thay nội dung'],
        ['Trình chiếu thử với Presenter view, xuất PDF và PPTX', 'Mở được cả hai file', 'Kiểm tra font khi mở bằng PowerPoint'],
    ],
    'memo' => ['Mỗi slide một thông điệp.', 'Làm tay một slide trước khi dùng AI.', 'Tiêu đề ≥ 36pt, nội dung ≥ 24pt.'],
    'mistake' => 'Dán nguyên đoạn văn; nhận nguyên kết quả Magic Design mà không kiểm tra phân cấp.',
    'action' => 'Chuyển bài thuyết trình gần nhất của bạn sang cấu trúc “1 slide = 1 thông điệp”.',
    'next' => 'Bài 2.2. Slide số liệu và quy trình',
    'pro' => 'Magic Design có giới hạn lượt dùng với tài khoản miễn phí; xuất PPTX dùng được miễn phí.',
    'info' => 'Thông điệp, làm tay trước, cỡ chữ', 'demo' => 'Biến đề cương thành 8 slide, so với Magic Design', 'appo' => 'Bộ 8 slide của học viên',
    'quiz' => [
        '::2.1-1:: Vì sao nên làm tay một slide trước khi dùng Magic Design? {
=Để hiểu bố cục và có tiêu chí đánh giá kết quả AI thay vì nhận nguyên #Đúng. Tránh “đi tắt” bỏ qua bước hiểu.
~Vì Magic Design không làm được slide đầu tiên #Không phải lý do.
~Để tiết kiệm lượt dùng Pro #Có thể đúng nhưng không phải lý do sư phạm chính.}',
        '::2.1-2:: Cỡ chữ nội dung tối thiểu để slide còn đọc được khi xem trên điện thoại là khoảng: {
=24pt #Đúng theo quy chuẩn của khóa.
~12pt #Quá nhỏ.
~16pt #Vẫn nhỏ trên điện thoại.}',
        '::2.1-3:: Một slide tốt có thể chứa cả đoạn văn nếu người thuyết trình đọc theo. {F #Sai. Người nghe đọc chữ và không nghe bạn; mỗi slide nên có một thông điệp ngắn.}',
    ],
    'assign' => ['Biến đề cương một môn học của bạn thành bộ 8 slide.', 'File PDF + link trình chiếu (chế độ Xem).', 'Slide nào bạn tự làm, slide nào dùng Magic Design? Bạn đã sửa gì kết quả AI?'],
];

$LESSONS['2.2'] = [
    'module' => 2, 'title' => 'Slide số liệu và quy trình: đọc hiểu trong 5 giây', 'minutes' => 12,
    'product' => 'Một slide biểu đồ và một slide quy trình',
    'objective' => 'Từ một bảng số liệu và một đoạn mô tả quy trình, bạn làm được <strong>slide biểu đồ có tiêu đề là thông điệp</strong> và <strong>slide sơ đồ quy trình</strong>, người xem nêu đúng ý chính sau 5 giây.',
    'bloom' => 'Phân tích → Vận dụng', 'dave' => 'Chính xác',
    'connect' => 'Bạn có bảng số liệu khảo sát 300 sinh viên. Dán cả bảng lên slide thì cả lớp nheo mắt; vẽ biểu đồ 6 màu thì không ai biết nên nhìn vào đâu.',
    'poll' => 'Nhìn biểu đồ “Trước” bên dưới 5 giây: thông điệp là gì?',
    'concepts' => [
        ['Chọn đúng loại biểu đồ', 'Cột: so sánh; đường: xu hướng theo thời gian; tròn: tỉ lệ phần của một tổng (ít phần).'],
        ['Nhấn mạnh một con số', 'Tô màu nhấn cho số quan trọng nhất, các phần còn lại màu trung tính; tiêu đề là câu kết luận.'],
        ['Bớt chi tiết thừa', 'Bỏ lưới dày, bỏ số thập phân không cần, bỏ chú giải nếu ghi nhãn trực tiếp.'],
    ],
    'pair' => ['cv_chart_bad', 'cv_chart_good', '6 màu, lưới dày, tiêu đề mô tả.', '1 màu nhấn, tiêu đề là kết luận.'],
    'tools' => 'Biểu đồ (Charts) và Bảng (Tables): nhập dữ liệu, kết nối Google Sheets; Hình dạng (Shapes) và Đường kẻ (Lines) vẽ sơ đồ; Chuyển cảnh (Transitions, Match and Move), Magic Animate',
    'segments' => ['Đoạn 1: Charts và Tables (nhập dữ liệu, kết nối Google Sheets)', 'Đoạn 2: Shapes và Lines để vẽ sơ đồ quy trình', 'Đoạn 3: Chuyển cảnh và hiệu ứng động, dùng có chọn lọc'],
    'steps' => [
        ['Viết câu kết luận từ số liệu', 'Câu có một con số chính', 'Đó sẽ là tiêu đề slide'],
        ['Chọn loại biểu đồ theo câu kết luận', 'Đúng loại (cột, đường, tròn)', 'Xu hướng thời gian → đường hoặc cột'],
        ['Tô màu nhấn cho số chính, còn lại xám', 'Mắt nhìn vào số chính đầu tiên', 'Dùng lại màu nhấn của bộ slide'],
        ['Vẽ quy trình 3–5 bước bằng Shapes và Lines', 'Mỗi hộp 1 động từ + 1 danh từ', 'Căn đều, khoảng cách bằng nhau'],
        ['Thêm chuyển cảnh tối thiểu', 'Hiệu ứng phục vụ thứ tự đọc', 'Không dùng hiệu ứng cho mọi phần tử'],
    ],
    'memo' => ['Tiêu đề biểu đồ là câu kết luận.', 'Một màu nhấn cho một con số.', 'Hiệu ứng có lý do mới dùng.'],
    'mistake' => 'Biểu đồ tròn 10 phần; mỗi cột một màu; hiệu ứng bay cho từng chữ.',
    'action' => 'Viết lại tiêu đề của một biểu đồ trong báo cáo gần nhất thành câu kết luận.',
    'next' => 'Module 3. Bài 3.1. CV một trang',
    'pro' => 'Kết nối Google Sheets và Magic Animate có thể cần Canva Pro.',
    'info' => 'Loại biểu đồ, màu nhấn, bớt chi tiết', 'demo' => 'Biến bảng số và đoạn văn thành 2 slide', 'appo' => 'Slide biểu đồ và slide quy trình của học viên',
    'quiz' => [
        '::2.2-1:: Nên dùng biểu đồ cột, đường hay tròn khi muốn cho thấy xu hướng theo thời gian? {
=Biểu đồ đường (hoặc cột theo trục thời gian) #Đúng.
~Biểu đồ tròn #Tròn dùng cho tỉ lệ phần của một tổng.
~Không cần biểu đồ, dùng bảng #Bảng khó thấy xu hướng trong 5 giây.}',
        '::2.2-2:: Tiêu đề tốt nhất cho một biểu đồ trên slide là: {
=Câu kết luận có con số chính, ví dụ “80% sinh viên đã dùng Canva” #Đúng.
~“Biểu đồ số liệu khảo sát” #Chỉ mô tả, không có thông điệp.
~Không cần tiêu đề #Người xem phải tự đoán.}',
        '::2.2-3:: Nên dùng mỗi cột một màu khác nhau để biểu đồ sinh động. {F #Sai. Nhiều màu làm mất điểm nhấn; dùng một màu nhấn cho số chính.}',
    ],
    'assign' => ['Làm một slide biểu đồ và một slide quy trình từ số liệu, quy trình của bạn.', '2 slide (PNG hoặc PDF).', 'Câu kết luận của biểu đồ là gì?'],
];

$LESSONS['3.1'] = [
    'module' => 3, 'title' => 'CV một trang: thông tin gọn, dễ đọc', 'minutes' => 12,
    'product' => 'CV một trang của bạn, xuất PDF',
    'objective' => 'Từ một mẫu CV, bạn làm được <strong>CV một trang</strong> sắp xếp thông tin theo mức quan trọng với vị trí ứng tuyển, <strong>mỗi kinh nghiệm có ít nhất một kết quả cụ thể</strong>, xuất PDF.',
    'bloom' => 'Vận dụng', 'dave' => 'Chính xác (vận dụng công cụ đã học)',
    'connect' => 'Hạn nộp hồ sơ thực tập là thứ Sáu. CV của bạn dài 2 trang, mục “Sở thích” nằm ngay đầu, kinh nghiệm thì chỉ ghi “tham gia nhiều hoạt động”.',
    'poll' => 'Nhà tuyển dụng nhìn một CV trung bình trong vài giây. Bạn muốn họ thấy gì đầu tiên?',
    'concepts' => [
        ['Thứ tự thông tin', 'Điều liên quan nhất tới vị trí ứng tuyển đặt trên cùng; sở thích, mục tiêu chung chung đặt cuối hoặc bỏ.'],
        ['Kết quả, không chỉ nhiệm vụ', '“Thiết kế 40+ poster, tương tác tăng 35%” mạnh hơn “phụ trách thiết kế”.'],
        ['Font dễ đọc, một trang', 'Một font nội dung, cỡ 10–11pt; dùng độ đậm để phân cấp thay vì nhiều font.'],
    ],
    'pair' => ['cv_cv_bad', 'cv_cv_good', 'Thứ tự lộn xộn, 5 font, không con số.', 'Một trang, cột trái thông tin phụ, kết quả có số.'],
    'tools' => 'Dùng lại phối font, thước kẻ, Lớp; Tải xuống PDF Chuẩn (PDF Standard)',
    'segments' => ['Đoạn 1: Chọn mẫu CV một trang', 'Đoạn 2: Sắp xếp mục theo thứ tự quan trọng', 'Đoạn 3: Viết kết quả có con số', 'Đoạn 4: Xuất PDF'],
    'steps' => [
        ['Chọn mẫu CV một trang, bố cục 2 cột', 'Có vùng rõ cho kinh nghiệm', 'Tránh mẫu nhiều đồ họa'],
        ['Sắp xếp mục: Kinh nghiệm/Dự án → Học vấn → Kỹ năng', 'Mục liên quan nhất ở trên', 'Tùy vị trí ứng tuyển'],
        ['Viết lại mỗi kinh nghiệm thành động từ + kết quả', 'Mỗi dòng có một con số hoặc sản phẩm', 'Ví dụ: “Dựng nhận diện cho 3 sự kiện 500+ người”'],
        ['Thu về 1 font nội dung, phân cấp bằng độ đậm', 'Tối đa 2 font', 'Cỡ nội dung 10–11pt'],
        ['Xuất PDF, mở lại kiểm tra', 'Đúng 1 trang, link bấm được', 'Đặt tên file HoTen_CV.pdf'],
    ],
    'memo' => ['Liên quan nhất lên đầu.', 'Kết quả có con số.', 'Một trang, một font nội dung.'],
    'mistake' => 'Thanh kỹ năng 5 sao (không đo được); ảnh đại diện quá lớn; 2 trang.',
    'action' => 'Viết lại 3 dòng kinh nghiệm của bạn theo dạng động từ + kết quả.',
    'next' => 'Bài 3.2. Infographic',
    'pro' => 'Không cần Canva Pro.',
    'info' => 'Thứ tự, kết quả, font', 'demo' => 'Sắp xếp lại một CV mẫu', 'appo' => 'CV một trang của học viên',
    'quiz' => [
        '::3.1-1:: Thông tin nào nên đặt ở đầu CV một trang? {
=Kinh nghiệm hoặc dự án liên quan nhất tới vị trí ứng tuyển #Đúng.
~Sở thích cá nhân #Ít liên quan, đặt cuối hoặc bỏ.
~Mục tiêu chung chung #Không giúp nhà tuyển dụng quyết định.}',
        '::3.1-2:: Dòng nào viết tốt nhất cho phần kinh nghiệm? {
=Thiết kế 40+ poster, tương tác fanpage tăng 35% #Đúng: động từ + kết quả có số.
~Phụ trách thiết kế của CLB #Chỉ có nhiệm vụ.
~Tham gia nhiều hoạt động #Mơ hồ.}',
        '::3.1-3:: Thanh kỹ năng 5 sao là cách trình bày kỹ năng rõ ràng và đáng tin. {F #Sai. Không đo được; nên ghi chứng chỉ, mức độ hoặc sản phẩm cụ thể.}',
    ],
    'assign' => ['Làm CV một trang của bạn cho một vị trí cụ thể.', 'File PDF.', 'Vị trí bạn nhắm tới là gì, và vì sao bạn xếp mục như vậy?'],
];

$LESSONS['3.2'] = [
    'module' => 3, 'title' => 'Infographic: biến số liệu thành một trang đọc từ trên xuống', 'minutes' => 12,
    'product' => 'Infographic một trang từ số liệu một báo cáo của bạn',
    'objective' => 'Từ số liệu của một báo cáo, bạn làm được <strong>infographic một trang có luồng đọc từ trên xuống</strong>, có ít nhất một cấu trúc (quy trình, mốc thời gian, so sánh hoặc sơ đồ tư duy) và <strong>ghi nguồn số liệu</strong>.',
    'bloom' => 'Phân tích → Sáng tạo', 'dave' => 'Chính xác → Phối hợp',
    'connect' => 'Bài tập nhóm yêu cầu “tóm tắt báo cáo 20 trang trong 1 trang”. Bạn có rất nhiều số liệu và không biết bắt đầu từ đâu.',
    'poll' => 'Nếu chỉ được giữ 3 con số từ báo cáo của bạn, đó là những số nào?',
    'concepts' => [
        ['Luồng đọc', 'Người xem đọc từ trên xuống, trái sang phải. Đánh số, đường dẫn, mũi tên giúp mắt đi đúng thứ tự.'],
        ['Chọn cấu trúc', 'Quy trình (Process), mốc thời gian (Timeline), so sánh, sơ đồ tư duy (Mind map): chọn theo bản chất thông tin.'],
        ['Chọn số liệu và ghi nguồn', 'Ít số, số mạnh, có nguồn. Biểu tượng cùng phong cách (nét hoặc khối) để nhất quán.'],
    ],
    'pair' => ['cv_info_bad', 'cv_info_good', 'Không có thứ tự đọc, biểu tượng lẫn lộn, thiếu nguồn.', 'Tiêu đề–4 bước đánh số–nguồn, luồng đọc từ trên xuống.'],
    'tools' => 'Lưới (Grids), Đường kẻ (Lines), Biểu tượng (Icons) nhất quán; dùng lại Biểu đồ (Charts)',
    'segments' => ['Đoạn 1: Các cấu trúc infographic (Process, Timeline, so sánh, Mind map)', 'Đoạn 2: Grids, Lines, Icons nhất quán', 'Đoạn 3: Dùng lại Charts', 'Đoạn 4: Kiểm tra luồng đọc và nguồn'],
    'steps' => [
        ['Viết tiêu đề là câu hỏi hoặc kết luận', 'Tiêu đề nói được chủ đề trong 5 giây', '≤ 8 từ'],
        ['Chọn 3–5 ý và một cấu trúc', 'Cấu trúc hợp với thông tin', 'Thời gian → Timeline; các bước → Process'],
        ['Dựng lưới và đánh số các khối', 'Mắt đi từ trên xuống đúng thứ tự', 'Dùng Grids để chia đều'],
        ['Chọn biểu tượng cùng một phong cách', 'Biểu tượng nhất quán', 'Toàn nét hoặc toàn khối'],
        ['Ghi nguồn số liệu ở cuối', 'Có nguồn cụ thể', 'Không dùng số liệu không nguồn'],
    ],
    'memo' => ['Luồng đọc từ trên xuống.', 'Cấu trúc theo bản chất thông tin.', 'Ít số, số mạnh, có nguồn.'],
    'mistake' => 'Rải số liệu khắp trang; trộn biểu tượng nhiều phong cách; quên nguồn.',
    'action' => 'Đây là bài chuẩn bị trực tiếp cho thử thách cuối khóa: chọn trước chủ đề bạn sẽ làm.',
    'next' => 'Thử thách cuối khóa: một infographic về chủ đề tự chọn',
    'pro' => 'Không cần Canva Pro.',
    'info' => 'Luồng đọc, cấu trúc, số liệu và nguồn', 'demo' => 'Dựng infographic từ một báo cáo mẫu', 'appo' => 'Infographic của học viên',
    'quiz' => [
        '::3.2-1:: Làm sao để người xem đọc infographic theo đúng thứ tự từ trên xuống? {
=Đánh số, dùng đường dẫn hoặc mũi tên và xếp các khối theo lưới từ trên xuống #Đúng.
~Đặt số liệu quan trọng nhất ở góc dưới phải #Ngược luồng đọc.
~Dùng thật nhiều màu để mỗi khối khác nhau #Không tạo ra thứ tự.}',
        '::3.2-2:: Ghép loại thông tin với cấu trúc infographic phù hợp. {
=Các sự kiện theo năm -> Mốc thời gian (Timeline)
=Các bước thực hiện -> Quy trình (Process)
=Hai lựa chọn ưu và nhược -> So sánh
=Một chủ đề nhiều nhánh ý -> Sơ đồ tư duy (Mind map)}',
        '::3.2-3:: Infographic cần ghi nguồn cho số liệu được sử dụng. {T #Đúng. Đây cũng là một tiêu chí của thử thách cuối khóa.}',
    ],
    'assign' => ['Làm infographic một trang từ số liệu một báo cáo của bạn.', 'PNG hoặc PDF.', 'Bạn chọn cấu trúc nào và vì sao?'],
];

// Video ngoài bài (làm bằng slide minh họa)
$EXTRAS = [
    'V1' => ['title' => 'Video mở đầu khóa', 'minutes' => 2, 'points' => ['Khóa học dạy bạn làm 5 loại sản phẩm thật và lý do đằng sau mỗi lựa chọn thiết kế.', 'Cách học mỗi bài: xem sản phẩm mẫu → làm theo từng bước trên file mẫu → thay bằng nội dung của bạn → tự kiểm tra bằng phiếu hướng dẫn.', 'Thử thách cuối khóa: một infographic chủ đề tự chọn; từ 70 điểm được huy hiệu Hoàn thành, từ 85 điểm được huy hiệu Xuất sắc.']],
    'V2' => ['title' => 'Chia sẻ và sao lưu', 'minutes' => 5, 'points' => ['Chia sẻ liên kết, phân quyền Xem và Chỉnh sửa.', 'Cộng tác bằng Bình luận (Comments) và @mention.', 'Lịch sử phiên bản (Version history) để khôi phục khi sửa nhầm.', 'Sao lưu và chuyển thiết kế giữa các tài khoản.']],
    'V3' => ['title' => 'Làm nhanh và làm hàng loạt', 'minutes' => 5, 'points' => ['Tạo hàng loạt (Bulk Create): kết nối bảng tính để tạo nhiều bản từ một mẫu (ví dụ 50 thẻ tên).', 'Chuẩn bị bảng tính: mỗi cột một trường (Họ tên, Vai trò), mỗi dòng một bản.', 'Lưu màu và font vào Bộ thương hiệu (Brand Kit) để dùng lại.', 'Mẹo tăng tốc: nhân bản (Ctrl + D), sao chép kiểu (copy style), giữ một file mẫu chuẩn của CLB.']],
    'V4' => ['title' => 'Hướng dẫn thử thách cuối khóa', 'minutes' => 5, 'points' => ['Đọc đề bài và bảng tiêu chí 100 điểm (bên dưới).', 'Tự chấm và đối chiếu với 3 bài mẫu đã chấm trước khi nộp.', 'Rà checklist trước khi nộp.', 'Nộp trên Moodle, người chấm của CLB chấm theo rubric; huy hiệu được cấp tự động.']],
];

$GLOSSARY = [
    ['Lớp (Layers)', 'Thứ tự xếp chồng của các phần tử; phần tử lớp trên che lớp dưới. Mở bằng Vị trí (Position) → Lớp.'],
    ['Đường gióng (Guides)', 'Đường thẳng vô hình để căn các phần tử theo cùng một lề.'],
    ['Phân cấp thị giác (Visual hierarchy)', 'Thứ tự người xem đọc thông tin, tạo bằng kích thước, độ đậm, màu và vị trí.'],
    ['Khoảng trắng (White space)', 'Vùng trống quanh và giữa các phần tử, giúp tách nhóm và cho mắt nghỉ.'],
    ['Tương phản (Contrast)', 'Mức khác biệt giữa chữ và nền (sáng–tối, màu). Tương phản cao giúp đọc dễ.'],
    ['Điểm nhấn (Focal point)', 'Phần tử người xem nhìn thấy đầu tiên; mỗi trang chỉ nên có một.'],
    ['Bảng màu (Color palette)', 'Tập 3–4 màu dùng nhất quán: nền, chữ, 1–2 màu nhấn.'],
    ['Lề xén (Bleed)', 'Phần nền kéo ra ngoài mép trang để khi xén không lộ viền trắng.'],
    ['Dấu cắt (Crop marks)', 'Vạch đánh dấu vị trí xén trên file in.'],
    ['Vùng an toàn (Safe zone)', 'Vùng chữ không bị cắt hoặc bị giao diện ứng dụng che.'],
    ['RGB', 'Hệ màu cho màn hình (Đỏ, Lục, Lam phát sáng).'],
    ['CMYK', 'Hệ màu cho in (Lục lam, Hồng sen, Vàng, Đen).'],
    ['Đổi cỡ (Resize) / Magic Switch', 'Chuyển một thiết kế sang kích thước hoặc định dạng khác.'],
    ['Thiết kế Magic (Magic Design)', 'Tính năng AI tạo phương án thiết kế từ nội dung hoặc mẫu.'],
    ['Xóa nền (Background Remover)', 'Tách chủ thể khỏi nền ảnh.'],
    ['Xóa Magic (Magic Eraser)', 'Xóa vật thừa trong ảnh bằng cọ.'],
    ['Tạo hàng loạt (Bulk Create)', 'Tạo nhiều bản thiết kế từ một mẫu và một bảng dữ liệu.'],
    ['Bộ thương hiệu (Brand Kit)', 'Nơi lưu logo, màu, font dùng chung.'],
    ['Lưới (Grids)', 'Khung chia trang thành các ô đều để đặt ảnh và khối thông tin.'],
    ['Infographic', 'Văn bản đa phương thức kết hợp chữ, số liệu, biểu tượng, biểu đồ theo một luồng đọc.'],
];

// Rubric thử thách cuối khóa (bài một trang: bỏ tiêu chí Nhất quán, chấm trên 85, Moodle tự quy về thang 100)
$RUBRIC = [
    ['Bố cục: lưới, căn hàng, khoảng trắng; một ý một vùng; luồng đọc từ trên xuống', [[0, 'Không có lưới, khối rời rạc, không rõ thứ tự đọc'], [12, 'Có căn chỉnh nhưng còn khối lệch hoặc chật; thứ tự đọc chưa rõ ở vài chỗ'], [19, 'Căn hàng đều, khoảng trắng hợp lý, thứ tự đọc rõ'], [25, 'Lưới chặt chẽ, mỗi vùng một ý, mắt đi từ trên xuống không vấp']]],
    ['Chữ: phân cấp rõ, tối đa 2 font, đọc được từ xa; số liệu, biểu đồ, biểu tượng trình bày rõ', [[0, 'Nhiều hơn 2 font, chữ khó đọc, không phân cấp'], [12, 'Có phân cấp nhưng tiêu đề chưa nổi; số liệu khó đọc'], [19, 'Phân cấp 3 mức rõ, số liệu đọc được'], [25, 'Tiêu đề đọc được trong 5 giây; số liệu, biểu đồ, biểu tượng rõ và nhất quán']]],
    ['Màu: bảng 3–4 màu, đủ tương phản', [[0, 'Quá 4 màu hoặc thiếu tương phản nghiêm trọng'], [10, 'Đúng số màu nhưng tương phản chưa đủ ở vài chỗ'], [15, 'Bảng màu hài hòa, tương phản tốt'], [20, 'Màu nhấn dùng có chủ đích cho thông tin quan trọng nhất']]],
    ['Phù hợp mục đích và xuất file: đúng kích thước, định dạng cho nơi dùng; số liệu có nguồn', [[0, 'Sai định dạng hoặc không có nguồn'], [7, 'Đúng định dạng nhưng thiếu nguồn hoặc kích thước chưa hợp'], [11, 'Đúng định dạng, kích thước, có nguồn'], [15, 'Hoàn chỉnh, sẵn sàng đăng hoặc in, nguồn cụ thể và tin cậy']]],
];
