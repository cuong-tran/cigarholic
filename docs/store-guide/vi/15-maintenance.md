# 15. Bảo trì

[Mục lục](README.md)

## 15.1 Trạng thái WooCommerce

**WooCommerce → Trạng thái** có: **Trạng thái hệ thống** (thông tin website, hữu ích cho lập trình viên), **Công cụ**, **Nhật ký** và **Hành động theo lịch trình**. Chỉ xem thì an toàn. Đừng chạy gì trong **Công cụ** nếu lập trình viên không yêu cầu; có thao tác xóa dữ liệu.

## 15.2 Hành động theo lịch trình

Cửa hàng làm một số việc sau: hủy đơn chưa trả, gửi vài email, bắt đầu và kết thúc giảm giá. **WooCommerce → Trạng thái → Hành động theo lịch trình** liệt kê chúng. Vài việc đang chờ là bình thường. Nhiều việc **thất bại**, hoặc việc chờ đã quá giờ, nghĩa là có vấn đề: báo lập trình viên.

Bộ hẹn giờ trên máy chủ để chạy chúng đúng phút **chưa hoạt động** trên cả hai website, nên việc theo giờ có thể trễ hoặc không chạy, nhất là trên staging.

## 15.3 Nhật ký

**WooCommerce → Trạng thái → Nhật ký** ghi lại lỗi. Mục riêng của cửa hàng nằm dưới nguồn `cigarholic`; tiện ích thanh toán có nhật ký riêng. Nhật ký có thể chứa thông tin khách: chỉ gửi riêng cho lập trình viên.

## 15.4 Cập nhật

Lập trình viên cập nhật WordPress, WooCommerce và các tiện ích qua bản phát hành mới: thử trên staging, rồi chủ cửa hàng duyệt cho website chính thức. **Không bao giờ cập nhật từ màn hình Plugins hay Updates**, không cài hay gỡ plugin. Quản lý cửa hàng không làm được; quản trị viên cũng không nên.

## 15.5 Sao lưu

Lập trình viên và chủ cửa hàng lo sao lưu. Trước mỗi bản phát hành, cơ sở dữ liệu được sao tự động. Sao lưu định kỳ ra nơi khác **chưa hoạt động**. Vì vậy trước mọi thay đổi lớn, hãy xuất sản phẩm (3.6); nếu mất hoặc sai dữ liệu, dừng lại, đừng tự sửa bằng tay, và báo chủ cửa hàng ngay, ghi lại thời điểm.

## 15.6 Khi website không vào được

1. Thử từ thiết bị và mạng khác.
2. Ghi lại thời điểm và những gì bạn thấy.
3. Báo chủ cửa hàng và lập trình viên. Giám sát tự động **chưa hoạt động**, nên đừng nghĩ rằng họ đã biết.

## 15.7 Tài khoản và quyền truy cập

Mỗi người một tài khoản với vai trò thấp nhất đủ làm việc. Khi có người nghỉ, nhờ quản trị viên xóa tài khoản ngay trong ngày.
