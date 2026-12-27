# 2. Sản phẩm

[Mục lục](README.md)

## 2.1 Chuẩn bị trước khi thêm sản phẩm

Gom đủ: tên; mô tả ngắn và dài; ảnh; giá; SKU; số lượng tồn; danh mục; thuộc tính; kích thước và cân nặng; thông số; loài gỗ và quốc gia khai thác; lớp vận chuyển. Cigarholic bán humidor, hộp đựng xì gà và phụ kiện, không bao giờ bán xì gà, thuốc lá hay nicotine. Viết "Handcrafted in Vietnam"; không viết bất cứ điều gì gợi ý sản phẩm làm tại Mỹ. Không dùng ảnh có xì gà, thuốc lá hay khói. Tên và mô tả sản phẩm viết bằng tiếng Anh.

## 2.2 Sản phẩm đơn giản hay có biến thể

- **Sản phẩm đơn giản** (Simple product) có một phiên bản, một giá, một số tồn.
- **Sản phẩm có biến thể** (Variable product) có các lựa chọn, mỗi lựa chọn có SKU, giá và tồn kho riêng. Ở cửa hàng này chỉ hai thứ tạo biến thể: **lớp hoàn thiện** (finish) và **kích cỡ**. Còn lại chỉ là thông tin.
- Hai kích cỡ có sức chứa khác nhau là hai sản phẩm riêng, vì bảng thông số gắn với từng sản phẩm.

## 2.3 Thêm sản phẩm đơn giản

1. Mở **Sản phẩm → Thêm sản phẩm mới** (Products → Add new product).
2. Nhập tên (tiếng Anh).
3. Viết mô tả dài trong khung lớn và mô tả ngắn ở **Mô tả ngắn của sản phẩm**. Mô tả ngắn (khoảng 150 ký tự) cũng là phần Google hiển thị.
4. Ở **Dữ liệu sản phẩm** (Product data), chọn **Sản phẩm đơn giản**.
5. Tab **Cài đặt chung**: nhập **Giá thông thường** (Regular price) bằng USD, chưa gồm thuế.
6. Tab **Kiểm kê kho hàng** (Inventory): nhập **SKU** (xem 2.7), mã vạch (**GTIN, UPC, EAN hoặc ISBN**, không bắt buộc), tích theo dõi tồn kho và nhập **Số lượng** (xem [chương 3](03-stock-and-bulk-work.md)).
7. Tab **Vận chuyển**: cân nặng (pound), dài, rộng, cao (inch) và **Lớp vận chuyển** (xem 2.10).
8. Tab **Thuộc tính**: thêm thuộc tính (2.6).
9. Tab **Thông số kỹ thuật** (Specifications): nhập số đo và dữ liệu tuân thủ (2.8, 2.9).
10. Cột bên phải: tích danh mục, thêm dịp tặng, đặt **Ảnh sản phẩm** và **Album hình ảnh sản phẩm** (2.11).
11. Bấm **Lưu nháp**, rồi **Xem trước** để kiểm tra. Khi ổn, bấm **Xuất bản** (Publish).

## 2.4 Thêm sản phẩm có biến thể

1. Bắt đầu như 2.3, chọn **Sản phẩm có biến thể** ở **Dữ liệu sản phẩm**.
2. Tab **Thuộc tính**: thêm **Finish** (hoặc thuộc tính kích cỡ), chọn giá trị, tích **Có thể nhìn thấy trên trang sản phẩm** và **Dùng cho nhiều biến thể**, rồi **Lưu thuộc tính**.
3. Thêm các thuộc tính khác mà không tích **Dùng cho nhiều biến thể**.
4. Tab **Các biến thể**: bấm **Tạo các biến thể** hoặc **Thêm thủ công**.
5. Mở từng biến thể, nhập **SKU**, **Giá thông thường**, tồn kho và ảnh riêng. Để trống cân nặng và kích thước nếu giống sản phẩm chính.
6. Đặt **Giá trị form mặc định** để chọn sẵn một lựa chọn, rồi **Lưu thay đổi**.
7. Xuất bản, mở trang sản phẩm và chọn thử từng lựa chọn: giá và thông báo tồn kho phải đổi theo.

## 2.5 Danh mục (bộ sưu tập)

Danh mục là các bộ sưu tập khách duyệt: Desktop Humidors, Cabinet Humidors, Travel Humidors, Cigar Boxes, Humidor Accessories, Gift Sets. Mỗi danh mục có địa chỉ riêng dưới `/collections/`.

- Đặt mỗi sản phẩm đúng danh mục; danh mục quyết định mã loại trong SKU.
- Sửa mô tả danh mục tại **Sản phẩm → Danh mục**: công cụ tìm kiếm hiển thị mô tả này.
- Không đổi tên, không xóa sáu danh mục này và không đổi đường dẫn của chúng: menu và liên kết phụ thuộc vào đó.
- Bạn được thêm danh mục mới. Tên và đường dẫn không được trùng.

**Dịp tặng** (**Sản phẩm → Dịp tặng**) gắn sản phẩm làm gợi ý quà: Father's Day, Groomsmen, Corporate, Holiday, Anniversary, Retirement. Bạn có thể thêm.

## 2.6 Thuộc tính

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

## 2.7 SKU: mã sản phẩm

Dạng: `CH-{loại}-{sức chứa}-{gỗ}-{lớp hoàn thiện}`. Mỗi sản phẩm và mỗi biến thể có mã riêng.

| Phần | Giá trị |
|---|---|
| Loại | `DESK` để bàn, `CAB` tủ, `TRAV` du lịch, `BOX` hộp xì gà, `ACC` phụ kiện, `GIFT` bộ quà tặng |
| Sức chứa | Ba chữ số, số điếu xì gà: `050`, `300`; phụ kiện `000` |
| Gỗ | 3 đến 5 chữ cái in hoa: `WAL`, `MAH`, `OAK`, `CHE`, `MAPLE`, `ACA`, `CED`; không có gỗ thì `NONE` |
| Lớp hoàn thiện | 3 đến 5 chữ cái in hoa: `MATTE`, `GLOSS`, `OIL`, `UNFIN`; `NONE` |

Ví dụ: `CH-DESK-050-WAL-MATTE`, `CH-ACC-000-NONE-NONE`. Sản phẩm chính của sản phẩm có biến thể dùng `VAR` ở phần thay đổi (`CH-DESK-050-WAL-VAR`); mỗi biến thể mang giá trị riêng.

Nếu nhập SKU sai dạng hoặc đã dùng, khi lưu sẽ báo lỗi và giữ SKU cũ; phần còn lại của sản phẩm vẫn được lưu. SKU bắt đầu bằng `SAMPLE-` là dữ liệu tập dượt, không được có trên website chính thức.

## 2.8 Bảng thông số kỹ thuật

Trang sản phẩm hiển thị bảng thông số, luôn có cả inch và centimet, pound và kilôgam. Bạn nhập inch và pound; website tự đổi. Bảng lấy từ:

- Tab **Thông số kỹ thuật**: **Sức chứa xì gà** (bắt buộc với mọi humidor, tính theo xì gà ring gauge 50), **Chiều dài xì gà tối đa (in)**, **Ring gauge tối đa**, **Chiều dài / rộng / cao bên trong (in)** (phải nhập đủ cả ba, nếu không dòng này bị ẩn).
- Tab **Vận chuyển**: kích thước ngoài và cân nặng.
- Các **Thuộc tính** được đánh dấu hiển thị.

## 2.9 Trường tuân thủ (nội bộ)

Trên cùng tab đó, nhóm trường thứ hai dùng cho hồ sơ hải quan. Khách không thấy (trừ cảnh báo Prop 65).

| Trường | Cách nhập |
|---|---|
| **Loài gỗ (nội bộ)** | Mỗi loại gỗ một dòng, gồm cả lớp lót, veneer và khay: `Bộ phận: Chi và loài, Quốc gia`, ví dụ `Exterior: Juglans nigra, United States` |
| **Quốc gia khai thác gỗ (nội bộ)** | Nơi gỗ mọc. Nhiều nước thì ngăn bằng dấu chấm phẩy |
| **Có gỗ công nghiệp (nội bộ)** | Tích nếu có ván ép, MDF hoặc ván dăm ở bất kỳ đâu |
| **Mã HTS (nội bộ)** | Mã hải quan Hoa Kỳ, do đại lý hải quan xác nhận. Không tự đoán |
| **Cảnh báo Prop 65 của California** | Mặc định tắt. Chỉ tích khi chủ cửa hàng yêu cầu; cảnh báo sẽ hiện dưới giá |

Loài gỗ và quốc gia khai thác bắt buộc với mọi sản phẩm, trừ phụ kiện không có gỗ.

## 2.10 Lớp vận chuyển, cân nặng và kích thước

Chọn lớp ở tab **Vận chuyển**. Danh sách nên có: **Humidors** (humidor, hộp xì gà, bộ quà), **Cabinet humidors (oversized)** và **Accessories**. Lớp quyết định phí vận chuyển: **sản phẩm không có lớp, hoặc có lớp mới chưa đặt phí, sẽ được giao miễn phí**. Luôn chọn lớp. Không tạo lớp mới khi chưa hỏi lập trình viên. Xem [chương 8](08-shipping.md).

## 2.11 Ảnh và mô tả ảnh (alt text)

1. Ở **Ảnh sản phẩm** bấm **Đặt ảnh sản phẩm** rồi tải lên hoặc chọn ảnh.
2. Thêm góc chụp khác ở **Album hình ảnh sản phẩm** bằng **Thêm ảnh thư viện sản phẩm**.
3. Với mỗi ảnh, điền **Mô tả SEO** (chính là trường "Alternative Text", còn gọi là alt text): một câu tiếng Anh đơn giản tả nội dung ảnh, cho người không nhìn được, ví dụ "Walnut desktop humidor with the lid open, showing the cedar lining".
4. Biến thể có thể có ảnh riêng.

Dùng ảnh sắc nét, cạnh dài tối thiểu 1600 pixel. Không có xì gà, thuốc lá hay khói.

## 2.12 Giá và giá khuyến mãi

1. Tab **Cài đặt chung** (hoặc trong biến thể): **Giá thông thường** là giá bình thường.
2. **Giá khuyến mãi** (Sale price) phải thấp hơn. Cửa hàng sẽ gạch ngang giá cũ.
3. Muốn giảm giá trong một khoảng thời gian, bấm **Lên lịch** (Schedule) cạnh giá khuyến mãi, chọn ngày bắt đầu và kết thúc (giờ cửa hàng), rồi lưu.
4. Muốn kết thúc sớm, xóa trống **Giá khuyến mãi** (và bấm **Hủy lên lịch** nếu có), rồi cập nhật.

Việc bắt đầu và kết thúc theo lịch chạy bằng tác vụ định kỳ của website. Bộ hẹn giờ trên máy chủ giúp chạy đúng giờ **chưa hoạt động**, nên đến ngày hãy tự kiểm tra giảm giá đã bắt đầu và đã dừng.

## 2.13 Chế độ hiển thị

Trong khung **Xuất bản**: **Hiển thị** (Visibility: công khai, riêng tư, mật khẩu) quyết định ai mở được trang. **Hiển thị trong danh mục** quyết định sản phẩm xuất hiện ở đâu: **Cửa hàng và kết quả tìm kiếm**, **Chỉ cửa hàng**, **Chỉ tìm kiếm kết quả**, **Ẩn** (chỉ vào được bằng liên kết trực tiếp). **Đây là một sản phẩm nổi bật** đưa vào danh sách nổi bật. Muốn ngừng bán mà không xóa, chuyển sản phẩm về **bản nháp**.

## 2.14 Sửa, sao chép và xóa

- **Sửa:** **Sản phẩm → Tất cả sản phẩm**, rê chuột vào sản phẩm, **Chỉnh sửa**, đổi rồi **Cập nhật**.
- **Sao chép:** rê chuột và chọn **Sao chép** (Duplicate). Một bản nháp mở ra. Đặt tên, SKU, tồn kho và ảnh mới trước khi xuất bản.
- **Xóa:** rê chuột chọn **Thùng rác**. Có thể khôi phục từ mục thùng rác. Đừng xóa vĩnh viễn sản phẩm đã có trong đơn hàng; hãy chuyển về bản nháp.

## 2.15 Kiểm tra sản phẩm

Trước khi xuất bản, xác nhận: tên, mô tả ngắn, giá, SKU, tồn kho, danh mục, lớp vận chuyển, cân nặng và kích thước, thông số, loài gỗ và quốc gia, ảnh chính có alt text. Lập trình viên có thể chạy kiểm tra danh mục để liệt kê mọi sản phẩm còn thiếu.
