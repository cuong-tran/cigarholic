# 4. Đơn hàng

[Mục lục](README.md)

Đơn hàng ở **WooCommerce → Đơn hàng** (Orders). Cửa hàng dùng cách lưu đơn mới của WooCommerce (HPOS); cách làm của bạn không khác gì.

## 4.1 Ý nghĩa các trạng thái

| Trạng thái (tiếng Anh) | Nghĩa là | Bạn làm gì |
|---|---|---|
| **Chờ thanh toán** (Pending payment) | Đã tạo đơn, chưa trả tiền | Không làm gì. Tự hủy sau thời gian giữ hàng |
| **Đang xử lý** (Processing) | Đã trả tiền, chờ gửi | Đóng gói và gửi |
| **Tạm giữ** (On hold) | Đang kiểm tra hoặc bị khiếu nại thanh toán | Không gửi. Đọc ghi chú đơn để biết lý do |
| **Đã hoàn thành** (Completed) | Đã gửi và xong | Không làm gì |
| **Đã hủy** (Cancelled) | Dừng; hàng được trả về kho | Kiểm tra không còn khoản thu chưa hoàn |
| **Đã hoàn lại tiền** (Refunded) | Đã hoàn toàn bộ | Không làm gì |
| **Thất bại** (Failed) | Thanh toán không thành | Khách có thể thử lại; xem 4.11 |
| **Nháp** (Draft) | Lần thanh toán bỏ dở | Bỏ qua |

## 4.2 Từ thanh toán đến giao hàng

1. Khách trả tiền. Công ty thanh toán báo cho cửa hàng và đơn chuyển **Đang xử lý**. Bạn nhận email "New order"; khách nhận email xác nhận (khi email đã được thiết lập).
2. Đọc đơn: mặt hàng, địa chỉ, ghi chú của khách.
3. Lấy hàng và đóng gói tại kho.
4. Nhập số theo dõi (4.8). Khách nhận email giao hàng và đơn tự chuyển **Đã hoàn thành**.
5. Khách theo dõi kiện hàng bằng liên kết.

Đừng gửi hàng chỉ vì trình duyệt của khách hiện lời cảm ơn hay khách gửi ảnh chụp màn hình. Chỉ gửi khi đơn trong khu quản trị là **Đang xử lý**, và nếu thấy bất thường thì kiểm tra trên bảng điều khiển Stripe hoặc PayPal.

## 4.3 Tìm đơn

- Bấm một trạng thái phía trên danh sách để lọc.
- Dùng bộ lọc ngày và khách hàng rồi bấm **Lọc**.
- Gõ vào ô **Tìm đơn hàng**: số đơn, tên, email hoặc địa chỉ.
- **Tùy chọn màn hình** (góc trên bên phải) để chọn cột và số đơn mỗi trang.

## 4.4 Đọc một đơn

Bấm vào đơn. Bạn thấy thông tin thanh toán và giao hàng, các mặt hàng kèm thuế và phí vận chuyển, phương thức thanh toán và mã giao dịch, ghi chú của khách, các ghi chú đơn ở cột phải, và nguồn khách đến (quy kết đơn hàng). Trên một số hộp, tiếng Việt viết hơi lạ, ví dụ "Đơn hàng dữ liệu", "Đơn hàng ghi chú", "Đơn hàng hành động".

## 4.5 Sửa đơn

Chỉ sửa khi đơn chưa được thanh toán hoặc chưa gửi.

- **Địa chỉ:** bấm hình bút chì cạnh địa chỉ, sửa, **Cập nhật**. Xác nhận với khách qua email. Đổi địa chỉ không tự tính lại thuế và phí; bấm **Tính toán lại** và kiểm tra tổng tiền.
- **Mặt hàng:** chỉ sửa được ở đơn chưa trả tiền (**Chờ thanh toán** hoặc **Tạm giữ**): **Thêm mới** (Add item(s)) hoặc bút chì trên từng dòng, rồi **Tính toán lại**.
- **Đơn đã trả tiền mà cần đổi:** đừng sửa mặt hàng. Hoàn tiền và tạo đơn mới, hoặc hoàn phần chênh lệch ([chương 5](05-refunds-and-disputes.md)).
- **Trạng thái:** chọn ở ô **Trạng thái** rồi **Cập nhật**. Đổi trạng thái bằng tay có thể gửi email cho khách và làm thay đổi tồn kho, nên hãy xem kỹ.

## 4.6 Ghi chú đơn hàng

Trong khung ghi chú đơn, gõ nội dung rồi bấm **Thêm ghi chú**.

- **Ghi chú cá nhân** (Private note): chỉ nhân viên thấy. Dùng để ghi cuộc gọi, tin báo trễ, quyết định.
- **Public note to customer** (ghi chú cho khách, màn hình vẫn hiện tiếng Anh): được gửi email cho khách và hiện trong tài khoản của họ. Viết bằng tiếng Anh.

Hệ thống cũng tự ghi (thanh toán, email, vận chuyển). Đừng xóa các ghi chú đó.

## 4.7 Tạo đơn bằng tay

Dùng cho đơn đặt qua điện thoại hoặc email.

1. **WooCommerce → Đơn hàng → Thêm đơn hàng** (Add order).
2. Chọn khách hàng, hoặc để khách vãng lai và điền địa chỉ thanh toán, giao hàng (chỉ Hoa Kỳ).
3. **Thêm mới → Thêm (các) sản phẩm**, chọn sản phẩm và số lượng.
4. **Thêm mới → Thêm vận chuyển**, nhập số tiền đúng như trang thanh toán sẽ tính ([chương 8](08-shipping.md)); thêm mã ưu đãi nếu cần.
5. Bấm **Tính toán lại**, kiểm tra thuế và tổng.
6. Giữ trạng thái **Chờ thanh toán** và bấm **Tạo**.
7. Gửi khách liên kết trả tiền: ở **Đơn hàng hành động**, chọn **Gửi thông tin đơn hàng cho khách hàng** rồi áp dụng. Khách trả tiền trên website. Hoặc sao chép liên kết trang thanh toán cho khách từ đơn.

Không bao giờ nhận số thẻ qua điện thoại, chat hay email, và không nhập số thẻ của khách vào bất cứ đâu. Thanh toán trực tuyến **chưa hoạt động**.

## 4.8 Gửi hàng: số theo dõi và email giao hàng

1. Mở đơn, bấm nhãn **Không có lần thực hiện đơn hàng nào** (No fulfillments) ở góc trên bên phải cạnh trạng thái (hoặc nhãn xám ở dòng đơn trong danh sách).
2. Một khung hiện các mặt hàng, đã tích sẵn. Nếu kiện này chỉ có một phần, bỏ tích những món còn lại.
3. Ở **Thông tin vận chuyển**, giữ mục **Số theo dõi**, dán số vào và bấm **Find info**. Hãng và liên kết theo dõi được điền. Nếu sai hãng, dùng **Chọn nhà cung cấp của bạn theo cách thủ công**; hãng không có trong danh sách thì chọn **Nhập thủ công** rồi gõ tên và liên kết.
4. Để **Thông báo thực hiện đơn hàng** đang bật để khách nhận email.
5. Bấm **Thực hiện các mục**. Nhãn chuyển **Đã thực hiện** hoặc **Đã thực hiện một phần**.

Sau đó, tự động:

- Khách được email báo đơn (hoặc một phần, hoặc phần còn lại) đã gửi, có tên hãng, số theo dõi và nút bấm.
- Khi mọi mặt hàng đã gửi, đơn chuyển từ **Đang xử lý** sang **Đã hoàn thành**. Email "Completed order" không được gửi trong trường hợp này. Đơn bạn tự chuyển hoàn thành mà không nhập lần gửi thì vẫn gửi.
- Đơn **Tạm giữ** vẫn ở tạm giữ dù bạn nhập lần gửi. Đừng gửi hàng.
- Khách có tài khoản thấy "It has shipped." và số theo dõi trong tài khoản.

**Đừng dùng** hành động hàng loạt **Đánh dấu là đã thực hiện**: nó đánh dấu đã gửi mà không có số theo dõi và không báo cho ai.

## 4.9 Sửa hoặc xóa lần gửi

Mở khung, bấm vào lần gửi, chọn **Chỉnh sửa thực hiện đơn hàng**, sửa rồi lưu. Nếu thông báo đang bật, khách nhận email cập nhật. **Xóa thực hiện đơn hàng** bỏ lần gửi nhập nhầm; tắt thông báo trước nếu không muốn khách nhận tin đã hủy. Đơn đã hoàn thành vẫn giữ hoàn thành: nếu chưa gửi gì, tự chuyển về **Đang xử lý**. Nếu bạn hoàn tiền các món chưa gửi, đơn không tự hoàn thành: hãy tự chuyển sang **Đã hoàn thành** khi các món đã gửi đang trên đường.

## 4.10 Khi sẽ gửi trễ hơn cam kết

Quy định Hoa Kỳ về bán hàng từ xa yêu cầu lời hứa thời gian gửi phải có cơ sở. Nếu sắp gửi trễ:

1. Đổi **Thời gian gửi hàng** trước ([chương 8](08-shipping.md)), và thêm thanh thông báo nếu trễ tạm thời.
2. Email từng khách bị ảnh hưởng trước ngày đã hứa, báo ngày mới và nói rõ họ được hủy để hoàn toàn bộ tiền. Nếu trễ lần hai, khách phải đồng ý, nếu không đơn bị hủy và hoàn tiền.
3. Ghi trên mỗi đơn bạn đã báo gì và khi nào (ghi chú cá nhân).

## 4.11 Đơn thất bại và chưa trả tiền

Đơn **Chờ thanh toán** và **Thất bại** chưa được trả tiền: đừng gửi. Khách có thể trả lại bằng liên kết trong email hoặc tài khoản. Nếu khách nói đã trả mà đơn vẫn thất bại hoặc chờ, tra giao dịch trên bảng điều khiển Stripe hoặc PayPal theo số tiền, giờ và email. Nếu tiền đã bị trừ, đừng tạo lại đơn; báo lập trình viên (có thể tin báo từ công ty thanh toán chưa đến được cửa hàng).

## 4.12 Hủy đơn

Xem [chương 5](05-refunds-and-disputes.md), mục 5.4.

## 4.13 In và xuất đơn

- **In:** mở đơn và dùng chức năng in của trình duyệt. Chưa cài tiện ích phiếu đóng gói hay hóa đơn.
- **Xuất:** danh sách đơn cơ bản không xuất CSV. Cần số liệu, dùng **Phân tích → Đơn hàng** và nút **Tải xuống** ([chương 13](13-analytics-and-reports.md)).
