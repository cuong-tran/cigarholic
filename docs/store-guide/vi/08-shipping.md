# 8. Vận chuyển

[Mục lục](README.md)

## 8.1 Giao đến đâu

Cửa hàng chỉ giao trong **vùng Hoa Kỳ lục địa** (48 bang liền nhau và Washington, D.C.). Không giao quốc tế. Địa chỉ ở Alaska, Hawaii và các lãnh thổ Hoa Kỳ vẫn điền được nhưng không có phương thức vận chuyển nên khách không đặt được. Địa chỉ quân đội (APO/FPO) cũng không được giao.

## 8.2 Khu vực, phương thức và lớp

Ở **WooCommerce → Cài đặt → Vận chuyển**:

- **Khu vực giao hàng:** "Contiguous US" (một phương thức **Đồng giá**) và "Alaska, Hawaii and US territories" (cố ý không có phương thức).
- **Lớp vận chuyển** (mục **Mức phân loại**): Humidors, Cabinet humidors (oversized), Accessories.

Phí đồng giá tính một lần cho mỗi đơn, theo lớp đắt nhất trong giỏ. Hiện humidor và humidor dạng tủ giao miễn phí (phí đã gộp vào giá); phụ kiện có một mức phí cố định. Mức này là số tạm cho đến khi chủ cửa hàng quyết định giá; xem số hiện tại trong cài đặt **Đồng giá**. Đơn có cả humidor và phụ kiện chỉ trả phí phụ kiện một lần.

Sản phẩm không có lớp vận chuyển được giao miễn phí.

## 8.3 Đổi phí và miễn phí vận chuyển

Khu vực và mức phí đồng giá được chương trình đặt lại mỗi bản phát hành, nên đừng sửa trong khu quản trị: sau khi chủ cửa hàng chốt giá, hãy nhờ lập trình viên.

Phương thức **Miễn phí vận chuyển** (theo mức đơn tối thiểu hoặc bằng mã) chưa được thiết lập. Có thể thêm trong khu vực (**Thêm phương thức vận chuyển**) và nó được giữ qua các bản phát hành, nhưng đây là quyết định về giá của chủ cửa hàng. Chuyển hồ sơ sang tiếng Anh trước khi thêm, và đặt tên phương thức bằng tiếng Anh.

## 8.4 Thời gian gửi hàng

Cửa hàng hứa số ngày làm việc từ lúc đặt đến lúc giao cho hãng vận chuyển, với hàng còn trong kho. Con số này hiện ở trang sản phẩm, dưới từng món trong giỏ và trang thanh toán, trên trang xác nhận đơn, trong email đơn hàng, ở trang chủ và phần hỏi đáp.

1. **WooCommerce → Cài đặt → Vận chuyển → Cài đặt vận chuyển**, kéo xuống **Thời gian gửi hàng**.
2. Nhập **Gửi hàng sớm nhất sau** và **Gửi hàng chậm nhất trong vòng** (ngày làm việc, 1 đến 60). Cùng một số ở cả hai ô thì hiện một con số.
3. **Lưu thay đổi**. Mọi thông báo đổi ngay.

Luôn giữ đúng sự thật. Nếu sắp gửi trễ, đổi ở đây trước (xem 4.10).

## 8.5 Cân nặng và kích thước kiện

Nhập cân nặng (pound) và kích thước (inch) cho mọi sản phẩm ([chương 2](02-products.md)). Phí hiện tại không phụ thuộc vào chúng, nhưng bảng thông số và kho thì cần.

## 8.6 Theo dõi và sự cố giao hàng

Nhập số theo dõi như 4.8. Khách theo dõi trên trang của hãng. Kiện thất lạc hoặc hư hỏng: thu ảnh và số theo dõi, mở khiếu nại với hãng và làm theo [chương 14](14-customer-service.md).

## 8.7 Chuyển đơn sang kho

Cách đơn đến được kho (danh sách, cổng thông tin hay công ty logistics) **chưa được quyết định**. Trong lúc này, người quản lý gửi thông tin đơn cho kho rồi dán số theo dõi nhận lại vào đơn.
