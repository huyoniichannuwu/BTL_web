# W4 – TV2 Trần Hữu Nam – MF-02 và MF-04

- Nhánh: `nam`
- Ngày làm: 26/12/2026
- Commit đã chạy thử (B3): [Commit đã chạy thử (B3): 90e99de]
- Tài liệu đã đọc: REQUIREMENTS.md (MF-02, MF-04, mục 9, 12), CUSTOMIZATION.md, CHO-XAC-NHAN.md, ERD.md, AGENTS.md

## B1. TSH-MF-02 – Bộ đếm giờ

### Các bước
1. Nhân viên chọn công việc được phép ghi giờ; máy chủ kiểm tra quyền và timer đang chạy.
2. Bắt đầu: máy chủ lưu mốc bắt đầu.
3. Dừng: máy chủ lưu mốc kết thúc, kiểm tra thời lượng.
4. Nhân viên xác nhận thì tạo một bản ghi nháp liên kết với timer.

Số timer chạy cùng lúc: **1 timer mỗi người**, phải dừng task đang chạy trước khi bắt đầu task khác (nhóm chốt).

### Ca kiểm tra
| Mã | Tình huống | Mong đợi | Trạng thái |
|---|---|---|---|
| TC-01 | Hai tab cùng dừng một timer | Chỉ một mốc dừng, một bản ghi | Chưa chạy trên máy nhóm |
| TC-02 | Mất mạng khi dừng, gửi lại | Không tạo thêm, không cộng giờ hai lần | Chưa chạy |
| TC-03 | Đang có timer, bắt đầu timer khác | Bị từ chối | Đã chạy, ra 409 (ảnh B1.1) |
| TC-04 | Ca 22:00–02:00 | Một bản ghi gốc, hai dòng ngày, mỗi dòng 120 phút | Chưa chạy |

### Ảnh chạy thử (code ở nhánh `nam`)
Bắt đầu TASK-B khi TASK-A đang chạy: 409.

![B1.1](minh-chung/b1-409.png)

Dừng và xác nhận: một dòng `confirmed`, 1 phút 31 giây.

![B1.2](minh-chung/b1-confirmed.png)

## B2. TSH-MF-04 – Điều chỉnh giờ đã duyệt hoặc khóa

### Ai và các bước
Nhân viên gửi yêu cầu, quản lý xem xét (nhóm chọn 13A).
1. Chọn dòng, nhập lượng sửa, lý do và căn cứ.
2. Kiểm tra đã lập hóa đơn hoặc phân bổ chi phí chưa.
3. Người có quyền duyệt hoặc từ chối.
4. Lưu phiếu điều chỉnh, giữ nguyên bản gốc, cập nhật tổng.

### Ca kiểm tra
| Mã | Tình huống | Mong đợi | Trạng thái |
|---|---|---|---|
| TC-05 | Sửa trực tiếp dòng đã khóa | Bị từ chối | Chưa chạy |
| TC-06 | Dòng 60 phút đã lập hóa đơn, giảm 15 | Vẫn xem được 60 phút gốc, phiếu -15, hóa đơn gốc | Đã chạy với dữ liệu giả, còn 45 phút (ảnh B2) |
| TC-07 | Người không đủ quyền duyệt | Bị từ chối | Tài khoản 01 không có nút duyệt; chưa thử gọi thẳng URL |

### Ảnh chạy thử (giờ "đã duyệt" là dữ liệu GIẢ)
Tài khoản 01 gửi yêu cầu giảm 15 phút cho dòng có hóa đơn INV-DEMO-001.

![B2.1](minh-chung/b2-pending.png)

Tài khoản 02 duyệt: giờ gốc 60 vẫn giữ, sau điều chỉnh 45, Invoicing `pending`.

![B2.2](minh-chung/b2-approved.png)

## Bàn giao với thành viên khác (AGENTS.md, CUSTOMIZATION.md)
| Chiều | Nội dung |
|---|---|
| TV2 MF-02 → Hậu MF-01 | Mã timer, người, task, mốc giờ máy chủ, múi giờ, xác nhận. Gửi lại không tạo bản gốc thứ hai |
| Huy MF-03 → TV2 MF-04 | Phiên bản đã nộp, kết quả từng dòng, người duyệt, phút được chấp nhận |
| TV2 MF-04 → Phú MF-05, Invoicing | Dòng gốc, lý do, chênh lệch, quyết định, tham chiếu hóa đơn; chưa phản hồi thì chờ |

**Đề xuất nhận diện bản ghi (cùng nhóm trưởng và Hậu chốt):** bản gốc là `tsh_entries.id` (`timer_id` duy nhất); dòng ngày là `tsh_days`, duy nhất theo (`entry_id`, `work_date`); duyệt và điều chỉnh gắn với `tsh_days.id` và `version`.

## B3. Sửa nháp ở hai tab
Chạy trên máy Nam (Docker, Chrome), bản nháp [MẪU 01].

| Bước | Kết quả thực tế |
|---|---|
| Tab 1 lưu "sua o tab 1" | Thành công, revision 2 |
| Tab cũ lưu | HTTP 409 Conflict |
| Bản mới | Không bị ghi đè |

![Lỗi 409](minh-chung/b3-409.png)

![Revision 2](minh-chung/b3-revision2.png)

Giới hạn: kết quả chỉ xác nhận quy tắc của bản nháp mẫu, không phải giờ đã duyệt.

## Câu hỏi còn mở
| Vấn đề | Còn hỏi điều gì | Hỏi ai |
|---|---|---|
| Giây lẻ của timer | Quy đổi ra phút thế nào? (cùng câu hỏi của Hậu) | Thầy, nhóm trưởng |
| Ca qua ngày, một ngày đã khóa | Dừng timer hoặc điều chỉnh xử lý thế nào? | Thầy |
| Quyền điều chỉnh | Ngoài nhân viên, ai được gửi yêu cầu? | Thầy |
| Invoicing chưa phản hồi | Phiếu ở trạng thái nào, ai theo dõi? | Nhóm trưởng, Phú |

## Đề xuất trả lời các điểm chưa chốt
Đây là đề xuất của TV2 để nhóm bàn và hỏi thầy, **chưa phải quy định**, chưa áp dụng vào thiết kế chung.

| Vấn đề | Đề xuất |
|---|---|
| Giây lẻ của timer | Giữ mốc gốc; làm tròn đến phút gần nhất khi tính (10 phút 40 giây thành 11 phút) |
| Ca qua ngày | Một bản ghi gốc, hai dòng ngày; ngày đã khóa thì không ghi thẳng, xử lý bằng phiếu điều chỉnh |
| Quyền điều chỉnh, chốt kỳ, lập hóa đơn | Cấp quyền riêng cho từng việc, không suy ra từ tên vai trò |
| Đã lập hóa đơn | Invoicing xác nhận; lưu mã phiếu, mã hóa đơn gốc, trạng thái và thời điểm phản hồi |
| Làm thêm giờ | Ghi giờ thực tế, kiểm tra trùng, chưa đặt ngưỡng |
| Tích hợp khi phân hệ khác chưa sẵn sàng | Lưu mã tham chiếu, giữ trạng thái chờ, không giả lập thành công |
| Duyệt từng dòng | Dòng không đổi giữ kết quả duyệt; dòng sửa phải duyệt lại |
| Đơn giá, tính phí | Theo hợp đồng và phiên bản đơn giá; thiếu căn cứ thì chờ xử lý |
| AI | Vẫn làm thiết kế theo đề; dừng huấn luyện đến khi có nguồn dữ liệu được phép dùng |
| Bảng mới, hệ CSDL | Dùng migration riêng của module, kiểm thử MySQL; hỏi thầy mẫu khai báo Config |
## Giới hạn
Code B1, B2 là bản thử, nằm ở nhánh `nam`, không nằm trong PR này. Người duyệt và giờ đã duyệt của B2 là dữ liệu giả; chưa nối MF-03 và Invoicing; chưa kiểm tra quyền trên task.

