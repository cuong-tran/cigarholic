# Hướng dẫn quản lý cửa hàng Cigarholic

Tài liệu dành cho quản lý cửa hàng: cách vận hành cửa hàng trong khu quản trị WordPress, theo từng công việc.

Đây là sổ tay dành cho quản lý cửa hàng (ORD-05). Bản tiếng Anh, [store-guide.en.md](store-guide.en.md), có cùng số mục và cùng nội dung: khi sửa, hãy sửa cả hai bản trong cùng một pull request. Các thông tin kinh doanh như địa chỉ, giá, phí và thời hạn không được chép vào đây; tài liệu chỉ chỗ cài đặt chúng. Tài liệu chưa có ảnh chụp màn hình.

## Mục lục

- [1. Bắt đầu](#1-bắt-đầu)
  - [1.1 Hai bản của cửa hàng](#11-hai-bản-của-cửa-hàng)
  - [1.2 Đăng nhập và đăng xuất](#12-đăng-nhập-và-đăng-xuất)
  - [1.3 Xác thực hai yếu tố](#13-xác-thực-hai-yếu-tố)
  - [1.4 Dùng khu quản trị bằng tiếng Việt hoặc tiếng Anh](#14-dùng-khu-quản-trị-bằng-tiếng-việt-hoặc-tiếng-anh)
  - [1.5 Trang quản trị và menu chính](#15-trang-quản-trị-và-menu-chính)
  - [1.6 Vai trò và quyền hạn](#16-vai-trò-và-quyền-hạn)
  - [1.7 Những gì không nên tự thay đổi](#17-những-gì-không-nên-tự-thay-đổi)
  - [1.8 Chế độ sắp ra mắt](#18-chế-độ-sắp-ra-mắt)
  - [1.9 Giờ của cửa hàng](#19-giờ-của-cửa-hàng)
- [2. Sản phẩm](#2-sản-phẩm)
  - [2.1 Chuẩn bị trước khi thêm sản phẩm](#21-chuẩn-bị-trước-khi-thêm-sản-phẩm)
  - [2.2 Sản phẩm đơn giản hay có biến thể](#22-sản-phẩm-đơn-giản-hay-có-biến-thể)
  - [2.3 Thêm sản phẩm đơn giản](#23-thêm-sản-phẩm-đơn-giản)
  - [2.4 Thêm sản phẩm có biến thể](#24-thêm-sản-phẩm-có-biến-thể)
  - [2.5 Danh mục (bộ sưu tập)](#25-danh-mục-bộ-sưu-tập)
  - [2.6 Thuộc tính](#26-thuộc-tính)
  - [2.7 SKU: mã sản phẩm](#27-sku-mã-sản-phẩm)
  - [2.8 Bảng thông số kỹ thuật](#28-bảng-thông-số-kỹ-thuật)
  - [2.9 Trường tuân thủ (nội bộ)](#29-trường-tuân-thủ-nội-bộ)
  - [2.10 Lớp vận chuyển, cân nặng và kích thước](#210-lớp-vận-chuyển-cân-nặng-và-kích-thước)
  - [2.11 Ảnh và mô tả ảnh (alt text)](#211-ảnh-và-mô-tả-ảnh-alt-text)
  - [2.12 Giá và giá khuyến mãi](#212-giá-và-giá-khuyến-mãi)
  - [2.13 Chế độ hiển thị](#213-chế-độ-hiển-thị)
  - [2.14 Sửa, sao chép và xóa](#214-sửa-sao-chép-và-xóa)
  - [2.15 Kiểm tra sản phẩm](#215-kiểm-tra-sản-phẩm)
- [3. Tồn kho, sửa hàng loạt và tệp dữ liệu sản phẩm](#3-tồn-kho-sửa-hàng-loạt-và-tệp-dữ-liệu-sản-phẩm)
  - [3.1 Tồn kho hoạt động thế nào](#31-tồn-kho-hoạt-động-thế-nào)
  - [3.2 Đặt hoặc sửa số tồn](#32-đặt-hoặc-sửa-số-tồn)
  - [3.3 Sắp hết và hết hàng](#33-sắp-hết-và-hết-hàng)
  - [3.4 Đặt hàng trước (backorder)](#34-đặt-hàng-trước-backorder)
  - [3.5 Sửa nhiều sản phẩm cùng lúc](#35-sửa-nhiều-sản-phẩm-cùng-lúc)
  - [3.6 Xuất sản phẩm ra tệp](#36-xuất-sản-phẩm-ra-tệp)
  - [3.7 Nhập sản phẩm từ tệp](#37-nhập-sản-phẩm-từ-tệp)
  - [3.8 Sản phẩm mẫu](#38-sản-phẩm-mẫu)
- [4. Đơn hàng](#4-đơn-hàng)
  - [4.1 Ý nghĩa các trạng thái](#41-ý-nghĩa-các-trạng-thái)
  - [4.2 Từ thanh toán đến giao hàng](#42-từ-thanh-toán-đến-giao-hàng)
  - [4.3 Tìm đơn](#43-tìm-đơn)
  - [4.4 Đọc một đơn](#44-đọc-một-đơn)
  - [4.5 Sửa đơn](#45-sửa-đơn)
  - [4.6 Ghi chú đơn hàng](#46-ghi-chú-đơn-hàng)
  - [4.7 Tạo đơn bằng tay](#47-tạo-đơn-bằng-tay)
  - [4.8 Gửi hàng: số theo dõi và email giao hàng](#48-gửi-hàng-số-theo-dõi-và-email-giao-hàng)
  - [4.9 Sửa hoặc xóa lần gửi](#49-sửa-hoặc-xóa-lần-gửi)
  - [4.10 Khi sẽ gửi trễ hơn cam kết](#410-khi-sẽ-gửi-trễ-hơn-cam-kết)
  - [4.11 Đơn thất bại và chưa trả tiền](#411-đơn-thất-bại-và-chưa-trả-tiền)
  - [4.12 Hủy đơn](#412-hủy-đơn)
  - [4.13 In và xuất đơn](#413-in-và-xuất-đơn)
- [5. Hoàn tiền, hủy đơn và khiếu nại thanh toán](#5-hoàn-tiền-hủy-đơn-và-khiếu-nại-thanh-toán)
  - [5.1 Hai loại nút hoàn tiền](#51-hai-loại-nút-hoàn-tiền)
  - [5.2 Hoàn tiền toàn bộ](#52-hoàn-tiền-toàn-bộ)
  - [5.3 Hoàn một phần](#53-hoàn-một-phần)
  - [5.4 Hủy đơn](#54-hủy-đơn)
  - [5.5 Khiếu nại thanh toán (dispute, chargeback)](#55-khiếu-nại-thanh-toán-dispute-chargeback)
  - [5.6 Khách không nhận được tiền hoàn](#56-khách-không-nhận-được-tiền-hoàn)
- [6. Khách hàng và quyền riêng tư](#6-khách-hàng-và-quyền-riêng-tư)
  - [6.1 Tài khoản và khách vãng lai](#61-tài-khoản-và-khách-vãng-lai)
  - [6.2 Tìm khách hàng](#62-tìm-khách-hàng)
  - [6.3 Đổi địa chỉ hoặc hỗ trợ tài khoản](#63-đổi-địa-chỉ-hoặc-hỗ-trợ-tài-khoản)
  - [6.4 Yêu cầu về dữ liệu cá nhân](#64-yêu-cầu-về-dữ-liệu-cá-nhân)
  - [6.5 Danh sách đăng ký email](#65-danh-sách-đăng-ký-email)
  - [6.6 Giữ an toàn dữ liệu khách](#66-giữ-an-toàn-dữ-liệu-khách)
- [7. Thanh toán](#7-thanh-toán)
  - [7.1 Hai nhà cung cấp](#71-hai-nhà-cung-cấp)
  - [7.2 Căn cứ vào đâu là chính xác](#72-căn-cứ-vào-đâu-là-chính-xác)
  - [7.3 Chế độ thử và chế độ thật](#73-chế-độ-thử-và-chế-độ-thật)
  - [7.4 Tiền về ngân hàng và phí](#74-tiền-về-ngân-hàng-và-phí)
  - [7.5 Bạn được và không được đổi gì](#75-bạn-được-và-không-được-đổi-gì)
  - [7.6 Khi thanh toán gặp sự cố](#76-khi-thanh-toán-gặp-sự-cố)
- [8. Vận chuyển](#8-vận-chuyển)
  - [8.1 Giao đến đâu](#81-giao-đến-đâu)
  - [8.2 Khu vực, phương thức và lớp](#82-khu-vực-phương-thức-và-lớp)
  - [8.3 Đổi phí và miễn phí vận chuyển](#83-đổi-phí-và-miễn-phí-vận-chuyển)
  - [8.4 Thời gian gửi hàng](#84-thời-gian-gửi-hàng)
  - [8.5 Cân nặng và kích thước kiện](#85-cân-nặng-và-kích-thước-kiện)
  - [8.6 Theo dõi và sự cố giao hàng](#86-theo-dõi-và-sự-cố-giao-hàng)
  - [8.7 Chuyển đơn sang kho](#87-chuyển-đơn-sang-kho)
- [9. Thuế bán hàng](#9-thuế-bán-hàng)
  - [9.1 Thuế được thiết lập thế nào](#91-thuế-được-thiết-lập-thế-nào)
  - [9.2 Xem thuế](#92-xem-thuế)
  - [9.3 Cài đặt thuế của sản phẩm](#93-cài-đặt-thuế-của-sản-phẩm)
- [10. Mã ưu đãi và khuyến mãi](#10-mã-ưu-đãi-và-khuyến-mãi)
  - [10.1 Giá khuyến mãi hay mã ưu đãi](#101-giá-khuyến-mãi-hay-mã-ưu-đãi)
  - [10.2 Tạo mã ưu đãi](#102-tạo-mã-ưu-đãi)
  - [10.3 Kết thúc hoặc sửa mã](#103-kết-thúc-hoặc-sửa-mã)
  - [10.4 Lên kế hoạch khuyến mãi](#104-lên-kế-hoạch-khuyến-mãi)
  - [10.5 Cửa hàng chưa làm được gì](#105-cửa-hàng-chưa-làm-được-gì)
- [11. Email](#11-email)
  - [11.1 Email khách nhận](#111-email-khách-nhận)
  - [11.2 Email nhân viên nhận](#112-email-nhân-viên-nhận)
  - [11.3 Vì sao email gửi khách bằng tiếng Anh](#113-vì-sao-email-gửi-khách-bằng-tiếng-anh)
  - [11.4 Xem và sửa nội dung email](#114-xem-và-sửa-nội-dung-email)
  - [11.5 Khách không nhận được email](#115-khách-không-nhận-được-email)
- [12. Nội dung website](#12-nội-dung-website)
  - [12.1 Các trang](#121-các-trang)
  - [12.2 Sửa một trang](#122-sửa-một-trang)
  - [12.3 Bài viết Journal](#123-bài-viết-journal)
  - [12.4 Menu, đầu trang, chân trang và thiết kế](#124-menu-đầu-trang-chân-trang-và-thiết-kế)
  - [12.5 Màu sắc và độ dễ đọc](#125-màu-sắc-và-độ-dễ-đọc)
  - [12.6 Hình ảnh và tệp (thư viện)](#126-hình-ảnh-và-tệp-thư-viện)
  - [12.7 Thanh thông báo](#127-thanh-thông-báo)
  - [12.8 Biểu mẫu liên hệ](#128-biểu-mẫu-liên-hệ)
  - [12.9 Công cụ tìm kiếm (SEO)](#129-công-cụ-tìm-kiếm-seo)
  - [12.10 Thông báo cookie](#1210-thông-báo-cookie)
- [13. Phân tích và báo cáo](#13-phân-tích-và-báo-cáo)
  - [13.1 Các báo cáo](#131-các-báo-cáo)
  - [13.2 Chọn kỳ xem](#132-chọn-kỳ-xem)
  - [13.3 Tải báo cáo](#133-tải-báo-cáo)
  - [13.4 Báo cáo tồn kho](#134-báo-cáo-tồn-kho)
  - [13.5 Khách đến từ đâu](#135-khách-đến-từ-đâu)
  - [13.6 Google Analytics](#136-google-analytics)
- [14. Chăm sóc khách hàng, đánh giá và đổi trả](#14-chăm-sóc-khách-hàng-đánh-giá-và-đổi-trả)
  - [14.1 Tin nhắn của khách gửi đến đâu](#141-tin-nhắn-của-khách-gửi-đến-đâu)
  - [14.2 Trả lời cho tốt](#142-trả-lời-cho-tốt)
  - [14.3 Đánh giá sản phẩm](#143-đánh-giá-sản-phẩm)
  - [14.4 Trả hàng và đổi hàng](#144-trả-hàng-và-đổi-hàng)
  - [14.5 Kiện hư hỏng hoặc thất lạc](#145-kiện-hư-hỏng-hoặc-thất-lạc)
- [15. Bảo trì](#15-bảo-trì)
  - [15.1 Trạng thái WooCommerce](#151-trạng-thái-woocommerce)
  - [15.2 Hành động theo lịch trình](#152-hành-động-theo-lịch-trình)
  - [15.3 Nhật ký](#153-nhật-ký)
  - [15.4 Cập nhật](#154-cập-nhật)
  - [15.5 Sao lưu](#155-sao-lưu)
  - [15.6 Khi website không vào được](#156-khi-website-không-vào-được)
  - [15.7 Tài khoản và quyền truy cập](#157-tài-khoản-và-quyền-truy-cập)
- [16. Danh sách kiểm tra](#16-danh-sách-kiểm-tra)
  - [16.1 Hằng ngày](#161-hằng-ngày)
  - [16.2 Hằng tuần](#162-hằng-tuần)
  - [16.3 Hằng tháng](#163-hằng-tháng)
  - [16.4 Ngày mở bán](#164-ngày-mở-bán)
  - [16.5 Trước đợt giảm giá hoặc ngày lễ](#165-trước-đợt-giảm-giá-hoặc-ngày-lễ)
- [17. Xử lý sự cố](#17-xử-lý-sự-cố)
  - [17.1 Đăng nhập](#171-đăng-nhập)
  - [17.2 Màn hình và ngôn ngữ](#172-màn-hình-và-ngôn-ngữ)
  - [17.3 Sản phẩm và tồn kho](#173-sản-phẩm-và-tồn-kho)
  - [17.4 Đơn hàng và thanh toán](#174-đơn-hàng-và-thanh-toán)
  - [17.5 Cài đặt tự quay về cũ](#175-cài-đặt-tự-quay-về-cũ)
  - [17.6 Cần gửi gì cho lập trình viên](#176-cần-gửi-gì-cho-lập-trình-viên)
- [18. Thuật ngữ](#18-thuật-ngữ)
  - [18.1 Thuật ngữ Anh và Việt](#181-thuật-ngữ-anh-và-việt)

## Cách đọc tài liệu

- Đường dẫn menu được viết như sau: **WooCommerce → Đơn hàng**.
- Tên menu, trường và nút được **in đậm** đúng như trên màn hình khi hồ sơ của bạn đặt tiếng Việt, lần đầu xuất hiện có kèm tên tiếng Anh trong ngoặc; chữ đậm cũng được dùng để nhấn mạnh cảnh báo quan trọng. Nếu màn hình không có bản tiếng Việt, tài liệu dùng tên tiếng Anh và nói rõ.
- **Chưa hoạt động**: tính năng đã được lên kế hoạch hoặc đã làm xong nhưng hiện chưa chạy trên cửa hàng.
- **Cần xác nhận trên staging**: màn hình hoặc cách hoạt động được mô tả theo mã nguồn, chưa được kiểm tra trên một bản đang chạy của cửa hàng này.

## Tình trạng cửa hàng khi viết tài liệu (tháng 12/2026)

- Cửa hàng chưa mở bán. Khách ghé thăm thấy trang "sắp ra mắt"; nhân viên đã đăng nhập thấy toàn bộ cửa hàng.
- Thanh toán bằng thẻ và PayPal, thuế bán hàng, việc gửi email, thông báo cookie và Google Analytics đều chưa được thiết lập.
- Chưa có sản phẩm thật. Bản thử nghiệm của website (gọi là staging) có sản phẩm mẫu.
- Số theo dõi kèm email giao hàng, và khu quản trị tiếng Việt, đã có trên website chính thức từ bản phát hành v0.5.0 (ngày 27/12/2026).

## 1. Bắt đầu

### 1.1 Hai bản của cửa hàng

Website có hai bản tách biệt. **Website chính thức** là nơi khách hàng sẽ mua. **Staging** là bản tập dượt có sản phẩm mẫu, dùng để thử trước khi đưa đến khách. Thay đổi ở bản này không ảnh hưởng bản kia: sản phẩm, đơn hàng, trang và cài đặt đều riêng. Hãy tập trên staging. Trước khi hiện trang đăng nhập, staging hỏi thêm một mật khẩu chung; đó không phải tài khoản của bạn. Hãy hỏi chủ cửa hàng địa chỉ của cả hai.

### 1.2 Đăng nhập và đăng xuất

1. Mở địa chỉ cửa hàng rồi thêm `/wp-admin`. Bạn được đưa đến trang đăng nhập.
2. Nhập tên người dùng hoặc địa chỉ email và mật khẩu, bấm **Đăng nhập** (Log In). Nếu đã bật xác thực hai yếu tố, nhập tiếp mã sáu chữ số.
3. Để thoát, rê chuột vào tên bạn ở góc trên bên phải và bấm **Đăng xuất** (Log Out). Trên máy dùng chung, luôn đăng xuất.

Không dùng chung tài khoản. Mỗi người một tài khoản để biết ai đã làm gì.

**Quên mật khẩu?** Bấm **Bạn quên mật khẩu?** (Lost your password?) ở trang đăng nhập. Liên kết đặt lại được gửi qua email, mà việc gửi email **chưa hoạt động**, nên trong lúc này hãy nhờ quản trị viên đặt mật khẩu mới.

### 1.3 Xác thực hai yếu tố

Xác thực hai yếu tố nghĩa là website hỏi mật khẩu, rồi hỏi thêm mã sáu chữ số trên điện thoại. Nó bảo vệ cửa hàng nếu mật khẩu bị lộ.

Hãy thiết lập xác thực hai yếu tố ngay; đây là yêu cầu bắt buộc trước khi cửa hàng mở bán. Nếu website hiện thông báo màu vàng kèm thời hạn, hãy thiết lập trước thời hạn đó, nếu không bạn chỉ còn mở được trang hồ sơ của mình.

Cách thiết lập:

1. Cài ứng dụng tạo mã trên điện thoại (ví dụ Google Authenticator, Microsoft Authenticator, 1Password, Authy).
2. Mở **Tài khoản → Hồ sơ** (Users → Profile), đến phần **Tùy chọn Two-Factor** (Two-Factor Options). Phần này chỉ được dịch một phần.
3. Ở mục **Authenticator App**, dùng ứng dụng quét mã QR, nhập mã sáu chữ số và bấm **Verify**.
4. Ở mục **Recovery Codes**, tạo mã khôi phục mới và lưu vào trình quản lý mật khẩu. Mỗi mã dùng được một lần, để vào khi mất điện thoại.
5. Bấm **Cập nhật hồ sơ** (Update Profile), đăng xuất rồi đăng nhập lại để chắc chắn đã được hỏi mã.

**Mất điện thoại?** Dùng mã khôi phục ở màn hình nhập mã. Nếu không còn mã nào, nhờ quản trị viên tắt xác thực hai yếu tố của tài khoản bạn, rồi thiết lập lại.

### 1.4 Dùng khu quản trị bằng tiếng Việt hoặc tiếng Anh

Ngôn ngữ màn hình quản trị là cài đặt riêng của tài khoản bạn. Nó không ảnh hưởng người khác và không bao giờ thay đổi những gì khách thấy: cửa hàng, trang thanh toán và mọi email gửi khách vẫn bằng tiếng Anh.

1. Mở **Tài khoản → Hồ sơ** (đang tiếng Anh thì là **Users → Profile**).
2. Ở **Ngôn ngữ** (Language), chọn **Tiếng Việt** và bấm **Cập nhật hồ sơ**.
3. Muốn trở lại, chọn **Trang web mặc định** (Site Default) hoặc **English (United States)** rồi lưu.

**Hãy chuyển sang tiếng Anh trước khi tạo phương thức vận chuyển, trang, mẫu khối hoặc mẫu trang.** WordPress và WooCommerce tự điền một số chữ mặc định theo ngôn ngữ màn hình của bạn rồi lưu lại, nên khách sẽ thấy tiếng Việt (ví dụ phương thức vận chuyển tên "Miễn phí vận chuyển"). Sau đó hãy kiểm tra mọi tiêu đề khách nhìn thấy đều bằng tiếng Anh.

Các màn hình không có bản tiếng Việt vẫn là tiếng Anh: Stripe, PayPal, Stripe Tax, Google Analytics, Complianz (thông báo cookie) và Redis Object Cache. Two Factor chỉ được dịch một phần; FluentSMTP và SEOPress được dịch phần lớn. Các từ chuyên ngành như SKU, humidor, Prop 65, HTS giữ nguyên.

### 1.5 Trang quản trị và menu chính

Menu bên trái là điểm bắt đầu của mọi việc. Bạn thấy gì tùy theo vai trò.

| Menu | Dùng để |
|---|---|
| **Trang quản trị** (Dashboard) | Màn hình đầu tiên sau khi đăng nhập |
| **Bài viết** (Posts) | Bài trong mục Journal |
| **Thư viện** (Media) | Hình ảnh và tệp |
| **Trang** (Pages) | Các trang như About, FAQ và trang chính sách |
| **Bình luận** (Comments) | Bình luận ở bài viết và trang (đánh giá sản phẩm nằm ở **Sản phẩm → Đánh giá**) |
| **WooCommerce** | **Trang chủ** (Home), **Đơn hàng** (Orders), **Khách hàng** (Customers), **Đăng ký email** (Signups), **Thanh thông báo** (Announcement bar), **Biểu mẫu liên hệ** (Contact form), **Cài đặt** (Settings), **Trạng thái** (Status) |
| **Sản phẩm** (Products) | Sản phẩm, **Danh mục**, **Thẻ**, **Dịp tặng**, **Thuộc tính**, **Đánh giá** |
| **Thanh toán** (Payments) | Nhà cung cấp thanh toán |
| **Phân tích** (Analytics) | Báo cáo bán hàng và tồn kho |
| **Tiếp thị** (Marketing) | **Các ưu đãi** (Coupons) |
| **Tài khoản** (Users) | Hồ sơ của bạn và tài khoản khách |

Thanh tối ở trên cùng có liên kết đến cửa hàng, dùng để xem thay đổi như khách thấy. Muốn xem đúng như một người lạ, mở website trong cửa sổ ẩn danh: trước ngày mở bán bạn sẽ thấy trang sắp ra mắt.

### 1.6 Vai trò và quyền hạn

| Vai trò (tiếng Anh) | Ai | Được làm | Không được làm |
|---|---|---|---|
| **Quản lý** (Administrator) | Chủ cửa hàng và lập trình viên | Tất cả, gồm thiết kế website, menu, cài đặt plugin và yêu cầu dữ liệu cá nhân | |
| **Quản lý cửa hàng** (Shop manager) | Người quản lý cửa hàng | Sản phẩm, đơn hàng, hoàn tiền, mã ưu đãi, báo cáo, tài khoản khách, trang, bài viết, hình ảnh, đánh giá, các màn hình riêng của cửa hàng (đăng ký email, thanh thông báo, biểu mẫu liên hệ) và cài đặt WooCommerce | Plugin, giao diện, cập nhật, trình sửa giao diện (Site Editor) và menu, cài đặt chung của WordPress, xuất và xóa dữ liệu cá nhân |
| **Khách Hàng** (Customer) | Người mua có tài khoản | Xem đơn và địa chỉ của chính mình | Vào khu quản trị |

Lưu ý: tiếng Việt gọi Administrator là "Quản lý" và Shop manager là "Quản lý cửa hàng". Đây là hai vai trò khác nhau.

Quản lý cửa hàng mở được cài đặt WooCommerce, kể cả thanh toán. Mở được không có nghĩa là nên đổi: xem 1.7.

### 1.7 Những gì không nên tự thay đổi

Nhiều cấu hình của cửa hàng được giữ trong mã nguồn và được đặt lại mỗi khi cài phiên bản mới (gọi là provisioning). Thay đổi bằng tay ở các chỗ này sẽ mất ở bản phát hành kế tiếp. Hãy nhờ lập trình viên đổi.

| Ở đâu | Tự động được đặt lại |
|---|---|
| Cài đặt chung | Tên và khẩu hiệu website, múi giờ, định dạng ngày giờ, đường dẫn tĩnh, mặc định tắt bình luận, bình luận mới chờ duyệt |
| **WooCommerce → Cài đặt → Cài đặt chung** và **Sản phẩm** | Địa chỉ cửa hàng, tiền tệ, chỉ bán và giao trong Hoa Kỳ, pound và inch, quản lý tồn kho, giữ hàng 60 phút, mức sắp hết hàng và địa chỉ nhận cảnh báo, quy tắc đánh giá |
| **Tài khoản & Bảo mật** và trang thanh toán | Mua không cần tài khoản, tạo tài khoản khi thanh toán, bắt buộc số điện thoại, bật mã ưu đãi |
| **Vận chuyển** | Các khu vực, quốc gia và bang trong đó, phương thức **Đồng giá** cùng mức phí |
| **Thuế** | Bật thuế, giá nhập và hiển thị chưa gồm thuế, tính thuế theo địa chỉ giao hàng |
| **Email** | Tên và địa chỉ người gửi, chân email, màu, logo đầu thư, email đơn hàng nào được bật, ai nhận thông báo cho nhân viên |
| **Hiển thị cửa hàng** (Site visibility) | Chế độ sắp ra mắt, cho đến khi chủ cửa hàng quyết định mở bán |
| Plugin SEO | Mẫu tiêu đề và mô tả, sơ đồ website, thông tin công ty |
| Menu, logo, biểu tượng website | Menu chính, logo và biểu tượng trên trình duyệt |

Những phần bạn được đổi và được giữ qua các bản phát hành: sản phẩm và mọi thứ của chúng, đơn hàng, mã ưu đãi, nội dung và trạng thái của trang và bài viết, **Thời gian gửi hàng**, **Thanh thông báo**, người nhận và tiêu đề của **Biểu mẫu liên hệ**, cùng **Tiêu đề**, **Tiêu đề email** và **Nội dung thêm** của email.

### 1.8 Chế độ sắp ra mắt

Khi **WooCommerce → Cài đặt → Hiển thị cửa hàng** đang là **Sắp ra mắt** (Coming soon), khách chỉ thấy trang giới thiệu có biểu mẫu đăng ký email. Nhân viên đã đăng nhập thấy toàn bộ cửa hàng. Đừng chuyển sang **Đang bán** (Live): chỉ chủ cửa hàng quyết định thời điểm mở bán, và việc chuyển ở đây sẽ bị hủy ở bản phát hành kế tiếp.

### 1.9 Giờ của cửa hàng

Cửa hàng chạy theo giờ miền Đông Hoa Kỳ. Việt Nam đi trước 11 giờ từ tháng 3 đến tháng 11 và 12 giờ trong thời gian còn lại. Ngày giờ trong khu quản trị, ngày bắt đầu và kết thúc giảm giá và thanh thông báo đều theo giờ cửa hàng. Danh sách đăng ký email hiển thị theo giờ UTC (Việt Nam đi trước UTC 7 giờ).

## 2. Sản phẩm

### 2.1 Chuẩn bị trước khi thêm sản phẩm

Gom đủ: tên; mô tả ngắn và dài; ảnh; giá; SKU; số lượng tồn; danh mục; thuộc tính; kích thước và cân nặng; thông số; loài gỗ và quốc gia khai thác; lớp vận chuyển. Cigarholic bán humidor, hộp đựng xì gà và phụ kiện, không bao giờ bán xì gà, thuốc lá hay nicotine. Viết "Handcrafted in Vietnam"; không viết bất cứ điều gì gợi ý sản phẩm làm tại Mỹ. Không dùng ảnh có xì gà, thuốc lá hay khói. Tên và mô tả sản phẩm viết bằng tiếng Anh.

### 2.2 Sản phẩm đơn giản hay có biến thể

- **Sản phẩm đơn giản** (Simple product) có một phiên bản, một giá, một số tồn.
- **Sản phẩm có biến thể** (Variable product) có các lựa chọn, mỗi lựa chọn có SKU, giá và tồn kho riêng. Ở cửa hàng này chỉ hai thứ có thể tạo biến thể: **lớp hoàn thiện** (finish) và kích cỡ. Hiện chưa có thuộc tính kích cỡ (xem 2.6): khi cần, hãy hỏi lập trình viên. Còn lại chỉ là thông tin.
- Hai kích cỡ có sức chứa khác nhau là hai sản phẩm riêng, vì bảng thông số gắn với từng sản phẩm.

### 2.3 Thêm sản phẩm đơn giản

1. Mở **Sản phẩm → Thêm sản phẩm mới** (Products → Add new product).
2. Nhập tên (tiếng Anh).
3. Viết mô tả dài trong khung lớn và mô tả ngắn ở **Mô tả ngắn của sản phẩm**. Mô tả ngắn (khoảng 150 ký tự) cũng là phần Google hiển thị.
4. Ở **Dữ liệu sản phẩm** (Product data), chọn **Sản phẩm đơn giản**.
5. Tab **Cài đặt chung**: nhập **Giá thông thường** (Regular price) bằng USD, chưa gồm thuế.
6. Tab **Kiểm kê kho hàng** (Inventory): nhập **SKU** (xem 2.7), mã vạch (**GTIN, UPC, EAN hoặc ISBN**, không bắt buộc), tích theo dõi tồn kho và nhập **Số lượng** (xem [chương 3](#3-tồn-kho-sửa-hàng-loạt-và-tệp-dữ-liệu-sản-phẩm)).
7. Tab **Vận chuyển**: cân nặng (pound), dài, rộng, cao (inch) và **Lớp vận chuyển** (xem 2.10).
8. Tab **Thuộc tính**: thêm thuộc tính (2.6).
9. Tab **Thông số kỹ thuật** (Specifications): nhập số đo và dữ liệu tuân thủ (2.8, 2.9).
10. Cột bên phải: tích danh mục, thêm dịp tặng, đặt **Ảnh sản phẩm** và **Album hình ảnh sản phẩm** (2.11).
11. Bấm **Lưu nháp**, rồi **Xem trước** để kiểm tra. Khi ổn, bấm **Xuất bản** (Publish).

**Sản phẩm liên kết (không bắt buộc):** ở **Dữ liệu sản phẩm → Sản phẩm được liên kết** (Linked Products), **Bán thêm** (Upsells) là lựa chọn tốt hơn món đang sửa, còn **Bán chéo** (Cross-sells) là món mua kèm. Bán chéo được thiết kế để hiện ở giỏ hàng; thiết kế trang sản phẩm hiện tại chưa có khu vực bán thêm. Cả hai **cần xác nhận trên staging**.

### 2.4 Thêm sản phẩm có biến thể

1. Bắt đầu như 2.3, chọn **Sản phẩm có biến thể** ở **Dữ liệu sản phẩm**.
2. Tab **Thuộc tính**: thêm **Finish**, chọn giá trị, tích **Có thể nhìn thấy trên trang sản phẩm** và **Dùng cho nhiều biến thể**, rồi **Lưu thuộc tính**.
3. Thêm các thuộc tính khác mà không tích **Dùng cho nhiều biến thể**.
4. Tab **Các biến thể**: bấm **Tạo các biến thể** hoặc **Thêm thủ công**.
5. Mở từng biến thể, nhập **SKU**, **Giá thông thường**, tồn kho và ảnh riêng. Để trống cân nặng và kích thước nếu giống sản phẩm chính.
6. Đặt **Giá trị form mặc định** để chọn sẵn một lựa chọn, rồi **Lưu thay đổi**.
7. Xuất bản, mở trang sản phẩm và chọn thử từng lựa chọn: giá và thông báo tồn kho phải đổi theo.

### 2.5 Danh mục (bộ sưu tập)

Danh mục là các bộ sưu tập khách duyệt: Desktop Humidors, Cabinet Humidors, Travel Humidors, Cigar Boxes, Humidor Accessories, Gift Sets. Mỗi danh mục có địa chỉ riêng dưới `/collections/`.

- Đặt mỗi sản phẩm đúng danh mục; danh mục quyết định mã loại trong SKU.
- Sửa mô tả danh mục tại **Sản phẩm → Danh mục**: công cụ tìm kiếm hiển thị mô tả này.
- Không đổi tên, không xóa sáu danh mục này và không đổi đường dẫn của chúng: menu và liên kết phụ thuộc vào đó.
- Bạn được thêm danh mục mới. Tên và đường dẫn không được trùng.

**Dịp tặng** (**Sản phẩm → Dịp tặng**) gắn sản phẩm làm gợi ý quà: Father's Day, Groomsmen, Corporate, Holiday, Anniversary, Retirement. Bạn có thể thêm.

### 2.6 Thuộc tính

Chỉ dùng thuộc tính chung của cửa hàng, chọn từ danh sách ở tab **Thuộc tính**. Thuộc tính tự gõ riêng cho một sản phẩm sẽ không dùng được với bộ lọc.

| Thuộc tính | Giá trị hiện có (tạm thời, chờ danh sách vật liệu chính thức) |
|---|---|
| Capacity range | Up to 25, 25-50, 50-100, 100-200, 200+ cigars |
| Exterior wood | Walnut, Mahogany, Oak, Cherry, Maple, Acacia |
| Interior lining | Spanish cedar, Mahogany, Okoume |
| Humidification | Humidifier jar, Humidifier bar, Boveda packs, Electronic, None |
| Hygrometer | Analog, Digital, None |
| Finish | Matte lacquer, Gloss lacquer, Oil, Unfinished |
| Lock | None, Key lock, Combination |
| Seal | Spanish cedar lip, Felt, Magnetic, Gasket |

Thêm giá trị tại **Sản phẩm → Thuộc tính**. Ô **Có thể nhìn thấy trên trang sản phẩm** quyết định thuộc tính có hiện trong bảng thông số hay không.

### 2.7 SKU: mã sản phẩm

Dạng: `CH-{loại}-{sức chứa}-{gỗ}-{lớp hoàn thiện}`. Mỗi sản phẩm và mỗi biến thể có mã riêng.

| Phần | Giá trị |
|---|---|
| Loại | `DESK` để bàn, `CAB` tủ, `TRAV` du lịch, `BOX` hộp đựng xì gà, `ACC` phụ kiện, `GIFT` bộ quà tặng |
| Sức chứa | Ba chữ số, số điếu xì gà: `050`, `300`; phụ kiện `000` |
| Gỗ | 3 đến 5 chữ cái in hoa: `WAL`, `MAH`, `OAK`, `CHE`, `MAPLE`, `ACA`, `CED`; không có gỗ thì `NONE` |
| Lớp hoàn thiện | 3 đến 5 chữ cái in hoa: `MATTE`, `GLOSS`, `OIL`, `UNFIN`; `NONE` |

Ví dụ: `CH-DESK-050-WAL-MATTE`, `CH-ACC-000-NONE-NONE`. Sản phẩm chính của sản phẩm có biến thể dùng `VAR` ở phần thay đổi (`CH-DESK-050-WAL-VAR`); mỗi biến thể mang giá trị riêng.

Nếu nhập SKU sai dạng hoặc đã dùng, khi lưu sẽ báo lỗi và giữ SKU cũ; phần còn lại của sản phẩm vẫn được lưu. SKU bắt đầu bằng `SAMPLE-` là dữ liệu tập dượt, không được có trên website chính thức.

### 2.8 Bảng thông số kỹ thuật

Trang sản phẩm hiển thị bảng thông số, luôn có cả inch và centimet, pound và kilôgam. Bạn nhập inch và pound; website tự đổi. Bảng lấy từ:

- Tab **Thông số kỹ thuật**: **Sức chứa xì gà** (bắt buộc với mọi humidor, tính theo xì gà ring gauge 50), **Chiều dài xì gà tối đa (in)**, **Ring gauge tối đa**, **Chiều dài / rộng / cao bên trong (in)** (phải nhập đủ cả ba, nếu không dòng này bị ẩn).
- Tab **Vận chuyển**: kích thước ngoài và cân nặng.
- Các **Thuộc tính** được đánh dấu hiển thị.

### 2.9 Trường tuân thủ (nội bộ)

Trên cùng tab đó, nhóm trường thứ hai dùng cho hồ sơ hải quan. Khách không thấy (trừ cảnh báo Prop 65).

| Trường | Cách nhập |
|---|---|
| **Loài gỗ (nội bộ)** | Mỗi loại gỗ một dòng, gồm cả lớp lót, veneer và khay: `Bộ phận: Chi và loài, Quốc gia`, ví dụ `Exterior: Juglans nigra, United States` |
| **Quốc gia khai thác gỗ (nội bộ)** | Nơi gỗ mọc. Nhiều nước thì ngăn bằng dấu chấm phẩy |
| **Có gỗ công nghiệp (nội bộ)** | Tích nếu có ván ép, MDF hoặc ván dăm ở bất kỳ đâu |
| **Mã HTS (nội bộ)** | Mã hải quan Hoa Kỳ, do đại lý hải quan xác nhận. Không tự đoán |
| **Cảnh báo Prop 65 của California** | Mặc định tắt. Chỉ tích khi chủ cửa hàng yêu cầu; cảnh báo sẽ hiện dưới giá |

Loài gỗ và quốc gia khai thác bắt buộc với mọi sản phẩm, trừ phụ kiện không có gỗ.

### 2.10 Lớp vận chuyển, cân nặng và kích thước

Chọn lớp ở tab **Vận chuyển**. Danh sách nên có: **Humidors** (humidor, hộp đựng xì gà, bộ quà), **Cabinet humidors (oversized)** và **Accessories**. Lớp quyết định phí vận chuyển: **sản phẩm không có lớp, hoặc có lớp mới chưa đặt phí, sẽ được giao miễn phí**. Luôn chọn lớp. Không tạo lớp mới khi chưa hỏi lập trình viên. Xem [chương 8](#8-vận-chuyển).

### 2.11 Ảnh và mô tả ảnh (alt text)

1. Ở **Ảnh sản phẩm** bấm **Đặt ảnh sản phẩm** rồi tải lên hoặc chọn ảnh.
2. Thêm góc chụp khác ở **Album hình ảnh sản phẩm** bằng **Thêm ảnh thư viện sản phẩm**.
3. Với mỗi ảnh, điền **Mô tả SEO** (chính là trường "Alternative Text", còn gọi là alt text): một câu tiếng Anh đơn giản tả nội dung ảnh, cho người không nhìn được, ví dụ "Walnut desktop humidor with the lid open, showing the cedar lining".
4. Biến thể có thể có ảnh riêng.

Dùng ảnh sắc nét; nên để cạnh dài từ 1600 pixel. Không có xì gà, thuốc lá hay khói.

### 2.12 Giá và giá khuyến mãi

1. Tab **Cài đặt chung** (hoặc trong biến thể): **Giá thông thường** là giá bình thường.
2. **Giá khuyến mãi** (Sale price) phải thấp hơn. Cửa hàng sẽ gạch ngang giá cũ.
3. Muốn giảm giá trong một khoảng thời gian, bấm **Lên lịch** (Schedule) cạnh giá khuyến mãi, chọn ngày bắt đầu và kết thúc (giờ cửa hàng), rồi lưu.
4. Muốn kết thúc sớm, xóa trống **Giá khuyến mãi** (và bấm **Hủy lên lịch** nếu có), rồi cập nhật.

Việc bắt đầu và kết thúc theo lịch chạy bằng tác vụ định kỳ của website. Bộ hẹn giờ trên máy chủ giúp chạy đúng giờ đã chạy trên staging nhưng **chưa được cài trên website chính thức**, nên đến ngày hãy tự kiểm tra giảm giá đã bắt đầu và đã dừng.

### 2.13 Chế độ hiển thị

Trong khung **Xuất bản**: **Hiển thị** (Visibility: công khai, riêng tư, mật khẩu) quyết định ai mở được trang. **Hiển thị trong danh mục** quyết định sản phẩm xuất hiện ở đâu: **Cửa hàng và kết quả tìm kiếm**, **Chỉ cửa hàng**, **Chỉ tìm kiếm kết quả**, **Ẩn** (chỉ vào được bằng liên kết trực tiếp). **Đây là một sản phẩm nổi bật** đưa vào danh sách nổi bật. Muốn ngừng bán mà không xóa, chuyển sản phẩm về **bản nháp**.

### 2.14 Sửa, sao chép và xóa

- **Sửa:** **Sản phẩm → Tất cả sản phẩm**, rê chuột vào sản phẩm, **Chỉnh sửa**, đổi rồi **Cập nhật**.
- **Sao chép:** rê chuột và chọn **Sao chép** (Duplicate). Một bản nháp mở ra. Đặt tên, SKU, tồn kho và ảnh mới trước khi xuất bản.
- **Xóa:** rê chuột chọn **Xóa tạm**. Có thể khôi phục từ mục thùng rác. Đừng xóa vĩnh viễn sản phẩm đã có trong đơn hàng; hãy chuyển về bản nháp.

### 2.15 Kiểm tra sản phẩm

Trước khi xuất bản, xác nhận: tên, mô tả ngắn, giá, SKU, tồn kho, danh mục, lớp vận chuyển, cân nặng và kích thước, thông số, loài gỗ và quốc gia, ảnh chính có alt text. Lập trình viên có thể chạy lệnh kiểm tra toàn bộ sản phẩm để liệt kê mọi sản phẩm còn thiếu.

## 3. Tồn kho, sửa hàng loạt và tệp dữ liệu sản phẩm

### 3.1 Tồn kho hoạt động thế nào

Cửa hàng tự đếm tồn. Đơn được thanh toán thì số giảm; đơn bị hủy thì số tăng lại. Đơn đặt qua trang thanh toán mà chưa trả tiền giữ hàng trong 60 phút, sau đó bị hủy và hàng được trả về (đơn bạn tạo bằng tay thì không, xem 4.7) (việc hủy này chạy bằng tác vụ định kỳ, xem [chương 15](#15-bảo-trì)).

### 3.2 Đặt hoặc sửa số tồn

1. Sửa sản phẩm (hoặc biến thể).
2. Tab **Kiểm kê kho hàng**: tích **Theo dõi số lượng tồn kho cho sản phẩm này** (ở biến thể là **Quản lý tồn kho?**).
3. Nhập **Số lượng** thực có và cập nhật.

Hãy đếm hàng trên kệ trước khi sửa số. Cũng có thể đổi số tồn bằng **Chỉnh sửa nhanh** trong danh sách sản phẩm.

**Khi nhập thêm hàng:** đếm số hàng về rồi cộng vào số đang hiển thị (số này có thể âm nếu đang có đơn đặt trước). Với sản phẩm có biến thể, làm cho từng biến thể ở tab **Các biến thể**. Sau đó báo cho khách đang chờ hàng đặt trước (3.4).

### 3.3 Sắp hết và hết hàng

Bạn nhận email khi tồn xuống đến mức thấp (mặc định 2 cho cả cửa hàng, trừ khi sản phẩm đặt **Ngưỡng sắp hết hàng** riêng) và khi về 0. Email gửi đến địa chỉ quản trị của website, và chỉ đến được khi việc gửi email đã được thiết lập. Xem báo cáo tồn kho ở [chương 13](#13-phân-tích-và-báo-cáo). Ô **Bán riêng lẻ** giới hạn mỗi đơn chỉ mua một.

### 3.4 Đặt hàng trước (backorder)

Ở **Cho phép đặt hàng trước?** chọn:

- **Không cho phép** (bình thường): hết số thì hiện hết hàng.
- **Cho phép, nhưng phải thông báo cho khách hàng** (nên dùng nếu nhận đặt trước): trang sản phẩm và giỏ hàng báo cho khách biết đang chờ hàng trước khi mua.
- **Cho phép**: nhận đơn mà không báo. Tránh dùng.

Với hàng đặt trước, trang đơn hàng và email nói với khách rằng hàng sẽ gửi khi về kho, rằng bạn sẽ email ngày dự kiến, và khách được hủy để nhận lại toàn bộ tiền. Vì vậy bạn phải làm đúng: email cho từng khách ngày gửi dự kiến và ghi chú trên đơn. Hàng đặt trước không được hứa thời gian gửi.

### 3.5 Sửa nhiều sản phẩm cùng lúc

1. Mở **Sản phẩm → Tất cả sản phẩm**, lọc hoặc tìm.
2. Tích các sản phẩm, chọn **Chỉnh sửa** trong **Hành động hàng loạt**, bấm **Áp dụng**.
3. Chỉ đổi các trường cần thiết (giá, giá khuyến mãi, tồn kho, trạng thái, danh mục, lớp vận chuyển). Trường để **— Không đổi —** giữ nguyên.
4. Bấm **Cập nhật**.

Không có nút hoàn tác. Kiểm tra lại lựa chọn, thử trên staging khi chưa chắc, và xem lại vài sản phẩm sau đó.

**Sửa giá hàng loạt bỏ qua sản phẩm có biến thể** mà không báo gì. Hãy đổi giá của chúng ở tab **Các biến thể** của từng sản phẩm.

**Đừng sửa giá hàng loạt cho sản phẩm đang có lịch giảm giá.** Đổi giá thông thường hoặc giá khuyến mãi theo cách này sẽ xóa ngày bắt đầu và kết thúc nhưng giữ nguyên giá khuyến mãi, nên đợt giảm giá không bao giờ kết thúc.

### 3.6 Xuất sản phẩm ra tệp

1. **Sản phẩm → Tất cả sản phẩm → Xuất ra** (Export).
2. Giữ tất cả cột, và ở **Xuất các thẻ meta tùy chỉnh?** tích **Có, xuất tất cả các thẻ meta tuỳ chỉnh** để có cả thông số và dữ liệu tuân thủ.
3. Bấm **Tạo tệp CSV**, mở bằng bảng tính.

Hãy xuất một bản trước mọi thay đổi lớn để ghi lại các giá trị tại thời điểm đó. Đừng nhập ngược cả tệp để hoàn tác: xem cảnh báo ở 3.7.

### 3.7 Nhập sản phẩm từ tệp

Tệp mẫu là [`docs/templates/products-import-template.csv`](templates/products-import-template.csv); ý nghĩa từng cột ở [`docs/catalog.md`](catalog.md), mục 7 (tiếng Anh).

1. Thử trên staging trước.
2. Lưu bảng tính dạng CSV mã hóa UTF-8.
3. **Sản phẩm → Tất cả sản phẩm → Nhập vào** (Import), chọn tệp.
4. Muốn sửa sản phẩm đã có, tích **Cập nhật các sản phẩm hiện có** (ghép theo SKU hoặc ID). Không tích thì chỉ tạo sản phẩm mới.
5. Bấm **Tiếp tục**, kiểm tra từng **Tên cột** đã nối đúng trường, rồi **Chạy trình nhập**.
6. Mở vài sản phẩm vừa nhập để kiểm tra.

**Cập nhật sản phẩm đã có có thể ghi đè dữ liệu đúng.** Chỉ giữ cột **ID** hoặc **SKU** cùng những cột bạn muốn đổi, xóa các cột khác. Không bao giờ nhập lại tệp xuất cũ còn cột **Stock**: số tồn cũ sẽ quay lại. Ô **Stock** để trống sẽ tắt theo dõi tồn kho và, nếu tệp không ghi khác, đánh dấu còn hàng. Ô **Shipping class** để trống sẽ gỡ lớp vận chuyển, khiến sản phẩm được giao miễn phí. Các ô trống khác ở cột được nhập có thể xóa mất giá trị.

Quan trọng: cột **Shipping class** phải ghi đúng y tên ở **WooCommerce → Cài đặt → Vận chuyển → Mức phân loại**. Viết khác sẽ tạo lớp mới chưa có phí, và sản phẩm đó được giao miễn phí. Các tên đúng là **Humidors**, **Cabinet humidors (oversized)** và **Accessories**; tệp mẫu và `docs/catalog.md` đã dùng các tên này. Nếu tệp của bạn được làm từ bản mẫu cũ, hãy kiểm tra lại cột này. Việc nhập không kiểm tra dạng SKU.

### 3.8 Sản phẩm mẫu

Sản phẩm tập dượt có chữ "Sample" trong tên và SKU bắt đầu bằng `SAMPLE-`. Chúng chỉ tồn tại trên staging và không được có trên website chính thức. Trên staging, lập trình viên có thể tạo lại chúng nên xóa ở đó không sao.

Trước khi mở bán, xác nhận website chính thức không còn:

1. **Sản phẩm → Tất cả sản phẩm**, tìm `SAMPLE`.
2. Nếu có, tích tất cả, chọn **Bỏ vào thùng rác** trong **Hành động hàng loạt**, **Áp dụng**, rồi vào thùng rác và xóa vĩnh viễn.
3. Trong **Thư viện**, xóa ảnh có chữ "Sample image" mà không sản phẩm nào dùng.

## 4. Đơn hàng

Đơn hàng ở **WooCommerce → Đơn hàng** (Orders). Cửa hàng dùng cách lưu đơn mới của WooCommerce (HPOS); cách làm của bạn không khác gì.

### 4.1 Ý nghĩa các trạng thái

| Trạng thái (tiếng Anh) | Nghĩa là | Bạn làm gì |
|---|---|---|
| **Chờ thanh toán** (Pending payment) | Đã tạo đơn, chưa trả tiền | Không làm gì. Đơn từ trang thanh toán tự hủy sau thời gian giữ hàng; đơn tạo bằng tay thì không (4.7) |
| **Đang xử lý** (Processing) | Đã trả tiền, chờ gửi | Đóng gói và gửi |
| **Tạm giữ** (On hold) | Đang kiểm tra hoặc bị khiếu nại thanh toán | Không gửi. Đọc ghi chú đơn để biết lý do |
| **Đã hoàn thành** (Completed) | Đã gửi và xong | Không làm gì |
| **Đã hủy** (Cancelled) | Dừng; hàng được trả về kho | Kiểm tra không còn khoản thu chưa hoàn |
| **Đã hoàn lại tiền** (Refunded) | Đã hoàn lại toàn bộ tiền | Không làm gì |
| **Thất bại** (Failed) | Thanh toán không thành | Khách có thể thử lại; xem 4.11 |
| **Nháp** (Draft) | Lần thanh toán bỏ dở | Bỏ qua |

### 4.2 Từ thanh toán đến giao hàng

1. Khách trả tiền. Công ty thanh toán báo cho cửa hàng và đơn chuyển **Đang xử lý**. Bạn nhận email "New order"; khách nhận email xác nhận (khi email đã được thiết lập).
2. Đọc đơn: mặt hàng, địa chỉ, ghi chú của khách.
3. Lấy hàng và đóng gói tại kho.
4. Nhập số theo dõi (4.8). Khách nhận email giao hàng và đơn tự chuyển **Đã hoàn thành**.
5. Khách theo dõi kiện hàng bằng liên kết.

Đừng gửi hàng chỉ vì trình duyệt của khách hiện lời cảm ơn hay khách gửi ảnh chụp màn hình. Chỉ gửi khi đơn trong khu quản trị là **Đang xử lý**, và nếu thấy bất thường thì kiểm tra trên bảng điều khiển Stripe hoặc PayPal.

**Trước khi gửi đơn giá trị cao:** việc duyệt tay các đơn trên một mức tiền đang được lên kế hoạch (PAY-06), nhưng mức tiền và nội dung kiểm tra chưa được quyết định. Trong lúc này, hỏi chủ cửa hàng trước khi gửi một đơn lớn bất thường hoặc đáng ngờ, và xem mức rủi ro của khoản thanh toán trên bảng điều khiển Stripe.

### 4.3 Tìm đơn

- Bấm một trạng thái phía trên danh sách để lọc.
- Dùng bộ lọc ngày và khách hàng rồi bấm **Lọc**.
- Gõ vào ô **Tìm đơn hàng**: số đơn, tên, email hoặc địa chỉ.
- **Tùy chọn màn hình** (góc trên bên phải) để chọn cột và số đơn mỗi trang.

### 4.4 Đọc một đơn

Bấm vào đơn. Bạn thấy thông tin thanh toán và giao hàng, các mặt hàng kèm thuế và phí vận chuyển, phương thức thanh toán và mã giao dịch, ghi chú của khách, các ghi chú đơn ở cột phải, và nguồn khách đến (quy kết đơn hàng). Trên một số hộp, tiếng Việt viết hơi lạ, ví dụ "Đơn hàng dữ liệu", "Đơn hàng ghi chú", "Đơn hàng hành động".

### 4.5 Sửa đơn

Chỉ đổi được mặt hàng trước khi khách trả tiền. Địa chỉ thì sửa được cho đến khi kiện hàng rời kho.

- **Địa chỉ:** bấm hình bút chì cạnh địa chỉ, sửa, **Cập nhật**. Xác nhận địa chỉ mới với khách qua email ghi trên đơn. Với đơn đã trả tiền, số tiền đã thu không thay đổi; nếu địa chỉ mới nằm ngoài nơi cửa hàng giao (8.1), hãy hỏi chủ cửa hàng. Nếu khách yêu cầu sau khi đã trả tiền, báo cả kho trước khi kiện hàng rời đi.
- **Mặt hàng:** chỉ sửa được ở đơn chưa trả tiền (**Chờ thanh toán** hoặc **Tạm giữ**): **Thêm mới** (Add item(s)) hoặc bút chì trên từng dòng, rồi **Tính toán lại**. **Tính toán lại** cập nhật thuế và tổng tiền nhưng không đổi phí vận chuyển: hãy sửa dòng vận chuyển bằng tay.
- **Đơn đã trả tiền mà cần đổi:** đừng sửa mặt hàng. Hoàn tiền và tạo đơn mới, hoặc hoàn phần chênh lệch ([chương 5](#5-hoàn-tiền-hủy-đơn-và-khiếu-nại-thanh-toán)).
- **Trạng thái:** chọn ở ô **Trạng thái** rồi **Cập nhật**. Đổi trạng thái bằng tay có thể gửi email cho khách và làm thay đổi tồn kho, nên hãy xem kỹ.

### 4.6 Ghi chú đơn hàng

Trong khung ghi chú đơn, gõ nội dung rồi bấm **Thêm ghi chú**.

- **Ghi chú cá nhân** (Private note): chỉ nhân viên thấy. Dùng để ghi cuộc gọi, tin báo trễ, quyết định.
- **Public note to customer** (ghi chú cho khách, màn hình vẫn hiện tiếng Anh): được gửi email cho khách và hiện trong tài khoản của họ. Viết bằng tiếng Anh.

Hệ thống cũng tự ghi (thanh toán, email, vận chuyển). Đừng xóa các ghi chú đó.

### 4.7 Tạo đơn bằng tay

Dùng cho đơn đặt qua điện thoại hoặc email.

1. **WooCommerce → Đơn hàng → Thêm đơn hàng** (Add order).
2. Chọn khách hàng, hoặc để khách vãng lai và điền địa chỉ thanh toán, giao hàng (chỉ Hoa Kỳ).
3. **Thêm mới → Thêm (các) sản phẩm**, chọn sản phẩm và số lượng.
4. **Thêm mới → Thêm vận chuyển**, nhập số tiền đúng như trang thanh toán sẽ tính ([chương 8](#8-vận-chuyển)); thêm mã ưu đãi nếu cần.
5. Bấm **Tính toán lại**, kiểm tra thuế và tổng.
6. Giữ trạng thái **Chờ thanh toán** và bấm **Tạo**.
7. Đơn tạo bằng tay không tự hủy: nó ở trạng thái **Chờ thanh toán** cho đến khi bạn hủy.
8. Gửi khách liên kết trả tiền: ở **Đơn hàng hành động**, chọn **Gửi thông tin đơn hàng cho khách hàng** rồi áp dụng. Khách trả tiền trên website. Hoặc sao chép liên kết trang thanh toán cho khách từ đơn.

Không bao giờ nhận số thẻ qua điện thoại, chat hay email, và không nhập số thẻ của khách vào bất cứ đâu. Thanh toán trực tuyến **chưa hoạt động**.

### 4.8 Gửi hàng: số theo dõi và email giao hàng

1. Mở đơn, bấm nhãn **Không có lần thực hiện đơn hàng nào** (No fulfillments) ở góc trên bên phải cạnh trạng thái (hoặc nhãn xám ở dòng đơn trong danh sách).
2. Một khung hiện các mặt hàng, đã tích sẵn. Nếu kiện này chỉ có một phần, bỏ tích những món còn lại.
3. Ở **Thông tin vận chuyển**, giữ mục **Số theo dõi**, dán số vào và bấm **Find info**. Hãng và liên kết theo dõi được điền. Nếu sai hãng, dùng **Chọn nhà cung cấp của bạn theo cách thủ công**; hãng không có trong danh sách thì chọn **Nhập thủ công** rồi gõ tên và liên kết.
4. Để **Thông báo thực hiện đơn hàng** đang bật để khách nhận email.
5. Bấm **Thực hiện các mục**. Nhãn chuyển **Đã thực hiện** hoặc **Đã thực hiện một phần**.

Sau đó, tự động:

- Khách được email báo đơn (hoặc một phần, hoặc phần còn lại) đã gửi, có tên hãng, số theo dõi và nút bấm.
- Khi mọi mặt hàng đã gửi, đơn chuyển từ **Đang xử lý** sang **Đã hoàn thành**. Email "Completed order" không được gửi trong trường hợp này. Đơn bạn tự chuyển hoàn thành mà không nhập lần gửi thì email này vẫn được gửi.
- Đơn **Tạm giữ** vẫn ở tạm giữ dù bạn nhập lần gửi. Đừng gửi hàng.
- Khách có tài khoản thấy "It has shipped." và số theo dõi trong tài khoản.

**Đừng dùng** hành động hàng loạt **Đánh dấu là đã thực hiện**: nó đánh dấu đã gửi mà không có số theo dõi và không báo cho ai.

### 4.9 Sửa hoặc xóa lần gửi

Mở khung, bấm vào lần gửi, chọn **Chỉnh sửa thực hiện đơn hàng**, sửa rồi lưu. Nếu thông báo đang bật, khách nhận email cập nhật. **Xóa thực hiện đơn hàng** bỏ lần gửi nhập nhầm; tắt thông báo trước nếu không muốn khách nhận tin đã hủy. Đơn đã hoàn thành vẫn giữ hoàn thành: nếu chưa gửi gì, tự chuyển về **Đang xử lý**. Nếu bạn hoàn tiền các món chưa gửi, đơn không tự hoàn thành: hãy tự chuyển sang **Đã hoàn thành** khi các món đã gửi đang trên đường.

### 4.10 Khi sẽ gửi trễ hơn cam kết

Quy định Hoa Kỳ về bán hàng từ xa yêu cầu lời hứa thời gian gửi phải có cơ sở. Nếu sắp gửi trễ:

1. Đổi **Thời gian gửi hàng** trước ([chương 8](#8-vận-chuyển)), và thêm thanh thông báo nếu trễ tạm thời.
2. Email từng khách bị ảnh hưởng trước ngày đã hứa, báo ngày mới và nói rõ họ được hủy để được hoàn lại toàn bộ tiền. Nếu trễ lần hai, khách phải đồng ý, nếu không đơn bị hủy và hoàn tiền.
3. Ghi trên mỗi đơn bạn đã báo gì và khi nào (ghi chú cá nhân).

### 4.11 Đơn thất bại và chưa trả tiền

Đơn **Chờ thanh toán** và **Thất bại** chưa được trả tiền: đừng gửi. Khách có thể thanh toán lại bằng liên kết trong email hoặc tài khoản. Nếu khách nói đã trả mà đơn vẫn thất bại hoặc chờ, tra giao dịch trên bảng điều khiển Stripe hoặc PayPal theo số tiền, giờ và email. Nếu tiền đã bị trừ, đừng tạo lại đơn; báo lập trình viên (có thể tin báo từ công ty thanh toán chưa đến được cửa hàng).

### 4.12 Hủy đơn

Xem [chương 5](#5-hoàn-tiền-hủy-đơn-và-khiếu-nại-thanh-toán), mục 5.4.

### 4.13 In và xuất đơn

- **In:** mở đơn và dùng chức năng in của trình duyệt. Chưa cài tiện ích phiếu đóng gói hay hóa đơn.
- **Xuất:** danh sách đơn hàng không có chức năng xuất CSV. Cần số liệu, dùng **Phân tích → Đơn hàng** và nút **Tải xuống** ([chương 13](#13-phân-tích-và-báo-cáo)).

## 5. Hoàn tiền, hủy đơn và khiếu nại thanh toán

### 5.1 Hai loại nút hoàn tiền

Trên đơn, nút **Hoàn tiền** (Refund) mở các ô hoàn tiền. Sau đó có hai lựa chọn:

- **Hoàn tiền $X thông qua Stripe** (hoặc PayPal): trả tiền về cho khách. Đây là lựa chọn bình thường.
- **Hoàn tiền $X bằng tay** (Refund $X manually): chỉ ghi vào cửa hàng. **Không có đồng nào được chuyển.** Chỉ dùng khi bạn đã trả tiền bằng cách khác, hoặc đơn được thanh toán ngoài cửa hàng.

### 5.2 Hoàn tiền toàn bộ

1. Mở đơn, bấm **Hoàn tiền**.
2. Nhập số lượng cho mọi dòng, cùng tiền vận chuyển và thuế, sao cho tổng bằng số khách đã trả.
3. Ghi lý do.
4. Ô **Nhập lại kho các mặt hàng đã hoàn tiền** được tích sẵn. Hãy bỏ tích, trừ khi hàng đã về kệ (hoặc chưa hề rời kho) và còn bán được.
5. Bấm **Hoàn tiền $X thông qua …** và xác nhận.
6. Kiểm tra: trạng thái là **Đã hoàn lại tiền**, ghi chú đơn có lần hoàn, và tiền hiện trên bảng điều khiển Stripe hoặc PayPal. Khách nhận email hoàn tiền.

### 5.3 Hoàn một phần

Làm tương tự nhưng chỉ nhập số lượng hoặc số tiền cần hoàn (ví dụ một trong hai món, hoặc giảm giá vì một góc bị hỏng). Đơn giữ nguyên trạng thái và khách được báo hoàn một phần. Ở đây ô nhập lại kho cũng được tích sẵn: bỏ tích trừ khi hàng đã về kệ. Hoàn tiền không thể hoàn tác: kiểm tra con số trước khi bấm.

### 5.4 Hủy đơn

- **Chưa trả tiền:** đặt trạng thái **Đã hủy** rồi **Cập nhật**. Hàng tự trở về kho.
- **Đã trả nhưng chưa gửi:** hoàn tiền toàn bộ trước (5.2) bằng nút chuyển tiền, đơn sẽ thành **Đã hoàn lại tiền**. Đừng chỉ đặt **Đã hủy**: cách đó không trả lại tiền.
- **Đã gửi:** xử lý như trả hàng ([chương 14](#14-chăm-sóc-khách-hàng-đánh-giá-và-đổi-trả)).

### 5.5 Khiếu nại thanh toán (dispute, chargeback)

Khiếu nại nghĩa là khách yêu cầu ngân hàng hoặc PayPal lấy lại tiền. Thời hạn ngắn, quá hạn là thua.

**Thẻ (Stripe):** khi có khiếu nại, đơn chuyển **Tạm giữ**, ghi chú đơn yêu cầu phản hồi và bạn nhận email "đơn thất bại". Đừng gửi hàng. Mở khiếu nại trên bảng điều khiển Stripe và trả lời ở đó kèm: bằng chứng giao hàng (hãng và số theo dõi), thông tin đơn, email trao đổi với khách. Thắng thì đơn trở về trạng thái cũ; thua thì hiện **Thất bại**. Stripe thu phí cho khiếu nại.

**PayPal:** theo dõi tài khoản PayPal và email của PayPal để biết có vụ mới, rồi trả lời tại Resolution Centre của PayPal. Đừng trông chờ đơn hàng trong cửa hàng báo cho bạn. Nếu PayPal thu hồi khoản thanh toán, cửa hàng đánh dấu đơn **Đã hủy**.

Ghi chú cá nhân những gì đã gửi và lúc nào. Không hoàn tiền một đơn đang khiếu nại khi chưa hỏi chủ cửa hàng: có thể trả tiền hai lần.

### 5.6 Khách không nhận được tiền hoàn

Ngân hàng có thể mất vài ngày làm việc. Kiểm tra ghi chú đơn và bảng điều khiển thanh toán. Nếu bảng điều khiển không có lần hoàn nào, nghĩa là nút hoàn bằng tay đã được dùng. Cửa hàng đã tính khoản đó là đã hoàn nên không cho hoàn lại lần nữa: sau khi xác nhận với chủ cửa hàng rằng tiền chưa được trả, hãy hoàn trên bảng điều khiển Stripe hoặc PayPal và ghi chú trên đơn.

## 6. Khách hàng và quyền riêng tư

### 6.1 Tài khoản và khách vãng lai

Khách có thể mua không cần tài khoản, hoặc tích một ô ở bước thanh toán để tạo tài khoản; email tài khoản có liên kết để đặt mật khẩu. Không có trang đăng ký riêng. Tài khoản cho phép khách xem đơn và địa chỉ đã lưu ở **My account**.

### 6.2 Tìm khách hàng

- **WooCommerce → Khách hàng** liệt kê mọi người đã đặt hàng, số đơn, tổng đã chi và lần hoạt động cuối. Có thể tìm kiếm và tải danh sách.
- **Tài khoản → Tất cả người dùng** liệt kê tài khoản. Quản lý cửa hàng chỉ sửa được tài khoản khách hàng.
- Tìm đơn của khách vãng lai bằng email trong **WooCommerce → Đơn hàng**.

### 6.3 Đổi địa chỉ hoặc hỗ trợ tài khoản

Với đơn đã có, sửa địa chỉ trên đơn (4.5). Với các đơn sau, khách tự đổi ở **My account → Addresses**. Bạn có thể sửa tài khoản khách trong **Tài khoản**, nhưng trước hết hãy chắc chắn đó đúng là khách (trả lời đến email của tài khoản). Không bao giờ hỏi hay đặt mật khẩu hộ khách qua chat hoặc điện thoại; khách dùng **Quên mật khẩu** (hoạt động khi email đã được thiết lập).

### 6.4 Yêu cầu về dữ liệu cá nhân

Khách có thể xin bản sao dữ liệu hoặc yêu cầu xóa.

1. Trả lời đã nhận yêu cầu, và xác nhận yêu cầu đến từ đúng email của tài khoản.
2. Nhờ quản trị viên. Chỉ quản trị viên dùng được **Công cụ → Xuất dữ liệu cá nhân** và **Công cụ → Xóa dữ liệu cá nhân**; hệ thống gửi email cho khách xác nhận rồi xuất hoặc xóa dữ liệu tài khoản và đơn hàng (cần email hoạt động, hiện **chưa hoạt động**).
3. Hồ sơ kế toán và thuế có thể phải giữ lại; chủ cửa hàng quyết định xóa gì.
4. Danh sách đăng ký email và dữ liệu ở công ty thanh toán tách riêng. Lập trình viên xóa địa chỉ khỏi danh sách đăng ký; dữ liệu ở Stripe và PayPal xử lý với các công ty đó.

Ghi lại ngày nhận và ngày hoàn tất mỗi yêu cầu.

### 6.5 Danh sách đăng ký email

Người để lại email ở trang sắp ra mắt hoặc biểu mẫu cuối trang được lưu ở **WooCommerce → Đăng ký email** (Signups).

1. Mở trang để xem tổng số và các địa chỉ mới nhất.
2. **Tải xuống CSV** lấy toàn bộ danh sách để đưa vào nền tảng email (chưa chọn).

Đây là dữ liệu cá nhân: chỉ tải lên nền tảng email, không chia sẻ, xong thì xóa tệp. Địa chỉ trùng không được lưu hai lần. Màn hình này không cho xóa từng dòng; hãy nhờ lập trình viên.

### 6.6 Giữ an toàn dữ liệu khách

Không chép dữ liệu khách vào chat, email cá nhân hay nơi công khai. Chỉ xuất những gì cần và xóa tệp khi xong. Nếu nghi ngờ tài khoản hoặc dữ liệu bị lộ, báo chủ cửa hàng ngay.

## 7. Thanh toán

**Chưa hoạt động:** cả Stripe và PayPal đều chưa được kết nối. Cửa hàng chưa nhận được tiền thật. Nội dung dưới đây áp dụng khi chủ cửa hàng đã kết nối.

### 7.1 Hai nhà cung cấp

- **Stripe** xử lý thẻ và ví điện tử (Apple Pay, Google Pay, Link).
- **PayPal** xử lý thanh toán PayPal (cùng Venmo và Pay Later nếu được bật).

Cài đặt của họ ở menu **Thanh toán**, hoặc **WooCommerce → Cài đặt → Thanh toán**. Các màn hình này là tiếng Anh.

### 7.2 Căn cứ vào đâu là chính xác

Tiền được ghi nhận tại Stripe và PayPal. Cửa hàng biết có thanh toán nhờ tin báo họ gửi đến website (gọi là "webhook"), không phải từ trình duyệt của khách. Vì vậy trạng thái đơn là chỉ dẫn thường ngày, còn bảng điều khiển của nhà cung cấp là bằng chứng cuối cùng. Nếu hai bên khác nhau, tin bảng điều khiển và báo lập trình viên.

### 7.3 Chế độ thử và chế độ thật

**Test mode** (Stripe) và **sandbox** (PayPal) dùng tiền thử nghiệm (không phải tiền thật) để thử thanh toán. **Live** nhận tiền thật. Chỉ thử trên staging; khóa live không bao giờ đặt trên staging. Đừng tự đổi chế độ: trên website chính thức, làm vậy sẽ ngừng nhận tiền thật hoặc chỉ nhận giao dịch thử.

### 7.4 Tiền về ngân hàng và phí

Việc chuyển tiền về ngân hàng công ty, phí và khoản giữ lại xem trên bảng điều khiển Stripe và PayPal, không ở WordPress. Chủ cửa hàng nắm các tài khoản này.

### 7.5 Bạn được và không được đổi gì

| Bạn được | Không làm nếu chưa có chủ cửa hàng |
|---|---|
| Xem cài đặt và thông tin thanh toán của đơn | Kết nối, ngắt hoặc kết nối lại tài khoản |
| Hoàn tiền đơn ([chương 5](#5-hoàn-tiền-hủy-đơn-và-khiếu-nại-thanh-toán)) | Bật hoặc tắt phương thức thanh toán |
| | Đổi chế độ test/live, cách thu tiền, tên hiện trên sao kê hay quy tắc chống gian lận |

**Khóa và mật khẩu:** chỉ nhập qua màn hình kết nối của chính nhà cung cấp, và trên website chính thức chỉ chủ cửa hàng làm. Không bao giờ chép khóa vào ghi chú, email, chat hay tài liệu, và không gửi khóa cho lập trình viên.

### 7.6 Khi thanh toán gặp sự cố

Khách không trả được: hỏi thời điểm, số tiền, trình duyệt hoặc điện thoại và nguyên văn thông báo lỗi (không bao giờ hỏi số thẻ). Xem ghi chú đơn và bảng điều khiển. Đề nghị thử thẻ hoặc cách khác. Nếu nhiều khách cùng lỗi, báo ngay chủ cửa hàng và lập trình viên, và cân nhắc đặt thanh thông báo.

## 8. Vận chuyển

### 8.1 Giao đến đâu

Cửa hàng chỉ giao trong **vùng Hoa Kỳ lục địa** (48 bang liền nhau và Washington, D.C.). Không giao quốc tế. Địa chỉ ở Alaska, Hawaii và các lãnh thổ Hoa Kỳ vẫn điền được nhưng không có phương thức vận chuyển nên khách không đặt được. Địa chỉ quân đội (APO/FPO) cũng không được giao.

### 8.2 Khu vực, phương thức và lớp

Ở **WooCommerce → Cài đặt → Vận chuyển**:

- **Khu vực giao hàng:** "Contiguous US" (một phương thức **Đồng giá**) và "Alaska, Hawaii and US territories" (cố ý không có phương thức).
- **Lớp vận chuyển** (mục **Mức phân loại**): Humidors, Cabinet humidors (oversized), Accessories.

Phí đồng giá tính một lần cho mỗi đơn, theo lớp đắt nhất trong giỏ. Hiện humidor và humidor dạng tủ giao miễn phí (phí đã gộp vào giá); phụ kiện có một mức phí cố định. Mức này là số tạm cho đến khi chủ cửa hàng quyết định giá; xem số hiện tại trong cài đặt **Đồng giá**. Đơn có cả humidor và phụ kiện chỉ trả phí phụ kiện một lần.

Sản phẩm không có lớp vận chuyển được giao miễn phí.

### 8.3 Đổi phí và miễn phí vận chuyển

Khu vực và mức phí đồng giá được chương trình đặt lại mỗi bản phát hành, nên đừng sửa trong khu quản trị: sau khi chủ cửa hàng chốt giá, hãy nhờ lập trình viên.

Phương thức **Miễn phí vận chuyển** (theo mức đơn tối thiểu hoặc bằng mã) chưa được thiết lập. Có thể thêm trong khu vực (**Thêm phương thức vận chuyển**) và nó được giữ qua các bản phát hành, nhưng đây là quyết định về giá của chủ cửa hàng. Chuyển hồ sơ sang tiếng Anh trước khi thêm, và đặt tên phương thức bằng tiếng Anh.

### 8.4 Thời gian gửi hàng

Cửa hàng hứa số ngày làm việc từ lúc đặt đến lúc giao cho hãng vận chuyển, với hàng còn trong kho. Con số này hiện ở trang sản phẩm, dưới từng món trong giỏ và trang thanh toán, trên trang xác nhận đơn, trong email đơn hàng, ở trang chủ và phần hỏi đáp.

1. **WooCommerce → Cài đặt → Vận chuyển → Cài đặt vận chuyển**, kéo xuống **Thời gian gửi hàng**.
2. Nhập **Gửi hàng sớm nhất sau** và **Gửi hàng chậm nhất trong vòng** (ngày làm việc, 1 đến 60). Cùng một số ở cả hai ô thì hiện một con số.
3. **Lưu thay đổi**. Mọi thông báo đổi ngay.

Luôn giữ đúng sự thật. Nếu sắp gửi trễ, đổi ở đây trước (xem 4.10).

### 8.5 Cân nặng và kích thước kiện

Nhập cân nặng (pound) và kích thước (inch) cho mọi sản phẩm ([chương 2](#2-sản-phẩm)). Phí hiện tại không phụ thuộc vào chúng, nhưng bảng thông số và kho thì cần.

### 8.6 Theo dõi và sự cố giao hàng

Nhập số theo dõi như 4.8. Khách theo dõi trên trang của hãng. Kiện thất lạc hoặc hư hỏng: thu ảnh và số theo dõi, mở khiếu nại với hãng và làm theo [chương 14](#14-chăm-sóc-khách-hàng-đánh-giá-và-đổi-trả).

### 8.7 Chuyển đơn sang kho

Cách đơn đến được kho (danh sách, cổng thông tin hay công ty logistics) **chưa được quyết định**. Trong lúc này, người quản lý gửi thông tin đơn cho kho rồi dán số theo dõi nhận lại vào đơn.

## 9. Thuế bán hàng

Chương này chỉ cho biết xem ở đâu. Đây không phải tư vấn thuế; câu hỏi về thuế chuyển cho chủ cửa hàng và kế toán.

### 9.1 Thuế được thiết lập thế nào

Giá bạn nhập và giá hiển thị **chưa gồm thuế**. Thuế cộng thêm ở bước thanh toán theo địa chỉ giao hàng, tính trên hàng hóa, và trên phí vận chuyển nếu bang đó đánh thuế, hiển thị thành dòng riêng. Thuế suất lấy từ **Stripe Tax** (dịch vụ gắn với tài khoản Stripe).

**Chưa hoạt động:** Stripe Tax chưa được kết nối, nên trang thanh toán hiện không tính thuế. Chủ cửa hàng sẽ kết nối và đăng ký tại các bang phải thu thuế trước khi mở bán.

### 9.2 Xem thuế

- Trên đơn: các dòng thuế nằm dưới danh sách hàng và trong phần tổng tiền.
- Theo kỳ: **Phân tích → Thuế** (theo thuế suất, tải xuống được).
- Tờ khai thuế nộp từ bảng điều khiển Stripe Tax hoặc do kế toán làm.

### 9.3 Cài đặt thuế của sản phẩm

Giữ **Trạng thái thuế** của sản phẩm là **Thuế** (tức là chịu thuế). Stripe Tax có thể cần mã thuế cho từng sản phẩm; ô đó nằm ở đâu thì **cần xác nhận trên staging** sau khi kết nối Stripe Tax. Không tự đổi cài đặt thuế hay thêm thuế suất bằng tay. Nếu khách bảo thuế sai, ghi lại địa chỉ và số đơn rồi chuyển chủ cửa hàng.

## 10. Mã ưu đãi và khuyến mãi

### 10.1 Giá khuyến mãi hay mã ưu đãi

**Giá khuyến mãi** (2.12) giảm giá cho mọi người và gạch ngang giá cũ. **Mã ưu đãi** là mã khách gõ vào giỏ hàng hoặc trang thanh toán.

### 10.2 Tạo mã ưu đãi

1. **Tiếp thị → Các ưu đãi → Thêm mã mới** (Marketing → Coupons).
2. Điền **Nhập mã giảm giá** (mã ngắn, dễ gõ) và mô tả nếu muốn.
3. Tab **Cài đặt chung**: **Loại giảm giá** (**Giảm giá theo phần trăm**, **Giảm giá giỏ hàng cố định** hoặc **Giảm giá sản phẩm cố định**), **Mức ưu đãi** và **Ngày hết hạn mã ưu đãi**.
4. **Hạn chế sử dụng**: **Chi tiêu tối thiểu**, **Chi tiêu tối đa**, **Chỉ dùng cho cá nhân** (thật ra là Individual use only: không dùng chung với mã khác), **Không bao gồm sản phẩm đang giảm giá**, chọn hoặc loại sản phẩm và danh mục, **Các email cho phép**.
5. **Các giới hạn sử dụng**: **Giới hạn sử dụng cho mỗi mã giảm giá**, **Giới hạn sử dụng trên mỗi người dùng**, giới hạn theo số sản phẩm.
6. **Xuất bản**.

**Mã ưu đãi cộng dồn với giá khuyến mãi.** Mã được tính trên giá đang bán, nên giảm thêm trên giá khuyến mãi, và nhiều mã được cộng lại (mỗi mã tính trên giá trước khi áp mã). Để tránh, hãy tích **Không bao gồm sản phẩm đang giảm giá** và **Chỉ dùng cho cá nhân**. Thử trong giỏ hàng trước khi công bố.

Ô **Cho phép miễn phí vận chuyển** chỉ có tác dụng khi có phương thức miễn phí vận chuyển yêu cầu mã, mà phương thức này chưa được thiết lập (8.3).

### 10.3 Kết thúc hoặc sửa mã

Đổi ngày hết hạn, hoặc bấm **Xóa tạm** để ngừng ngay. Đơn cũ vẫn giữ mức giảm.

### 10.4 Lên kế hoạch khuyến mãi

1. Chốt ngày (giờ cửa hàng), mức giảm và sản phẩm, kiểm tra lợi nhuận với chủ cửa hàng.
2. Tạo mã hoặc lên lịch giá khuyến mãi. Nếu chạy cùng lúc, hai mức giảm sẽ cộng dồn, trừ khi mã loại trừ sản phẩm đang giảm giá (10.2).
3. Đặt [thanh thông báo](#12-nội-dung-website) cùng ngày.
4. Ngày đầu kiểm tra giá trên website và mức giảm trong giỏ; ngày cuối kiểm tra đã kết thúc.

### 10.5 Cửa hàng chưa làm được gì

Chưa cài tính năng "mua một tặng một", quà tự động, điểm tích lũy hay thẻ quà tặng. Có thể gợi ý quà bằng danh mục **Gift Sets** và **Dịp tặng**. Hỏi lập trình viên trước khi hứa điều gì khác.

## 11. Email

**Chưa hoạt động:** dịch vụ gửi thư chưa được thiết lập nên website chưa gửi email một cách đáng tin cậy. Đừng trông chờ khách hay nhân viên nhận được thư cho đến khi lập trình viên xác nhận đã gửi được.

### 11.1 Email khách nhận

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

### 11.2 Email nhân viên nhận

**Đơn mới**, **đơn đã hủy** và **đơn thất bại** (cũng dùng khi thẻ bị khiếu nại) gửi đến địa chỉ email quản trị của website. Cảnh báo sắp hết, hết hàng và đặt trước cũng vậy. Địa chỉ và các thông báo này được đặt lại mỗi bản phát hành: muốn đổi người nhận, hãy nhờ lập trình viên. Tin từ biểu mẫu liên hệ đến địa chỉ đặt tại **WooCommerce → Biểu mẫu liên hệ**.

### 11.3 Vì sao email gửi khách bằng tiếng Anh

Ngôn ngữ của cửa hàng là tiếng Anh với mọi khách. Việc bạn dùng khu quản trị tiếng Việt không đổi điều đó, kể cả khi chính bạn làm phát sinh email. Riêng thông báo "New order" cho nhân viên được viết theo ngôn ngữ của bạn khi việc đổi trạng thái của bạn làm gửi nó.

### 11.4 Xem và sửa nội dung email

1. **WooCommerce → Cài đặt → Email**, bấm vào email.
2. Dùng phần **xem trước** trên màn hình và **Gửi email thử nghiệm** cho chính bạn.
3. Bạn được đổi **Tiêu đề** (Subject), **Tiêu đề email** (Email heading) và **Nội dung thêm** (viết tiếng Anh). Với email giao hàng, tiêu đề bạn đặt sẽ thay chữ của cửa hàng cho mọi đơn.

Người gửi, chân email, màu, logo và công tắc bật tắt được đặt lại ở mỗi bản phát hành.

### 11.5 Khách không nhận được email

1. Kiểm tra địa chỉ trên đơn có gõ sai không.
2. Nhờ khách xem thư mục thư rác.
3. Xem ghi chú đơn: email đã gửi chưa (thông báo có bật, trạng thái có đổi không)?
4. Gửi lại: **Đơn hàng hành động → Gửi thông tin đơn hàng cho khách hàng** (hoặc sửa lần gửi để gửi lại thông báo giao hàng).
5. Vẫn lỗi, hoặc nhiều người báo, thì báo lập trình viên. Nhật ký gửi thư nằm trong plugin gửi thư, chỉ quản trị viên xem được.

Khi email chưa hoạt động, hãy tự gửi thông tin quan trọng từ hộp thư hỗ trợ và ghi chú lại trên đơn.

## 12. Nội dung website

Mọi nội dung khách đọc đều bằng tiếng Anh. Chuyển hồ sơ sang tiếng Anh trước khi tạo hoặc sửa trang, mẫu khối hay mẫu trang (1.4).

### 12.1 Các trang

Trong **Trang** (Pages) có: Home, Journal, Our Craft (About), Contact, FAQ, Shipping Policy, Returns & Refunds, Warranty, Privacy Policy, Terms of Service, Accessibility Statement, cùng các trang cửa hàng, giỏ hàng, thanh toán và tài khoản.

- Trang thông tin và chính sách khởi đầu là **bản nháp** với chữ giữ chỗ. Thay toàn bộ, xóa đoạn mở đầu bằng "DRAFT", và chỉ xuất bản sau khi chủ cửa hàng duyệt nội dung.
- Không đổi đường dẫn (slug) và không xóa các trang này: menu và liên kết cần chúng, và bản phát hành có thể tạo lại bản nháp mới ở chỗ bị thiếu.
- **Home** và **Journal** chỉ giữ địa chỉ; chữ gõ vào không hiển thị.
- Không sửa trang cửa hàng, giỏ hàng, thanh toán và tài khoản.

### 12.2 Sửa một trang

1. **Trang → Tất cả các trang**, mở trang.
2. Sửa chữ. Enter để sang đoạn mới; bấm **+** để thêm khối (**Tiêu đề**, **Hình ảnh**, **Danh sách**, **Nút bấm**).
3. **Xem trước ở tab mới**, rồi **Xuất bản** (trang mới) hoặc **Lưu thay đổi** (trang đã xuất bản).
4. Lỡ sai? Dùng **Lịch sử sửa** (Revisions) ở cột bên để quay lại phiên bản trước.

Các khối riêng của cửa hàng: **Biểu mẫu liên hệ** và **Biểu mẫu đăng ký**. Bố cục lưu sẵn ("mẫu khối") chèn từ khung **+**; chỉ chèn khi hồ sơ đang tiếng Anh.

### 12.3 Bài viết Journal

1. **Bài viết → Thêm Bài Viết**.
2. Tiêu đề, nội dung, ảnh; đặt **ảnh đại diện** và viết **Mô tả ngắn** (công cụ tìm kiếm dùng nó).
3. **Xuất bản**, hoặc hẹn giờ bằng cách chọn ngày sau ở mục xuất bản.

Bình luận mặc định đóng.

### 12.4 Menu, đầu trang, chân trang và thiết kế

Menu chính, logo, biểu tượng, màu, phông chữ, ảnh trang chủ, đầu và chân trang thuộc phần thiết kế. Quản lý cửa hàng không mở được trình sửa giao diện, và menu được khôi phục từ mã nguồn. Muốn đổi, nhờ lập trình viên.

Dành cho quản trị viên: lưu một mẫu trang hoặc phần mẫu trong Site Editor sẽ tạo bản sao che mất các cập nhật thiết kế sau này cho đến khi đặt lại (**⋮ → Reset**). Trang sắp ra mắt cũng vậy.

Ảnh trang chủ hiện là ảnh mẫu do máy tạo, chờ ảnh thật. Muốn thay, gửi ảnh (nên rộng từ 1600 pixel) kèm một dòng mô tả mỗi ảnh. Muốn đổi logo, gửi tệp thiết kế, tốt nhất là SVG, AI hoặc PDF.

### 12.5 Màu sắc và độ dễ đọc

Chữ phải luôn dễ đọc. Trên nền sáng dùng chữ tối (Ink, Stone hoặc Cedar); trên nền tối Forest dùng chữ sáng (Ash, Mist hoặc Gold). Không đặt Gold trên nền sáng, không đặt Cedar trên Forest. Muốn một khu vực nền tối, chọn kiểu **Forest** cho nhóm khối.

### 12.6 Hình ảnh và tệp (thư viện)

**Thư viện** (Media → Library) chứa mọi tệp đã tải lên; bạn tải thêm ngay tại đó. Điền mô tả ảnh (alt text) cho từng ảnh (2.11). Xóa tệp sẽ mất ở mọi nơi đang dùng và không khôi phục được, nên kiểm tra trước. Không dùng ảnh có xì gà, thuốc lá hay khói.

### 12.7 Thanh thông báo

Một dòng ở đầu mọi trang.

1. **WooCommerce → Thanh thông báo**.
2. Tích **Bật**, nhập nội dung (tối đa 160 ký tự, tiếng Anh) và nếu muốn, liên kết như `/collections/gift-sets/`.
3. Có thể đặt **Bắt đầu** và **Kết thúc** (giờ cửa hàng). Để trống thì hiện đến khi bạn tắt.
4. **Lưu thanh thông báo**. Có hiệu lực ngay.

### 12.8 Biểu mẫu liên hệ

**WooCommerce → Biểu mẫu liên hệ** đặt người nhận và tiền tố tiêu đề. Muốn đưa biểu mẫu vào trang, thêm khối **Biểu mẫu liên hệ**. Tin nhắn đến bằng email, địa chỉ trả lời là email của khách; website không lưu gì, nên email không đến nghĩa là mất tin. Việc gửi email **chưa hoạt động**: đừng xuất bản trang Contact hay trông vào biểu mẫu cho đến khi lập trình viên xác nhận tin đã đến.

### 12.9 Công cụ tìm kiếm (SEO)

Tiêu đề và mô tả được điền từ mẫu: sản phẩm dùng mô tả ngắn, danh mục dùng mô tả của nó. Vì vậy hãy viết cho tốt.

Muốn viết riêng cho một trang hay sản phẩm, dùng hộp **SEO** dưới khung soạn (tab **Cài đặt tiêu đề**). Đừng tích các ô "noindex" trừ khi muốn giấu trang khỏi Google. Khi còn ở chế độ sắp ra mắt, công cụ tìm kiếm chỉ thấy trang giới thiệu.

### 12.10 Thông báo cookie

Công cụ xin đồng ý cookie (Complianz) đã cài nhưng việc thiết lập **cần xác nhận trên staging**; màn hình tiếng Anh và chỉ dành cho quản trị viên. Đừng đổi. Nếu thông báo cookie không hiện hoặc bị lỗi, báo lập trình viên.

## 13. Phân tích và báo cáo

### 13.1 Các báo cáo

| Ở đâu | Cho biết |
|---|---|
| **Phân tích → Tổng quan** | Số liệu chính và biểu đồ |
| **Phân tích → Sản phẩm** / **Các biến thể** / **Danh mục** | Món nào bán chạy |
| **Phân tích → Doanh thu** | Tổng doanh thu, hàng trả lại, mã ưu đãi, thuế, phí vận chuyển, doanh số thuần |
| **Phân tích → Đơn hàng** | Mọi đơn trong kỳ |
| **Phân tích → Mã ưu đãi** / **Thuế** | Mức đã giảm, thuế đã thu |
| **Phân tích → Tồn kho** | Số lượng và tình trạng mọi sản phẩm |
| **WooCommerce → Khách hàng** | Khách hàng và mức chi tiêu |

### 13.2 Chọn kỳ xem

Dùng ô **Khoảng thời gian** phía trên, ví dụ "Từ đầu tháng đến nay", và so với **Giai đoạn trước** hoặc **Năm trước**. Ngày theo giờ cửa hàng. Số liệu có thể chậm vài phút hoặc hơn so với đơn mới.

### 13.3 Tải báo cáo

Bấm **Tải xuống** phía trên bảng để lấy tệp CSV cho bảng tính hoặc kế toán. Tệp có thể chứa dữ liệu khách: giữ an toàn như 6.6.

### 13.4 Báo cáo tồn kho

**Phân tích → Tồn kho** lọc được hàng sắp hết và đã hết. Xem hằng tuần và lên kế hoạch sản xuất, gửi hàng từ Việt Nam sớm.

### 13.5 Khách đến từ đâu

Mỗi đơn ghi nguồn khách (ví dụ tìm kiếm, liên kết mạng xã hội hay vào trực tiếp), hiện trên trang đơn và trong báo cáo, khi trình duyệt của khách cho phép.

### 13.6 Google Analytics

Tiện ích Google Analytics đã cài nhưng **chưa hoạt động** (chưa tạo tài sản (property)). Khi chạy, số lượt truy cập và hành vi xem trên Google Analytics, còn số bán hàng lấy WooCommerce làm chuẩn. Hai bên sẽ không khớp hoàn toàn vì một số khách từ chối theo dõi.

## 14. Chăm sóc khách hàng, đánh giá và đổi trả

### 14.1 Tin nhắn của khách gửi đến đâu

Khách liên hệ qua biểu mẫu liên hệ (đến địa chỉ tại **WooCommerce → Biểu mẫu liên hệ**), trả lời email đơn hàng, hoặc gọi số ở chân trang. Biểu mẫu liên hệ nói bạn sẽ trả lời trong một ngày làm việc, nên hãy làm vậy. Ngày và giờ làm việc tính theo Hoa Kỳ.

### 14.2 Trả lời cho tốt

1. Tìm đơn (số đơn hoặc email).
2. Kiểm tra trạng thái, ghi chú và lần gửi.
3. Trả lời bằng tiếng Anh, rõ ràng: sẽ làm gì và khi nào xong.
4. Ghi chú cá nhân trên đơn.

Xác minh người hỏi trước khi nói thông tin đơn hoặc đổi địa chỉ: chỉ trả lời đến email trên đơn. Không bao giờ hỏi số thẻ hay mật khẩu.

### 14.3 Đánh giá sản phẩm

Chỉ khách đã mua sản phẩm mới được đánh giá, kèm số sao, và mọi đánh giá mới đều chờ duyệt.

1. **Sản phẩm → Đánh giá** (đánh giá không nằm trong **Bình luận**).
2. **Chấp thuận** đánh giá trung thực, khen lẫn chê. Quảng cáo đánh dấu thư rác, lời lẽ xúc phạm thì xóa.
3. **Trả lời** đánh giá, nhất là khi khách phàn nàn.

Không xóa đánh giá chỉ vì nó tiêu cực, không tự viết đánh giá, và không tặng gì để đổi lấy đánh giá tốt.

### 14.4 Trả hàng và đổi hàng

**Chưa quyết định:** thời hạn trả hàng, điều kiện hàng trả, ai chịu phí gửi trả, hoàn tiền trong bao lâu, đổi hàng và thời hạn bảo hành đều chưa đặt. Trang **Returns & Refunds** và **Warranty** đang là bản nháp. Đừng hứa điều nào; hỏi chủ cửa hàng. Khi đã xuất bản, các trang đó chính là chính sách.

Hai lời hứa cửa hàng đã nói với khách: món đặt trước được hủy để được hoàn lại toàn bộ tiền, và đơn sẽ gửi trễ hơn cam kết được hủy để được hoàn lại toàn bộ tiền.

Cách xử lý một lần trả hàng khi chủ cửa hàng đã đồng ý:

1. Ghi yêu cầu vào ghi chú cá nhân: số đơn, món, lý do, ảnh.
2. Cho khách biết gửi về đâu.
3. Hàng về thì kiểm tra.
4. Hoàn tiền theo [chương 5](#5-hoàn-tiền-hủy-đơn-và-khiếu-nại-thanh-toán), Ô nhập lại kho được tích sẵn: bỏ tích trừ khi hàng đã về kệ và còn bán được.
5. Đổi hàng: hoàn tiền món trả và tạo đơn mới (4.7).

Khách không có nút tự yêu cầu trả hàng.

### 14.5 Kiện hư hỏng hoặc thất lạc

Xin ảnh kiện, bao bì và chỗ hỏng, và nhắc khách giữ bao bì. Xem lịch sử theo dõi. Báo chủ cửa hàng, quyết định gửi thay hay hoàn tiền, và khiếu nại hãng vận chuyển. Ghi kết quả trên đơn. Thời hạn báo hỏng và khi nào gửi thay hay hoàn tiền chưa được quyết định (SHP-15): đừng hứa trước.

**Kiện bị trả lại hoặc không giao được:** nhờ khách xác nhận địa chỉ, và hỏi chủ cửa hàng ai trả phí gửi lại (chưa quyết định). Nếu gửi lại, nhập số theo dõi mới vào lần gửi (4.9); nếu không thì hoàn tiền (chương 5).

## 15. Bảo trì

### 15.1 Trạng thái WooCommerce

**WooCommerce → Trạng thái** có: **Trạng thái hệ thống** (thông tin website, hữu ích cho lập trình viên), **Công cụ**, **Nhật ký** và **Hành động theo lịch trình**. Chỉ xem thì an toàn. Đừng chạy gì trong **Công cụ** nếu lập trình viên không yêu cầu; có thao tác xóa dữ liệu.

### 15.2 Hành động theo lịch trình

Cửa hàng hẹn giờ chạy một số việc: hủy đơn chưa trả, gửi vài email, bắt đầu và kết thúc giảm giá. **WooCommerce → Trạng thái → Hành động theo lịch trình** liệt kê chúng. Vài việc đang chờ là bình thường. Nhiều việc **thất bại**, hoặc việc chờ đã quá giờ, nghĩa là có vấn đề: báo lập trình viên.

Trên staging, một bộ hẹn giờ trên máy chủ chạy các việc này mỗi phút. Website chính thức **chưa được cài** bộ hẹn giờ, nên việc theo giờ ở đó có thể trễ hoặc không chạy.

### 15.3 Nhật ký

**WooCommerce → Trạng thái → Nhật ký** ghi lại lỗi. Mục riêng của cửa hàng nằm dưới nguồn `cigarholic`; tiện ích thanh toán có nhật ký riêng. Nhật ký có thể chứa thông tin khách: chỉ gửi riêng cho lập trình viên.

### 15.4 Cập nhật

Lập trình viên cập nhật WordPress, WooCommerce và các tiện ích qua bản phát hành mới: thử trên staging, rồi chủ cửa hàng duyệt cho website chính thức. **Không bao giờ cập nhật từ màn hình Plugins hay Updates**, không cài hay gỡ plugin. Quản lý cửa hàng không làm được; quản trị viên cũng không nên.

### 15.5 Sao lưu

Lập trình viên và chủ cửa hàng lo sao lưu. Trước mọi thay đổi lớn, hãy xuất sản phẩm (3.6); nếu mất hoặc sai dữ liệu, dừng lại, đừng tự sửa bằng tay, và báo chủ cửa hàng ngay, ghi lại thời điểm.

### 15.6 Khi website không vào được

1. Thử từ thiết bị và mạng khác.
2. Ghi lại thời điểm và những gì bạn thấy.
3. Báo chủ cửa hàng và lập trình viên. Luôn tự báo khi website không vào được; đừng nghĩ rằng họ đã biết.

### 15.7 Tài khoản và quyền truy cập

Mỗi người một tài khoản với vai trò thấp nhất đủ làm việc. Khi có người nghỉ, nhờ quản trị viên xóa tài khoản ngay trong ngày.

## 16. Danh sách kiểm tra

### 16.1 Hằng ngày

- [ ] **Đơn hàng:** gửi mọi đơn **Đang xử lý** trong thời gian đã hứa và nhập số theo dõi.
- [ ] Xem đơn **Tạm giữ** và **Thất bại**.
- [ ] Kiểm tra Stripe và PayPal xem có khiếu nại không.
- [ ] Trả lời tin nhắn khách (trong một ngày làm việc).
- [ ] Duyệt đánh giá mới.
- [ ] Email khách có hàng đặt trước hoặc bị trễ.

### 16.2 Hằng tuần

- [ ] **Phân tích → Tồn kho:** hàng sắp hết và đã hết; lên kế hoạch bổ sung.
- [ ] Kiểm tra thời gian gửi hàng và thanh thông báo còn đúng.
- [ ] Xem doanh số và mức dùng mã ưu đãi.
- [ ] Liếc **Hành động theo lịch trình** xem có lỗi.
- [ ] Mở website như khách lạ và như khách mua: trang chủ, một sản phẩm, giỏ hàng.

### 16.3 Hằng tháng

- [ ] Xuất sản phẩm để lưu (3.6).
- [ ] Tải báo cáo doanh thu và thuế cho kế toán.
- [ ] Kiểm kê và sửa chênh lệch.
- [ ] Kết thúc mã cũ; gỡ thanh thông báo và trang lỗi thời.
- [ ] Rà ai đang có tài khoản và gỡ người đã nghỉ.
- [ ] Đọc lại các trang chính sách xem có đúng cách đang làm không.

### 16.4 Ngày mở bán

Danh sách kỹ thuật đầy đủ ở [`docs/CHECKLIST.md`](CHECKLIST.md) mục 3 (tiếng Anh); chủ cửa hàng quyết định. Phần của bạn:

- [ ] Website chính thức không còn sản phẩm `SAMPLE-` hay chữ giữ chỗ.
- [ ] Mọi sản phẩm có ảnh kèm alt text, giá, SKU, tồn kho, thông số, trường tuân thủ, lớp vận chuyển, cân nặng và kích thước.
- [ ] Trang chính sách, About, Contact, FAQ và accessibility đã xuất bản và được duyệt.
- [ ] Thời gian gửi hàng khớp với việc kho sẽ làm trong tuần.
- [ ] Đã đặt và hoàn tiền thử thành công đơn thật bằng thẻ và PayPal (cùng chủ cửa hàng).
- [ ] Bạn nhận được email đơn mới, thanh toán thất bại, sắp hết hàng và một tin từ biểu mẫu liên hệ.
- [ ] Bạn đã tự làm được: sửa sản phẩm, xử lý đơn, hoàn tiền và nhập số theo dõi.
- [ ] Tài khoản của bạn đã bật xác thực hai yếu tố.
- [ ] Chủ cửa hàng quyết định tắt chế độ sắp ra mắt. Sau đó theo dõi đơn thật đầu tiên từ đầu đến cuối.

### 16.5 Trước đợt giảm giá hoặc ngày lễ

- [ ] Đã kiểm kê và đủ hàng.
- [ ] Mã hoặc ngày giảm giá đã đặt và thử.
- [ ] Đã đặt thanh thông báo, kèm hạn đặt hàng để kịp nhận trước lễ.
- [ ] Đã cập nhật thời gian gửi hàng nếu kho bận hoặc nghỉ.

## 17. Xử lý sự cố

### 17.1 Đăng nhập

- **Sai mật khẩu:** website chỉ báo một câu chung. Kiểm tra tên đăng nhập và phím Caps Lock. Khi email chưa hoạt động, nhờ quản trị viên đặt lại.
- **Mã bị từ chối:** kiểm tra giờ điện thoại đặt tự động; dùng mã khôi phục.
- **Chỉ mở được trang hồ sơ:** hãy thiết lập xác thực hai yếu tố (1.3).
- **Thiếu một menu:** vai trò của bạn không có (1.6).

### 17.2 Màn hình và ngôn ngữ

- **Một phần màn hình là tiếng Anh:** tiện ích đó không có bản tiếng Việt (1.4).
- **Khách thấy chữ tiếng Việt:** chữ đó được tạo khi hồ sơ đang tiếng Việt. Chuyển sang tiếng Anh và gõ lại.
- **Sửa rồi mà không đổi:** tải lại trang, rồi thử cửa sổ ẩn danh. Đổi màu, menu hay thiết kế cần lập trình viên.

### 17.3 Sản phẩm và tồn kho

- **SKU không lưu:** sai dạng hoặc đã dùng (2.7).
- **Sản phẩm không hiện ở cửa hàng:** kiểm tra đã xuất bản, chế độ hiển thị trong danh mục và danh mục.
- **Không có nút "Add to cart":** chưa có giá, hết hàng, hoặc biến thể chưa có giá.
- **Không có dòng thời gian gửi:** món đang đặt trước hoặc hết hàng.
- **Không có bảng thông số:** chưa nhập số đo hoặc thuộc tính hiển thị.
- **Phí vận chuyển bằng 0 mà lẽ ra phải tính:** sản phẩm thiếu lớp hoặc sai lớp (8.2).

### 17.4 Đơn hàng và thanh toán

- **Khách bảo đã trả mà đơn đang chờ hoặc thất bại:** kiểm tra bảng điều khiển thanh toán (4.11).
- **Trang thanh toán không có phương thức vận chuyển:** địa chỉ ngoài vùng Hoa Kỳ lục địa.
- **Không tính thuế:** đúng như hiện trạng cho đến khi kết nối Stripe Tax (9.1).
- **Đơn vẫn Đang xử lý sau khi nhập số theo dõi:** còn món chưa gửi, hoặc lần gửi chưa được bấm thực hiện.
- **Khách không nhận email giao hàng:** thông báo bị tắt, đã dùng hành động hàng loạt, hoặc email chưa hoạt động.

### 17.5 Cài đặt tự quay về cũ

Cài đặt bị quay lại giá trị cũ sau bản phát hành là do được giữ trong mã nguồn (1.7). Nhờ lập trình viên.

### 17.6 Cần gửi gì cho lập trình viên

Website nào (chính thức hay staging), bạn đã làm gì, mong đợi gì, điều gì xảy ra, nguyên văn thông báo, số đơn hoặc SKU, ngày giờ kèm múi giờ, và trình duyệt hoặc điện thoại. Gửi ảnh chụp màn hình đã che thông tin khách. Không bao giờ gửi mật khẩu, mã hay khóa.

## 18. Thuật ngữ

### 18.1 Thuật ngữ Anh và Việt

Khi khu quản trị có sẵn chữ tiếng Việt, bảng dùng đúng chữ đó.

| Tiếng Anh | Tiếng Việt | Nghĩa |
|---|---|---|
| WP admin | Khu quản trị | Phần website dành cho nhân viên |
| Dashboard | Trang quản trị | Màn hình đầu tiên sau khi đăng nhập |
| Administrator | Quản lý | Vai trò toàn quyền |
| Shop manager | Quản lý cửa hàng | Vai trò vận hành cửa hàng |
| Customer | Khách hàng | Người mua |
| Two-factor authentication | Xác thực hai yếu tố | Mật khẩu kèm mã từ điện thoại |
| Recovery code | Mã khôi phục | Mã đăng nhập dự phòng dùng một lần |
| Staging | Bản thử nghiệm (staging) | Bản tập dượt của website |
| Live site | Website chính thức | Nơi khách mua |
| Release | Bản phát hành | Phiên bản mới của mã website |
| Provisioning | Cấu hình tự động từ mã nguồn | Cài đặt được đặt lại mỗi bản phát hành |
| Coming soon | Sắp ra mắt | Khách chỉ thấy trang giới thiệu |
| Product | Sản phẩm | |
| Simple product | Sản phẩm đơn giản | Một phiên bản |
| Variable product | Sản phẩm có biến thể | Nhiều lựa chọn |
| Variation | Biến thể | Một lựa chọn của sản phẩm |
| Attribute | Thuộc tính | Đặc điểm như gỗ, lớp hoàn thiện |
| Category | Danh mục | Một bộ sưu tập sản phẩm |
| Occasion | Dịp tặng | Nhãn quà tặng |
| SKU | SKU | Mã sản phẩm |
| Specifications | Thông số kỹ thuật | Bảng số đo |
| Alt text | Văn bản thay thế (Mô tả SEO) | Mô tả ảnh |
| Regular price | Giá thông thường | |
| Sale price | Giá khuyến mãi | |
| Inventory | Kiểm kê kho hàng | Tồn kho |
| Backorder | Đặt hàng trước | Bán khi đã hết |
| Shipping class | Lớp vận chuyển | Nhóm quyết định phí giao |
| Shipping zone | Khu vực giao hàng | Vùng có phương thức riêng |
| Flat rate | Đồng giá | Một mức phí mỗi đơn |
| Free shipping | Miễn phí vận chuyển | |
| Ship time | Thời gian gửi hàng | Số ngày đến khi giao cho hãng |
| Carrier | Hãng vận chuyển | USPS, UPS, FedEx và các hãng khác |
| Tracking number | Số theo dõi | |
| Fulfillment | Thực hiện đơn hàng | Một lần gửi hàng của đơn |
| Order | Đơn hàng | |
| Pending payment | Chờ thanh toán | |
| Processing | Đang xử lý | Đã trả tiền, chờ gửi |
| On hold | Tạm giữ | |
| Completed | Đã hoàn thành | |
| Cancelled | Đã hủy | |
| Refunded | Đã hoàn lại tiền | |
| Failed | Thất bại | |
| Refund | Hoàn tiền | |
| Dispute, chargeback | Khiếu nại thanh toán | Ngân hàng lấy lại tiền |
| Payment provider | Nhà cung cấp thanh toán | Stripe, PayPal |
| Webhook | Webhook | Tin tự động từ nhà cung cấp |
| Test mode, sandbox | Chế độ thử nghiệm | Tiền thử nghiệm (không phải tiền thật) |
| Payout | Khoản chuyển về ngân hàng | |
| Sales tax | Thuế bán hàng | Thuế Mỹ cộng khi thanh toán |
| Coupon | Mã ưu đãi | Mã giảm giá |
| Announcement bar | Thanh thông báo | Dòng đầu mọi trang |
| Signup | Đăng ký email | |
| Page | Trang | |
| Post | Bài viết | Bài Journal |
| Block | Khối | Một phần của trang |
| Pattern | Mẫu khối | Bố cục lưu sẵn |
| Template | Mẫu trang | Thiết kế cho một loại trang |
| Media library | Thư viện | Tệp đã tải lên |
| Cookie notice | Thông báo cookie | |
| Scheduled action | Hành động theo lịch trình | Việc chạy sau |
| Log | Nhật ký | Bản ghi lỗi |
| Backup | Bản sao lưu | |
| Harvest country | Quốc gia khai thác gỗ | Nơi gỗ mọc |
| HTS code | Mã HTS | Mã hải quan Hoa Kỳ |
| Prop 65 | Prop 65 | Luật cảnh báo của California |
