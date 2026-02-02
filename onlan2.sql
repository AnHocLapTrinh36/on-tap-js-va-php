-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 20, 2025 lúc 06:29 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `onlan2`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(3, ' Bảo tàng, di tích lịch sử '),
(5, 'Địa điểm ven sông'),
(6, 'Công trình giao thông');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `gioithieu`
--

CREATE TABLE `gioithieu` (
  `gioiThieu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `gioithieu`
--

INSERT INTO `gioithieu` (`gioiThieu`) VALUES
('Sông Sài Gòn, con sông thành phố tôi. <br>\r\nVới chiều dài hơn 80km quanh co trên địa bàn Thành Phố Hồ Chí Minh, dòng chảy sông Sài Gòn qua 3 phân đoạn với những sắc màu và tính chất rất rõ nét mang đậm tính bản địa rất cần được giữ gìn và phát huy. Các dự án quy hoạch đã định hình rõ nét từng phân đoạn dựa theo tính tự nhiên của dòng chảy và địa hình hai bên bờ.<br>\r\nPhân đoạn 1: Từ Tây Ninh đến Phú Long nối Quận 12 (TP.HCM) với tỉnh Bình Dương.<br>\r\nPhân đoạn 2: Từ cầu Phú Long về đến cầu Bình Triệu.<br>\r\nPhân đoạn 3: Từ cầu Bình Triệu đến Trạm mũi đèn đỏ ngã ba sông Đồng Nai.<br>\r\nThành Phố Hồ Chí Minh đang và sẽ tập trung thiết lập các đồ án quy hoạch trung tâm với chất lượng cao nhất qua các cuộc thi quy hoạch quốc tế, đầu tư xây dựng cơ sở hạ tầng đồng bộ với các tuyến giao thông kết nối hai bên bờ sông các tuyến giao thông công cộng hiện đại, các công trình cảnh quan lớn. Cải tạo công viên ven sông Bạch Đằng, quảng trường Thủ Thiêm, công viên hồ trung tâm Thủ Thiêm, công viên ven sông Khánh Hội, … nhằm tạo lập trung tâm đô thị hiện đại, gắn kết hài hòa với cảnh quan sông nước, gắn kết các công trình di sản đô thị đặc biệt trong khu vực trung tâm thành phố.\r\n');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `demo` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `lyke` int(11) DEFAULT 0,
  `vievv` int(11) DEFAULT 0,
  `category_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `images` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `posts`
--

INSERT INTO `posts` (`id`, `demo`, `title`, `content`, `lyke`, `vievv`, `category_id`, `created_at`, `images`, `slug`) VALUES
(3, ' Năm 1868, chính quyền Pháp bắt đầu cho thiết kế và xây dựng tại trung tâm thành phố Sài Gòn một Dinh test1', 'Dinh độc lập ', '                                              \"Năm 1868, chính quyền Pháp bắt đầu cho thiết kế và xây dựng tại trung tâm thành phố Sài Gòn một Dinh thự làm nơi ở cho Thống đốc Nam kỳ, khi xây xong có tên gọi là Dinh Norodom.\nCông trình do viên thống đốc Pháp tại miền Nam Việt Nam là La Grandière đặt viên đá đầu tiên khởi công xây dựng ngày 23/02/1868 và hoàn tất vào năm 1871. Từ 1887 - 1945, nhiều đời toàn quyền Pháp đã sử dụng dinh thự này làm nơi ở và làm việc trong suốt thời kỳ xâm lược Ðông Dương.\nNgày 09/3/1945, phát xít Nhật đảo chính Pháp, độc chiếm Ðông Dương, Dinh Norodom là nơi làm việc của chính quyền Nhật ở Việt Nam.\nTháng 9/1945, Nhật thất bại trong chiến tranh thế giới thứ II, Pháp trở lại chiếm Nam Bộ, Dinh Norodom là trụ sở làm việc của bộ máy chiến tranh xâm lược của Pháp ở Việt Nam.\nNgày 07/9/1954, Dinh Norodom được bàn giao giữa đại diện chính phủ Pháp, Ðại tướng Paul Ely với đại diện chính quyền Sài Gòn là Thủ tướng Ngô Ðình Diệm. Ngô Ðình Diệm đã quyết định đổi tên Dinh thành Dinh Ðộc Lập. \nNgày 27/02/1962, phe đảo chính đã cử hai viên phi công quân đội Sài Gòn lái 2 máy bay AD6 ném bom làm sập toàn bộ phần chính cánh trái của Dinh. Do không thể khôi phục lại, Ngô Ðình Diệm đã cho san bằng và xây một dinh thự mới ngay trên nền đất cũ theo đồ án thiết kế của Kiến trúc sư Ngô Viết Thụ. Ngô Ðình Diệm quyết định khởi công xây dựng Dinh ngày 01/7/1962. \nTrong Chiến dịch Hồ Chí Minh lịch sử, vào lúc 10h45 ngày 30/4/1975, xe tăng mang số hiệu 843 của Quân Giải phóng thuộc Ðại đội 4, Tiểu đoàn 1, Lữ đoàn xe tăng 203, Quân đoàn 2 dẫn đầu đội hình đã húc nghiêng cổng phụ của Dinh Ðộc Lập, tiếp đó xe tăng mang số hiệu 390 đã húc tung cổng chính tiến thẳng vào Dinh. 11h30’ cùng ngày, Trung úy Bùi Quang Thận - Ðại đội trưởng chỉ huy xe tăng 843 đã hạ lá cờ 3 sọc xuống, kéo lá cờ Mặt trận Dân tộc giải phóng miền Nam Việt Nam lên. Cờ phấp phới tung bay trên nóc Dinh, kết thúc 30 năm chiến tranh gian khổ và anh dũng của dân tộc Việt Nam. Tinh thần và ý chí của nhân dân Việt Nam là độc lập dân tộc và thống nhất đất nước đã toàn thắng.\nNgày nay, Dinh Ðộc Lập là di tích quốc gia đặc biệt được đông đảo du khách trong nước và nước ngoài đến tham quan và là nơi hội họp, tiếp khách của các cấp lãnh đạo trung ương cũng như của thành phố.\"\n                                          ', 0, 7, 3, '2025-08-28 00:36:42', '17563162022.png', 'Dinh-doc-lap'),
(13, ' Điện Ngọc Hoàng (Chùa Phước Hải) tọa lạc tại số 73 đường Mai Thị Lựu, phường Đa Kao, Quận 1, là một ', 'Điện Ngọc Hoảng', '                            \"Điện Ngọc Hoàng (Chùa Phước Hải) tọa lạc tại số 73 đường Mai Thị Lựu, phường Đa Kao, Quận 1, là một trong những ngôi chùa cổ nổi tiếng của Sài Gòn xưa. Nơi đây được Bộ Văn hóa xếp hạng là di tích kiến trúc nghệ thuật quốc gia theo Quyết định số 2754QĐ/BT ngày 15 tháng 10 năm 1994.\r\n        Là một trong những ngôi chùa cổ nổi tiếng của Sài Gòn xưa, chùa Phước Hải có nhiều tên gọi khác nhau: người Pháp gọi là chùa Đa Kao hoặc Empereur de Jade, người Việt gọi là chùa Ngọc Hoàng, người Hoa gọi là Ngọc Hoàng Điện. Năm 1982, chùa đổi tên là chùa Phước Hải. Theo nhận xét của một học giả Pháp thì đây là “một ngôi chùa đẹp nhất ở Nam phần và thú vị nhất do các tư liệu lý thú đã mang lại về tôn giáo của người Hoa ở Đông Dương”.\r\n        Chùa Phước Hải do sư tổ Lưu Minh, người Hoa từ Trung Quốc sang xây dựng vào năm Nhâm Thìn (1892), đến năm Canh Tý (1900) chùa được xây dựng xong và khánh thành vào năm 1906. \r\n        Chùa Phước Hải gồm “Ngọc Hoàng cung Thủy nguyệt cung” bên phải và “Ngọc Hư cung” bên trái. Vị thần tối cao được thờ phụng là Ngọc Hoàng Thượng Đế. Ngoài ra, trong chùa còn thờ Phật, Bồ Tát và các vị Thần. Phía dưới điện thờ Ngọc Hoàng đặt 7 bài vị. Bài vị lớn nhất đặt ở giữa ghi hàng chữ “Ngọc Hoàng đại thiên chuyên cung cao Thượng Đế”. Các bài vị khác ghi tên một số các vị thần như Nam Tào, Bắc Đẩu, Hoa Đà Tiên Sư, Tề Thiên Đại Thánh, Quan Thánh Đế Quân, Thần Nhật, Nguyệt. Gian phía trái, từ cổng chính bước vào, thờ Bà Mẹ Sanh, mẹ Đậu (Kim Huê Nương Nương) và 12 Mụ bà. Đặc biệt, chùa còn thờ “Viên đá bản xứ” tượng trưng “Ông Tà” (Neak Tà) của người Khmer ở trong ngôi miếu cổ bên hông chùa.\r\n        Trong thời kỳ kháng chiến chống đế quốc Mỹ, chùa còn là một cơ sở cách mạng do Hòa thượng Thích Vĩnh Khương tổ chức nuôi giấu cán bộ chiến sĩ từ chiến khu vào thành phố.\r\n        Điện Ngọc Hoàng có sự ảnh hưởng nhất định trong đời sống tinh thần của cả người Việt và người Hoa. Du khách đến viếng chùa không chỉ là những người ở quanh vùng, mà cả người miền Đông Nam Bộ và miền Tây Nam Bộ cũng đến chùa chiêm bái và tế lễ.\"\r\n                ', 1, 4, 3, '2025-08-28 16:11:26', '1756372286Dien Ngoc Hoang 2.jpg', 'dien-ngoc-hoang'),
(14, ' Miếu Thiên Hậu được khởi dựng năm 1887, là một trong những nơi thờ tự lâu đời nhất của người Hoa tại', 'Miếu Thiên Hậu', '                                            \"Miếu Thiên Hậu được khởi dựng năm 1887, là một trong những nơi thờ tự lâu đời nhất của người Hoa tại thành phố Hồ Chí Minh. Miếu Thiên Hậu được Bộ Văn hóa - Thông tin xếp hạng là di tích kiến trúc nghệ thuật quốc gia theo Quyết định số 722/QĐ-BVHTT ngày 25 tháng  4 năm 1998.\r\nNăm 1920 miếu bị cháy. Năm 1922, miếu được Ban Trị sự Quảng Đông - Sài Gòn xây dựng lại. Trước đây, miếu Thiên Hậu có Quảng Triệu hội quán, đối diện miếu là chợ Cầu Ông Lãnh nên còn gọi là “Chùa Bà cầu Ông Lãnh”.\r\nMặt bằng tổng thể của miếu được chia thành 3 trục: trục chính ở giữa và hai trục phụ hai bên. Ba trục kết hợp với nhau tạo thành hình chữ “khẩu” hoặc chữ “quốc” (chữ Hán). Các thành phần kiến trúc trên trục chính gồm: hàng hiên, sân thiên tỉnh, nhà niệm, tiền điện, trung điện, chính điện. Hai trục phụ bố trí đối xứng qua trục chính; nửa trước hai trục phụ làm trường học, nửa sau để thờ cúng; phần giữa được đúc thêm một tầng lầu vào năm 1972 dùng làm văn phòng của Ban quản lý miếu.\r\nTrên mái trục chính được trang trí nhiều tượng gốm. Mặt dựng đầu hồi của trục chính và trục phụ đều có go bờ chỉ uốn lượn hình sóng biển. Kiểu mái ngói xanh theo lối âm dương tiểu đại hay ống ngõa, cuối mái có đường diềm tráng men xanh, trang trí tượng gốm trên đỉnh và mặt dựng đầu hồ. Bộ khung chịu lực của miếu bằng gỗ, được dựng theo kiểu chồng rường- đấu củng. Các thanh chống đứng trong bộ vì kèo được chạm khắc hoa văn. Toàn bộ công trình có 14 hàng cột, chân cột bằng đá chạm khắc kiểu chân vuông, bát giác, hoa sen.\r\nTrong di tích miếu Thiên Hậu có nhiều hiện vật có giá trị, nổi bật nhất là 3 bộ lư (một bằng thiếc pha chì, đặt ở trung điện, trên bàn thờ Ngọc Hoàng; một bằng chì, đặt ở chính điện, trên bàn thờ Long Mẫu Nương Nương; một bằng đá trắng vân màu nâu, đặt ở chính điện, trên bàn thờ bà Thiên Hậu) và các bức tượng bằng giấy bồi (tượng bà Thiên Hậu, tượng bà Kim Hoa, tượng Long Mẫu và các tượng cô hầu).\"\r\n', 0, 4, 3, '2025-08-28 16:13:06', '1756372386Mieu Thien Hau 5.jpg', 'mieu-thien-hau'),
(15, ' Bảo tàng Lịch sử TP. Hồ Chí Minh, trước đây là Bảo tàng Blanchard de la Brosse thành lập năm 1929 và', 'Bảo tàng lịch sử thành phố Hồ Chí Minh', '                                            \"Bảo tàng Lịch sử TP. Hồ Chí Minh, trước đây là Bảo tàng Blanchard de la Brosse thành lập năm 1929 và là bảo tàng đầu tiên ở miền Nam.\r\nTừ năm 1956, Bảo tàng mang tên “Viện Bảo tàng Quốc gia Việt Nam” tại Sài Gòn, nơi trưng bày về mỹ thuật cổ một số nước Châu Á.\r\nNgày 23/8/1979, bảo tàng chính thức đổi tên là Bảo tàng Lịch sử Thành phố Hồ Chí Minh theo Quyết định số 235/QĐ-UB của Ủy ban Nhân dân Thành phố.\r\nNăm 2012, tòa nhà Bảo tàng được công nhận là Di tích kiến trúc nghệ thuật cấp Quốc gia.\r\nHiện nay, Bảo tàng sở hữu hơn 40.000 hiện vật với nhiều sưu tập độc đáo, quý giá có nguồn gốc từ nhiều quốc gia, dân tộc; chất liệu, loại hình vô cùng đa dạng. Các bộ sưu tập giới thiệu về lịch sử, văn hóa Việt Nam từ thời nguyên thủy đến năm 1945 và giới thiệu về những nét văn hóa độc đáo ở các tỉnh phía Nam và một số nước châu Á.\r\nTrên khuôn viên rộng 6.057m2, quần thể kiến trúc Bảo tàng gồm 2 tòa nhà: Tòa nhà trước xây năm 1927 và tòa nhà sau xây năm 1970.\r\nTòa nhà trước mang nét kiến trúc cổ kính, mang phong cách Đông Dương, có chiều dài 70m, rộng 30m, tổng diện tích sử dụng là 2.100m2. Mặt bằng tổng thể gồm khối tháp bát giác ở giữa làm điểm nhấn và cũng là trục đối xứng cho hai dãy nhà hai bên. Các hoa văn trang trí kiến trúc bảo tàng tuy được làm bằng nhiều chất liệu khác nhau (gỗ, sắt, xi măng) nhưng đều phổ biến và tương đồng với nhiều công trình kiến trúc cổ đương thời. Mỗi chi tiết có ý nghĩa khác nhau nhưng tất cả đều mang ý tốt lành, đã cho thấy sự giao lưu văn hóa Việt - Pháp, góp phần làm cho công trình kiến trúc bảo tàng mang nét Á Đông nhưng cũng rất Tây phương.\r\nTòa nhà sau được xây hình chữ U, nối tiếp vào tòa nhà trước, có diện tích 1.000m2, được thiết kế hài hòa và xử lý cảnh quan phù hợp với kiến trúc cổ của tòa nhà trước. \r\nNhìn chung, kiến trúc của công trình có những thiết kế phù hợp với công năng của một bảo tàng như: Nền cao, tường xây dày để chống ẩm và chịu lực tốt; trần cao có cửa sổ sát mái để tận dụng ánh sáng tự nhiên chiếu sáng cho các gian phòng...\r\n\"\r\n', 0, 0, 3, '2025-08-28 16:14:21', '1756372461Bao tang lich su tphcm 3.jpg', 'bao-tang-lich-su-Ho-Chi-Minh'),
(16, ' Sau Đồng khởi, đến năm 1967 phong trào đào địa đạo ở Củ Chi từng bước được cải tiến và phát triển mạ', 'Địa đạo Bến Đình', '                                            \"Sau Đồng khởi, đến năm 1967 phong trào đào địa đạo ở Củ Chi từng bước được cải tiến và phát triển mạnh mẽ trên phạm vi toàn huyện, đặc biệt là ở 6 xã phía Bắc. Riêng xã Nhuận Đức có hệ thống địa đạo liên hoàn 4 ấp: Ấp Bàu Trăn, ấp Xóm Bưng, ấp Bà Thiên, ấp Bến Đình.\r\nDo Bến Đình có địa thế rất thuận lợi, có khu rừng trích trải dài trên 100 ha, dáng đất cao ráo, rắn chắc, khó bị sụp lỡ lại nằm cặp sông Sài Gòn, trường hợp địch hành quân càn quét, ta có thể cơ động về phía sông rút lui an toàn. Vì vậy, Huyện ủy Củ Chi chọn Bến Đình làm căn cứ cơ bản để lãnh đạo, chỉ đạo quân và dân Củ Chi trong cuộc chiến khốc liệt với quân Mỹ từ 1968 đến 1975.\r\n\r\nĐịa đạo Bến Đình: tổng diện tích 67.086,2m2, gồm các địa đạo, cụm công trình: hội trường chiếu phim; hầm bí mật (nắp hầm); hầm chông; ụ chiến đấu cá nhân; chiến hào; lối lên xuống địa đạo (miệng tròn); khu tái hiện quan cảnh nghỉ ngơi của du kích; lỗ thông hơi (ụ mối); xe tăng M41; nhà trưng bày vũ khí tự tạo của du kích; xưởng công binh; nhà tái hiện làng nghề truyền thống (làm bánh tráng, nấu rượu, xây lúa gạo…); khu tái hiện quang cảnh đào địa đạo; miệng giếng thí; hầm may quân trang; nhà làm dép râu; hố bom B52; hầm bảo vệ; hầm ở và làm việc của Bí thư Huyện ủy; hầm hội trường; bếp Hoàng Cầm; hầm ăn; ụ chứa khói và lỗ thoát khói; lối lên xuống địa đạo; lỗ thông hơi; hầm y tế; hố bom B52\"\r\n', 0, 0, 5, '2025-08-28 16:16:32', '1756372592dia-dao-ben-dinh-2.jpg', 'dia-dao-ben-dinh'),
(17, ' Địa đạo Củ Chi là hệ thống đường hầm phòng thủ trong lòng đất do dân quân huyện Củ Chi, Tp. Hồ Chí M', 'Địa đạo Củ Chi', '                                            \"Địa đạo Củ Chi là hệ thống đường hầm phòng thủ trong lòng đất do dân quân huyện Củ Chi, Tp. Hồ Chí Minh đào trong vòng 22 năm từ năm 1946 - 1968 bằng các dụng cụ thô sơ nhưng có thiết kế thành hệ thống khoa học, góp phần vào thắng lợi của công cuộc kháng chiến chống Mỹ.\r\nNằm cách trung tâm Thành phố Hồ Chí Minh khoảng 70 km về hướng Tây Bắc, Địa đạo Củ Chi là nơi thu nhỏ trận đồ biến hóa và sáng tạo của quân và dân Củ Chi trong cuộc kháng chiến lâu dài, ác liệt suốt 30 năm chống kẻ thù xâm lược, giành độc lập, tự do cho Tổ quốc.\r\nCấu trúc địa đạo\r\nHệ thống địa đạo chạy ngoắt ngoéo trong lòng đất, từ đường “xương sống” (đường chính) tỏa ra vô số nhánh dài ngắn, ăn thông với nhau, hoặc độc lập chấm dứt tùy theo địa hình. Có nhiều nhánh trổ ra sông Sài Gòn, để khi bị tình thế nguy kịch, có thể vượt qua sông sang vùng căn cứ Bến Cát (Bình Dương).\r\nĐây là một kỳ quan đánh giặc độc đáo có một không hai với khoảng 250 km đường hầm tỏa rộng như mạng nhện trong lòng đất, có các công trình liên hoàn với địa đạo như: Chiến hào, ụ, ổ chiến đấu, hầm ăn, ngủ, hội họp, sinh hoạt, quân y, kho cất dấu lương thực, giếng nước, bếp Hoàng Cầm …\r\nĐịa đạo ra đời mang một ý nghĩa quan trọng đặc biệt trong hoạt động chiến đấu, công tác đối với cán bộ, chiến sĩ và đồng bào vùng ven Sài Gòn - Chợ Lớn - Gia Định. Địa đạo Củ Chi đã góp phần xứng đáng vào công cuộc kháng chiến, thực hiện nhiều trận đánh lớn như Tết Mậu Thân 1968, đại thắng mùa xuân năm 1975 thống nhất đất nước…\r\n\r\nVới giá trị và tầm vóc chiến công được đúc kết bằng xương máu, công sức của hàng vạn chiến sĩ, đồng bào, khu căn cứ địa đạo Củ Chi đã được Bộ Văn hóa công nhận là Di tích Lịch sử Văn hóa quốc gia.\"\r\n', 0, 0, 5, '2025-08-28 16:17:32', '1756372652DDCC4.jpg', 'dia-dao-cu-chi'),
(18, ' \"ngày 18/4/2019 Nghĩa trang liệt sỹ huyện Hóc Môn đã được khởi công tại xã Đông Thạnh, huyện Hóc Môn \"', 'Nghĩa trang liệt sĩ huyên Hooc Môn', '                                            \"ngày 18/4/2019 Nghĩa trang liệt sỹ huyện Hóc Môn đã được khởi công tại xã Đông Thạnh, huyện Hóc Môn\r\n Nghĩa trang liệt sỹ huyện Hóc Môn được thiết kế với quy mô, công suất 750 mộ và khu đất dự trữ , tổng mức đầu tư khoảng 61 tỷ đồng từ nguồn ngân sách thành phố tập trung. Việc xây dựng Nghĩa trang liệt sỹ huyện Hóc Môn với ý nghĩa nhằm nhớ ơn các đồng bào chiến sỹ đã hy sinh trong suốt quá trình của 02 cuộc kháng chiến gian khổ ở quê hương anh dũng nói riêng và cả nước nói chung. Đồng thời đây cũng là địa điểm giáo dục truyền thống tinh thần bất khuất của dân tộc cho các thế hệ trẻ và tương lai của đất nước\r\n\"\r\n', 0, 0, 5, '2025-08-28 16:19:27', '1756372767NTLS HM 2.jpg', 'nghia-trang-liet-si'),
(19, ' Phát huy truyền thống vẻ vang của chiến khu xưa và nhằm đáp ứng nguyện vọng của của các tầng lớp Nhâ', 'Nhà truyền thống khu An Phú Đông', '                                            \"Phát huy truyền thống vẻ vang của chiến khu xưa và nhằm đáp ứng nguyện vọng của của các tầng lớp Nhân dân, cũng như tâm nguyện của các đồng chí lão thành cách mạng, Đảng bộ Quận 12 đã quyết định xây dựng Nhà truyền thống chiến khu An Phú Đông tọa lạc tại số 474, Quốc lộ 1A, khu phố 3, phường An Phú Đông, Quận 12. Công trình này vừa là nơi lưu giữ những ký ức hào hùng của các thế hệ đi trước, cũng vừa là nơi để giáo dục truyền thống yêu nước, chủ nghĩa anh hùng cách mạng của dân tộc Việt Nam cho các thế hệ hôm nay và mai sau. Công trình này được xem là một trong những công trình trọng điểm của Đại hội Đảng bộ Quận 12, nhiệm kỳ II (2001 - 2005). Công trình có tổng diện tích 2,5 ha với tổng kinh phí đầu tư 15 tỷ đồng, được khánh thành vào năm 2006. Với lối kiến trúc độc đáo, nhiều mảng xanh, xây dựng theo kiến trúc hình “Quy” (Rùa) - một trong tứ linh, với đầu rùa là Văn Bia. Hình ảnh thần Kim Quy trong truyền thuyết là biểu hiện cho sự trường tồn, bất diệt\r\n\r\nBên trong Nhà truyền thống Chiến khu An Phú Đông là phòng trưng bày được bố trí với bố cục gồm 3 phần chính gồm “Hào hùng truyền thống Chiến khu An Phú Đông”, “Nghĩa tình An Phú Đông”, “An Phú Đông ngày nay” cùng nhiều hiện vật trưng bày được phục chế, đạn thần công… giúp tái hiện lại quá trình sống và chiến đấu của bộ đội địa phương và dân quân du kích trong chiến trường xưa.\r\n\"\r\n', 0, 0, 5, '2025-08-28 16:20:24', '1756372824NNT3.jpg', 'nha-truyen-thong'),
(20, ' Cầu nằm cuối tỉnh lộ 15, cầu Bến Súc, bắc qua sông Sài Gòn, nối liền TP HCM (xã Phú Mỹ Hưng, huyện C', 'cầu Bến Súc', '                          \"Cầu nằm cuối tỉnh lộ 15, cầu Bến Súc, bắc qua sông Sài Gòn, nối liền TP HCM (xã Phú Mỹ Hưng, huyện Củ Chi) và tỉnh Bình Dương (xã Thanh Tuyền, huyện Dầu Tiếng), đang khẩn trương hoàn thành các công đoạn cuối. Theo dự kiến, cầu sẽ khánh thành vào cuối tháng 4 này.\r\nCầu Bến Súc dài 262 m, rộng 10 m; do Công ty Cầu 12, Tổng Công ty Xây dựng Công trình Giao thông 1 thi công trong thời gian 12 tháng, có tải trọng khoảng 30 tấn, với tổng kinh phí 20,4 tỷ đồng. \r\nCông trình do Bộ Giao thông Vận tải, TP HCM và tỉnh Bình Dương hợp tác đầu tư xây dựng. Khi cầu được đưa vào sử dụng, hành trình từ TP HCM đi các tỉnh Bình Dương, Tây Ninh sẽ được rút ngắn hơn 10 km.\r\n\"\r\n                  ', 0, 0, 6, '2025-08-28 16:22:09', '1756372929Cau Ben Suc-01.png', 'cau-ben-suc'),
(21, ' Cầu Phú Cường là một cây cầu bắc qua sông Sài Gòn, nối huyện Củ Chi, Thành phố Hồ Chí Minh và thành ', 'cầu Phú Cường', '                              \"Cầu Phú Cường là một cây cầu bắc qua sông Sài Gòn, nối huyện Củ Chi, Thành phố Hồ Chí Minh và thành phố Thủ Dầu Một, tỉnh Bình Dương, Việt Nam. \r\nCầu kết nối tỉnh lộ 8 (thuộc xã Bình Mỹ, huyện Củ Chi) với đường Huỳnh Văn Cù (thuộc các phường Phú Cường và Chánh Mỹ, thành phố Thủ Dầu Một).\r\nCầu Phú Cường được xây dựng lần đầu vào cuối những năm 1960. Vào tháng 11 năm 2004, cầu được khởi công xây mới với chiều dài 446 m, rộng 14 m. Theo đó, cầu Phú Cường cũ được tháo dỡ và một bến phà tạm được lập ra để kết nối giao thông hai bờ sông Sài Gòn trong thời gian thi công cầu mới. Cầu Phú Cường mới chính thức thông xe vào tháng 7 năm 2007.\r\n\"\r\n              ', 0, 0, 6, '2025-08-28 16:22:57', '1756372977Cau Phu Cuong-01.png', 'cau-phu-cuong'),
(22, ' Cầu Phú Long là một cây cầu bắc qua sông Sài Gòn, nối Quận 12, Thành phố Hồ Chí Minh và thành phố Th', 'cầu Phú Long', '                                            \"Cầu Phú Long là một cây cầu bắc qua sông Sài Gòn, nối Quận 12, Thành phố Hồ Chí Minh và thành phố Thuận An, tỉnh Bình Dương, Việt Nam.\r\nCầu nằm cách vị trí cầu sắt Phú Long cũ khoảng 1 km về phía hạ lưu, kết nối đường Hà Huy Giáp (thuộc phường Thạnh Lộc, Quận 12) và quốc lộ 13 (đoạn qua phường Lái Thiêu, thành phố Thuận An).\r\nCầu Phú Long và đường dẫn có tổng chiều dài 1.474 m. Trong đó, phần cầu chính dài 595 m, rộng 26 m với bốn làn xe cơ giới và hai làn xe hỗn hợp.\r\nCông trình có tổng vốn đầu tư là 898 tỷ đồng, trong đó nguồn vốn ngân sách TP.HCM là 688 tỷ đồng và Bình Dương là 210 tỷ đồng. Cầu được khởi công vào tháng 11 năm 2008 và thông xe vào ngày 1 tháng 2 năm 2012.\r\nCầu Phú Long cũ (còn được gọi là cầu sắt Phú Long hay cầu sắt Lái Thiêu) được người Pháp xây dựng vào năm 1913, là cầu đường sắt thuộc tuyến Sài Gòn - Lộc Ninh dài 141 km. Cầu có dạng dàn thép Eiffel và dàn vòm thép với chiều dài 251,7m, có 5 trụ và 6 nhịp. Trong chiến tranh, cầu từng bị đánh sập hai lần, sau đó được phục hồi lại.\r\nCầu nằm cách cầu Phú Long hiện nay khoảng 1 km về phía thượng lưu, nối đường Hà Huy Giáp (Quận 12) với đường 3/2 (thành phố Thuận An).\r\nSau hơn 100 năm hoạt động, cầu đã xuống cấp, không đảm bảo an toàn giao thông nên đã được Sở Giao thông vận tải TP HCM cho tháo dỡ từ ngày 20 tháng 4 năm 2019.\r\n\"\r\n', 0, 0, 6, '2025-08-28 16:23:45', '1756373025Cau Phu Long-01.png', 'cau-phu-long'),
(23, ' Cầu Bình Phước là một trong những cây cầu bắc qua sông Sài Gòn. Cầu nằm trên Quốc lộ 1, giáp ranh gi', 'Cầu Bình Phước', '                                            \"Cầu Bình Phước là một trong những cây cầu bắc qua sông Sài Gòn. Cầu nằm trên Quốc lộ 1, giáp ranh giữa Quận 12 và thành phố Thủ Đức.\r\nCầu có chiều dài 483 m, rộng 7 m gồm 11 nhịp với kinh phí đầu tư 104 tỷ đồng. Công ty xây dựng công trình giao thông 61 đã trải bê-tông nhựa cho cầu và cầu đã thông xe kỹ thuật vào ngày 26 tháng 4 năm 2003. Cầu Bình Phước thuộc Dự án đường xuyên Á, cầu có thiết kế cho 4 làn xe ô tô và 2 làn xe thô sơ, tải trọng 30 tấn. Hiện nay đã có cầu Bình Phước 2 nằm song song với cầu Bình Phước cũ, tải trọng từ 25 - 30 tấn.\r\n\"\r\n', 0, 0, 6, '2025-08-28 16:24:37', '1756373077Cau Binh Phuoc-01.png', 'cau-binh-phuoc');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `remember_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `remember_token`) VALUES
(1, 'admin', 'pna@gmail.com', '$2y$10$nmjSw8IT5ERxR7xDYXBl9.jUGWXslGM5S8Oy9icmZPhBc.N/qLNMi', '478121fe7bf00724c8a02d10d0a2695738a8f74684b1f5d4c7a85ac7fc2f47d1');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
