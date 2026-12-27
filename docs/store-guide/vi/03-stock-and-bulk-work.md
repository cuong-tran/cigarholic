# 3. Tồn kho, sửa hàng loạt và tệp dữ liệu sản phẩm

[Mục lục](README.md)

## 3.1 Tồn kho hoạt động thế nào

Cửa hàng tự đếm tồn. Đơn được thanh toán thì số giảm; đơn bị hủy thì số tăng lại. Ở bước thanh toán, đơn chưa trả tiền giữ hàng trong 60 phút, sau đó đơn bị hủy và hàng được trả về (việc hủy này chạy bằng tác vụ định kỳ, xem [chương 15](15-maintenance.md)).

## 3.2 Đặt hoặc sửa số tồn

1. Sửa sản phẩm (hoặc biến thể).
2. Tab **Kiểm kê kho hàng**: tích **Theo dõi số lượng tồn kho cho sản phẩm này** (ở biến thể là **Quản lý tồn kho?**).
3. Nhập **Số lượng** thực có và cập nhật.

Hãy đếm hàng trên kệ trước khi sửa số. Cũng có thể đổi số tồn bằng **Chỉnh sửa nhanh** trong danh sách sản phẩm.

## 3.3 Sắp hết và hết hàng

Bạn nhận email khi tồn xuống đến mức thấp (mặc định 2 cho cả cửa hàng, trừ khi sản phẩm đặt **Ngưỡng sắp hết hàng** riêng) và khi về 0. Email gửi đến địa chỉ quản trị của website, và chỉ đến được khi việc gửi email đã được thiết lập. Xem báo cáo tồn kho ở [chương 13](13-analytics-and-reports.md). Ô **Bán riêng lẻ** giới hạn mỗi đơn chỉ mua một.

## 3.4 Đặt hàng trước (backorder)

Ở **Cho phép đặt hàng trước?** chọn:

- **Không cho phép** (bình thường): hết số thì hiện hết hàng.
- **Cho phép, nhưng phải thông báo cho khách hàng** (nên dùng nếu nhận đặt trước): trang sản phẩm và giỏ hàng báo cho khách biết đang chờ hàng trước khi mua.
- **Cho phép**: nhận đơn mà không báo. Tránh dùng.

Với hàng đặt trước, trang đơn hàng và email nói với khách rằng hàng sẽ gửi khi về kho, rằng bạn sẽ email ngày dự kiến, và khách được hủy để nhận lại toàn bộ tiền. Vì vậy bạn phải làm đúng: email cho từng khách ngày gửi dự kiến và ghi chú trên đơn. Hàng đặt trước không được hứa thời gian gửi.

## 3.5 Sửa nhiều sản phẩm cùng lúc

1. Mở **Sản phẩm → Tất cả sản phẩm**, lọc hoặc tìm.
2. Tích các sản phẩm, chọn **Chỉnh sửa** trong **Hành động hàng loạt**, bấm **Áp dụng**.
3. Chỉ đổi các trường cần thiết (giá, giá khuyến mãi, tồn kho, trạng thái, danh mục, lớp vận chuyển). Trường để **— Không đổi —** giữ nguyên.
4. Bấm **Cập nhật**.

Không có nút hoàn tác. Kiểm tra lại lựa chọn, thử trên staging khi chưa chắc, và xem lại vài sản phẩm sau đó. Đổi giá sẽ áp dụng cho cả từng biến thể.

## 3.6 Xuất sản phẩm ra tệp

1. **Sản phẩm → Tất cả sản phẩm → Xuất ra** (Export).
2. Giữ tất cả cột, và ở **Xuất các thẻ meta tùy chỉnh?** tích **Có, xuất tất cả các thẻ meta tuỳ chỉnh** để có cả thông số và dữ liệu tuân thủ.
3. Bấm **Tạo tệp CSV**, mở bằng bảng tính.

Hãy xuất một bản trước mọi thay đổi lớn, để có chỗ lấy lại giá trị cũ.

## 3.7 Nhập sản phẩm từ tệp

Tệp mẫu là [`docs/templates/products-import-template.csv`](../../templates/products-import-template.csv); ý nghĩa từng cột ở [`docs/catalog.md`](../../catalog.md), mục 7 (tiếng Anh).

1. Thử trên staging trước.
2. Lưu bảng tính dạng CSV mã hóa UTF-8.
3. **Sản phẩm → Tất cả sản phẩm → Nhập vào** (Import), chọn tệp.
4. Muốn sửa sản phẩm đã có, tích **Cập nhật các sản phẩm hiện có** (ghép theo SKU hoặc ID). Không tích thì chỉ tạo sản phẩm mới.
5. Bấm **Tiếp tục**, kiểm tra từng **Tên cột** đã nối đúng trường, rồi **Chạy trình nhập**.
6. Mở vài sản phẩm vừa nhập để kiểm tra.

Quan trọng: cột **Shipping class** phải ghi đúng y tên ở **WooCommerce → Cài đặt → Vận chuyển → Mức phân loại**. Viết khác sẽ tạo lớp mới chưa có phí, và sản phẩm đó được giao miễn phí. Tệp mẫu dùng tên ngắn hơn tên lớp trên cửa hàng: hãy sửa lại. Việc nhập không kiểm tra dạng SKU.

## 3.8 Sản phẩm mẫu

Sản phẩm tập dượt có chữ "Sample" trong tên và SKU bắt đầu bằng `SAMPLE-`. Chúng chỉ tồn tại trên staging và không được có trên website chính thức. Trên staging, lập trình viên có thể tạo lại chúng nên xóa ở đó không sao.

Trước khi mở bán, xác nhận website chính thức không còn:

1. **Sản phẩm → Tất cả sản phẩm**, tìm `SAMPLE`.
2. Nếu có, tích tất cả, chọn **Chuyển tới thùng rác** trong **Hành động hàng loạt**, **Áp dụng**, rồi vào thùng rác và xóa vĩnh viễn.
3. Trong **Thư viện**, xóa ảnh có chữ "Sample image" mà không sản phẩm nào dùng.
