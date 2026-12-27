# 7. Thanh toán

[Mục lục](README.md)

**Chưa hoạt động:** cả Stripe và PayPal đều chưa được kết nối. Cửa hàng chưa nhận được tiền thật. Nội dung dưới đây áp dụng khi chủ cửa hàng đã kết nối.

## 7.1 Hai nhà cung cấp

- **Stripe** xử lý thẻ và ví điện tử (Apple Pay, Google Pay, Link).
- **PayPal** xử lý thanh toán PayPal (cùng Venmo và Pay Later nếu được bật).

Cài đặt của họ ở menu **Thanh toán**, hoặc **WooCommerce → Cài đặt → Thanh toán**. Các màn hình này là tiếng Anh.

## 7.2 Đâu là sự thật

Tiền được ghi nhận tại Stripe và PayPal. Cửa hàng biết có thanh toán nhờ tin báo họ gửi đến website (gọi là "webhook"), không phải từ trình duyệt của khách. Vì vậy trạng thái đơn là chỉ dẫn thường ngày, còn bảng điều khiển của nhà cung cấp là bằng chứng cuối cùng. Nếu hai bên khác nhau, tin bảng điều khiển và báo lập trình viên.

## 7.3 Chế độ thử và chế độ thật

**Test mode** (Stripe) và **sandbox** (PayPal) dùng tiền giả để thử thanh toán. **Live** nhận tiền thật. Chỉ thử trên staging; khóa live không bao giờ đặt trên staging. Đừng tự đổi chế độ: trên website chính thức, làm vậy sẽ ngừng nhận tiền thật hoặc nhận tiền giả.

## 7.4 Tiền về ngân hàng và phí

Việc chuyển tiền về ngân hàng công ty, phí và khoản giữ lại xem trên bảng điều khiển Stripe và PayPal, không ở WordPress. Chủ cửa hàng nắm các tài khoản này.

## 7.5 Bạn được và không được đổi gì

| Bạn được | Không làm nếu chưa có chủ cửa hàng |
|---|---|
| Xem cài đặt và thông tin thanh toán của đơn | Kết nối, ngắt hoặc kết nối lại tài khoản |
| Hoàn tiền đơn ([chương 5](05-refunds-and-disputes.md)) | Bật hoặc tắt phương thức thanh toán |
| | Đổi chế độ test/live, cách thu tiền, tên hiện trên sao kê hay quy tắc chống gian lận |

**Khóa và mật khẩu:** chỉ nhập qua màn hình kết nối của chính nhà cung cấp, và trên website chính thức chỉ chủ cửa hàng làm. Không bao giờ chép khóa vào ghi chú, email, chat hay tài liệu, và không gửi khóa cho lập trình viên.

## 7.6 Khi thanh toán gặp sự cố

Khách không trả được: hỏi thời điểm, số tiền, trình duyệt hoặc điện thoại và nguyên văn thông báo lỗi (không bao giờ hỏi số thẻ). Xem ghi chú đơn và bảng điều khiển. Đề nghị thử thẻ hoặc cách khác. Nếu nhiều khách cùng lỗi, báo ngay chủ cửa hàng và lập trình viên, và cân nhắc đặt thanh thông báo.
