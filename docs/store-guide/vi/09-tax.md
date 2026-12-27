# 9. Thuế bán hàng

[Mục lục](README.md)

Chương này chỉ cho biết xem ở đâu. Đây không phải tư vấn thuế; câu hỏi về thuế chuyển cho chủ cửa hàng và kế toán.

## 9.1 Thuế được thiết lập thế nào

Giá bạn nhập và giá hiển thị **chưa gồm thuế**. Thuế cộng thêm ở bước thanh toán theo địa chỉ giao hàng, tính trên hàng hóa và phí vận chuyển, hiển thị thành dòng riêng. Thuế suất lấy từ **Stripe Tax** (dịch vụ gắn với tài khoản Stripe).

**Chưa hoạt động:** Stripe Tax chưa được kết nối, nên trang thanh toán hiện không tính thuế. Chủ cửa hàng sẽ kết nối và đăng ký tại các bang phải thu thuế trước khi mở bán.

## 9.2 Xem thuế

- Trên đơn: các dòng thuế nằm dưới danh sách hàng và trong phần tổng tiền.
- Theo kỳ: **Phân tích → Thuế** (theo thuế suất, tải xuống được).
- Tờ khai thuế nộp từ bảng điều khiển Stripe Tax hoặc do kế toán làm.

## 9.3 Cài đặt thuế của sản phẩm

Giữ **Trạng thái thuế** của sản phẩm là chịu thuế. Stripe Tax có thể cần mã thuế cho từng sản phẩm; ô đó nằm ở đâu thì **cần xác nhận trên staging** sau khi kết nối Stripe Tax. Không tự đổi cài đặt thuế hay thêm thuế suất bằng tay. Nếu khách bảo thuế sai, ghi lại địa chỉ và số đơn rồi chuyển chủ cửa hàng.
