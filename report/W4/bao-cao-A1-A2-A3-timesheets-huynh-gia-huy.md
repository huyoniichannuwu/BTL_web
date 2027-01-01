# W4 – TV1 Huỳnh Gia Huy – Nộp và duyệt bảng giờ (MF-03)

**Vai trò** – Nhóm trưởng Timesheets, phụ trách A1, A2 và A3.  
**Nhánh** – `huy` → `main` của nhóm. [PR #1](https://github.com/huyoniichannuwu/BTL_web/pull/1) đã được gộp ngày 24/12/2026.

Trong tuần 4, nhóm đã có khung thiết kế chung, sơ đồ cơ sở dữ liệu và kịch bản kiểm tra luồng duyệt giờ. Phần MF-03 mới được đối chiếu trên tài liệu, chưa chạy thử trên chức năng nghiệp vụ thực tế.

## A1. Xây dựng khung chung cho nhóm

Dựa vào mục 4 của [hướng dẫn kỹ thuật](https://github.com/huyoniichannuwu/BTL_web/blob/90e99de1d00dac5905c84e2f9c975ed5ac3e2719/CUSTOMIZATION_GUIDE.md), tôi đã chuẩn bị các tài liệu sau.

| Tài liệu | Nội dung |
| --- | --- |
| [CUSTOMIZATION.md](https://github.com/huyoniichannuwu/BTL_web/blob/90e99de1d00dac5905c84e2f9c975ed5ac3e2719/Modules/Timesheets/CUSTOMIZATION.md) | Xây dựng 16 mục cho phân hệ Timesheets, phân công 7 luồng và ghi rõ dữ liệu từng thành viên cần bàn giao. |
| [ERD.md](https://github.com/huyoniichannuwu/BTL_web/blob/90e99de1d00dac5905c84e2f9c975ed5ac3e2719/Modules/Timesheets/ERD.md) và [ERD.png](https://github.com/huyoniichannuwu/BTL_web/blob/90e99de1d00dac5905c84e2f9c975ed5ac3e2719/Modules/Timesheets/ERD.png) | Đề xuất các bảng, khóa và quan hệ để truy lại một dòng giờ từ lúc nhập đến khi duyệt, điều chỉnh hoặc bàn giao tính phí. |
| [AGENTS.md](https://github.com/huyoniichannuwu/BTL_web/blob/90e99de1d00dac5905c84e2f9c975ed5ac3e2719/AGENTS.md) | Thống nhất cách làm việc theo nhánh, kiểm tra thay đổi và ghi kết quả thực tế. |
| [CHO-XAC-NHAN.md](https://github.com/huyoniichannuwu/BTL_web/blob/90e99de1d00dac5905c84e2f9c975ed5ac3e2719/Modules/Timesheets/CHO-XAC-NHAN.md) | Tập hợp các câu hỏi cần giảng viên xác nhận trước khi nhóm áp dụng quy tắc nghiệp vụ. |

## A2. Phân tích quy trình nộp và duyệt bảng giờ

**Căn cứ** – [Yêu cầu Timesheets](https://github.com/huyoniichannuwu/BTL_web/blob/90e99de1d00dac5905c84e2f9c975ed5ac3e2719/Modules/Timesheets/REQUIREMENTS.md), mục 3, 6 và 12, các mã `TSH-FR-03`, `TSH-MF-03` và `TSH-RQ-CORE-03`.

Nhóm đề xuất nộp theo tuần và duyệt một cấp. Quy trình dự kiến gồm bốn bước.

1. Nhân viên chọn tuần và rà soát các dòng giờ của mình. Hệ thống kiểm tra dữ liệu thiếu, thời gian trùng, bộ đếm chưa dừng, kỳ đã khóa và người có quyền duyệt.
2. Khi nhân viên nộp, hệ thống lưu số thứ tự lần nộp và bản chụp nội dung từng dòng tại thời điểm đó.
3. Quản lý chỉ duyệt hoặc trả lại những dòng thuộc dự án mình phụ trách. Khi trả lại, quản lý ghi lý do để nhân viên biết cần sửa gì.
4. Nhân viên chỉ nộp lại dòng bị trả đã sửa. Hệ thống giữ kết quả của dòng đã duyệt, tính lại tổng và thông báo cho nhân viên.

### Cách lưu lịch sử trong ERD

| Bảng đề xuất | Dữ liệu cần lưu |
| --- | --- |
| `tsh_periods` | Khoảng ngày và trạng thái của kỳ. |
| `tsh_days` | Dòng giờ theo ngày, gồm công việc, số phút và phiên bản hiện tại. |
| `tsh_submissions` | Mỗi lần một nhân viên nộp bảng giờ trong kỳ. |
| `tsh_reviews` | Bản chụp, phiên bản của dòng lúc nộp, quyết định, người duyệt, thời điểm và lý do trả lại. |

Ví dụ, khi nhân viên sửa 30 phút thành 20 phút, bản chụp lần đầu vẫn giữ 30 phút. Phiên bản mới giúp quản lý biết mình đang duyệt nội dung nào và giúp hệ thống chặn thao tác trên dữ liệu cũ.

MF-03 nhận dòng giờ từ MF-01. Sau khi duyệt, MF-03 bàn giao mã dòng, phiên bản, số phút được chấp nhận và trạng thái khóa cho MF-04 và MF-05. MF-05 còn phải kiểm tra điều kiện tính phí theo hợp đồng.

## A3. Đối chiếu quyền và tổng giờ được duyệt

**Tiêu chí TSH-AC-03** – Mỗi dòng chỉ được cộng một lần theo quyết định duyệt còn hiệu lực. Dòng đang chờ hoặc bị trả lại không được cộng.

### Kịch bản kiểm tra tổng giờ

Giả sử một nhân viên nộp hai dòng trong cùng một tuần và trước đó chưa có giờ được duyệt.

| Bước | Thao tác | Tổng duyệt mong đợi |
| --- | --- | ---: |
| 1 | Nộp việc A 60 phút và việc B 30 phút. | 0 phút |
| 2 | Quản lý duyệt A. | 60 phút |
| 3 | Quản lý trả lại B và ghi lý do. | 60 phút |
| 4 | Nhân viên sửa B từ 30 thành 20 phút và nộp lại. | 60 phút |
| 5 | Quản lý duyệt phiên bản mới của B. | **80 phút** |

Kết quả dự kiến là **60 + 20 = 80 phút**. Nếu chỉ xét lần nộp cuối, hệ thống sẽ bỏ sót 60 phút của A. Nếu cộng cả 30 phút bị trả, tổng sẽ tăng sai lên 110 phút.

### Các tình huống cần kiểm tra thêm

| Tình huống | Kết quả mong đợi theo thiết kế |
| --- | --- |
| Nhân viên phát hiện sai trước khi có quyết định duyệt. | Cho thu hồi về nháp và giữ lịch sử lần nộp cũ. |
| Quản lý duyệt dòng của dự án ngoài phạm vi phụ trách. | Từ chối thao tác và giữ nguyên tổng. |
| Người được phân công duyệt mất quyền. | Chuyển dòng sang người thay thế có quyền trên dự án. |
| Quản lý nộp giờ của chính mình. | Chuyển cấp trên duyệt, tránh tự duyệt. |
| Hai người cùng xử lý một phiên bản hoặc gửi lại cùng yêu cầu. | Chỉ ghi nhận một quyết định có hiệu lực, tránh cộng trùng. |
| Phát hiện sai sau khi đã chốt kỳ. | Giữ nguyên dòng gốc và chuyển sang MF-04 để lập phiếu điều chỉnh. |

**Trạng thái kiểm thử** – Đã thiết kế các ca kiểm tra. Các con số trên là kết quả mong đợi, chưa có kết quả chạy MF-03 trên web.

### Những điểm cần giảng viên xác nhận

- C9–C12 và C27. Có áp dụng kỳ tuần, duyệt một cấp, thu hồi trước khi duyệt và chỉ nộp lại dòng bị trả đã sửa không?
- C28. Ai duyệt giờ của quản lý và ai được chỉ định thay thế khi người duyệt mất quyền?
- C29. Ai có quyền chốt kỳ? Sau khi chốt, mọi yêu cầu sửa giờ có phải chuyển sang MF-04 không?

## Minh chứng W4

[Commit thiết kế e49314c](https://github.com/huyoniichannuwu/BTL_web/commit/e49314c70497b290f8016479a4f84a1ff0a81e0a) · [Các tệp trong PR #1](https://github.com/huyoniichannuwu/BTL_web/pull/1/files) · [Commit gộp 90e99de](https://github.com/huyoniichannuwu/BTL_web/commit/90e99de1d00dac5905c84e2f9c975ed5ac3e2719)
