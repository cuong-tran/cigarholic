# 6. Khách hàng và quyền riêng tư

[Mục lục](README.md)

## 6.1 Tài khoản và khách vãng lai

Khách có thể mua không cần tài khoản, hoặc tích một ô ở bước thanh toán để tạo tài khoản; mật khẩu được gửi qua email. Không có trang đăng ký riêng. Tài khoản cho phép khách xem đơn và địa chỉ đã lưu ở **My account**.

## 6.2 Tìm khách hàng

- **WooCommerce → Khách hàng** liệt kê mọi người đã đặt hàng, số đơn, tổng đã chi và lần hoạt động cuối. Có thể tìm kiếm và tải danh sách.
- **Tài khoản → Tất cả người dùng** liệt kê tài khoản. Quản lý cửa hàng chỉ sửa được tài khoản khách hàng.
- Tìm đơn của khách vãng lai bằng email trong **WooCommerce → Đơn hàng**.

## 6.3 Đổi địa chỉ hoặc hỗ trợ tài khoản

Với đơn đã có, sửa địa chỉ trên đơn (4.5). Với các đơn sau, khách tự đổi ở **My account → Addresses**. Bạn có thể sửa tài khoản khách trong **Tài khoản**, nhưng trước hết hãy chắc đúng là khách đó (trả lời đến email của tài khoản). Không bao giờ hỏi hay đặt mật khẩu hộ khách qua chat hoặc điện thoại; khách dùng **Quên mật khẩu** (hoạt động khi email đã được thiết lập).

## 6.4 Yêu cầu về dữ liệu cá nhân

Khách có thể xin bản sao dữ liệu hoặc yêu cầu xóa.

1. Trả lời đã nhận yêu cầu, và xác nhận yêu cầu đến từ đúng email của tài khoản.
2. Nhờ quản trị viên. Chỉ quản trị viên dùng được **Công cụ → Xuất dữ liệu cá nhân** và **Công cụ → Xóa dữ liệu cá nhân**; hệ thống gửi email cho khách xác nhận rồi xuất hoặc xóa dữ liệu tài khoản và đơn hàng (cần email hoạt động, hiện **chưa hoạt động**).
3. Hồ sơ kế toán và thuế có thể phải giữ lại; chủ cửa hàng quyết định xóa gì.
4. Danh sách đăng ký email và dữ liệu ở công ty thanh toán tách riêng. Lập trình viên xóa địa chỉ khỏi danh sách đăng ký; dữ liệu ở Stripe và PayPal xử lý với các công ty đó.

Ghi lại ngày nhận và ngày hoàn tất mỗi yêu cầu.

## 6.5 Danh sách đăng ký email

Người để lại email ở trang sắp ra mắt hoặc biểu mẫu cuối trang được lưu ở **WooCommerce → Đăng ký email** (Signups).

1. Mở trang để xem tổng số và các địa chỉ mới nhất.
2. **Tải xuống CSV** lấy toàn bộ danh sách để đưa vào nền tảng email (chưa chọn).

Đây là dữ liệu cá nhân: chỉ tải lên nền tảng email, không chia sẻ, xong thì xóa tệp. Địa chỉ trùng không được lưu hai lần. Màn hình này không cho xóa từng dòng; hãy nhờ lập trình viên.

## 6.6 Giữ an toàn dữ liệu khách

Không chép dữ liệu khách vào chat, email cá nhân hay nơi công khai. Chỉ xuất những gì cần và xóa tệp khi xong. Nếu nghi ngờ tài khoản hoặc dữ liệu bị lộ, báo chủ cửa hàng ngay.
