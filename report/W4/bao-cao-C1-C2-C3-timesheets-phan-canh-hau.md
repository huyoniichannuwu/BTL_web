# W4 – TV3 Phan Cảnh Hậu – MF-01 và MF-06

- Nhánh: `hau`
- Ngày làm: 26/12/2026
- Commit của code đã chạy thử: 90e99de
- Tài liệu đã đọc: REQUIREMENTS.md (MF-01, mục 9, 12, 13.1), CUSTOMIZATION.md, CHO-XAC-NHAN.md, ERD.md, Examples/README.md

## C1. TSH-MF-01 – Ghi giờ thủ công

### 1. Mục đích và người dùng

Nhân viên ghi giờ sau khi làm xong một phần công việc, để hệ thống biết ai đã làm việc gì và trong bao lâu. Dòng giờ được lưu ở dạng nháp, sau đó nhân viên gửi cho quản lý dự án duyệt. Giờ thực tế này tách riêng với lịch dự kiến trong Planning.

### 2. Dữ liệu cần nhập

| Trường                        | Người dùng nhập hay máy chủ tự lấy  | Bắt buộc      | Quy tắc                                          | Căn cứ                   |
| ------------------------------- | ------------------------------------------- | --------------- | ------------------------------------------------- | -------------------------- |
| Ngày làm việc                | Người dùng nhập                         | Có             | Ngày hợp lệ, thuộc kỳ chưa khóa            | MF-01 bước 1, RQ-CORE-01 |
| Nhân viên                     | Máy chủ lấy từ tài khoản đăng nhập | Có             | Chỉ ghi giờ của chính mình                   | CUSTOMIZATION mục 7       |
| Dự án                         | Người dùng chọn                         | Có             | Dự án được phép tham gia                    | MF-01 tiền điều kiện   |
| Công việc (task)              | Người dùng chọn                         | Có             | Thuộc dự án đã chọn và có quyền ghi giờ | RQ-CORE-01, câu 2B        |
| Giờ bắt đầu                 | Người dùng nhập                         | Có             | Không trùng với dòng giờ khác               | MF-01 bước 3, câu 3C    |
| Giờ kết thúc hoặc số phút | Người dùng nhập một trong hai          | Có             | Số phút nguyên dương, ít nhất 1 phút      | Câu 3C, 5A, 30C           |
| Múi giờ                       | Chưa chốt cách lấy                      | Có             | Lưu cùng dòng giờ để quy đổi đúng       | RQ-CORE-01, ERD            |
| Mô tả                         | Người dùng nhập                         | Chờ xác nhận | Ghi ngắn gọn việc đã làm                    | MF-01 bước 2             |
| Tính phí (billable)           | Chưa chốt ai xác định                  | Chờ xác nhận | Phân biệt giờ tính phí và không tính phí | RQ-CORE-01, câu 16X       |

### 3. Các bước

1. Nhân viên chọn ngày, dự án và công việc.
2. Nhập giờ bắt đầu, giờ kết thúc hoặc số phút, và mô tả.
3. Máy chủ kiểm tra quyền, kỳ khóa, số phút hợp lệ và khoảng giờ trùng.
4. Lưu dòng nháp hoặc gửi duyệt. Nếu bị trùng giờ thì phải sửa trước khi gửi.
5. Cập nhật tổng giờ của cá nhân và dự án.

### 4. Quyền trên task

- Được ghi khi: nhân viên có quyền dùng Timesheets, được tham gia dự án và có quyền ghi giờ cho task đó.
- Bị từ chối khi: task không được phân công, quyền đã hết hạn, hoặc ghi giờ thay người khác.
- Nơi kiểm tra quyền: trên máy chủ. Ẩn nút trên giao diện là chưa đủ.

### 5. Kỳ khóa

- Khi kỳ đã khóa: không được thêm hoặc sửa trực tiếp dòng giờ. Kỳ đã chốt không mở lại.
- Muốn sửa giờ trong kỳ đã khóa thì: gửi yêu cầu điều chỉnh có lý do theo MF-04 để quản lý xem xét. Giờ gốc được giữ nguyên.

### 6. Ca kiểm tra

| Mã   | Tình huống và dữ liệu                                | Mong đợi                                                             | Kết quả thực tế                                                                                         | Trạng thái          |
| ----- | --------------------------------------------------------- | ---------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------- | --------------------- |
| TC-01 | 09:00–10:00 và 10:00–11:00                             | Hợp lệ, 120 phút                                                    | passed, 120 phút (xem C2)                                                                                  | Đã chạy trên mẫu |
| TC-02 | 09:00–10:10 và 10:00–11:00                             | Báo trùng 10 phút, phải sửa trước khi gửi                      | needs_attention, "Giờ công bị chồng lấn" (xem C2)                                                      | Đã chạy trên mẫu |
| TC-03 | Phút bắt đầu là số âm (-10)                        | Không nhận                                                           | Bị chặn khi lưu: start_minute phải ít nhất bằng 0 ([ảnh](minh-chung/c1-tc03.png))                               | Đã chạy trên mẫu |
| TC-04 | Giờ kết thúc sớm hơn giờ bắt đầu (600 đến 540) | Không được gửi duyệt                                             | Lưu được nháp, kiểm tra báo needs_attention: khoảng giờ phải có end > start ([ảnh](minh-chung/c1-tc04.png)) | Đã chạy trên mẫu |
| TC-05 | Kết thúc bằng bắt đầu (600 đến 600, 0 phút)      | Không được gửi duyệt                                             | Lưu được nháp, kiểm tra báo needs_attention: khoảng giờ phải có end > start ([ảnh](minh-chung/c1-tc05.png)) | Đã chạy trên mẫu |
| TC-06 | Phút lẻ (540.5)                                         | Không nhận                                                           | Bị chặn khi lưu: start_minute phải là số nguyên ([ảnh](minh-chung/c1-tc06.png))                                 | Đã chạy trên mẫu |
| TC-07 | Task không được phân công                           | Từ chối                                                              | Chưa có                                                                                                   | Mẫu chưa hỗ trợ   |
| TC-08 | Ngày thuộc kỳ đã khóa                               | Từ chối                                                              | Chưa có                                                                                                   | Mẫu chưa hỗ trợ   |
| TC-09 | Ca 22:00–02:00                                           | Một bản ghi gốc, tách thành hai dòng ngày, mỗi dòng 120 phút | Chưa có                                                                                                   | Mẫu chưa hỗ trợ   |

Ghi chú: trang mẫu chưa có bước gửi duyệt. TC-02, TC-04 và TC-05 mới cho thấy hệ thống phát hiện lỗi sau khi lưu nháp, chưa chứng minh được việc chặn gửi duyệt.

### 7. Câu hỏi còn mở

| Vấn đề    | Nhóm đã chọn gì                             | Còn hỏi điều gì                                                     | Hỏi ai               |
| ------------ | ------------------------------------------------ | ------------------------------------------------------------------------ | --------------------- |
| Làm tròn   | Nhập tay theo phút nguyên, nhỏ nhất 1 phút | Timer có giây lẻ thì quy đổi thế nào, ví dụ 10 phút 40 giây? | Thầy, nhóm trưởng |
| Múi giờ    | Lưu thời điểm theo UTC kèm múi giờ        | Lấy múi giờ của nhân viên, đơn vị hay máy chủ?                | Thầy                 |
| Ca qua ngày | Tách theo ngày, giữ một bản ghi gốc        | Nếu một trong hai ngày thuộc kỳ đã khóa thì xử lý thế nào?  | Thầy                 |

## C2. Thử hai bộ giờ công

- Tài khoản thử (không ghi mật khẩu): sv.timesheets.01@erp.test
- Thời điểm chạy: 26/12/2026, 16:24 và 16:29 (giờ Việt Nam)

| Lần | Dữ liệu              | Revision | Mong đợi      | Thực tế trên màn hình | minutes | billable_minutes | issues                     |
| ---- | ---------------------- | -------- | --------------- | -------------------------- | ------- | ---------------- | -------------------------- |
| 1    | Mẫu valid             | 1        | passed          | passed                     | 120     | 60               | Không có                 |
| 2    | TASK-A: 600 thành 610 | 2        | needs_attention | needs_attention            | 130     | 70               | Giờ công bị chồng lấn |

![Lần 1](minh-chung/c2-lan1-passed.png)

![Lần 2](minh-chung/c2-lan2-needs-attention.png)

![Nhật ký](minh-chung/c2-nhat-ky.png)

Nhận xét (vì sao hai kết quả khác nhau):Lần 1, TASK-A kết thúc lúc 10:00 (phút 600) và TASK-B bắt đầu đúng lúc 10:00, nên hai việc nối tiếp nhau và không bị trùng. Lần 2, TASK-A kéo dài đến 10:10 (phút 610) trong khi TASK-B vẫn bắt đầu lúc 10:00, nên hai việc trùng nhau 10 phút. Vì vậy hệ thống báo needs_attention với lỗi "Giờ công bị chồng lấn" và nhân viên cần sửa lại giờ. Tổng 130 phút ở lần 2 đã tính 10 phút trùng hai lần, nên không phải là thời gian làm việc thực tế. Giới hạn: kết quả chỉ xác nhận quy tắc của bản nháp mẫu, không phải giờ đã duyệt và không phải kết quả của AI.

## C3. TSH-MF-06 – Đối chiếu 10 yêu cầu AI-01

AI gợi ý công việc (task) phù hợp từ ghi chú của nhân viên. AI chỉ điền vào bản nháp, không tự quyết định số giờ.

| RQ | Yêu cầu, viết bằng lời của mình                                                                                                                                          | Nhóm đang có gì                              | Trạng thái | Việc tiếp theo hoặc câu hỏi                                  |
| -- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------ | ------------ | ----------------------------------------------------------------- |
| 01 | Đầu vào là ghi chú, task được phép xem và lịch sử của chính người đó trước thời điểm dự đoán. Nhãn đúng là task người dùng đã chọn khi nộp | Có mô tả thiết kế, chưa có dữ liệu      | Cần hỏi    | Hỏi thầy nguồn lịch sử task được phép dùng              |
| 02 | Nhóm phải tự huấn luyện mô hình xếp hạng task, biết từ chối khi hai task quá sát nhau                                                                             | Chưa có code và mô hình                     | Còn thiếu  | Chọn mô hình sau khi có dữ liệu                             |
| 03 | Tối thiểu 500 ngữ cảnh, 2.000 ứng viên, 5.000 cặp có nhãn, 100 ngữ cảnh kiểm thử, ít nhất 30% mẫu âm khó                                                      | Chưa có dữ liệu đạt yêu cầu              | Còn thiếu  | Xác định nguồn, chia tập theo người, phiên và thời gian |
| 04 | Đưa tối đa 3 task kèm nguồn phân công và mức chắc chắn, không đoán số giờ                                                                                      | Có thiết kế, chưa có code                   | Đã rõ     | Thống nhất dạng dữ liệu trả về với MF-01                  |
| 05 | Xử lý ca khó: task trùng tên, hết quyền, việc nội bộ, thiếu ghi chú, kỳ khóa. Phải thử cả khi hai điều kiện khó cùng xảy ra                              | Có danh sách ca khó, chưa có dữ liệu thử | Còn thiếu  | Viết kết quả mong đợi cho từng ca                           |
| 06 | So sánh công bằng với BM25 và task dùng gần nhất, làm thêm ít nhất 2 thí nghiệm bỏ bớt thành phần                                                             | Có đề xuất, chưa chạy                      | Còn thiếu  | Làm BM25 trước để có mốc so sánh                          |
| 07 | Đạt ngưỡng NDCG@5 từ 0,65 và Recall@5 từ 0,80, không tự hạ ngưỡng sau khi xem kết quả                                                                             | Có ngưỡng, chưa đo                          | Cần hỏi    | Xác nhận ngưỡng có khả thi ở bước G0                     |
| 08 | Chỉ điền dự án và task vào nháp, người dùng tự xác nhận thời lượng, kiểm tra lại quyền và phiên bản                                                      | Có thiết kế, chưa có code                   | Đã rõ     | Nối với màn hình nháp của MF-01                             |
| 09 | Chạy bằng mô hình nội bộ, không gọi API AI bên ngoài. Khi mô hình lỗi vẫn chọn task bằng tay được                                                            | Có thiết kế, chưa có phần chạy            | Còn thiếu  | Xác định máy và phần cứng để huấn luyện                |
| 10 | Có ít nhất 30 ca tích hợp, phân tích ít nhất 20 lỗi mô hình và chạy lại được từ đầu                                                                        | Chưa có                                        | Còn thiếu  | Làm sau khi có mô hình                                        |

### Năm ý sheet yêu cầu

- Nguồn ghi chú: ghi chú do nhân viên nhập khi ghi giờ. Nguồn dữ liệu để huấn luyện chưa xác định.
- Quyền xem task: chỉ gợi ý task mà nhân viên đang được phép xem. Kiểm tra quyền khi yêu cầu, khi chạy và trước khi áp dụng.
- Nhãn đúng: task hoặc dự án người dùng chọn khi nộp, không lấy từ kết quả của mô hình.
- Khả năng đủ dữ liệu: hiện chưa đủ. Dữ liệu mẫu fixtures.json chỉ dùng để thử code, không dùng để huấn luyện hoặc chấm mô hình.
- Cách đánh giá 3 gợi ý: giao diện chỉ hiện tối đa 3 task, còn đề đo NDCG@5 và Recall@5 trên 5 task đầu. Cần báo cáo riêng hai phần này và so sánh với BM25.

### Kết luận G0

Chưa đủ điều kiện huấn luyện. Nhóm còn thiếu nguồn dữ liệu hợp lệ, quyền sử dụng, phần cứng và xác nhận ngưỡng đánh giá. Cần thầy xác nhận nguồn dữ liệu và cách chấm phần AI. Trong lúc chờ, nhóm chỉ hoàn thiện thiết kế và ca kiểm tra, chưa công bố kết quả mô hình.
