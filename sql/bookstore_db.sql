-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 19, 2026 lúc 06:50 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `bookstore_db`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1: Visible, 0: Hidden',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `books`
--

INSERT INTO `books` (`id`, `category_id`, `title`, `author`, `price`, `stock`, `image`, `description`, `status`, `created_at`) VALUES
(1, 3, 'Đắc Nhân Tâm', 'Dale Carnegie', 86000.00, 46, 'book_69f59eed30ba4.jpg', 'Đắc nhân tâm là quyển sách nổi tiếng nhất, bán chạy nhất và có tầm ảnh hưởng nhất của mọi thời đại. Tác phẩm đã được chuyển ngữ sang hầu hết các thứ tiếng trên thế giới.', 1, '2026-05-01 21:34:36'),
(2, 1, 'Nhà Giả Kim', 'Paulo Coelho', 69000.00, 21, 'book_69f55a2eb8bd6.jpg', 'Tất cả những trải nghiệm trong chuyến phiêu du theo đuổi vận mệnh của mình đã giúp Santiago thấu hiểu được ý nghĩa sâu xa nhất của hạnh phúc, hòa hợp với vũ trụ.', 1, '2026-05-01 21:34:36'),
(3, 3, 'Tuổi Trẻ Đáng Giá Bao Nhiêu', 'Rosie Nguyễn', 75000.00, 39, 'book_69f59eadeba11.jpg', 'Cuốn sách dành cho những bạn trẻ đang tìm kiếm mục đích sống, muốn sống có ý nghĩa và khám phá bản thân.', 1, '2026-05-01 21:34:36'),
(4, 2, 'Nghĩ Giàu Làm Giàu', 'Napoleon Hill', 99000.00, 30, 'book_69f5a00aede48.jpg', 'Cuốn sách bất hủ về cách kiếm tiền, làm giàu và đạt thành công trong cuộc sống thông qua tư duy tích cực.', 1, '2026-05-01 21:34:36'),
(5, 2, 'Dám Nghĩ Lớn', 'David J. Schwartz', 109000.00, 25, 'book_69f56522f40bc.jpg', 'Dám nghĩ lớn giúp bạn vượt qua nỗi sợ hãi, xây dựng sự tự tin và đạt được những mục tiêu lớn trong cuộc sống.', 1, '2026-05-01 21:34:36'),
(6, 3, 'Café Cùng Tony', 'Tony Buổi Sáng', 72000.00, 44, 'book_69f5ddad8de4b.jpg', 'Tập hợp những bài viết truyền cảm hứng của Tony Buổi Sáng về cuộc sống, sự nghiệp và cách sống tích cực.', 1, '2026-05-01 21:34:36'),
(7, 1, 'Cây Cam Ngọt Của Tôi', 'José Mauro de Vasconcelos', 108000.00, 20, 'book_69f5d92a01e4a.jpg', 'Câu chuyện cảm động về cậu bé Zezé, một đứa trẻ nghèo nhưng giàu trí tưởng tượng, sống trong một gia đình đông con ở Brazil.', 1, '2026-05-01 21:34:36'),
(8, 4, 'Clean Code', 'Robert C. Martin', 399000.00, 13, 'book_69f5d6445e4ed.jpg', 'Cuốn sách kinh điển về nghệ thuật viết mã sạch, dễ đọc và bảo trì trong lập trình phần mềm.', 1, '2026-05-01 21:34:36'),
(9, 3, 'Atomic Habits', 'James Clear', 135000.00, 29, 'book_69f5d43f94750.jpg', 'Một phương pháp dễ dàng và đã được chứng minh để xây dựng thói quen tốt và phá bỏ thói quen xấu.', 1, '2026-05-01 21:34:36'),
(10, 8, 'Lịch Sử Loài Người', 'Yuval Noah Harari', 199000.00, 20, 'book_69f5d270f040c.jpg', 'Cuốn sách khám phá toàn bộ lịch sử loài người từ thuở sơ khai đến thời hiện đại.', 1, '2026-05-01 21:34:36'),
(11, 1, 'Cho Tôi Xin Một Vé Đi Tuổi Thơ', 'Nguyễn Nhật Ánh', 65000.00, 50, 'book_69f5d162ecd16.jpg', 'Tác phẩm đưa bạn quay về tuổi thơ hồn nhiên với những trò chơi và kỷ niệm đẹp đẽ.', 1, '2026-05-01 21:34:36'),
(12, 2, 'Chiến Lược Đại Dương Xanh', 'W. Chan Kim', 155000.00, 18, 'book_69f5cfca0e990.jpg', 'Chiến lược kinh doanh đột phá giúp tạo ra thị trường mới thay vì cạnh tranh trên thị trường đã bão hòa.', 1, '2026-05-01 21:34:36'),
(13, 4, 'JavaScript: The Good Parts', 'Douglas Crockford', 280000.00, 10, 'book_69f5ca42edfc7.jpg', 'Cuốn sách giúp bạn hiểu sâu về JavaScript, tập trung vào những phần tốt nhất của ngôn ngữ.', 1, '2026-05-01 21:34:36'),
(14, 5, 'Tư Duy Nhanh Và Chậm', 'Daniel Kahneman', 179000.00, 22, 'book_69f5be99b2d60.jpg', 'Khám phá hai hệ thống tư duy của con người và cách chúng ảnh hưởng đến quyết định hàng ngày.', 1, '2026-05-01 21:34:36'),
(15, 6, 'Hoàng Tử Bé', 'Antoine de Saint-Exupéry', 52000.00, 60, 'book_69f5ae067ea5c.jpg', 'Câu chuyện triết lý sâu sắc về tình bạn, tình yêu và ý nghĩa cuộc sống qua lời kể của Hoàng Tử Bé.', 1, '2026-05-01 21:34:36'),
(16, 7, 'English Grammar In Use', 'Raymond Murphy', 189000.00, 25, 'book_69f5ad06e7daf.jpg', 'Sách ngữ pháp tiếng Anh kinh điển, phù hợp cho người học ở trình độ trung cấp.', 1, '2026-05-01 21:34:36'),
(17, 8, 'Lịch Sử Việt Nam', 'Trần Bạch Đằng', 85000.00, 30, 'book_69f5ac2819122.png', 'Bộ sách giới thiệu lịch sử Việt Nam đầy đủ các thời kỳ kháng chiến', 1, '2026-05-01 21:34:36'),
(18, 2, 'Khởi Nghiệp Từ Con Số Không', 'Eric Ries', 145000.00, 20, 'book_69f5a75169978.png', 'Phương pháp khởi nghiệp hiện đại giúp giảm thiểu rủi ro và tối ưu hóa nguồn lực.', 1, '2026-05-01 21:34:36'),
(19, 3, 'Đọc Vị Bất Kỳ Ai', 'David J. Lieberman', 89000.00, 33, 'book_69f5a2e0d5d0b.jpg', 'Kỹ năng phân tích ngôn ngữ cơ thể và tâm lý để hiểu người khác trong giao tiếp.', 1, '2026-05-01 21:34:36'),
(21, 4, 'Lập Trình', 'Trần Đức Mạnh', 72500.00, 49, 'book_69f5a4ab68cef.jpg', 'Sách dành cho lập trình viên', 1, '2026-05-02 08:55:05'),
(22, 4, 'Lập trình cơ bản', 'Đức Mạnh', 200000.00, 11, 'book_69f953f1d7024.jpg', 'Học lập trình cơ bản', 1, '2026-05-05 09:20:33'),
(23, 7, 'Hack Não 1500 Từ Tiếng Anh', 'Nguyễn Văn Hiệp', 395000.00, 26, 'book_69fea10b85f22.jpg', 'Cuốn sách áp dụng phương pháp học từ vựng qua âm thanh tương tự và truyện chêm, giúp người học, đặc biệt là những người mất gốc, ghi nhớ nhanh chóng và áp dụng ngay 1500 từ vựng tiếng Anh cơ bản vào giao tiếp.', 1, '2026-05-09 09:47:11'),
(24, 7, 'Sách Tiếng Nhật - Giáo trình cơ bản', '3A Corporation', 120000.00, 25, 'book_69fea22a35100.jpg', 'Đây là cuốn giáo trình quốc dân dành cho người mới bắt đầu học tiếng Nhật. Sách cung cấp hệ thống từ vựng, giải thích ngữ pháp chi tiết bằng tiếng Việt, giúp người tự học dễ dàng nắm bắt kiến thức nền tảng (trình độ N5).', 1, '2026-05-09 09:55:38'),
(25, 7, 'Giáo Trình Hán Ngữ 1', 'Đại học Ngôn ngữ Bắc Kinh', 115000.00, 15, 'book_69fea33043655.jpg', 'Cuốn sách nhập môn kinh điển cho người học tiếng Trung. Cung cấp nền tảng phát âm Pinyin chuẩn xác, cách viết chữ Hán cơ bản và những mẫu câu giao tiếp thông dụng nhất trong đời sống hàng ngày.', 1, '2026-05-09 10:00:00'),
(26, 5, 'Tâm Lý Học Đám Đông', 'Gustave Le Bon', 110000.00, 20, 'book_69fea49853e61.jpg', 'Một công trình nghiên cứu xuất sắc về cách thức hoạt động của tâm trí con người khi ở trong một tập thể. Tác giả phân tích chi tiết việc một cá nhân có thể đánh mất đi sự tỉnh táo, lý trí độc lập và dễ dàng bị chi phối bởi cảm xúc chung của đám đông như thế nào.', 1, '2026-05-09 10:05:46'),
(27, 5, 'Đi Tìm Lẽ Sống', 'Viktor Frankl', 88000.00, 29, 'book_69fea52ac617a.jpg', 'Một trong những cuốn sách kinh điển nhất về tâm lý học. Tác giả, một bác sĩ tâm thần từng sống sót qua trại tập trung Đức Quốc xã, chia sẻ về sức mạnh của ý chí và tầm quan trọng của việc tìm ra mục đích sống để vượt qua những nghịch cảnh khủng khiếp nhất.', 1, '2026-05-09 10:08:26'),
(28, 5, 'Tâm Lý Học Thành Công', 'Carol S. Dweck', 149000.00, 15, 'book_69fea672ebcb3.jpg', 'Cuốn sách giới thiệu khái niệm về \"Tư duy cố định\" (Fixed Mindset) và \"Tư duy phát triển\" (Growth Mindset). Tác giả giải thích tại sao khả năng và tài năng không chỉ là yếu tố quyết định thành công, mà chính cách chúng ta đối mặt với thử thách mới là chìa khóa thực sự.', 1, '2026-05-09 10:13:54'),
(29, 8, 'Những Tù Nhân Của Địa Lý', 'Tim Marshall', 185000.00, 28, 'book_69fea77b42322.jpg', 'Cuốn sách giải thích tầm quan trọng của các đặc điểm địa lý (núi, sông, biển) đối với vận mệnh của các quốc gia. Bạn sẽ hiểu tại sao địa lý lại là yếu tố quyết định đến chính trị, quân sự và kinh tế toàn cầu qua từng thời kỳ lịch sử.', 1, '2026-05-09 10:18:19'),
(30, 8, 'Địa Lý Thế Giới', 'Nhiều tác giả (NXB Giáo Dục)', 95000.00, 18, 'book_69fea815a83fd.jpg', 'Cuốn cẩm nang trực quan cung cấp các bản đồ chi tiết về địa hình, khí hậu, dân cư và kinh tế của các châu lục. Đây là tài liệu hỗ trợ đắc lực cho việc tra cứu thông tin địa lý và hiểu rõ hơn về sự phân bổ các quốc gia trên thế giới.', 1, '2026-05-09 10:20:53'),
(31, 6, 'Dế Mèn Phiêu Lưu Ký', 'Tô Hoài', 65000.00, 30, 'book_69fea8ba8f092.jpg', 'Tác phẩm văn học thiếu nhi kinh điển nhất của Việt Nam. Câu chuyện kể về cuộc phiêu lưu đầy thú vị và những bài học trưởng thành đắt giá của chú Dế Mèn bồng bột nhưng dũng cảm.', 1, '2026-05-09 10:23:38'),
(32, 6, 'Totto-chan: Cô Bé Bên Cửa Sổ', 'Kuroyanagi Tetsuko', 98000.00, 14, 'book_69feab6bb59b1.jpg', 'Một cuốn sách ấm áp về giáo dục và tình yêu thương. Câu chuyện có thật về tuổi thơ của tác giả tại ngôi trường Tomoe kỳ lạ với những toa tàu làm lớp học, giúp trẻ em tự tin vào bản thân mình.', 1, '2026-05-09 10:35:07'),
(33, 6, 'Harry Potter và Hòn Đá Phù Thủy', 'J.K. Rowling', 145000.00, 14, 'book_69feabaee9f73.jpg', 'Mở đầu cho hành trình kỳ diệu tại trường phù thủy Hogwarts. Cuốn sách đưa các em nhỏ vào thế giới phép thuật huyền bí, nơi tình bạn và lòng dũng cảm chiến thắng cái ác.', 1, '2026-05-09 10:36:14'),
(34, 1, 'Số Đỏ', 'Vũ Trọng Phụng', 75000.00, 26, 'book_69feace56f6ec.jpg', 'Một kiệt tác văn học trào phúng của Việt Nam. Thông qua cuộc đời của Xuân Tóc Đỏ, tác giả phê phán sâu cay sự lố lăng, \"u ám\" của xã hội thành thị Việt Nam thời kỳ những năm 1930 dưới lớp vỏ bọc văn minh, khai hóa.', 1, '2026-05-09 10:41:25');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `book_id`, `quantity`, `created_at`, `updated_at`) VALUES
(92, 5, 1, 1, '2026-05-18 10:04:17', '2026-05-18 10:04:17'),
(93, 5, 21, 1, '2026-05-18 10:04:17', '2026-05-18 10:04:17');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Văn học', 'Tiểu thuyết, truyện ngắn, thơ và các tác phẩm văn học kinh điển'),
(2, 'Kinh tế - Kinh doanh', 'Sách về kinh doanh, đầu tư, tài chính và quản trị'),
(3, 'Kỹ năng sống', 'Phát triển bản thân, giao tiếp, tư duy và kỹ năng mềm'),
(4, 'Công nghệ', 'Lập trình, khoa học máy tính và công nghệ thông tin'),
(5, 'Tâm lý học', 'Tâm lý, triết học và khoa học về con người'),
(6, 'Thiếu nhi', 'Truyện tranh, sách giáo dục và giải trí cho trẻ em'),
(7, 'Ngoại ngữ', 'Sách học tiếng Anh, tiếng Nhật, tiếng Hàn và các ngoại ngữ khác'),
(8, 'Lịch sử - Địa lý', 'Sách về lịch sử Việt Nam, thế giới và địa lý');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chat_history`
--

CREATE TABLE `chat_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `user_message` text NOT NULL,
  `bot_response` text NOT NULL,
  `is_helpful` tinyint(4) DEFAULT NULL COMMENT '1: Helpful, 0: Not helpful',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chat_history`
--

INSERT INTO `chat_history` (`id`, `user_id`, `user_message`, `bot_response`, `is_helpful`, `created_at`) VALUES
(612, NULL, 'Chào shop nhé', 'Chào bạn! BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-13 08:05:37'),
(613, NULL, 'Bạn giúp tôi tìm một cuốn sách nhé, tôi không nhớ rõ tên của nó, tôi nhớ được một chút nó tên là Dế Mèn gì đó', 'Chào bạn! Tôi có thể giúp bạn tìm sách.\n\nCó phải bạn đang tìm cuốn \"Dế Mèn Phiêu Lưu Ký\" của tác giả Tô Hoài không? Đây là một tác phẩm văn học thiếu nhi kinh điển của Việt Nam, kể về cuộc phiêu lưu của chú Dế Mèn. 🦗✨', 1, '2026-05-13 08:06:14'),
(614, NULL, 'tìm sách Totto-chan', 'Chào bạn! BookStore có sách \"Totto-chan: Cô Bé Bên Cửa Sổ\" đó! ✨\n\nĐây là một câu chuyện cảm động về tuổi thơ của cô bé Totto-chan tại ngôi trường đặc biệt Tomoe Gakuen.', 1, '2026-05-13 08:06:38'),
(615, NULL, 'Danh mục ngoại ngữ ở bookstore có những sách nào', 'Chào bạn! Trong danh mục Ngoại ngữ, BookStore có những sách sau:\n\n*   **English Grammar In Use** của Raymond Murphy: Cuốn sách ngữ pháp tiếng Anh kinh điển, phù hợp cho nhiều cấp độ.\n*   **Hack Não 1500 Từ Tiếng Anh** của Nguyễn Văn Hiệp: Giúp bạn học từ vựng tiếng Anh hiệu quả.\n*   **Sách Tiếng Nhật - Giáo trình cơ bản** của 3A Corporation: Giáo trình cơ bản dành cho người mới bắt đầu học tiếng Nhật.\n*   **Giáo Trình Hán Ngữ 1** của Đại học Ngôn ngữ Bắc Kinh: Cuốn sách nhập môn cho người học tiếng Trung.\n\nBạn có muốn tìm hiểu', 0, '2026-05-13 08:12:31'),
(616, 3, 'hi', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-13 09:26:10'),
(617, 3, 'Tìm sách Tâm lý học', 'Chào bạn! BookStore có một số sách hay về Tâm lý học đây: ✨\n\n*   **Tư Duy Nhanh Và Chậm** của Daniel Kahneman: Cuốn sách khám phá hai hệ thống tư duy chi phối cách chúng ta suy nghĩ và đưa ra quyết định.\n*   **Tâm Lý Học Đám Đông** của Gustave Le Bon: Phân tích sâu sắc về hành vi và tâm lý của con người khi ở trong đám đông.\n*   **Đi Tìm Lẽ Sống** của Viktor Frankl: Một tác phẩm kinh điển về ý nghĩa cuộc sống và sức mạnh tinh thần của con người.\n*   **Tâm Lý Học Thành Công** của Carol S. Dweck: Giúp bạn hiểu về tư duy phát triển và cách nó ảnh hưởng đến thành công.\n\nBạn có muốn tìm hiểu thêm về cuốn nào không? 📚', 1, '2026-05-13 09:26:20'),
(618, NULL, 'hi', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-13 14:33:46'),
(619, NULL, 'Tìm sách doreamon', 'Xin lỗi, tôi không tìm thấy sách \"Doraemon\" trong danh mục của BookStore. 😔\n\nBạn có muốn tham khảo một số sách thiếu nhi khác không?\n*   **Hoàng Tử Bé** của Antoine de Saint-Exupéry: Một câu chuyện cổ tích hiện đại đầy ý nghĩa về tình bạn và sự khám phá bản thân.\n*   **Dế Mèn Phiêu Lưu Ký** của Tô Hoài: Cuộc phiêu lưu của chú dế mèn dũng cảm, khám phá thế giới xung quanh.\n*   **Totto-chan: Cô Bé Bên Cửa Sổ** của Kuroyanagi Tetsuko: Câu chuyện cảm động về một ngôi trường đặc biệt và cô bé Totto-chan đáng yêu.\n*   **Harry Potter và Hòn Đá Phù Thủy', 0, '2026-05-13 14:34:30'),
(620, NULL, 'Tìm sách Dế mèn phiêu lưu ký', 'Chào bạn! BookStore có sách \"Dế Mèn Phiêu Lưu Ký\" của tác giả Tô Hoài nhé. 📚 Đây là một tác phẩm văn học thiếu nhi kinh điển của Việt Nam, kể về cuộc phiêu lưu đầy thú vị của chú Dế Mèn.', 1, '2026-05-13 15:31:29'),
(621, NULL, 'hi', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-13 15:31:31'),
(622, NULL, 'shop có tổng tất cả bao nhiêu cuốn sách', 'Chào bạn! BookStore hiện có tổng cộng 34 cuốn sách khác nhau đó. 📚', 0, '2026-05-13 15:35:24'),
(623, NULL, 'tổng bao nhiêu danh mục', 'BookStore hiện có 8 danh mục sách chính: Công nghệ, Kinh tế - Kinh doanh, Kỹ năng sống, Lịch sử - Địa lý, Ngoại ngữ, Tâm lý học, Thiếu nhi, Văn học. 📚', 0, '2026-05-13 15:35:36'),
(624, NULL, 'chủ shop là ai', 'Xin lỗi, tôi chỉ hỗ trợ về sách và mua hàng tại BookStore. Bạn muốn tìm sách gì không? 📚', 0, '2026-05-13 15:35:55'),
(625, NULL, 'Mô tả một chút về sách Đi tìm lẽ sống', '\"Đi Tìm Lẽ Sống\" của Viktor Frankl là một tác phẩm kinh điển thuộc thể loại tâm lý học, kể về hành trình tìm kiếm ý nghĩa cuộc sống của con người, ngay cả trong những hoàn cảnh khắc nghiệt nhất. Cuốn sách mang đến những bài học sâu sắc về sự kiên cường và sức mạnh tinh thần. ✨', 1, '2026-05-13 15:36:23'),
(626, NULL, 'tìm sách địa lý', 'Chào bạn! BookStore có một số sách hay về địa lý đây:\n\n*   **Lịch Sử Loài Người** của Yuval Noah Harari: Cuốn sách khám phá lịch sử phát triển của loài người từ thuở sơ khai đến hiện đại.\n*   **Những Tù Nhân Của', 0, '2026-05-13 15:36:40'),
(627, NULL, 'Tìm sahcs Những Tù Nhân Của Địa Lý', 'Chào bạn! BookStore có sách \"Những Tù Nhân Của Địa Lý\" đó ạ. 📚\n\nĐây là một cuốn sách thú vị của Tim Marshall, thuộc danh mục Lịch sử - Địa lý, giúp bạn hiểu rõ hơn về cách địa lý định hình thế giới và các quốc gia.', 1, '2026-05-13 15:37:12'),
(628, NULL, 'tìm sách địa lý', 'Chào bạn! BookStore có một số sách hay về địa lý đây ạ:\n\n*   **Lịch Sử Loài Người** của Yuval Noah Harari: Cuốn sách khám phá lịch sử phát triển của loài người từ thu', 0, '2026-05-13 15:37:19'),
(629, NULL, 'tìm sách địa lý', 'Chào bạn! BookStore có một số đầu sách về địa lý rất hay đây: ✨\n\n*   **Lịch Sử Loài Người** của Yuval Noah Harari: Khám phá hành trình phát triển của loài người từ thuở sơ khai đến hiện đại.\n*   **Những Tù Nhân Của Địa Lý** của Tim Marshall: Phân tích cách địa lý định hình chính trị thế giới.\n*   **Địa Lý Thế Giới** của Nhiều tác giả (NXB Giáo Dục): Cung cấp kiến thức tổng quan về địa lý các châu lục và quốc gia.\n\nBạn có muốn tìm hiểu thêm về cuốn nào không? 📚', 1, '2026-05-13 15:37:37'),
(630, NULL, 'tìm sách hán ngữ', 'Chào bạn! BookStore có sách \"Giáo Trình Hán Ngữ 1\" rất phù hợp cho người mới bắt đầu học tiếng Trung. 📚\n\nGiáo Trình Hán Ngữ 1 là cuốn sách cơ bản giúp bạn làm quen với tiếng Trung một cách hiệu quả.', 1, '2026-05-13 15:38:47'),
(631, NULL, 'tìm sách lập trình', 'Chào bạn! BookStore có một số sách lập trình rất hay đây: ✨\n\n*   **Clean Code** của Robert C. Martin: Cuốn sách kinh điển về cách viết mã sạch và dễ bảo trì.\n*   **JavaScript: The Good Parts** của Douglas Crockford: Khám phá những phần tốt nhất của JavaScript để viết code hiệu quả.\n*   **Lập Trình** của Trần Đức Mạnh: Một cuốn sách cơ bản về lập trình.\n*   **Lập trình cơ bản** của Đức Mạnh: Giúp bạn làm quen với các khái niệm lập trình từ đầu.', 0, '2026-05-13 15:38:56'),
(632, NULL, 'tìm sách tiếng nhật', 'Chào bạn! BookStore có sách tiếng Nhật đây ạ! 📚\n\n*   **Sách Tiếng Nhật - Giáo trình cơ bản** của 3A Corporation: Cuốn giáo trình cơ bản dành cho người mới bắt đầu học tiếng Nhật.', 1, '2026-05-13 15:39:07'),
(633, NULL, 'tìm sách Đặc nhân tâm', 'Chào bạn! BookStore có sách \"Đắc Nhân Tâm\" của Dale Carnegie. Đây là một cuốn sách kinh điển về kỹ năng sống, giúp bạn thấu hiểu và đối nhân xử thế tốt hơn. 📚✨', 1, '2026-05-13 15:39:29'),
(634, NULL, 'shop có đi chơi không', 'Xin lỗi, tôi chỉ hỗ trợ về sách và mua hàng tại BookStore. Bạn muốn tìm sách gì không? 📚', 0, '2026-05-13 15:39:35'),
(635, NULL, 'tìm sách marketing', 'Chào bạn, tôi chưa tìm thấy sách nào có từ khóa \"', 0, '2026-05-13 15:39:52'),
(636, NULL, 'tìm sách marketing', 'Chào bạn! BookStore có một số sách hay thuộc danh mục Kinh', 0, '2026-05-13 15:40:17'),
(637, NULL, 'tìm sách lập trình', 'Chào bạn! BookStore có một số sách hay về lập trình đây: ✨\n\n*   **Clean Code** của Robert C. Martin: Cuốn sách kinh điển về cách viết mã sạch, dễ đọc và dễ bảo trì.\n*   **JavaScript: The Good Parts** của Douglas Crockford: Khám phá những phần tốt nhất của ngôn ngữ JavaScript.\n*   **Lập Trình** của Trần Đức Mạnh: Một cuốn sách cơ bản về lập trình.\n*   **Lập trình cơ bản** của Đức Mạnh: Giúp bạn làm quen với các khái niệm lập trình từ đầu.\n\nBạn quan tâm đến cuốn nào không? 📚', 1, '2026-05-13 15:40:37'),
(638, NULL, 'tìm sách tìm sách marketing', 'Chào bạn! Hiện tại BookStore chưa có danh mục sách riêng về Marketing. Tuy nhiên, bạn có thể tham khảo các sách trong danh mục **Kinh tế - Kinh doanh** nhé, có thể có những cuốn liên quan đến chiến lược', 0, '2026-05-13 15:40:49'),
(639, NULL, 'Sách bán chạy nhất', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-13 15:40:59'),
(640, NULL, 'tìm sách tìm sách marketing', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-13 15:41:05'),
(641, NULL, 'hi', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-13 15:42:08'),
(642, NULL, 'hi', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-13 15:42:13'),
(643, NULL, 'hi', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-13 15:42:36'),
(644, NULL, 'hôm nay là thứ mấy', 'Xin lỗi, tôi chỉ hỗ trợ về sách và mua hàng tại BookStore. Bạn muốn tìm sách gì không? 📚', 0, '2026-05-13 15:42:46'),
(645, NULL, 'hi', 'Chào bạn! Tôi có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-13 15:43:52'),
(646, NULL, 'hi', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-13 15:45:20'),
(647, NULL, 'hi', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-13 15:51:13'),
(648, NULL, 'Tìm sách Lập trình', 'Chào bạn! BookStore có một số sách về lập trình đây ạ:\n\n*   **Lập Trình** của Trần Đức Mạnh: Một cuốn sách cơ bản về lập trình.\n*   **Lập trình cơ bản** của Đức Mạnh: Giúp bạn nắm vững kiến thức nền tảng về lập trình.\n\nBạn có muốn tìm hiểu thêm về sách nào không? 📚', 1, '2026-05-13 15:51:28'),
(649, NULL, 'hi', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-13 15:52:06'),
(650, NULL, 'hi', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-13 15:52:53'),
(651, NULL, 'hi', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-13 15:53:11'),
(652, NULL, 'chào', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-13 15:53:23'),
(653, NULL, 'hí', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-13 15:54:30'),
(654, NULL, 'tìm cho tôi sách nhé', 'Chào bạn! 👋 Tôi có thể giúp bạn tìm sách gì? Bạn muốn tìm sách theo thể loại nào, hay có tên sách/tác giả cụ thể không? 📚\n\nBookStore có các danh mục sau: Công nghệ, Kinh tế - Kinh doanh, Kỹ năng sống, Lịch sử - Địa lý, Ngoại ngữ, Tâm lý học, Thiếu nhi, Văn học.', 0, '2026-05-13 16:23:21'),
(655, NULL, 'có sách IT không', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-13 17:00:48'),
(656, NULL, 'hi', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-13 17:01:44'),
(657, NULL, 'có sách IT không', 'Chào bạn! BookStore có nhiều sách về Công nghệ (IT) đó ạ. 📚\n\nBạn có thể tham khảo các cuốn sau:\n*   **Clean Code** của Robert C. Martin: Cuốn sách kinh điển về cách viết mã sạch và dễ bảo trì.\n*   **JavaScript: The Good Parts** của Douglas Crockford: Khám phá những phần tốt nhất của ngôn ngữ JavaScript.\n*   **Lập Trình** của Trần Đức Mạnh: Giới thiệu cơ bản về lập trình.\n*   **Lập trình cơ bản** của Đức Mạnh: Sách dành cho người mới bắt đầu học lập trình.\n\nBạn muốn tìm hiểu thêm về cuốn nào không? ✨', 1, '2026-05-13 17:01:51'),
(658, NULL, 'hi', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-13 17:08:02'),
(659, NULL, 'tìm sách lâp trình', 'Chào bạn! BookStore có một số sách hay về lập trình đây:\n\n*   **Clean Code** của Robert C. Martin: Cuốn sách kinh điển về cách viết mã sạch, dễ hiểu và dễ bảo trì.\n*   **JavaScript: The Good Parts** của Douglas Crockford: Khám phá những phần tốt nhất của JavaScript để viết code hiệu quả.\n*   **Lập Trình** của Trần Đức Mạnh: Một cuốn sách cơ bản về lập trình.\n*   **Lập trình cơ bản** của Đức Mạnh: Giúp bạn làm quen với các khái niệm lập trình từ đầu.\n\nBạn có muốn tìm hiểu thêm về cuốn nào không? 📚', 1, '2026-05-13 17:45:19'),
(660, NULL, 'Sách bán chạy nhất', 'Chào bạn! Rất vui được hỗ trợ.\n\nBookStore có rất nhiều sách hay được độc giả yêu thích. Dưới đây là một vài gợi ý sách bán chạy và được đánh giá cao mà bạn có thể tham khảo nhé: ✨\n\n*   **Đắc Nhân Tâm** của Dale Carnegie: Cuốn sách kinh điển về nghệ thuật đối nhân xử thế, giúp bạn thành công hơn trong giao tiếp và', 0, '2026-05-13 17:47:49'),
(661, NULL, '.', 'Chào bạn! BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-13 18:07:54'),
(662, NULL, 'Tìm sách JavaScript', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-13 22:07:25'),
(663, NULL, 'Tìm sách JavaScript', 'Chào bạn! BookStore có sách JavaScript đây:\n\n*   **JavaScript: The Good Parts** của Douglas Crockford (ID: 13) - Cuốn sách kinh điển về những phần tốt nhất của JavaScript.\n\nBạn có muốn tìm thêm sách nào khác không? 📚', 1, '2026-05-13 22:08:35'),
(664, NULL, 'Tìm sách dế mèn phiêu lưu ký', 'Chào bạn! BookStore có sách \"Dế Mèn Phiêu Lưu Ký\" của tác giả Tô Hoài nhé. Đây là một tác phẩm kinh điển dành cho thiếu nhi về cuộc phiêu lưu của chú dế Mèn. 📚✨', 1, '2026-05-13 22:08:53'),
(665, NULL, 'hi', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-13 22:38:00'),
(666, NULL, 'Tìm sách Java', 'Chào bạn! 👋 Tôi không tìm thấy sách cụ thể nào về \"Java\" trong danh mục của BookStore. Tuy nhiên, bạn có thể tham khảo một số sách hay về lập trình và công nghệ khác nhé:\n\n', 0, '2026-05-13 22:38:11'),
(667, NULL, 'hi', 'Chào bạn! 👋 Tôi có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-13 22:38:31'),
(668, NULL, 'Tìm sách Java', 'Xin lỗi, tôi chưa tìm thấy sách nào có tên \"Java\" trong danh mục của BookStore. 😔\n\nBạn có muốn tìm sách về lập trình hoặc công nghệ nói chung không? BookStore có một số đầu sách hay như:\n*   **Clean Code** của Robert C. Martin - Một cuốn sách kinh điển về cách viết mã sạch và dễ bảo trì.\n*   **JavaScript: The Good Parts** của Douglas Crockford - Giúp bạn hiểu sâu hơn về những phần tốt nhất của JavaScript.\n*   **Lập Trình** của Trần Đức Mạnh - Sách cơ bản về lập trình.\n\nHoặc bạn có thể tham khảo các sách khác trong danh mục Công nghệ nhé! 📚✨', 1, '2026-05-13 22:38:38'),
(669, NULL, 'hi', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-14 06:53:03'),
(670, NULL, 'hi', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-14 06:53:25'),
(671, NULL, 'chào', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-14 06:57:09'),
(672, NULL, 'Tìm sách số đỏ', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-14 06:57:20'),
(673, NULL, 'Tìm sách Số đỏ', 'Chào bạn! BookStore có sách bạn tìm đây:\n\n**Số Đỏ** của tác giả Vũ Trọng Phụng, giá 75.000đ. Đây là một tác phẩm văn học kinh điển của Việt Nam. ✨', 1, '2026-05-14 06:58:00'),
(674, NULL, 'hi', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-14 07:41:25'),
(675, NULL, 'hi', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-14 07:42:28'),
(676, NULL, 'hi', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-14 07:43:13'),
(677, NULL, 'hi', 'Chào bạn! Tôi có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-14 07:44:20'),
(678, NULL, 'Tìm sách Java', 'Xin chào! Tôi có thể giúp gì cho bạn hôm nay? 📚\n\nHiện tại BookStore chưa có sách về Java bạn nhé. Bạn có muốn tìm sách thuộc danh mục khác không?', 0, '2026-05-14 07:44:28'),
(679, NULL, 'có', 'Chào bạn! Tôi có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-14 07:44:37'),
(680, NULL, 'tìm sách javascript', 'Chào bạn! Bạn muốn tìm sách về JavaScript phải không? 📚\n\nBookStore có các đầu sách về JavaScript như sau:\n\n*   **Clean Code** (ID: 8) - Cuốn sách kinh điển về cách viết code sạch sẽ, dễ bảo trì.\n*   **JavaScript: The Good Parts** (ID: 13) - Khám phá những khía cạnh hay nhất và mạnh mẽ nhất của JavaScript.\n*   **Lập Trình** (ID: 21) - Giới thiệu các khái niệm lập trình cơ bản.\n*   **Lập trình cơ bản** (ID: 22) - Cung cấp kiến thức nền tảng về lập trình.\n\nBạn có muốn tìm hiểu thêm về cuốn nào không? 😊', 1, '2026-05-14 07:44:49'),
(681, NULL, 'Tìm sách lập trình', 'Chào bạn! Bạn muốn tìm sách về lập trình phải không? 📚\n\nBookStore có một số đầu sách về lập trình rất hay đó:\n\n*   **Clean Code** của Robert C. Martin: Cuốn sách kinh điển về cách viết code sạch sẽ, dễ bảo trì.\n*   **JavaScript: The Good Parts** của Douglas Crockford: Tập trung vào những khía cạnh cốt lõi và hiệu quả nhất của JavaScript.\n*   **Lập Trình** của Trần Đức Mạnh: Một cuốn sách giới thiệu về lập trình.\n*   **Lập trình cơ bản** của Đức Mạnh: Dành cho người mới bắt đầu làm quen với lập trình.\n\nBạn có muốn xem chi tiết hơn về cuốn nào không? 😊', 1, '2026-05-14 07:45:04'),
(682, NULL, 'Tìm sách dế mèn phiêu lưu ksy', 'Chào bạn! Bạn muốn tìm sách \"Dế Mèn Phiêu Lưu Ký\" đúng không ạ? Đây là một tác phẩm văn học thiếu nhi kinh điển của nhà văn Tô Hoài. 📚\n\nBạn có muốn thêm sách này vào giỏ hàng không? Hoặc bạn có muốn tìm thêm sách nào khác không? 😊', 0, '2026-05-14 07:45:25'),
(683, NULL, 'tìm sách kỹ năng sống', 'Chào bạn! BookStore có rất nhiều sách thuộc danh mục Kỹ năng sống. Bạn muốn tìm loại sách nào cụ thể hơn không? Hoặc bạn có thể tham khảo một vài cuốn sách bán chạy sau đây:\n\n*   **Đắc Nhân Tâm** - Dale Carnegie: Cuốn sách kinh điển về nghệ thuật đối nhân xử thế.\n*   **Tuổi Trẻ Đáng Giá Bao Nhiêu** - Rosie Nguyễn: Lời khuyên hữu ích cho các bạn trẻ trên hành trình trưởng thành.\n*   **Atomic Habits** - James Clear: Hướng dẫn xây dựng thói quen tốt và loại bỏ thói quen xấu.\n*   **Café Cùng Tony** - Tony Buổi Sáng: Những chia sẻ chân thành và truyền cảm hứng về cuộc sống.\n*   **Đọc Vị Bất Kỳ Ai** - David J. Lieberman: Bí quyết thấu hiểu và đọc vị người khác.\n\nBạn có muốn xem thêm sách thuộc danh mục này không? 📚', 1, '2026-05-14 07:48:49'),
(684, NULL, 'Tìm sách đi tìm lẽ sống', 'Chào bạn! Bạn muốn tìm sách \"Đi Tìm Lẽ Sống\" của Viktor Frankl đúng không ạ? Đây là một tác phẩm sâu sắc về ý nghĩa cuộc đời và cách vượt qua nghịch cảnh. 📚\n\nBạn có muốn thêm sách này vào giỏ hàng không? Hoặc bạn có muốn tìm thêm sách thuộc danh mục nào khác không? ✨', 0, '2026-05-14 07:49:10'),
(685, NULL, 'Tìm sách đi tìm lẽ sống', 'Chào bạn! BookStore có sách \"Đi Tìm Lẽ Sống\" đây ạ. ✨\n\n**Đi Tìm Lẽ Sống** của Viktor Frankl là một tác phẩm kinh điển thuộc thể loại tâm lý học, giúp bạn khám phá ý nghĩa cuộc đời.', 1, '2026-05-14 07:50:05'),
(686, NULL, 'hi', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-14 10:01:26'),
(687, NULL, 'chào', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-14 10:02:13'),
(688, NULL, 'chào', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-14 10:04:03'),
(689, NULL, 'tìm sách số đỏ', 'Chào bạn! BookStore có sách \"Số Đỏ\" của tác giả Vũ Trọng Phụng với giá 75.000đ. Đây là một tác phẩm văn học kinh điển của Việt Nam. 📚✨', 1, '2026-05-14 10:04:12'),
(690, NULL, 'chào', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-14 10:13:38'),
(691, NULL, 'hi', 'Chào bạn! BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-16 09:12:48'),
(692, NULL, 'Tìm sách Dế Mèn', 'Chào bạn! BookStore có sách \"Dế Mèn Phiêu Lưu Ký\" của tác giả Tô Hoài. Đây là một tác phẩm kinh điển dành cho thiếu nhi về cuộc phiêu lưu của chú dế mèn. 📚✨', 1, '2026-05-16 09:13:02'),
(693, 2, 'Chào shop', 'Chào bạn! BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-16 17:48:33'),
(694, 2, 'Tìm cho tớ cuốn sách Dế Mèn Phiêu Lưu Ký', 'Chào bạn! ✨ Đây là thông tin về cuốn \"Dế Mèn Phiêu Lưu Ký\" mà bạn tìm:\n\n**Dế Mèn Phiêu Lưu Ký** của tác giả Tô Hoài, giá 65.000đ. Đây là một tác phẩm văn học thiếu nhi kinh điển của Việt Nam. 📚', 1, '2026-05-16 17:48:50'),
(695, 2, 'Sách bán chạy nhất', 'Chào bạn! Rất vui được hỗ trợ. BookStore có rất nhiều đầu sách được yêu thích. Dưới đây là một vài gợi ý sách bán chạy và được độc giả đánh giá cao mà bạn có thể tham khảo nhé! ✨\n\n*   **Đắc Nhân Tâm** của Dale Carnegie: Cuốn sách kinh điển về nghệ thuật giao tiếp và đối nhân xử thế, giúp bạn thành công hơn', 0, '2026-05-17 15:21:18'),
(696, 2, 'Xem danh mục sách', 'Chào bạn! BookStore có các danh mục sách sau đây:\n\n*   Công nghệ 💻\n*   Kinh tế - Kinh doanh 💰\n*   Kỹ năng sống ✨\n*   Lịch sử - Địa lý 🌍\n*   Ngoại ngữ 🗣️\n*   Tâm lý học 🤔\n*   Thiếu nhi 🧒\n*   Văn học 📚\n\nBạn quan tâm đến danh mục nào không?', 0, '2026-05-17 15:21:25'),
(697, 2, 'Sách mới nhất', 'Xin lỗi, tôi không có thông tin về sách mới nhất. Tôi', 0, '2026-05-17 15:21:37'),
(698, 2, 'Sách cũ nhất', 'Xin lỗi, tôi không có thông tin về năm xuất bản của các cuốn sách để xác định sách nào là cũ nhất. Bạn muốn tìm sách theo danh mục hay tác giả nào không? 📚', 0, '2026-05-17 15:21:49'),
(699, 2, 'Tìm sách Đắc Nhân Tâm', 'Chào bạn! BookStore có sách \"Đắc Nhân Tâm\" đây nhé! 📚\n\n**Đắc Nhân Tâm** của Dale Carnegie là một cuốn sách kinh điển về kỹ năng sống, giúp bạn thấu hiểu tâm lý con người và xây dựng các mối quan hệ tốt đẹp.', 1, '2026-05-17 15:22:02'),
(700, NULL, 'Tìm cho tôi cuốn sách lập trình nhé', 'Chào bạn! BookStore có một số sách lập trình rất hay đây:\n\n*   **Clean Code** của Robert C. Martin: Cuốn sách kinh điển về cách viết mã sạch, dễ đọc và bảo trì.\n*   **JavaScript: The Good Parts** của Douglas Crockford: Khám phá những phần tốt nhất của ngôn ngữ JavaScript.\n*   **Lập Trình** của Trần Đức Mạnh: Một cuốn sách cơ bản về lập trình.\n*   **Lập trình cơ bản** của Đức Mạnh: Giúp bạn làm quen với các khái niệm lập trình từ đầu.\n\nBạn quan tâm đến cuốn nào không? ✨', 1, '2026-05-18 17:41:57'),
(701, 2, 'Xem danh mục sách', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-18 20:35:08'),
(702, 2, 'Hi', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-18 20:35:15'),
(703, 2, 'Hi', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-18 20:35:49'),
(704, 3, 'hi', 'Chào bạn! BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-19 08:22:57'),
(705, 3, 'tìm sách Đắc Nhân Tâ', 'Chào bạn! BookStore có sách \"Đắc Nhân Tâm\" của Dale Carnegie, một cuốn sách kinh điển về kỹ năng giao tiếp và đối nhân xử thế. 📚✨', 1, '2026-05-19 08:23:08'),
(706, 3, 'hi', 'Chào bạn! BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-19 08:45:50'),
(707, 3, 'Hi', 'Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau! 🙏', 0, '2026-05-19 08:47:38'),
(708, 3, 'Hi', 'Chào bạn! BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-19 08:47:58'),
(709, 3, 'Tìm sách lập trình', 'Chào bạn! BookStore có một số sách hay về lập trình đây:\n\n*   **Clean Code** của Robert C. Martin: Cuốn sách kinh điển về cách viết mã sạch, dễ đọc và bảo trì.\n*   **JavaScript: The Good Parts** của Douglas Crockford: Khám phá những phần tốt nhất của JavaScript để viết code hiệu quả.\n*   **Lập Trình** của Trần Đức Mạnh: Một cuốn sách cơ bản về lập trình.\n*   **Lập trình cơ bản** của Đức Mạnh: Giúp bạn làm quen với các kiến thức nền tảng của lập trình.\n\nBạn muốn tìm hiểu thêm về cuốn nào không? 📚', 1, '2026-05-19 08:48:18'),
(710, 3, 'hi', 'Chào bạn! 👋 BookStore có thể giúp gì cho bạn hôm nay? 📚', 0, '2026-05-19 10:03:00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'info',
  `icon` varchar(50) DEFAULT 'fa-bell',
  `link` varchar(500) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `icon`, `link`, `is_read`, `created_at`) VALUES
(1, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #21 (75.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=21', 1, '2026-05-03 14:57:09'),
(2, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #22 (72.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=22', 1, '2026-05-03 16:04:07'),
(3, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #23 (69.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=23', 0, '2026-05-03 16:05:00'),
(4, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #24 (72.500đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=24', 0, '2026-05-04 09:28:53'),
(5, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #25 (72.500đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=25', 0, '2026-05-05 01:43:53'),
(6, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #26 (72.500đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=26', 0, '2026-05-05 02:12:01'),
(7, 3, 'Thanh toán thành công 💳', 'Đơn hàng #26 đã được thanh toán qua VNPay thành công.', 'success', 'fa-credit-card', 'index.php?controller=order&action=orderDetail&id=26', 0, '2026-05-05 02:12:26'),
(8, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #27 (72.500đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=27', 0, '2026-05-05 02:22:26'),
(9, 3, 'Thanh toán thành công 💳', 'Đơn hàng #27 đã được thanh toán qua VNPay thành công.', 'success', 'fa-credit-card', 'index.php?controller=order&action=orderDetail&id=27', 0, '2026-05-05 02:23:11'),
(10, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #28 (200.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=28', 0, '2026-05-05 02:27:46'),
(11, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #29 (72.500đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=29', 0, '2026-05-05 02:27:52'),
(12, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #30 (86.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=30', 0, '2026-05-07 01:40:49'),
(13, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #31 (72.500đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=31', 0, '2026-05-07 01:41:01'),
(14, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #32 (86.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=32', 0, '2026-05-07 01:43:00'),
(15, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #33 (200.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=33', 0, '2026-05-07 01:43:49'),
(16, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #34 (72.500đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=34', 0, '2026-05-07 02:13:27'),
(17, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #35 (69.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=35', 0, '2026-05-07 02:13:32'),
(18, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #36 (86.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=36', 0, '2026-05-07 02:39:24'),
(19, 3, 'Thanh toán thành công 💳', 'Đơn hàng #36 đã được thanh toán qua VNPay thành công.', 'success', 'fa-credit-card', 'index.php?controller=order&action=orderDetail&id=36', 0, '2026-05-07 02:40:42'),
(20, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #37 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=37', 0, '2026-05-09 04:56:23'),
(21, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #38 (1đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=38', 0, '2026-05-09 08:22:58'),
(22, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #39 (1đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=39', 0, '2026-05-09 08:24:33'),
(23, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #40 (2.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=40', 0, '2026-05-09 08:26:36'),
(24, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #41 (10.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=41', 0, '2026-05-09 08:31:58'),
(25, 3, 'Đơn hàng đã được duyệt ✅', 'Đơn hàng #41 đã được xác nhận và đang chuẩn bị giao.', 'info', 'fa-clipboard-check', 'index.php?controller=order&action=orderDetail&id=41', 0, '2026-05-09 08:34:08'),
(26, 3, 'Đã giao hàng thành công 📦', 'Đơn hàng #41 đã giao thành công. Cảm ơn bạn đã tin tưởng BookStore!', 'success', 'fa-box-open', 'index.php?controller=order&action=orderDetail&id=41', 0, '2026-05-09 08:34:21'),
(27, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #42 (75.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=42', 0, '2026-05-10 03:06:11'),
(28, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #43 (145.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=43', 0, '2026-05-10 03:06:23'),
(29, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #44 (75.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=44', 0, '2026-05-10 03:07:23'),
(30, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #45 (75.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=45', 0, '2026-05-10 03:08:10'),
(31, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #46 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=46', 0, '2026-05-10 03:09:11'),
(32, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #47 (75.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=47', 0, '2026-05-10 03:20:44'),
(33, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #48 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=48', 0, '2026-05-10 03:20:56'),
(34, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #49 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=49', 0, '2026-05-10 03:21:07'),
(35, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #50 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=50', 0, '2026-05-12 03:51:46'),
(36, 3, 'Thanh toán thành công 💳', 'Đơn hàng #50 đã được thanh toán qua VNPay thành công.', 'success', 'fa-credit-card', 'index.php?controller=order&action=orderDetail&id=50', 0, '2026-05-12 03:52:28'),
(37, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #51 (395.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=51', 0, '2026-05-12 03:53:30'),
(38, 3, 'Thanh toán thành công 💳', 'Đơn hàng #51 đã được thanh toán qua VNPay thành công.', 'success', 'fa-credit-card', 'index.php?controller=order&action=orderDetail&id=51', 0, '2026-05-12 03:53:50'),
(39, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #52 (555.500đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=52', 0, '2026-05-12 09:47:29'),
(40, 2, 'Thanh toán thành công 💳', 'Đơn hàng #52 đã được thanh toán qua VNPay thành công.', 'success', 'fa-credit-card', 'index.php?controller=order&action=orderDetail&id=52', 0, '2026-05-12 09:47:44'),
(41, 2, 'Đơn hàng đã được duyệt ✅', 'Đơn hàng #52 đã được xác nhận và đang chuẩn bị giao.', 'info', 'fa-clipboard-check', 'index.php?controller=order&action=orderDetail&id=52', 0, '2026-05-12 10:06:24'),
(42, 2, 'Đã giao hàng thành công 📦', 'Đơn hàng #52 đã giao thành công. Cảm ơn bạn đã tin tưởng BookStore!', 'success', 'fa-box-open', 'index.php?controller=order&action=orderDetail&id=52', 0, '2026-05-12 10:06:37'),
(43, 2, 'Đơn hàng đã bị hủy ❌', 'Đơn hàng #5 đã bị hủy. Nếu cần hỗ trợ, vui lòng liên hệ chúng tôi.', 'danger', 'fa-times-circle', 'index.php?controller=order&action=orderDetail&id=5', 0, '2026-05-12 11:01:06'),
(44, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #53 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=53', 0, '2026-05-13 16:04:45'),
(45, 2, 'Thanh toán thành công 💳', 'Đơn hàng #53 đã được thanh toán qua VNPay thành công.', 'success', 'fa-credit-card', 'index.php?controller=order&action=orderDetail&id=53', 0, '2026-05-13 16:05:06'),
(46, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #54 (2.148.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=54', 0, '2026-05-13 16:06:34'),
(47, 2, 'Thanh toán thành công 💳', 'Đơn hàng #54 đã được thanh toán qua VNPay thành công.', 'success', 'fa-credit-card', 'index.php?controller=order&action=orderDetail&id=54', 0, '2026-05-13 16:06:51'),
(48, 2, 'Đơn hàng đã được duyệt ✅', 'Đơn hàng #54 đã được xác nhận và đang chuẩn bị giao.', 'info', 'fa-clipboard-check', 'index.php?controller=order&action=orderDetail&id=54', 0, '2026-05-13 16:08:44'),
(49, 2, 'Đã giao hàng thành công 📦', 'Đơn hàng #54 đã giao thành công. Cảm ơn bạn đã tin tưởng BookStore!', 'success', 'fa-box-open', 'index.php?controller=order&action=orderDetail&id=54', 0, '2026-05-13 16:08:51'),
(50, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #55 (65.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=55', 0, '2026-05-16 03:27:00'),
(51, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #56 (145.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=56', 0, '2026-05-17 10:47:32'),
(52, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #57 (95.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=57', 0, '2026-05-18 12:47:45'),
(53, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #58 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=58', 0, '2026-05-18 12:51:11'),
(54, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #59 (75.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=59', 0, '2026-05-18 12:51:51'),
(55, 2, 'Thanh toán thành công 💳', 'Đơn hàng #59 đã được thanh toán qua VNPay thành công.', 'success', 'fa-credit-card', 'index.php?controller=order&action=orderDetail&id=59', 0, '2026-05-18 12:52:31'),
(56, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #60 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=60', 0, '2026-05-18 13:00:16'),
(57, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #61 (65.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=61', 0, '2026-05-18 13:35:54'),
(58, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #62 (65.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=62', 0, '2026-05-18 13:36:13'),
(59, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #63 (145.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=63', 0, '2026-05-18 13:36:53'),
(60, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #64 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=64', 0, '2026-05-18 13:50:35'),
(61, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #65 (145.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=65', 0, '2026-05-18 13:50:46'),
(62, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #66 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=66', 0, '2026-05-18 13:51:01'),
(63, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #67 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=67', 0, '2026-05-18 14:05:05'),
(64, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #68 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=68', 0, '2026-05-18 14:14:47'),
(65, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #69 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=69', 0, '2026-05-18 14:15:07'),
(66, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #70 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=70', 0, '2026-05-18 14:16:37'),
(67, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #71 (145.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=71', 0, '2026-05-18 14:17:31'),
(68, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #72 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=72', 0, '2026-05-18 14:21:39'),
(69, 2, 'Thanh toán thành công 💳', 'Đơn hàng #72 đã được thanh toán qua VNPay thành công.', 'success', 'fa-credit-card', 'index.php?controller=order&action=orderDetail&id=72', 0, '2026-05-18 14:21:49'),
(70, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #73 (145.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=73', 0, '2026-05-18 14:22:39'),
(71, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #74 (145.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=74', 0, '2026-05-18 14:24:51'),
(72, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #75 (75.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=75', 0, '2026-05-18 14:24:58'),
(73, 2, 'Đặt hàng thành công! 🎉', 'Đơn hàng #76 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=76', 0, '2026-05-18 14:32:23'),
(74, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #77 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=77', 0, '2026-05-18 14:32:39'),
(75, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #78 (145.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=78', 0, '2026-05-18 14:33:08'),
(76, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #79 (145.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=79', 0, '2026-05-18 14:33:17'),
(77, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #80 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=80', 0, '2026-05-18 14:40:13'),
(78, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #81 (145.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=81', 0, '2026-05-18 14:40:31'),
(79, 3, 'Thanh toán thành công 💳', 'Đơn hàng #81 đã được thanh toán qua VNPay thành công.', 'success', 'fa-credit-card', 'index.php?controller=order&action=orderDetail&id=81', 0, '2026-05-18 14:40:49'),
(80, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #82 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=82', 0, '2026-05-19 00:34:28'),
(81, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #83 (145.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=83', 0, '2026-05-19 00:34:39'),
(82, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #84 (75.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=84', 0, '2026-05-19 00:36:09'),
(83, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #85 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=85', 0, '2026-05-19 00:59:52'),
(84, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #86 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=86', 0, '2026-05-19 01:18:16'),
(85, 3, 'Thanh toán thành công 💳', 'Đơn hàng #86 đã được thanh toán qua VNPay thành công.', 'success', 'fa-credit-card', 'index.php?controller=order&action=orderDetail&id=86', 0, '2026-05-19 01:18:24'),
(86, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #87 (145.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=87', 0, '2026-05-19 01:23:13'),
(87, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #88 (65.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=88', 0, '2026-05-19 01:29:28'),
(88, 3, 'Đặt hàng thành công! 🎉', 'Đơn hàng #89 (98.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=89', 0, '2026-05-19 01:44:51'),
(89, 3, 'Thanh toán thành công 💳', 'Đơn hàng #89 đã được thanh toán qua VNPay thành công.', 'success', 'fa-credit-card', 'index.php?controller=order&action=orderDetail&id=89', 0, '2026-05-19 01:45:39'),
(90, 6, 'Chào mừng đến BookStore! 📚', 'Cảm ơn bạn đã đăng ký tài khoản. Hãy khám phá kho sách phong phú và thử chatbot AI nhé!', 'info', 'fa-hand-sparkles', 'index.php?controller=book&action=home', 0, '2026-05-19 02:06:47'),
(91, 6, 'Đặt hàng thành công! 🎉', 'Đơn hàng #90 (75.000đ) đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất!', 'success', 'fa-check-circle', 'index.php?controller=order&action=orderDetail&id=90', 0, '2026-05-19 02:07:15'),
(92, 6, 'Thanh toán thành công 💳', 'Đơn hàng #90 đã được thanh toán qua VNPay thành công.', 'success', 'fa-credit-card', 'index.php?controller=order&action=orderDetail&id=90', 0, '2026-05-19 02:07:49');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `promo_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL COMMENT 'COD hoặc VNPay',
  `payment_status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0: Chưa thanh toán, 1: Đã thanh toán',
  `order_status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0: Chờ duyệt, 1: Đã duyệt, 2: Đang giao, 3: Đã giao, 4: Đã hủy',
  `shipping_address` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `promo_id`, `total_amount`, `payment_method`, `payment_status`, `order_status`, `shipping_address`, `created_at`) VALUES
(1, 2, NULL, 89000.00, 'VNPay', 0, 3, 'Thái Nguyên', '2026-05-01 21:56:46'),
(2, 2, NULL, 89000.00, 'VNPay', 0, 4, 'sdaf', '2026-05-01 22:12:09'),
(3, 2, NULL, 86000.00, 'COD', 0, 3, 'tt', '2026-05-01 22:20:15'),
(4, 2, NULL, 69000.00, 'VNPay', 0, 2, 'Thái Nguyên', '2026-05-02 08:58:56'),
(5, 2, NULL, 69000.00, 'VNPay', 0, 4, 'Thái Nguyên', '2026-05-02 09:16:51'),
(6, 2, NULL, 69000.00, 'VNPay', 0, 4, 'adsf', '2026-05-02 09:17:38'),
(7, 2, NULL, 72500.00, 'VNPay', 0, 4, 'ắeF', '2026-05-02 09:18:02'),
(8, 2, NULL, 69000.00, 'VNPay', 0, 4, 'Thái Nguyên', '2026-05-02 09:21:33'),
(9, 2, NULL, 135000.00, 'VNPay', 0, 4, '4WEY5HE', '2026-05-02 09:26:20'),
(10, 2, NULL, 72500.00, 'VNPay', 0, 4, 'ehsdrt4', '2026-05-02 09:27:19'),
(11, 2, NULL, 69000.00, 'VNPay', 0, 4, 'uit,lkj', '2026-05-02 09:29:30'),
(12, 2, NULL, 69000.00, 'VNPay', 1, 3, '.lj;', '2026-05-02 09:30:03'),
(13, 2, 4, 42500.00, 'VNPay', 1, 0, 'sadf', '2026-05-02 09:36:04'),
(14, 3, NULL, 69000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-02 10:14:39'),
(15, 3, NULL, 69000.00, 'VNPay', 1, 3, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-02 10:14:51'),
(16, 3, 3, 19000.00, 'VNPay', 0, 0, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-02 10:21:13'),
(17, 3, NULL, 69000.00, 'VNPay', 0, 0, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-02 10:22:01'),
(18, 3, NULL, 69000.00, 'COD', 0, 0, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-02 10:22:50'),
(19, 3, NULL, 72500.00, 'VNPay', 0, 0, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-02 14:57:05'),
(20, 3, NULL, 69000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-02 14:57:12'),
(21, 3, NULL, 75000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-03 21:57:09'),
(22, 3, NULL, 72000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-03 23:04:07'),
(23, 3, NULL, 69000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-03 23:05:00'),
(24, 3, NULL, 72500.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-04 16:28:53'),
(25, 3, NULL, 72500.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-05 08:43:53'),
(26, 3, NULL, 72500.00, 'VNPay', 1, 0, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-05 09:12:01'),
(27, 3, NULL, 72500.00, 'VNPay', 1, 0, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-05 09:22:26'),
(28, 3, NULL, 200000.00, 'VNPay', 0, 0, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-05 09:27:46'),
(29, 3, NULL, 72500.00, 'VNPay', 0, 0, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-05 09:27:52'),
(30, 3, NULL, 86000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-07 08:40:49'),
(31, 3, NULL, 72500.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-07 08:41:01'),
(32, 3, NULL, 86000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-07 08:43:00'),
(33, 3, NULL, 200000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-07 08:43:49'),
(34, 3, NULL, 72500.00, 'COD', 0, 0, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-07 09:13:27'),
(35, 3, NULL, 69000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-07 09:13:32'),
(36, 3, NULL, 86000.00, 'VNPay', 1, 0, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-07 09:39:24'),
(37, 3, NULL, 98000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-09 11:56:23'),
(42, 3, NULL, 75000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-10 10:06:11'),
(43, 3, NULL, 145000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-10 10:06:23'),
(44, 3, NULL, 75000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-10 10:07:22'),
(45, 3, NULL, 75000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-10 10:08:10'),
(46, 3, NULL, 98000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-10 10:09:11'),
(47, 3, NULL, 75000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-10 10:20:44'),
(48, 3, NULL, 98000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-10 10:20:56'),
(49, 3, NULL, 98000.00, 'VNPay', 0, 4, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-10 10:21:07'),
(50, 3, NULL, 98000.00, 'VNPay', 1, 0, 'Tân Thành, Phú Bình, Thái Nguyên', '2026-05-12 10:51:46'),
(51, 3, NULL, 395000.00, 'VNPay', 1, 0, 'TP.HCM', '2026-05-12 10:53:30'),
(52, 2, NULL, 555500.00, 'VNPay', 1, 3, 'ưÉG', '2026-05-12 16:47:29'),
(53, 2, NULL, 98000.00, 'VNPay', 1, 0, 'Thái Nguyên', '2026-05-13 23:04:45'),
(54, 2, NULL, 2148000.00, 'VNPay', 1, 3, 'Sao Hỏa', '2026-05-13 23:06:34'),
(55, 2, NULL, 65000.00, 'VNPay', 0, 4, 'tn', '2026-05-16 10:27:00'),
(56, 3, NULL, 145000.00, 'VNPay', 0, 4, 'Thái Nguyên', '2026-05-17 17:47:32'),
(57, 2, NULL, 95000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 19:47:45'),
(58, 2, NULL, 98000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 19:51:11'),
(59, 2, NULL, 75000.00, 'VNPay', 1, 0, 'dfrbg', '2026-05-18 19:51:51'),
(60, 2, NULL, 98000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 20:00:16'),
(61, 2, NULL, 65000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 20:35:53'),
(62, 2, NULL, 65000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 20:36:13'),
(63, 2, NULL, 145000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 20:36:53'),
(64, 2, NULL, 98000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 20:50:35'),
(65, 2, NULL, 145000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 20:50:46'),
(66, 3, NULL, 98000.00, 'VNPay', 0, 0, 'Thái Nguyên', '2026-05-18 20:51:01'),
(67, 2, NULL, 98000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 21:05:05'),
(68, 2, NULL, 98000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 21:14:47'),
(69, 2, NULL, 98000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 21:15:07'),
(70, 2, NULL, 98000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 21:16:37'),
(71, 3, NULL, 145000.00, 'VNPay', 0, 0, 'Thái Nguyên', '2026-05-18 21:17:31'),
(72, 2, NULL, 98000.00, 'VNPay', 1, 0, 'Việt Nam', '2026-05-18 21:21:39'),
(73, 2, NULL, 145000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 21:22:39'),
(74, 2, NULL, 145000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 21:24:51'),
(75, 2, NULL, 75000.00, 'VNPay', 0, 0, 'Việt Nam', '2026-05-18 21:24:58'),
(76, 2, NULL, 98000.00, 'COD', 0, 0, 'Việt Nam', '2026-05-18 21:32:23'),
(77, 3, NULL, 98000.00, 'VNPay', 0, 0, 'Thái Nguyên', '2026-05-18 21:32:39'),
(78, 3, NULL, 145000.00, 'VNPay', 0, 4, 'Thái Nguyên', '2026-05-18 21:33:08'),
(79, 3, NULL, 145000.00, 'VNPay', 0, 0, 'Thái Nguyên', '2026-05-18 21:33:17'),
(80, 3, NULL, 98000.00, 'VNPay', 0, 0, 'Thái Nguyên', '2026-05-18 21:40:13'),
(81, 3, NULL, 145000.00, 'VNPay', 1, 0, 'Thái Nguyên', '2026-05-18 21:40:31'),
(82, 3, NULL, 98000.00, 'VNPay', 0, 0, 'Thái Nguyên', '2026-05-19 07:34:28'),
(83, 3, NULL, 145000.00, 'VNPay', 0, 0, 'Thái Nguyên', '2026-05-19 07:34:39'),
(84, 3, NULL, 75000.00, 'VNPay', 0, 0, 'Thái Nguyên', '2026-05-19 07:36:09'),
(85, 3, NULL, 98000.00, 'VNPay', 0, 0, 'Thái Nguyên', '2026-05-19 07:59:52'),
(86, 3, NULL, 98000.00, 'VNPay', 1, 4, 'Thái Nguyên', '2026-05-19 08:18:16'),
(87, 3, NULL, 145000.00, 'VNPay', 0, 0, 'Thái Nguyên', '2026-05-19 08:23:13'),
(88, 3, NULL, 65000.00, 'VNPay', 0, 0, 'Thái Nguyên', '2026-05-19 08:29:28'),
(89, 3, NULL, 98000.00, 'VNPay', 1, 0, 'Thái Nguyên', '2026-05-19 08:44:51'),
(90, 6, NULL, 75000.00, 'VNPay', 1, 0, 'Hà Nội', '2026-05-19 09:07:15');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `book_id`, `quantity`, `price`) VALUES
(1, 1, 19, 1, 89000.00),
(2, 2, 19, 1, 89000.00),
(3, 3, 1, 1, 86000.00),
(4, 4, 2, 1, 69000.00),
(5, 5, 2, 1, 69000.00),
(6, 6, 2, 1, 69000.00),
(7, 7, 21, 1, 72500.00),
(8, 8, 2, 1, 69000.00),
(9, 9, 9, 1, 135000.00),
(10, 10, 21, 1, 72500.00),
(11, 11, 2, 1, 69000.00),
(12, 12, 2, 1, 69000.00),
(13, 13, 21, 1, 72500.00),
(14, 14, 2, 1, 69000.00),
(15, 15, 2, 1, 69000.00),
(16, 16, 2, 1, 69000.00),
(17, 17, 2, 1, 69000.00),
(18, 18, 2, 1, 69000.00),
(19, 19, 21, 1, 72500.00),
(20, 20, 2, 1, 69000.00),
(21, 21, 3, 1, 75000.00),
(22, 22, 6, 1, 72000.00),
(23, 23, 2, 1, 69000.00),
(24, 24, 21, 1, 72500.00),
(25, 25, 21, 1, 72500.00),
(26, 26, 21, 1, 72500.00),
(27, 27, 21, 1, 72500.00),
(28, 28, 22, 1, 200000.00),
(29, 29, 21, 1, 72500.00),
(30, 30, 1, 1, 86000.00),
(31, 31, 21, 1, 72500.00),
(32, 32, 1, 1, 86000.00),
(33, 33, 22, 1, 200000.00),
(34, 34, 21, 1, 72500.00),
(35, 35, 2, 1, 69000.00),
(36, 36, 1, 1, 86000.00),
(37, 37, 32, 1, 98000.00),
(42, 42, 34, 1, 75000.00),
(43, 43, 33, 1, 145000.00),
(44, 44, 34, 1, 75000.00),
(45, 45, 34, 1, 75000.00),
(46, 46, 32, 1, 98000.00),
(47, 47, 34, 1, 75000.00),
(48, 48, 32, 1, 98000.00),
(49, 49, 32, 1, 98000.00),
(50, 50, 32, 1, 98000.00),
(51, 51, 23, 1, 395000.00),
(52, 52, 27, 1, 88000.00),
(53, 52, 21, 1, 72500.00),
(54, 52, 23, 1, 395000.00),
(55, 53, 32, 1, 98000.00),
(56, 54, 8, 2, 399000.00),
(57, 54, 23, 2, 395000.00),
(58, 54, 13, 2, 280000.00),
(59, 55, 31, 1, 65000.00),
(60, 56, 33, 1, 145000.00),
(61, 57, 30, 1, 95000.00),
(62, 58, 32, 1, 98000.00),
(63, 59, 34, 1, 75000.00),
(64, 60, 32, 1, 98000.00),
(65, 61, 31, 1, 65000.00),
(66, 62, 31, 1, 65000.00),
(67, 63, 33, 1, 145000.00),
(68, 64, 32, 1, 98000.00),
(69, 65, 33, 1, 145000.00),
(70, 66, 32, 1, 98000.00),
(71, 67, 32, 1, 98000.00),
(72, 68, 32, 1, 98000.00),
(73, 69, 32, 1, 98000.00),
(74, 70, 32, 1, 98000.00),
(75, 71, 33, 1, 145000.00),
(76, 72, 32, 1, 98000.00),
(77, 73, 33, 1, 145000.00),
(78, 74, 33, 1, 145000.00),
(79, 75, 34, 1, 75000.00),
(80, 76, 32, 1, 98000.00),
(81, 77, 32, 1, 98000.00),
(82, 78, 33, 1, 145000.00),
(83, 79, 33, 1, 145000.00),
(84, 80, 32, 1, 98000.00),
(85, 81, 33, 1, 145000.00),
(86, 82, 32, 1, 98000.00),
(87, 83, 33, 1, 145000.00),
(88, 84, 34, 1, 75000.00),
(89, 85, 32, 1, 98000.00),
(90, 86, 32, 1, 98000.00),
(91, 87, 33, 1, 145000.00),
(92, 88, 31, 1, 65000.00),
(93, 89, 32, 1, 98000.00),
(94, 90, 34, 1, 75000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `promotions`
--

CREATE TABLE `promotions` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1: Active, 0: Inactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `promotions`
--

INSERT INTO `promotions` (`id`, `code`, `discount_value`, `quantity`, `start_date`, `end_date`, `status`) VALUES
(1, 'WELCOME10', 10000.00, 100, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 1),
(2, 'BOOKWISE20', 20000.00, 50, '2026-01-01 00:00:00', '2026-06-30 23:59:59', 1),
(3, 'SUMMER50', 50000.00, 29, '2026-05-01 00:00:00', '2026-08-31 23:59:00', 1),
(4, '123', 30000.00, 1, '2026-04-01 09:34:00', '2026-08-15 09:35:00', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `book_id`, `order_id`, `rating`, `comment`, `created_at`) VALUES
(1, 2, 1, 3, 5, 'hay', '2026-05-01 22:21:20'),
(2, 3, 2, 15, 5, 'Cuốn sách tuyệt vời', '2026-05-02 18:27:36'),
(3, 2, 8, 54, 5, 'Cuốn sách hữu ích', '2026-05-17 10:26:42');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('chatbot_enabled', '1');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `password` varchar(255) NOT NULL COMMENT 'Bcrypt hash',
  `role` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0: Customer, 1: Admin',
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1: Active, 0: Banned',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `password`, `role`, `status`, `created_at`) VALUES
(2, 'Trần Đức Mạnh', 'tranducmanh15082004@gmail.com', '0988899988', 'Việt Nam', '$2y$10$v4tBAznJP8SwwKNWSBiKXOoHUEIK47CxTE3Xv/hRe1mgzWPSXz/ZW', 0, 1, '2026-05-01 21:55:48'),
(3, 'Khách Hàng 01', 'khachhang01@gmail.com', '0123456789', 'Thái Nguyên', '$2y$10$Fd1CLDXHZ8LDAzvYz/R8pu0i3MoSYzR0RT00BSYf6N0o2uOe.Yj3G', 0, 1, '2026-05-02 09:40:44'),
(5, 'Admin BookStore', 'admin@gmail.com', '0349534953', 'Campuchia', '$2y$10$Wr8Kd.fMeNFrke3/Yt3vYObdduGyX7O4XYDF2U5SL8Y7UG.GiZSza', 1, 1, '2026-05-02 10:38:26'),
(6, 'Khách Hàng 02', 'khachhang02@gmail.com', '0365186833', NULL, '$2y$10$ysHlHy55qzjassJDBTzAAO9P84tNAu1LYNgBK2R4ygMwdX4L2vxT.', 0, 1, '2026-05-19 09:06:46');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `idx_books_title` (`title`),
  ADD KEY `idx_books_status` (`status`);

--
-- Chỉ mục cho bảng `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_item` (`user_id`,`book_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `chat_history`
--
ALTER TABLE `chat_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `promo_id` (`promo_id`);

--
-- Chỉ mục cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Chỉ mục cho bảng `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_review` (`user_id`,`book_id`,`order_id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Chỉ mục cho bảng `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT cho bảng `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `chat_history`
--
ALTER TABLE `chat_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=711;

--
-- AUTO_INCREMENT cho bảng `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT cho bảng `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT cho bảng `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Ràng buộc cho bảng `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `chat_history`
--
ALTER TABLE `chat_history`
  ADD CONSTRAINT `chat_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ràng buộc cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`promo_id`) REFERENCES `promotions` (`id`) ON DELETE SET NULL;

--
-- Ràng buộc cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_3` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
