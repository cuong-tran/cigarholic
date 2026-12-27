# 11. Email

[Mục lục](README.md)

**Chưa hoạt động:** dịch vụ gửi thư chưa được thiết lập nên website chưa gửi email một cách đáng tin cậy. Đừng trông chờ khách hay nhân viên nhận được thư cho đến khi lập trình viên xác nhận đã gửi được.

## 11.1 Email khách nhận

| Email | Khi nào |
|---|---|
| Đơn tạm giữ | Đang kiểm tra thanh toán |
| Đơn đang xử lý | Đã nhận tiền; có phần "What happens next" |
| Đã gửi hàng, cập nhật lần gửi, xóa lần gửi | Bạn thêm, sửa hoặc xóa lần gửi khi thông báo đang bật |
| Đơn hoàn thành | Bạn tự chuyển đơn sang hoàn thành mà không có lần gửi |
| Hoàn tiền toàn bộ và một phần | Khi có hoàn tiền |
| Đơn đã hủy, đơn thất bại | Đơn bị hủy hoặc thanh toán hỏng |
| Ghi chú cho khách | Bạn thêm ghi chú gửi khách |
| Thông tin đơn hàng | Bạn gửi từ **Đơn hàng hành động** |
| Tài khoản mới, đặt lại mật khẩu | Tạo tài khoản hoặc xin đặt lại mật khẩu |

## 11.2 Email nhân viên nhận

**Đơn mới**, **đơn đã hủy** và **đơn thất bại** (cũng dùng khi thẻ bị khiếu nại) gửi đến địa chỉ email quản trị của website. Cảnh báo sắp hết, hết hàng và đặt trước cũng vậy. Địa chỉ và các thông báo này được đặt lại mỗi bản phát hành: muốn đổi người nhận, hãy nhờ lập trình viên. Tin từ biểu mẫu liên hệ đến địa chỉ đặt tại **WooCommerce → Biểu mẫu liên hệ**.

## 11.3 Vì sao email gửi khách bằng tiếng Anh

Ngôn ngữ của cửa hàng là tiếng Anh với mọi khách. Việc bạn dùng khu quản trị tiếng Việt không đổi điều đó, kể cả khi chính bạn làm phát sinh email. Riêng thông báo "New order" cho nhân viên được viết theo ngôn ngữ của bạn khi việc đổi trạng thái của bạn làm gửi nó.

## 11.4 Xem và sửa nội dung email

1. **WooCommerce → Cài đặt → Email**, bấm vào email.
2. Dùng phần **xem trước** trên màn hình và **Gửi email thử nghiệm** cho chính bạn.
3. Bạn được đổi **Tiêu đề** (Subject), **Tiêu đề email** (Email heading) và **Nội dung thêm** (viết tiếng Anh). Với email giao hàng, tiêu đề bạn đặt sẽ thay chữ của cửa hàng cho mọi đơn.

Người gửi, chân email, màu, logo và công tắc bật tắt được đặt lại ở mỗi bản phát hành.

## 11.5 Khách không nhận được email

1. Kiểm tra địa chỉ trên đơn có gõ sai không.
2. Nhờ khách xem thư mục thư rác.
3. Xem ghi chú đơn: email đã gửi chưa (thông báo có bật, trạng thái có đổi không)?
4. Gửi lại: **Đơn hàng hành động → Gửi thông tin đơn hàng cho khách hàng** (hoặc sửa lần gửi để gửi lại thông báo giao hàng).
5. Vẫn lỗi, hoặc nhiều người báo, thì báo lập trình viên. Nhật ký gửi thư nằm trong plugin gửi thư, chỉ quản trị viên xem được.

Khi email chưa hoạt động, hãy tự gửi thông tin quan trọng từ hộp thư hỗ trợ và ghi chú lại trên đơn.
