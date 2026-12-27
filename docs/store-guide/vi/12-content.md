# 12. Nội dung website

[Mục lục](README.md)

Mọi nội dung khách đọc đều bằng tiếng Anh. Chuyển hồ sơ sang tiếng Anh trước khi tạo hoặc sửa trang, mẫu khối hay mẫu trang (1.4).

## 12.1 Các trang

Trong **Trang** (Pages) có: Home, Journal, Our Craft (About), Contact, FAQ, Shipping Policy, Returns & Refunds, Warranty, Privacy Policy, Terms of Service, Accessibility Statement, cùng các trang cửa hàng, giỏ hàng, thanh toán và tài khoản.

- Trang thông tin và chính sách khởi đầu là **bản nháp** với chữ giữ chỗ. Thay toàn bộ, xóa đoạn mở đầu bằng "DRAFT", và chỉ xuất bản sau khi chủ cửa hàng duyệt nội dung.
- Không đổi đường dẫn (slug) và không xóa các trang này: menu và liên kết cần chúng, và bản phát hành có thể tạo lại bản nháp mới ở chỗ bị thiếu.
- **Home** và **Journal** chỉ giữ địa chỉ; chữ gõ vào không hiển thị.
- Không sửa trang cửa hàng, giỏ hàng, thanh toán và tài khoản.

## 12.2 Sửa một trang

1. **Trang → Tất cả các trang**, mở trang.
2. Sửa chữ. Enter để sang đoạn mới; bấm **+** để thêm khối (**Tiêu đề**, **Hình ảnh**, **Danh sách**, **Nút bấm**).
3. **Xem trước**, rồi **Xuất bản** hoặc **Cập nhật**.
4. Lỡ sai? Dùng **Lịch sử sửa** (Revisions) ở cột bên để quay lại phiên bản trước.

Các khối riêng của cửa hàng: **Biểu mẫu liên hệ** và **Biểu mẫu đăng ký**. Bố cục lưu sẵn ("mẫu khối") chèn từ khung **+**; chỉ chèn khi hồ sơ đang tiếng Anh.

## 12.3 Bài viết Journal

1. **Bài viết → Thêm Bài Viết**.
2. Tiêu đề, nội dung, ảnh; đặt **ảnh đại diện** và viết **mô tả ngắn/trích đoạn** (công cụ tìm kiếm dùng nó).
3. **Xuất bản**, hoặc hẹn giờ bằng cách chọn ngày sau ở mục xuất bản.

Bình luận mặc định đóng.

## 12.4 Menu, đầu trang, chân trang và thiết kế

Menu chính, logo, biểu tượng, màu, phông chữ, ảnh trang chủ, đầu và chân trang thuộc phần thiết kế. Quản lý cửa hàng không mở được trình sửa giao diện, và menu được khôi phục từ mã nguồn. Muốn đổi, nhờ lập trình viên.

Dành cho quản trị viên: lưu một mẫu trang hoặc phần mẫu trong Site Editor sẽ tạo bản sao che mất các cập nhật thiết kế sau này cho đến khi đặt lại (**⋮ → Reset**). Trang sắp ra mắt cũng vậy.

Ảnh trang chủ hiện là ảnh mẫu do máy tạo, chờ ảnh thật. Muốn thay, gửi ảnh (nên rộng từ 1600 pixel) kèm một dòng mô tả mỗi ảnh. Muốn đổi logo, gửi tệp thiết kế, tốt nhất là SVG, AI hoặc PDF.

## 12.5 Màu sắc và độ dễ đọc

Chữ phải luôn dễ đọc. Trên nền sáng dùng chữ tối (Ink, Stone hoặc Cedar); trên nền tối Forest dùng chữ sáng (Ash, Mist hoặc Gold). Không đặt Gold trên nền sáng, không đặt Cedar trên Forest. Muốn một khu vực nền tối, chọn kiểu **Forest** cho nhóm khối.

## 12.6 Hình ảnh và tệp (thư viện)

**Thư viện** (Media → Library) chứa mọi tệp đã tải lên; bạn tải thêm ngay tại đó. Điền mô tả ảnh (alt text) cho từng ảnh (2.11). Xóa tệp sẽ mất ở mọi nơi đang dùng và không khôi phục được, nên kiểm tra trước. Không dùng ảnh có xì gà, thuốc lá hay khói.

## 12.7 Thanh thông báo

Một dòng ở đầu mọi trang.

1. **WooCommerce → Thanh thông báo**.
2. Tích **Bật**, nhập nội dung (tối đa 160 ký tự, tiếng Anh) và nếu muốn, liên kết như `/collections/gift-sets/`.
3. Có thể đặt **Bắt đầu** và **Kết thúc** (giờ cửa hàng). Để trống thì hiện đến khi bạn tắt.
4. **Lưu thanh thông báo**. Có hiệu lực ngay.

## 12.8 Biểu mẫu liên hệ

**WooCommerce → Biểu mẫu liên hệ** đặt người nhận và tiền tố tiêu đề. Muốn đưa biểu mẫu vào trang, thêm khối **Biểu mẫu liên hệ**. Tin nhắn đến bằng email, địa chỉ trả lời là email của khách; website không lưu gì, nên email không đến nghĩa là mất tin. Việc gửi email **chưa hoạt động**: đừng xuất bản trang Contact hay trông vào biểu mẫu cho đến khi lập trình viên xác nhận tin đã đến.

## 12.9 Công cụ tìm kiếm (SEO)

Tiêu đề và mô tả được điền từ mẫu: sản phẩm dùng mô tả ngắn, danh mục dùng mô tả của nó. Vì vậy hãy viết cho tốt.

Muốn viết riêng cho một trang hay sản phẩm, dùng hộp **SEO** dưới khung soạn (tab **Cài đặt tiêu đề**). Đừng tích các ô "noindex" trừ khi muốn giấu trang khỏi Google. Khi còn ở chế độ sắp ra mắt, công cụ tìm kiếm chỉ thấy trang giới thiệu.

## 12.10 Thông báo cookie

Công cụ xin đồng ý cookie (Complianz) đã cài nhưng việc thiết lập **cần xác nhận trên staging**; màn hình tiếng Anh và chỉ dành cho quản trị viên. Đừng đổi. Nếu không thấy hoặc thấy lỗi, báo lập trình viên.
