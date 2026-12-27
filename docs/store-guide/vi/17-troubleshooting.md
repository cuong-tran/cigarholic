# 17. Xử lý sự cố

[Mục lục](README.md)

## 17.1 Đăng nhập

- **Sai mật khẩu:** website chỉ báo một câu chung. Kiểm tra tên đăng nhập và phím Caps Lock. Khi email chưa hoạt động, nhờ quản trị viên đặt lại.
- **Mã bị từ chối:** kiểm tra giờ điện thoại đặt tự động; dùng mã khôi phục.
- **Chỉ mở được trang hồ sơ:** hãy thiết lập xác thực hai yếu tố (1.3).
- **Thiếu một menu:** vai trò của bạn không có (1.6).

## 17.2 Màn hình và ngôn ngữ

- **Một phần màn hình là tiếng Anh:** tiện ích đó không có bản tiếng Việt (1.4).
- **Khách thấy chữ tiếng Việt:** chữ đó được tạo khi hồ sơ đang tiếng Việt. Chuyển sang tiếng Anh và gõ lại.
- **Sửa rồi mà không đổi:** tải lại trang, rồi thử cửa sổ ẩn danh. Đổi màu, menu hay thiết kế cần lập trình viên.

## 17.3 Sản phẩm và tồn kho

- **SKU không lưu:** sai dạng hoặc đã dùng (2.7).
- **Sản phẩm không hiện ở cửa hàng:** kiểm tra đã xuất bản, chế độ hiển thị trong danh mục và danh mục.
- **Không có nút "Add to cart":** chưa có giá, hết hàng, hoặc biến thể chưa có giá.
- **Không có dòng thời gian gửi:** món đang đặt trước hoặc hết hàng.
- **Không có bảng thông số:** chưa nhập số đo hoặc thuộc tính hiển thị.
- **Phí vận chuyển bằng 0 mà lẽ ra phải tính:** sản phẩm thiếu lớp hoặc sai lớp (8.2).

## 17.4 Đơn hàng và thanh toán

- **Khách bảo đã trả mà đơn đang chờ hoặc thất bại:** kiểm tra bảng điều khiển thanh toán (4.11).
- **Trang thanh toán không có phương thức vận chuyển:** địa chỉ ngoài vùng Hoa Kỳ lục địa.
- **Không tính thuế:** đúng như hiện trạng cho đến khi kết nối Stripe Tax (9.1).
- **Đơn vẫn Đang xử lý sau khi nhập số theo dõi:** còn món chưa gửi, hoặc lần gửi chưa được bấm thực hiện.
- **Khách không nhận email giao hàng:** thông báo bị tắt, đã dùng hành động hàng loạt, hoặc email chưa hoạt động.

## 17.5 Cài đặt tự quay về cũ

Cài đặt bị quay lại giá trị cũ sau bản phát hành là do được giữ trong mã nguồn (1.7). Nhờ lập trình viên.

## 17.6 Cần gửi gì cho lập trình viên

Website nào (chính thức hay staging), bạn đã làm gì, mong đợi gì, điều gì xảy ra, nguyên văn thông báo, số đơn hoặc SKU, ngày giờ kèm múi giờ, và trình duyệt hoặc điện thoại. Gửi ảnh chụp màn hình đã che thông tin khách. Không bao giờ gửi mật khẩu, mã hay khóa.
