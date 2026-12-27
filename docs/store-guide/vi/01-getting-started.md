# 1. Bắt đầu

[Mục lục](README.md)

## 1.1 Hai bản của cửa hàng

Website có hai bản tách biệt. **Website chính thức** là nơi khách hàng sẽ mua. **Staging** là bản tập dượt có sản phẩm mẫu, dùng để thử trước khi đưa đến khách. Thay đổi ở bản này không ảnh hưởng bản kia: sản phẩm, đơn hàng, trang và cài đặt đều riêng. Hãy tập trên staging. Trước khi hiện trang đăng nhập, staging hỏi thêm một mật khẩu chung; đó không phải tài khoản của bạn. Hãy hỏi chủ cửa hàng địa chỉ của cả hai.

## 1.2 Đăng nhập và đăng xuất

1. Mở địa chỉ cửa hàng rồi thêm `/wp-admin`. Bạn được đưa đến trang đăng nhập.
2. Nhập tên người dùng hoặc địa chỉ email và mật khẩu, bấm **Đăng nhập** (Log In). Nếu đã bật xác thực hai yếu tố, nhập tiếp mã sáu chữ số.
3. Để thoát, rê chuột vào tên bạn ở góc trên bên phải và bấm **Đăng xuất** (Log Out). Trên máy dùng chung, luôn đăng xuất.

Không dùng chung tài khoản. Mỗi người một tài khoản để biết ai đã làm gì.

**Quên mật khẩu?** Bấm **Bạn quên mật khẩu?** (Lost your password?) ở trang đăng nhập. Liên kết đặt lại được gửi qua email, mà việc gửi email **chưa hoạt động**, nên trong lúc này hãy nhờ quản trị viên đặt mật khẩu mới.

## 1.3 Xác thực hai yếu tố

Xác thực hai yếu tố nghĩa là website hỏi mật khẩu, rồi hỏi thêm mã sáu chữ số trên điện thoại. Nó bảo vệ cửa hàng nếu mật khẩu bị lộ.

**Hiện trạng:** yêu cầu bắt buộc đang được tắt trong thời gian xây dựng cửa hàng và sẽ bật lại trước khi mở bán. Bạn nên thiết lập sớm. Nếu website của bạn vẫn hiện thông báo màu vàng kèm thời hạn thì ở đó yêu cầu vẫn đang bật: hãy thiết lập trước thời hạn, nếu không bạn chỉ còn mở được trang hồ sơ của mình.

Cách thiết lập:

1. Cài ứng dụng tạo mã trên điện thoại (ví dụ Google Authenticator, Microsoft Authenticator, 1Password, Authy).
2. Mở **Tài khoản → Hồ sơ** (Users → Profile), đến phần **Tùy chọn Two-Factor** (Two-Factor Options). Phần này chỉ được dịch một phần.
3. Ở mục **Authenticator App**, dùng ứng dụng quét mã QR, nhập mã sáu chữ số và bấm **Verify**.
4. Ở mục **Recovery Codes**, tạo mã khôi phục mới và lưu vào trình quản lý mật khẩu. Mỗi mã dùng được một lần, để vào khi mất điện thoại.
5. Bấm **Cập nhật hồ sơ** (Update Profile), đăng xuất rồi đăng nhập lại để chắc chắn đã được hỏi mã.

**Mất điện thoại?** Dùng mã khôi phục ở màn hình nhập mã. Nếu không còn mã nào, nhờ quản trị viên tắt xác thực hai yếu tố của tài khoản bạn, rồi thiết lập lại.

## 1.4 Dùng khu quản trị bằng tiếng Việt hoặc tiếng Anh

Ngôn ngữ màn hình quản trị là cài đặt riêng của tài khoản bạn. Nó không ảnh hưởng người khác và không bao giờ thay đổi những gì khách thấy: cửa hàng, trang thanh toán và mọi email gửi khách vẫn bằng tiếng Anh.

1. Mở **Tài khoản → Hồ sơ** (đang tiếng Anh thì là **Users → Profile**).
2. Ở **Ngôn ngữ** (Language), chọn **Tiếng Việt** và bấm **Cập nhật hồ sơ**.
3. Muốn trở lại, chọn **Trang web mặc định** (Site Default) hoặc **English (United States)** rồi lưu.

**Hãy chuyển sang tiếng Anh trước khi tạo phương thức vận chuyển, trang, mẫu khối hoặc mẫu trang.** WordPress và WooCommerce tự điền một số chữ mặc định theo ngôn ngữ màn hình của bạn rồi lưu lại, nên khách sẽ thấy tiếng Việt (ví dụ phương thức vận chuyển tên "Miễn phí vận chuyển"). Sau đó hãy kiểm tra mọi tiêu đề khách nhìn thấy đều bằng tiếng Anh.

Các màn hình không có bản tiếng Việt vẫn là tiếng Anh: Stripe, PayPal, Stripe Tax, Google Analytics, Complianz (thông báo cookie) và Redis Object Cache. Two Factor chỉ được dịch một phần; FluentSMTP và SEOPress được dịch phần lớn. Các từ chuyên ngành như SKU, humidor, Prop 65, HTS giữ nguyên.

## 1.5 Trang quản trị và menu chính

Menu bên trái là điểm bắt đầu của mọi việc. Bạn thấy gì tùy theo vai trò.

| Menu | Dùng để |
|---|---|
| **Trang quản trị** (Dashboard) | Màn hình đầu tiên sau khi đăng nhập |
| **Bài viết** (Posts) | Bài trong mục Journal |
| **Thư viện** (Media) | Hình ảnh và tệp |
| **Trang** (Pages) | Các trang như About, FAQ và trang chính sách |
| **Bình luận** (Comments) | Bình luận và đánh giá đang chờ bạn |
| **WooCommerce** | **Trang chủ** (Home), **Đơn hàng** (Orders), **Khách hàng** (Customers), **Đăng ký email** (Signups), **Thanh thông báo** (Announcement bar), **Biểu mẫu liên hệ** (Contact form), **Cài đặt** (Settings), **Trạng thái** (Status) |
| **Sản phẩm** (Products) | Sản phẩm, **Danh mục**, **Thẻ**, **Dịp tặng**, **Thuộc tính**, **Đánh giá** |
| **Thanh toán** (Payments) | Nhà cung cấp thanh toán |
| **Phân tích** (Analytics) | Báo cáo bán hàng và tồn kho |
| **Tiếp thị** (Marketing) | **Các ưu đãi** (Coupons) |
| **Tài khoản** (Users) | Hồ sơ của bạn và tài khoản khách |

Thanh tối ở trên cùng có liên kết đến cửa hàng, dùng để xem thay đổi như khách thấy. Muốn xem đúng như một người lạ, mở website trong cửa sổ ẩn danh: trước ngày mở bán bạn sẽ thấy trang sắp ra mắt.

## 1.6 Vai trò và quyền hạn

| Vai trò (tiếng Anh) | Ai | Được làm | Không được làm |
|---|---|---|---|
| **Quản lý** (Administrator) | Chủ cửa hàng và lập trình viên | Tất cả, gồm thiết kế website, menu, cài đặt plugin và yêu cầu dữ liệu cá nhân | |
| **Quản lý cửa hàng** (Shop manager) | Người quản lý cửa hàng | Sản phẩm, đơn hàng, hoàn tiền, mã ưu đãi, báo cáo, tài khoản khách, trang, bài viết, hình ảnh, đánh giá, các màn hình riêng của cửa hàng (đăng ký email, thanh thông báo, biểu mẫu liên hệ) và cài đặt WooCommerce | Plugin, giao diện, cập nhật, trình sửa giao diện (Site Editor) và menu, cài đặt chung của WordPress, xuất và xóa dữ liệu cá nhân |
| **Khách Hàng** (Customer) | Người mua có tài khoản | Xem đơn và địa chỉ của chính mình | Vào khu quản trị |

Lưu ý: tiếng Việt gọi Administrator là "Quản lý" và Shop manager là "Quản lý cửa hàng". Đây là hai vai trò khác nhau.

Quản lý cửa hàng mở được cài đặt WooCommerce, kể cả thanh toán. Mở được không có nghĩa là nên đổi: xem 1.7.

## 1.7 Những gì không nên tự thay đổi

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

Những phần bạn được đổi và được giữ qua các bản phát hành: sản phẩm và mọi thứ của chúng, đơn hàng, mã ưu đãi, nội dung và trạng thái của trang và bài viết, **Thời gian gửi hàng**, **Thanh thông báo**, người nhận và tiêu đề của **Biểu mẫu liên hệ**, cùng tiêu đề, dòng đầu và nội dung thêm của email.

## 1.8 Chế độ sắp ra mắt

Khi **WooCommerce → Cài đặt → Hiển thị cửa hàng** đang là **Sắp ra mắt** (Coming soon), khách chỉ thấy trang giới thiệu có biểu mẫu đăng ký email. Nhân viên đã đăng nhập thấy toàn bộ cửa hàng. Đừng chuyển sang **Đang bán** (Live): chỉ chủ cửa hàng quyết định thời điểm mở bán, và việc chuyển ở đây sẽ bị hủy ở bản phát hành kế tiếp.

## 1.9 Giờ của cửa hàng

Cửa hàng chạy theo giờ miền Đông Hoa Kỳ. Việt Nam đi trước 11 giờ từ tháng 3 đến tháng 11 và 12 giờ trong thời gian còn lại. Ngày giờ trong khu quản trị, ngày bắt đầu và kết thúc giảm giá và thanh thông báo đều theo giờ cửa hàng. Danh sách đăng ký email hiển thị theo giờ UTC (Việt Nam đi trước UTC 7 giờ).
