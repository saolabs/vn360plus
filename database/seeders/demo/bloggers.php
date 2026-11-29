<?php

/*
 * Nhân vật hư cấu cho trang Cộng đồng (dữ liệu demo).
 * avatar: [nền, da, tóc, áo, kiểu tóc short|long|bun, đeo kính]
 * posts:  [tiêu đề, thẻ, tâm trạng, số ngày trước, lượt xem, đoạn văn, cảnh ảnh bìa | null]
 */
return [
    'thanhtung' => [
        'name' => 'Đỗ Thanh Tùng', 'display' => 'Tùng Phượt', 'location' => 'Hà Giang', 'theme' => 'rung-thong-da-lat',
        'tagline' => 'Một chiếc xe số, hai cái balo và rất nhiều đường đèo.',
        'about' => "Kỹ sư cầu đường, cuối tuần là biến mất.\nGhi lại cung đường để lần sau khỏi lạc.",
        'blog' => 'Nhật ký trên yên xe', 'blast' => ['Đổ đầy bình rồi, mai đi Mèo Vạc!', 'cool', 'yell'],
        'avatar' => ['#7fb5d8', '#e9b48c', '#2b2118', '#3f6b45', 'short', false],
        'posts' => [
            ['Mã Pí Lèng lúc năm giờ sáng', 'du-lich, ha-giang', 'hao-hung', 1, 188, [
                'Dậy từ bốn rưỡi, trời còn tối và lạnh buốt. Chạy lên tới đỉnh đèo thì mây vẫn nằm kín dưới sông Nho Quế.',
                'Đợi gần một tiếng, nắng xé được một khe. Cả đoàn im lặng, không ai nhớ giơ máy ảnh lên.',
                'Mẹo nhỏ: mang theo găng tay khô thứ hai. Sương làm ướt găng đầu tiên nhanh hơn bạn tưởng.',
            ], ['#8fb8e8', '#ffe2b8', '#3d6650']],
            ['Đồ nghề tối thiểu cho một chuyến đèo', 'du-lich, kinh-nghiem', 'binh-yen', 6, 96, [
                'Ruột xe dự phòng, bộ vá, một đoạn xích, dây thun buộc đồ, áo mưa bộ và đèn pin đội đầu.',
                'Đừng chở quá nhiều. Xe nặng đổ đèo là phanh nóng, nhớ về số thấp thay vì rà phanh liên tục.',
            ], null],
            ['Bữa cơm ở nhà bác Sính', 'du-lich, am-thuc', 'hoai-niem', 17, 64, [
                'Xe hỏng giữa đường, bác chủ nhà gần đó gọi vào ăn cơm. Mèn mén, canh rau cải và chén rượu ngô.',
                'Mình gửi tiền bác không nhận, chỉ dặn lần sau đi qua thì ghé. Nhất định sẽ ghé.',
            ], null],
        ],
    ],
    'banhmi' => [
        'name' => 'Phạm Ngọc Diệp', 'display' => 'Diệp Bếp Nhỏ', 'location' => 'Huế', 'theme' => 'tra-sua-matcha',
        'tagline' => 'Nấu món nhà, ghi lại công thức kẻo mẹ mắng.',
        'about' => "Bếp nhà rộng bốn mét vuông nhưng nấu đủ món Huế.\nCông thức nào ghi ở đây đều đã làm ít nhất ba lần.",
        'blog' => 'Bếp nhỏ bên sông Hương', 'blast' => ['Nồi nước bún đang sôi, thơm mùi sả khắp hẻm.', 'happy', 'spoken'],
        'avatar' => ['#f2c9a5', '#f0c4a0', '#3a241a', '#d1495b', 'bun', false],
        'posts' => [
            ['Bún bò Huế cho người mới tập nấu', 'am-thuc, cong-thuc', 'vui-ve', 2, 152, [
                'Xương bò chần kỹ rồi ninh lửa nhỏ ba tiếng cùng sả đập dập. Mắm ruốc hòa với nước, để lắng, chỉ lấy phần trong.',
                'Sa tế làm riêng: dầu, sả băm, ớt bột, tỏi. Cho vào nồi sau cùng để màu đẹp và không đắng.',
                'Nếm bằng muôi sứ, đừng nếm bằng muôi nhôm. Mẹ mình nói vậy và mình chưa dám cãi.',
            ], ['#f4b183', '#fff0d0', '#a8432a']],
            ['Chè hạt sen long nhãn ngày nóng', 'am-thuc, cong-thuc', 'binh-yen', 8, 87, [
                'Sen tươi thông tim, hầm vừa chín tới. Nhãn lồng tách hạt rồi nhét sen vào giữa.',
                'Đường phèn thôi, ít ngọt. Ướp lạnh hai tiếng là ngon nhất.',
            ], null],
            ['Cái chảo gang mười năm tuổi', 'am-thuc, hoai-niem', 'hoai-niem', 21, 41, [
                'Chảo bà ngoại để lại, đen bóng. Rửa xong phải hong khô trên bếp và quệt một lớp dầu mỏng.',
            ], null],
        ],
    ],
    'codedem' => [
        'name' => 'Trần Quốc Bảo', 'display' => 'Bảo Code Đêm', 'location' => 'Đà Nẵng', 'theme' => 'neon-cyber',
        'tagline' => 'Sửa lỗi ban đêm, viết lại bài học ban ngày.',
        'about' => "Lập trình viên web, từng học HTML nhờ chỉnh theme blog.\nViết những thứ mình ước đã có người giải thích sớm hơn.",
        'blog' => 'Sổ tay gỡ lỗi', 'blast' => ['Lỗi biến mất sau khi mình đi uống nước. Đáng ngờ.', 'music', 'thought'],
        'avatar' => ['#2f3b66', '#d9a47e', '#101014', '#35c2b0', 'short', true],
        'posts' => [
            ['Làm hộp module trong suốt mà chữ vẫn đọc được', 'css, theme', 'vui-ve', 3, 173, [
                'Đừng giảm opacity của cả hộp, chữ sẽ mờ theo. Dùng màu nền có độ trong, ví dụ rgba(255,255,255,0.82).',
                'Ảnh nền nhiều chi tiết thì tăng độ đục lên. Kiểm tra bằng cách nheo mắt: còn đọc được tiêu đề là ổn.',
                'Cuối cùng nhớ đổi cả màu liên kết khi đưa chuột vào, rất nhiều theme quên chỗ này.',
            ], null],
            ['Ba thói quen giúp mình bớt tạo lỗi', 'lap-trinh, kinh-nghiem', 'suy-tu', 11, 121, [
                'Một: đọc lại thông báo lỗi từ dòng đầu. Hai: sửa một thứ rồi chạy lại. Ba: viết một test nhỏ trước khi mừng.',
                'Không có gì cao siêu, nhưng cái nào mình bỏ qua là hôm đó thức khuya.',
            ], null],
            ['Góc làm việc sau một năm làm ở nhà', 'lap-trinh, nhat-ky', 'binh-yen', 24, 58, [
                'Thêm được cái đèn bàn ấm và một chậu lưỡi hổ. Bỏ được màn hình thứ ba vì cổ kêu cứu.',
            ], ['#1f2a5a', '#56649c', '#101530']],
        ],
    ],
    'mocmien' => [
        'name' => 'Lý Mộc Miên', 'display' => 'Mộc Miên', 'location' => 'Hải Phòng', 'theme' => 'giay-viet-thu',
        'tagline' => 'Đọc chậm, chép tay những câu mình thích.',
        'about' => "Giáo viên cấp hai, mê thư viện cũ.\nMỗi tháng cố đọc ba cuốn, thường được hai cuốn rưỡi.",
        'blog' => 'Tủ sách bên cửa sổ', 'blast' => ['Mưa Hải Phòng hợp để đọc hơn là để chấm bài.', 'coffee', 'whisper'],
        'avatar' => ['#c9dfc0', '#f2cdb0', '#4a2f22', '#6b5b95', 'long', true],
        'posts' => [
            ['Đọc lại Dế Mèn khi đã làm cô giáo', 'sach, nhat-ky', 'hoai-niem', 4, 109, [
                'Hồi nhỏ chỉ thích đoạn phiêu lưu. Giờ đọc lại, dừng rất lâu ở bài học đầu đời của cậu Mèn.',
                'Mình đem câu chuyện hỏi học trò. Một em bảo: "Sai rồi thì vẫn được đi tiếp, phải không cô?"',
            ], null],
            ['Chép thơ vào sổ: thói quen đã mười hai năm', 'sach, hoai-niem', 'binh-yen', 12, 73, [
                'Quyển đầu tiên mực tím đã nhòe. Chữ hồi ấy tròn và cố đẹp, chữ bây giờ vội hơn nhiều.',
                'Không cần chép cả bài. Một khổ thôi, kèm ngày và lý do mình chọn.',
            ], null],
            ['Thư viện phường và bác thủ thư', 'sach, hai-phong', 'suy-tu', 27, 49, [
                'Thư viện chỉ mở ba buổi một tuần. Bác thủ thư nhớ ai mượn gì mà không cần mở sổ.',
            ], null],
        ],
    ],
    'nangchieu' => [
        'name' => 'Võ Hải Yến', 'display' => 'Yến Nắng Chiều', 'location' => 'Cần Thơ', 'theme' => 'hoa-huong-duong',
        'tagline' => 'Trồng rau ban công và kể chuyện miền Tây.',
        'about' => "Kế toán ban ngày, nông dân ban công buổi sớm.\nChậu nào chết cũng được ghi lại để rút kinh nghiệm.",
        'blog' => 'Vườn ba mét vuông', 'blast' => ['Trái cà chua đầu tiên đỏ rồi bà con ơi!', 'happy', 'yell'],
        'avatar' => ['#ffd77a', '#e8b48c', '#241711', '#e07a2f', 'long', false],
        'posts' => [
            ['Ban công hướng tây trồng gì cho sống', 'lam-vuon, kinh-nghiem', 'vui-ve', 5, 134, [
                'Nắng chiều gắt: chọn húng quế, ớt, cà chua bi, mồng tơi. Xà lách thì thôi, mình thử bốn lần rồi.',
                'Tưới sáng sớm, phủ gốc bằng xơ dừa. Chậu tối màu hút nhiệt, nên sơn lại hoặc che bớt.',
            ], ['#bfe3ff', '#fff4c2', '#4f8a3c']],
            ['Chợ nổi buổi sáng cuối năm', 'mien-tay, du-lich', 'hao-hung', 14, 101, [
                'Ghe bán gì thì treo thứ đó lên cây sào. Khóm, bí đỏ, dưa hấu lắc lư theo sóng.',
                'Hủ tiếu ăn ngay trên ghe, nóng hổi. Cầm tô cho chắc mỗi khi tàu lớn chạy ngang.',
            ], null],
            ['Ủ phân rác bếp không mùi', 'lam-vuon, cong-thuc', 'binh-yen', 29, 37, [
                'Một lớp rác xanh, hai lớp đất khô hoặc giấy vụn. Không bỏ dầu mỡ và đồ tanh.',
            ], null],
        ],
    ],
    'phimcu' => [
        'name' => 'Ngô Gia Huy', 'display' => 'Huy Phim Cũ', 'location' => 'TP. Hồ Chí Minh', 'theme' => 'mua-sai-gon',
        'tagline' => 'Sưu tầm cuống vé và những cảnh phim không quên.',
        'about' => "Dựng phim quảng cáo, tối về xem phim cũ.\nKhông chấm sao, chỉ kể mình nhớ cảnh nào.",
        'blog' => 'Hàng ghế cuối', 'blast' => ['Rạp còn đúng ba khán giả, thích ghê.', 'cool', 'quote'],
        'avatar' => ['#5b6b8c', '#dca883', '#1a120d', '#c9a227', 'short', true],
        'posts' => [
            ['Hộp cuống vé từ năm 2008', 'phim, hoai-niem', 'hoai-niem', 7, 82, [
                'Giấy in nhiệt bay màu gần hết. Mình ghi lại tên phim bằng bút bi phía sau từ hồi đó, may quá.',
                'Cuống cũ nhất ghi ghế H7. Người ngồi H8 giờ là vợ mình.',
            ], null],
            ['Vì sao cảnh mưa trong phim luôn to hơn ngoài đời', 'phim, nhat-ky', 'suy-tu', 19, 66, [
                'Hạt mưa nhỏ lên hình gần như biến mất. Đoàn phim phải làm mưa dày và đánh đèn từ phía sau.',
                'Biết rồi xem vẫn thấy buồn. Kỹ thuật không lấy mất cảm xúc.',
            ], ['#32405e', '#8fa0bd', '#20283c']],
        ],
    ],
    'giotsuong' => [
        'name' => 'Hoàng Thu Sương', 'display' => 'Sương Đà Lạt', 'location' => 'Đà Lạt', 'theme' => 'hoa-anh-dao',
        'tagline' => 'Tiệm len nhỏ, ấm trà to.',
        'about' => "Mở tiệm đan móc trên con dốc nhỏ.\nBlog dùng để khoe khăn và than trời lạnh.",
        'blog' => 'Cuộn len trên dốc', 'blast' => ['Mười hai độ. Ai đặt khăn thì giờ là đúng lúc.', 'love', 'spoken'],
        'avatar' => ['#e9c4dc', '#f4d2b8', '#5a3826', '#4e8098', 'bun', false],
        'posts' => [
            ['Chiếc khăn đầu tiên cho người mới đan', 'thu-cong, da-lat', 'lang-man', 3, 117, [
                'Len to, kim sáu ly, bốn mươi mũi, chỉ đan mũi lên. Lỗi đâu để đó, đừng tháo ba lần như mình hồi đầu.',
                'Xong được một mét rưỡi là bạn đã có quà tặng.',
            ], ['#d9c2f0', '#ffe7ef', '#6f5b8f']],
            ['Sáng sớm đi chợ hoa', 'da-lat, nhat-ky', 'binh-yen', 15, 79, [
                'Cẩm tú cầu bó to bằng cái thau. Cô bán hoa cho thêm mấy cành salem vì mua mở hàng.',
            ], null],
        ],
    ],
    'sanco' => [
        'name' => 'Bùi Đức Mạnh', 'display' => 'Mạnh Sân Cỏ', 'location' => 'Nghệ An', 'theme' => 'bien',
        'tagline' => 'Đá bóng phủi chiều thứ Năm, viết tường thuật tối thứ Năm.',
        'about' => "Thủ môn bất đắc dĩ của đội xóm.\nTường thuật khách quan nhất có thể, trừ khi mình bắt hụt.",
        'blog' => 'Bản tin sân phủi', 'blast' => ['Đội mình thắng 3-2, mình chỉ thủng lưới hai quả!', 'happy', 'yell'],
        'avatar' => ['#8fd1a6', '#cf9972', '#17100b', '#2f5d9b', 'short', false],
        'posts' => [
            ['Trận thắng dưới mưa của đội xóm Bàu', 'the-thao, nhat-ky', 'hao-hung', 2, 74, [
                'Sân ngập nửa vòng cấm, bóng chạm nước là đứng. Hiệp một hòa không bàn vì chẳng ai chạy nổi.',
                'Phút cuối chú Tư bốn mươi bảy tuổi sút chân trái ghi bàn. Cả đội khiêng chú đi một vòng.',
            ], null],
            ['Khởi động thế nào để không chuột rút', 'the-thao, kinh-nghiem', 'binh-yen', 22, 45, [
                'Chạy nhẹ mười phút, xoay khớp, bật nhảy tại chỗ rồi mới đụng bóng. Uống nước từ trước trận.',
            ], null],
        ],
    ],
    'guitarmoc' => [
        'name' => 'Đặng Khánh Vy', 'display' => 'Vy Guitar Mộc', 'location' => 'Quy Nhơn', 'theme' => 'hoang-hon',
        'tagline' => 'Đàn chưa hay nhưng hát rất nhiệt tình.',
        'about' => "Sinh viên năm cuối, tối nào cũng ra biển tập đàn.\nGhi lại tiến bộ để lúc nản còn đọc lại.",
        'blog' => 'Hợp âm bên biển', 'blast' => ['Cuối cùng cũng bấm được hợp âm Fa!', 'music', 'yell'],
        'avatar' => ['#ffb08a', '#e6ad86', '#3b2016', '#2a9d8f', 'long', false],
        'posts' => [
            ['Một trăm ngày tập hợp âm chặn', 'am-nhac, nhat-ky', 'vui-ve', 4, 92, [
                'Tuần đầu ngón trỏ đau tới mức không cầm nổi đũa. Tuần thứ sáu bắt đầu nghe ra tiếng.',
                'Bí quyết của mình: tập năm phút mỗi lần, nhiều lần trong ngày, và cắt móng tay.',
            ], ['#ff9a76', '#ffe0a3', '#2d4f7c']],
            ['Đêm hát ở bờ kè', 'am-nhac, bien', 'lang-man', 13, 70, [
                'Hôm đó có hai bác đi bộ dừng lại hát cùng. Gió to, hợp âm bay mất, giọng thì còn.',
            ], null],
        ],
    ],
    'ongnoi' => [
        'name' => 'Nguyễn Văn Phúc', 'display' => 'Ông Giáo Phúc', 'location' => 'Nam Định', 'theme' => 'co-trang-thuy-mac',
        'tagline' => 'Về hưu rồi, học viết blog cho cháu đọc.',
        'about' => "Ba mươi năm dạy toán.\nGõ chậm, nhưng chuyện kể thì nhiều.",
        'blog' => 'Chuyện kể cuối chiều', 'blast' => ['Cháu nội dạy ông cách đăng ảnh. Học ba lần mới được.', 'smile', 'spoken'],
        'avatar' => ['#d8c9a3', '#d7a885', '#b9b9b9', '#6d6a75', 'short', true],
        'posts' => [
            ['Lớp học thời đèn dầu', 'hoai-niem, nhat-ky', 'hoai-niem', 6, 143, [
                'Mỗi tối hai chục đứa ngồi quanh ba ngọn đèn. Đứa nào ngồi xa phải đọc bằng trí nhớ.',
                'Nhiều em sau này thành đạt. Có em chỉ ở lại làng cày ruộng, Tết nào cũng đến thăm. Tôi quý như nhau.',
            ], null],
            ['Mẹo tính nhẩm tôi vẫn dạy cháu', 'hoc-tap, kinh-nghiem', 'vui-ve', 16, 61, [
                'Nhân một số có hai chữ số với mười một: cộng hai chữ số rồi đặt vào giữa. Quá chín thì nhớ một.',
                'Dạy trẻ thì để cháu tự tìm ra vì sao. Biết lý do mới nhớ lâu.',
            ], null],
        ],
    ],
];
