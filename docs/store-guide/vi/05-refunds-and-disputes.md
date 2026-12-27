# 5. Hoàn tiền, hủy đơn và khiếu nại thanh toán

[Mục lục](README.md)

## 5.1 Hai loại nút hoàn tiền

Trên đơn, nút **Hoàn tiền** (Refund) mở các ô hoàn tiền. Sau đó có hai lựa chọn:

- **Hoàn tiền $X thông qua Stripe** (hoặc PayPal): trả tiền về cho khách. Đây là lựa chọn bình thường.
- **Hoàn tiền $X bằng tay** (Refund $X manually): chỉ ghi vào cửa hàng. **Không có đồng nào được chuyển.** Chỉ dùng khi bạn đã trả tiền bằng cách khác, hoặc đơn được thanh toán ngoài cửa hàng.

## 5.2 Hoàn toàn bộ

1. Mở đơn, bấm **Hoàn tiền**.
2. Nhập số lượng cho mọi dòng, cùng tiền vận chuyển và thuế, sao cho tổng bằng số khách đã trả.
3. Ghi lý do.
4. Chỉ tích **Nhập lại kho các mặt hàng đã hoàn tiền** khi hàng đã về (hoặc chưa hề rời kho) và còn bán được.
5. Bấm **Hoàn tiền $X thông qua …** và xác nhận.
6. Kiểm tra: trạng thái là **Đã hoàn lại tiền**, ghi chú đơn có lần hoàn, và tiền hiện trên bảng điều khiển Stripe hoặc PayPal. Khách nhận email hoàn tiền.

## 5.3 Hoàn một phần

Làm tương tự nhưng chỉ nhập số lượng hoặc số tiền cần hoàn (ví dụ một trong hai món, hoặc giảm giá vì một góc bị hỏng). Đơn giữ nguyên trạng thái và khách được báo hoàn một phần. Hoàn tiền không thể hoàn tác: kiểm tra con số trước khi bấm.

## 5.4 Hủy đơn

- **Chưa trả tiền:** đặt trạng thái **Đã hủy** rồi **Cập nhật**. Hàng tự trở về kho.
- **Đã trả nhưng chưa gửi:** hoàn toàn bộ trước (5.2) bằng nút chuyển tiền, đơn sẽ thành **Đã hoàn lại tiền**. Đừng chỉ đặt **Đã hủy**: cách đó không trả lại tiền.
- **Đã gửi:** xử lý như trả hàng ([chương 14](14-customer-service.md)).

## 5.5 Khiếu nại thanh toán (dispute, chargeback)

Khiếu nại nghĩa là khách yêu cầu ngân hàng hoặc PayPal lấy lại tiền. Thời hạn ngắn, quá hạn là thua.

**Thẻ (Stripe):** khi có khiếu nại, đơn chuyển **Tạm giữ**, ghi chú đơn yêu cầu phản hồi và bạn nhận email "đơn thất bại". Đừng gửi hàng. Mở khiếu nại trên bảng điều khiển Stripe và trả lời ở đó kèm: bằng chứng giao hàng (hãng và số theo dõi), thông tin đơn, email trao đổi với khách. Thắng thì đơn trở về trạng thái cũ; thua thì hiện **Thất bại**. Stripe thu phí cho khiếu nại.

**PayPal:** theo dõi tài khoản PayPal và email của PayPal để biết có vụ mới, rồi trả lời tại Resolution Centre của PayPal. Đừng trông chờ đơn hàng trong cửa hàng báo cho bạn. Nếu PayPal đảo giao dịch, cửa hàng đánh dấu đơn **Đã hủy**.

Ghi chú cá nhân những gì đã gửi và lúc nào. Không hoàn tiền một đơn đang khiếu nại khi chưa hỏi chủ cửa hàng: có thể trả tiền hai lần.

## 5.6 Khách không nhận được tiền hoàn

Ngân hàng có thể mất vài ngày làm việc. Kiểm tra ghi chú đơn và bảng điều khiển thanh toán. Nếu bảng điều khiển không có lần hoàn nào, nghĩa là bạn đã bấm nút hoàn bằng tay: hãy hoàn trên bảng điều khiển hoặc dùng nút chuyển tiền, sau khi xác nhận với chủ cửa hàng rằng tiền chưa được trả.
