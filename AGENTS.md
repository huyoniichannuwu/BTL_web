# AGENTS.md — Nhóm Timesheets, ERP.Core

**Quy ước làm việc của nhóm, bản W4 ngày 24/12/2026.** Dùng tiếng Việt dễ hiểu. Mỗi thành viên cần giải thích được quyết định, dữ liệu và phép thử của phần mình. Hướng dẫn này hỗ trợ làm việc với trợ lý lập trình. Máy chủ, kiểm thử và quy trình review chịu trách nhiệm thực thi quyền và quy tắc nghiệp vụ.

**Phạm vi nhóm đã chọn.** Hướng tới 9–10 điểm, thực hiện cả năm luồng nghiệp vụ và hai mô hình AI. Ghi nhận giờ thực tế theo dự án và công việc, duyệt theo kỳ, điều chỉnh có lịch sử và chuyển đúng phần được tính phí. Không tự thêm tính lương, chấm công sinh trắc học hoặc phát hành hóa đơn trong Timesheets.

## 1. Quy chuẩn vận hành

### Khi nhận yêu cầu

1. Xác định người phụ trách, mã luồng, nhánh đang làm, phạm vi cần thay đổi và phần đang sửa của người khác. Nếu chỉ được hỏi để giải thích hay rà soát, giữ nguyên code.
2. Đọc nguồn ở mục dưới và kiểm tra mã đang có. Nêu file, mục, mã FR/MF/AC/RQ làm căn cứ. Đối chiếu yêu cầu mới trên `main` của thầy khi có quyền. Không nhầm với `main` của nhóm.
3. Phân biệt yêu cầu của thầy, phương án nhóm chọn, đề xuất kỹ thuật và kết quả chạy thật. Nếu thiếu thông tin ảnh hưởng công việc, hỏi đúng phần chưa rõ. Không tự chọn quy tắc để lấp chỗ trống. Tiếp tục các phần độc lập.
4. Trước khi viết hoặc sửa code, trình bày 1–3 ý về cách giải quyết, phạm vi file và cách kiểm tra. Chờ người yêu cầu duyệt kế hoạch. Thay đổi tối thiểu, chỉ trích phần cần sửa, không in toàn bộ file. Không tự thêm thư viện, đổi công nghệ hoặc ghi đè chỉnh sửa của thành viên khác.
5. Khi hoàn thành, báo phần đã thay đổi, kết quả thử, phần chưa thử và điều cần người khác xác nhận. Không tuyên bố tính năng hoạt động nếu mới có thiết kế hoặc dữ liệu mẫu.

### Đọc trước khi thay đổi

- [Hướng dẫn custom](CUSTOMIZATION_GUIDE.md), đặc biệt mục 1, 4, 5, 7–11. Đọc [kiến trúc ERP.Core](đặc-tả-kiến-trúc-ngữ-cảnh-dự-án-erp-core.md), [yêu cầu chung](REQUIREMENTS.md) và [đề Timesheets](Modules/Timesheets/REQUIREMENTS.md), nhất là mục 3–7 và 9–13.
- [Nguồn nghiệp vụ](REFERENCE_SOURCES.md), [hiện trạng triển khai](IMPLEMENTATION_AUDIT.md) và [chuẩn AI](AI_REQUIREMENTS_STANDARD.md). Không suy chính sách duyệt, hạn mức hay đơn giá từ tên phần mềm tham khảo.
- [Mẫu thực hành](STUDENT_EXAMPLES.md), [README riêng](Modules/Timesheets/Examples/README.md), [route](Modules/Timesheets/Routes/web.php), [workflow](Modules/Timesheets/Examples/Workflow.php) và [mô tả hai tác vụ AI](Modules/Timesheets/Examples/ai_contract.json).
- [Khai báo thay đổi](Modules/Timesheets/CUSTOMIZATION.md), [ERD](Modules/Timesheets/ERD.md) và [câu hỏi chờ thầy](Modules/Timesheets/CHO-XAC-NHAN.md). Trước code, hoàn thành phần khai báo cho thay đổi tương ứng theo mục 4 của hướng dẫn custom. Nếu cần thay đổi thiết kế chung, nêu ảnh hưởng lên các luồng khác và thống nhất với nhóm trưởng.

Nếu chỉ nhận được file này trong một cuộc trò chuyện mới, yêu cầu người gửi cung cấp đúng các tài liệu liên quan còn thiếu. Không giả định đã đọc repo hoặc chạy được Docker.

## 2. Các ràng buộc phải giữ

- Nghiệp vụ thuộc `Modules/Timesheets/`. Giữ Laravel, PHP và Docker của repo. Dùng MySQL theo ghi chú lớp, ưu tiên Schema Builder và Eloquent. Phần dùng chung, Docker, dependency và thay đổi ngoài module cần nhóm trưởng review.
- Dùng route của module, kiểm tra trạng thái bật, đăng nhập, `access Timesheets` và quyền trên từng hồ sơ tại máy chủ. Xác định chủ thể và phạm vi dữ liệu từ phiên đăng nhập. Kiểm tra lại khi xuất dữ liệu hoặc chạy tác vụ nền.
- Dữ liệu của nhân viên, task, lịch và hóa đơn do phân hệ gốc quản lý. Không tạo bản sao độc lập để né tích hợp. Khi chưa có đầu nối, ghi `pending`. Các mã `*_ref` trong ERD là đề xuất. Không giả định cơ sở dữ liệu các nhóm đã dùng chung.
- Mỗi yêu cầu ghi phải chống thực hiện lặp. Kiểm tra phiên bản, dùng giao dịch và khóa phù hợp. Ghi người, thời điểm, lý do và thay đổi trước/sau. Không sửa âm thầm dòng đã duyệt, đã khóa hoặc đã lập hóa đơn.
- Migration mới trong `Modules/Timesheets/Database/Migrations/` được provider nạp. Không sửa migration đã dùng chung. Có kế hoạch nâng cấp và phục hồi. Chờ xác nhận mẫu khai báo Config cho bảng mới. Không tự ý reset database hay xóa volume.
- Trang `/modules/timesheets/examples` dùng `training_*` và queue `examples`. `passed` chỉ xác nhận quy tắc mẫu. [Fixtures](Modules/Timesheets/Examples/fixtures.json) phục vụ kiểm thử. Không coi đó là dữ liệu huấn luyện, giờ đã duyệt hay bằng chứng hoàn thành luồng nghiệp vụ.

### Phương án nhóm chọn trong phỏng vấn

Đáp án tô màu là căn cứ nội bộ. Phản hồi làm rõ của nhóm trưởng được ưu tiên khi có hai lựa chọn tô màu. Đối chiếu [mục 4 của thiết kế](Modules/Timesheets/CUSTOMIZATION.md) trước khi code. Những chính sách thuộc G0 vẫn cần đúng người xác nhận.

| Câu | Phương án chung để thiết kế |
| --- | --- |
| 1–3 | Nhân viên, quản lý dự án và người tổng hợp. Chỉ ghi task thuộc phạm vi được phép. Nhập giờ bắt đầu kèm giờ kết thúc hoặc số phút. |
| 4–8, 30 | Đơn vị 1 phút, nhập tay theo phút nguyên dương. Tách ca qua ngày. Một Timer tại một thời điểm. Dừng rồi xác nhận mới tạo nháp. Giữ mốc gốc của Timer. |
| 9–12, 27–29 | Nộp theo tuần, một cấp duyệt. Được thu hồi trước khi duyệt. Giữ dòng đã duyệt, chỉ gửi lại dòng bị trả đã sửa. Cấp trên duyệt giờ của quản lý. Người thay thế cần có quyền. Chốt kỳ thủ công và không mở lại. |
| 13–16 | Nhân viên đề nghị điều chỉnh, quản lý xem xét. Giờ đã tính phí phải có liên kết hóa đơn và chuyển Invoicing xử lý. Thiếu căn cứ tính phí hoặc giá thì chờ. |
| 21–26, 31 | AI-01 chỉ gợi ý sau khi bấm nút. Có thể thêm ghi chú hoặc chọn thủ công. AI-02 tạo mô tả từng dòng theo quyền của nhân viên hoặc quản lý. Quản lý dự án xác nhận trước bàn giao. |

**Không tự quyết.** C4 chưa có ngưỡng làm thêm. C5 và C30 chưa chốt cách đổi giây lẻ của Timer. Chưa đủ căn cứ gán thêm quyền, chọn nguồn đơn giá, xác định billable, thiết lập liên kết giữa repo, lấy dữ liệu huấn luyện hoặc định danh nội dung cấm. Xem [danh sách chờ](Modules/Timesheets/CHO-XAC-NHAN.md). Không tự đặt 8 giờ/ngày, tự làm tròn lên hoặc tự bật trạng thái tính phí.

## 3. Hợp đồng bàn giao giữa thành viên

Tên bảng và đường dẫn trong thiết kế là đề xuất. Dùng chung mã hồ sơ, phạm vi, phiên bản và mã yêu cầu. Mỗi thành viên phụ trách cả luồng chính, nhánh lỗi, phân quyền và kiểm thử cho phần mình.

| Bên giao | Bên nhận | Dữ liệu và điều kiện hoàn thành |
| --- | --- | --- |
| TV2, MF-02 | TV3, MF-01 | Mã Timer, người, task, mốc giờ máy chủ, múi giờ và xác nhận. Gửi lại không tạo bản ghi gốc thứ hai. |
| TV3, MF-01 | TV1, MF-03 | Dòng ngày, dự án, task, chủ sở hữu, thời gian, phút, mô tả, kỳ và phiên bản. Chặn gửi giờ âm hoặc trùng trái quy tắc. |
| TV1, MF-03 | TV2, MF-04 và TV4, MF-05 | Phiên bản đã nộp, kết quả duyệt từng dòng, người duyệt và phút được chấp nhận. Không cộng dòng bị từ chối hoặc lịch sử duyệt cũ. |
| TV2, MF-04 | TV4, MF-05 và Invoicing | Dòng gốc, lý do, chênh lệch, quyết định và tham chiếu hóa đơn nếu có. Chờ xác nhận khi bên nhận chưa phản hồi. |
| TV4, MF-05 | Invoicing | Số phút đủ điều kiện, phiên bản giá, phần đã chuyển và mã yêu cầu. Không chuyển trùng cùng một phần giờ. |
| TV3, MF-06 | MF-01 | Gợi ý tối đa 3 task hoặc dự án có quyền, kèm nguồn. Người dùng quyết định trên nháp, AI không xác nhận thời lượng. |
| TV4, MF-07 | MF-03 và MF-05 | Mô tả từng dòng có nguồn, cảnh báo, phiên bản và quyết định của quản lý. Không tiết lộ dữ liệu nội bộ, không thay giờ hay trạng thái duyệt. |

## 4. Điều kiện cho hai chức năng AI

Mỗi chức năng đối chiếu đủ 10 RQ tại mục 13 của đề. Tách riêng dữ liệu, nhãn, mô hình, đánh giá và kiểm thử theo [mục 15 của thiết kế](Modules/Timesheets/CUSTOMIZATION.md). Không thay mô hình tự huấn luyện bằng prompt, dữ liệu gắn cứng hoặc validator mẫu.

- G0 xác nhận tính khả thi, nguồn hợp lệ, quyền, tiêu chí và phần cứng. Thiếu dữ liệu thì ghi rõ và hỏi trước khi train. G1 chuẩn bị manifest, nhãn, checksum và chia tập chống rò rỉ.
- G2 giữ mã train, phiên bản, seed, checkpoint đã học, báo cáo chỉ số, ít nhất hai đối chứng và hai thí nghiệm loại bỏ thành phần mỗi tác vụ.
- G3 kiểm tra ít nhất 30 ca tích hợp mỗi chức năng. Phân tích ít nhất 20 lỗi mô hình thực mỗi chức năng. G4 trình diễn đủ bảy luồng, có thể tái lập và phục hồi.
- Chỉ xử lý trên hạ tầng nội bộ. Không gọi dịch vụ AI bên ngoài để suy luận, gán nhãn, đánh giá hoặc dự phòng. Gửi job sau khi lưu giao dịch. Kiểm tra phiên bản và quyền lúc yêu cầu, khi chạy và trước khi áp dụng. Nguồn thay đổi thì đề xuất cũ hết hiệu lực. Nếu model lỗi, luồng thủ công vẫn hoạt động.

## 5. Git và báo cáo tuần

- Thành viên làm ở repo nhóm theo phân công lớp. Kiểm tra nhánh thực tế thay vì suy từ tên người hoặc file Excel. Gửi PR để nhóm trưởng review. Khi làm với repo gốc, tuân thủ quy định fork riêng và chỉ nhóm trưởng ghi hoặc tích hợp trên repo gốc.
- Không tự commit, push, merge, xóa nhánh hoặc triển khai khi chưa được giao. Không commit mật khẩu, khóa, `.env`, dữ liệu cá nhân, nội dung khách hàng, dump database, `vendor/` hoặc trọng số lớn.
- PR nêu mã FR/MF/AC/RQ, tài liệu đã đọc, phạm vi, phần phụ thuộc, thay đổi dữ liệu, cách thử, kết quả thực tế và giới hạn. Từng người tự xác nhận phần đã thực hiện. Thay đổi kỹ thuật chưa duyệt không được ghi thành quy định của thầy.
- W4–W8 theo giờ Việt Nam. Hạn nội bộ 23h59 thứ Bảy. Họp 21h Chủ nhật. Nhóm trưởng đối chiếu nguồn mới, tổng hợp source và báo cáo Markdown vào `report/` theo hướng dẫn lớp, kiểm tra đúng remote và nhánh `012012103107-ca2` trước khi nộp lúc 22h. Mốc này không quyết định kỳ chấm công trên web.
