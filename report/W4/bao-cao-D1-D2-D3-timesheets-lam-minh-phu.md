# Báo cáo nhiệm vụ D1, D2, D3 — Phân hệ Timesheets

**Người thực hiện:** Lâm Minh Phú (TV4)

**Phân hệ:** Timesheets (Bảng chấm công)

**Nhánh:** phu (luồng tính phí / AI-02) · **Hạn nộp:** 26/12/2026 23:59

**Nguồn đối chiếu:** Modules/Timesheets/REQUIREMENTS.md (v2.0, rà soát 15/12/2026); Modules/Timesheets/Examples/ai_contract.json; Modules/Timesheets/Examples/fixtures.json (ca valid); AI_REQUIREMENTS_STANDARD.md (v2.0); AGENTS.md (W4, 24/12/2026); Modules/Timesheets/CUSTOMIZATION.md (W4, 24/12/2026); Modules/Timesheets/ERD.md (W4, 24/12/2026); Modules/Timesheets/CHO-XAC-NHAN.md (W4, 24/12/2026)

## Phần 1. D2 — Đối chiếu phút tính phí (mẫu valid)

Thực hiện chạy lại mẫu valid trên trang thực hành /modules/timesheets/examples (Revision 1, ID 3e7c30ba-5809-4c74-90a8-b52180b68197, Run ID 28546c51-8b4f-4027-bc60-4d5bf0b0e868, queue examples, ngày chạy 24/12/2026).

### 1.1. Bảng tính tay từ dữ liệu mẫu (fixtures.json — ca valid)

| **Dòng**   | **Khoảng phút (giờ)**   | **Tổng phút** | **billable** | **Phút tính phí** | **Ghi chú**                                  |
|------------|-------------------------|---------------|--------------|-------------------|----------------------------------------------|
| **TASK-A** | 540 → 600 (09:00–10:00) | 60            | true         | 60                | Tính phí (600 − 540 = 60 phút)               |
| **TASK-B** | 600 → 660 (10:00–11:00) | 60            | false        | 0                 | Nội bộ, không tính phí (660 − 600 = 60 phút) |
| **Tổng**   | —                       | **120**       | —            | **60**            | Không âm, không chồng lấp (600 ≤ 600)        |

### 1.2. Đối chiếu tính tay và kết quả trên web

| **Chỉ tiêu**                    | **Tính tay**                | **Kết quả trên web**             | **Mong đợi**     | **Kết luận** |
|---------------------------------|-----------------------------|----------------------------------|------------------|--------------|
| Tổng số phút làm việc           | 120 phút (60 + 60)          | 120 phút ("minutes": 120)        | 120 phút         | **Khớp**     |
| Phút tính phí (billable = true) | 60 phút (60 + 0)            | 60 phút ("billable_minutes": 60) | 60 phút          | **Khớp**     |
| Danh sách lỗi / chồng lấp giờ   | 0 lỗi (600 ≤ 600, không âm) | \[\] (0 issue)                   | Không có lỗi     | **Khớp**     |
| Trạng thái kiểm tra             | Hợp lệ                      | Đạt kiểm tra mẫu (Revision 1)    | Đạt kiểm tra mẫu | **Khớp**     |

### 1.3. Kết quả JSON và ảnh minh chứng thực tế

```json
{
  "facts": {
    "minutes": 120,
    "timezone": "UTC (mẫu)",
    "billable_minutes": 60
  },
  "scope": "Kiểm tra dữ liệu thực hành; không thay đổi chứng từ nghiệp vụ thật.",
  "issues": []
}
```

![Kết quả kiểm tra mẫu valid trên web](minh-chung/d2-valid.png)

Hình 1. Kết quả kiểm tra ca valid trên web — Revision 1 (3e7c30ba-5809-4c74-90a8-b52180b68197), Run ID 28546c51-8b4f-4027-bc60-4d5bf0b0e868, trạng thái Đạt kiểm tra mẫu.

**Lưu ý phạm vi:** Kết quả thuộc vùng dữ liệu thực hành training\_\*, múi giờ UTC (mẫu); không thay đổi chứng từ nghiệp vụ thật và không thay thế nghiệp vụ bàn giao MF-05 thực tế.

## Phần 2. D1 — MF-05: Bàn giao giờ tính phí

Tài liệu đối chiếu theo TSH-FR-05, TSH-MF-05, TSH-AC-05, TSH-RQ-CORE-04/05 cùng bộ tài liệu W4 (AGENTS.md, CUSTOMIZATION.md, ERD.md, CHO-XAC-NHAN.md). Các bảng tsh_handoffs, tsh_reviews và trường \*\_ref là thiết kế đề xuất, chưa tạo migration.

### 1. Giờ đủ điều kiện bàn giao

Căn cứ: TSH-FR-05 · TSH-MF-05 · TSH-RQ-CORE-05 · CUSTOMIZATION.md mục 4, 12 · Trạng thái: Thiết kế W4 (chưa tạo migration / code)

- Tách biệt rõ 3 bước: ghi giờ (TSH-MF-01/02) → duyệt theo kỳ (TSH-MF-03) → bàn giao tính phí (TSH-MF-05). Theo phương án nhóm chọn trong W4 (9B, 10A, 12A, 29b): nộp theo tuần, duyệt 1 cấp, chốt kỳ thủ công và kỳ đã chốt không mở lại (nếu sai phải qua phiếu điều chỉnh MF-04).

- Theo hợp đồng bàn giao TV1 MF-03 → TV4 MF-05 (AGENTS.md mục 3, CUSTOMIZATION.md mục 12): chỉ nhận dòng đã duyệt kèm bản chụp, số phút được chấp nhận, người duyệt và trạng thái khóa; không cộng dòng bị từ chối hoặc lịch sử duyệt cũ. Quyền truy cập được kiểm tra ở máy chủ.

- Số lượng còn lại có thể bàn giao phải thỏa điều kiện chưa được lập hóa đơn hết (phần giờ đã lập hóa đơn nhỏ hơn phần giờ đã duyệt). Giờ nội bộ (billable = false) không chuyển sang hóa đơn. Theo thiết kế đề xuất ERD.md (chưa tạo migration), billable = NULL nghĩa là chưa xác định điều kiện tính phí; không tự mặc định mọi giờ đều tính phí.

### 2. Phiên bản đơn giá (rate version)

Căn cứ: TSH-MF-05 (bước 3) · TSH-RQ-CORE-05 · C15X–16X (CHO-XAC-NHAN.md) · Trạng thái: Chờ thầy xác nhận (G0)

- Mỗi lần bàn giao phải đối chiếu đúng phiên bản đơn giá (rate version) có hiệu lực theo hợp đồng tại thời điểm lập yêu cầu tính phí.

- Khi thay đổi đơn giá ở phiên bản mới, các phần giờ đã xuất hóa đơn trước đó phải giữ nguyên đơn giá lịch sử, tuyệt đối không bị tính lại ngược về quá khứ.

- Theo CUSTOMIZATION.md mục 4 (15X, 16X) và CHO-XAC-NHAN.md: nhóm chưa chốt nguồn lấy đơn giá và ai/cấu hình nào quyết định giờ được tính phí (billable), đang chờ thầy xác nhận. Trong ERD.md (đề xuất, chưa tạo migration), bảng tsh_handoffs chừa sẵn rate_ref? và rate_version? để khóa phiên bản sau khi chuyển.

### 3. Phần đã chuyển và tham chiếu hóa đơn

Căn cứ: TSH-MF-05 (bước 4–5) · TSH-RQ-CORE-04 · C17–18 · ERD.md (tsh_handoffs) · Trạng thái: Tích hợp Invoicing: pending

- Thiết kế đề xuất trong ERD.md (chưa tạo migration) dùng bảng tsh_handoffs gồm review_id, minutes, rate_ref?, rate_version?, request_key, status, invoice_ref?, confirmed_at? với vòng đời Chờ điều kiện → Chờ phản hồi → Đã xác nhận hoặc Lỗi cần đối soát (CUSTOMIZATION.md mục 8).

- Theo C17–18 (CHO-XAC-NHAN.md), cách kết nối liên phân hệ giữa Employees, Project, Planning và Invoicing chưa được chốt (chưa xác nhận DB dùng chung hay API). Các mã \*\_ref trong ERD.md chỉ là trường tham chiếu đề xuất, chưa đặt FK vật lý sang bảng nhóm khác. Khi chưa có đầu nối Invoicing, phải giữ trạng thái pending và không dùng mock đánh dấu thành công giả.

- Theo hợp đồng TV2 MF-04 → TV4 MF-05 và TV4 MF-05 → Invoicing (AGENTS.md mục 3): nếu phát hiện sai giờ sau khi đã bàn giao/lập hóa đơn, phải giữ nguyên bản gốc và đi qua phiếu điều chỉnh MF-04 (kèm chênh lệch, lý do và invoice_ref nếu có), không sửa âm thầm.

### 4. Ca ngoại lệ: Thiếu đơn giá

Căn cứ: TSH-MF-05 (nhánh ngoại lệ) · CUSTOMIZATION.md mục 4 (15X, 16X) · Trạng thái: Quy tắc bắt buộc

- Khi dòng giờ đã duyệt nhưng chưa rõ căn cứ tính phí (billable = NULL) hoặc thiếu đơn giá / phiên bản rate tương ứng, hệ thống phải giữ ở trạng thái chờ xử lý (Chờ điều kiện / pending), chưa tính là đã bàn giao.

- Không tự điền đơn giá bằng 0, không tự mặc định billable = true, không tự lấy tạm đơn giá của dự án/khách hàng khác và không phát sinh yêu cầu hóa đơn khi chưa được bổ sung đúng thẩm quyền.

- Thông báo lỗi cần nêu rõ mã dòng/dự án thiếu đơn giá và bước tiếp theo để người có thẩm quyền cập nhật rồi đối chiếu lại.

### 5. Ca ngoại lệ: Gửi lại yêu cầu không tính phí hai lần

Căn cứ: TSH-AC-05 · TSH-RQ-CORE-05 · ERD.md (đồng thời) · Trạng thái: Quy tắc bắt buộc

- Mỗi yêu cầu bàn giao sang Invoicing phải mang mã chống trùng (request_key) duy nhất trong phạm vi thao tác và chủ thể; gửi lại cùng mã nhưng khác nội dung phải bị từ chối.

- Theo thiết kế kiểm soát đồng thời trong ERD.md: khóa dòng duyệt (tsh_reviews — đề xuất), kiểm tra tổng số phút đã chuyển và đang giữ chỗ để chặn chuyển vượt phần đủ điều kiện kể cả khi dùng request_key khác. Gửi lại cùng mã chỉ trả kết quả tham chiếu cũ; nếu phản hồi bên nhận chưa rõ thì giữ chờ đối soát.

- Tiêu chí nghiệm thu TSH-AC-05: một phần giờ của cùng một dòng duyệt không bao giờ được tính vào hai yêu cầu hóa đơn khác nhau. (Quyền chốt kỳ, điều chỉnh và lập hóa đơn bổ sung vẫn chờ thầy xác nhận theo C1, C13, C29a.)

## Phần 3. D3 — MF-07: Đối chiếu 10 yêu cầu AI-02

Theo Modules/Timesheets/REQUIREMENTS.md mục 13.2, ai_contract.json và bộ tài liệu W4: **implementation_status = not_implemented, third_party_api_allowed = false**; nhóm chọn phương án B (24C, 25A, 26A), bảng tsh_ai_runs là đề xuất chưa tạo migration.

### 3.1. Bốn nội dung trọng tâm của D3

- **Nguồn cặp ghi chú & mô tả đã duyệt** *(TSH-AI-02-RQ-01 · RQ-03 · C19, C31aX):* Đầu vào gồm time entry nháp, note/task mà người dùng có quyền xem trước cutoff. Nhãn (ground truth) là cặp note nội bộ – external comment đã được duyệt và gắn source note IDs. Theo CUSTOMIZATION.md mục 4 (31aX) và CHO-XAC-NHAN.md (C19, C31a–b), hiện chưa có nguồn dữ liệu được xác nhận nên dừng phần huấn luyện ở cổng G0.

- **Dữ liệu cấm tiết lộ** *(TSH-AI-02-RQ-01 · RQ-02 · RQ-05 · C31bX):* Phải khai báo rõ danh sách nội dung nội bộ cấm xuất cho khách hàng (secret, thông tin nhạy cảm, tên khách hàng khác). Theo 31bX (CUSTOMIZATION.md mục 4), danh sách nội dung cấm hiện chưa chốt nên chưa đủ căn cứ chấp nhận đầu ra AI-02 gửi khách; không gửi ghi chú nội bộ ra ngoài.

- **Cách giữ đúng giờ & tránh bịa dữ kiện** *(TSH-AI-02-RQ-02 · RQ-04 · RQ-05):* Dùng validator độc lập kiểm tra thời gian và tên mốc so với dữ liệu gốc. Với ca số giờ mâu thuẫn, không có note hoặc công việc còn đang làm (chưa xong), hệ thống phải cảnh báo thiếu chứng cứ hoặc từ chối/abstain, không bịa hoàn thành.

- **Bước duyệt trước khi bàn giao (đã chốt W4)** *(TSH-AI-02-RQ-08 · 24C, 25A, 26A · ERD.md (tsh_ai_runs)):* Nhóm đã chọn trong CUSTOMIZATION.md mục 4: nhân viên và quản lý dự án đều có thể yêu cầu AI-02 trong phạm vi quyền (24C), xử lý theo từng dòng ngày tsh_days (25A — thiết kế đề xuất, chưa tạo migration), và quản lý dự án xác nhận trước khi bàn giao tính phí (26A). AI không tự sửa số giờ/trạng thái duyệt; đổi nguồn, day_version hoặc quyền làm đề xuất tsh_ai_runs hết hiệu lực (expired).

### 3.2. Bảng đối chiếu 10 yêu cầu TSH-AI-02-RQ-01 đến TSH-AI-02-RQ-10

| Mã & Tên yêu cầu | Yêu cầu cần đáp ứng | Hiện trạng | Lý do / Việc cần làm |
| --- | --- | --- | --- |
| TSH-AI-02-RQ-01 Dữ liệu và nhãn | Input gồm time entry nháp, note/task có quyền và danh sách nội dung nội bộ cấm xuất. Target là cặp note nội bộ – external comment được người phụ trách duyệt và gắn nguồn; chốt manifest, schema, cutoff và quyền. | Cần chốt G0 | Theo 31aX/31bX và C19, C31a–b (CHO-XAC-NHAN.md): chưa chốt nguồn cặp ghi chú–mô tả đã duyệt và chưa có danh sách nội dung cấm tiết lộ. |
| TSH-AI-02-RQ-02 Model phải tự học | Fine-tune model sinh có kiểm soát tiết lộ; học chuyển cách diễn đạt, giữ thời gian/tên mốc bằng validator. Nộp mã huấn luyện, objective/loss, config, seed, checksum và checkpoint/adapter thay đổi. | Chưa đạt | ai_contract.json ghi rõ implementation_status = "not_implemented"; chưa có train code hay checkpoint. |
| TSH-AI-02-RQ-03 Quy mô và split | Sàn 500 cặp có nguồn được review; 100 input test độc lập (≥20% thiếu/mâu thuẫn nguồn). Group split theo tài liệu/record gốc để chống leakage; không dùng model ngoài làm judge. | Chưa đạt | Chưa thu thập đủ bộ dữ liệu thật đáp ứng mức sàn 500 cặp / 100 input test (dừng ở G0 chờ xác nhận nguồn). |
| TSH-AI-02-RQ-04 Output và giải thích | Trả external comment theo từng dòng ngày (nhóm chọn 25A), source note IDs và cảnh báo thiếu chứng cứ; kèm input_hash/snapshot, cutoff, model_version, source/schema version, độ tin cậy và trạng thái abstained khi thiếu căn cứ. | Chưa đạt | Mới đề xuất bảng tsh_ai_runs trong ERD.md (chưa tạo migration); chưa xây API/schema đầu ra cho tác vụ TSH-AI-02. |
| TSH-AI-02-RQ-05 Độ khó bắt buộc | Có dữ liệu và kết quả mong đợi cho: note có secret; tên khách khác; số giờ mâu thuẫn; không có note; công việc đang làm không phải đã xong; và ca kết hợp ít nhất hai điều kiện khó. | Chưa đạt | Mới liệt kê danh sách ca khó trong hợp đồng; chưa có bộ test data và đáp án kiểm chứng. |
| TSH-AI-02-RQ-06 So sánh công bằng | Tối thiểu hai baseline (mẫu câu cố định và model nền chưa fine-tune) trên cùng split/input, kèm ít nhất hai ablation (CUSTOMIZATION.md mục 15 đề xuất: bỏ ngữ cảnh task và tắt phần tinh chỉnh). | Chưa đạt | Chưa có thực nghiệm baseline hoặc ablation. |
| TSH-AI-02-RQ-07 Chất lượng định lượng | Nhóm metric Grounded generation (AI_REQUIREMENTS_STANDARD.md mục 5): ≥95% factual claims có nguồn hỗ trợ, ≥90% thiếu nguồn từ chối/cảnh báo đúng, ≥80% input answerable đủ ý; báo cáo CI 95% và từng nhóm ca khó. | Cần chốt G0 | Ngưỡng hiện mới là yêu cầu đề bài, cần khóa protocol tại G0 và đo sau khi train. |
| TSH-AI-02-RQ-08 Gắn vào nghiệp vụ | Theo nhóm chọn 24C, 25A, 26A (CUSTOMIZATION.md mục 4): nhân viên hoặc quản lý yêu cầu từng dòng ngày; quản lý dự án duyệt trước TSH-MF-05; không tự sửa giờ/trạng thái duyệt; áp dụng phải qua kiểm tra quyền, version và validator. | Chưa đạt | Đã chốt phương án thiết kế W4 (24C, 25A, 26A), nhưng chưa tạo migration tsh_ai_runs, màn hình duyệt hay nối vào luồng MF-03/05 thật. |
| TSH-AI-02-RQ-09 Chạy nội bộ và vận hành | Chạy hoàn toàn nội bộ, cấm gọi API bên thứ ba (third_party_api_allowed = false). Có queue, idempotency, retry/timeout/failed state, model registry/checksum và hết hiệu lực khi nguồn/ACL đổi. | Chưa đạt | Docker hiện có worker chung nghe ai-chat,ai,default (--timeout=1200, --tries=1, DB_QUEUE_RETRY_AFTER=1500; không dùng queue examples cho nghiệp vụ), nhưng chưa có worker suy luận AI-02 nội bộ hay kiểm tra deny-egress. |
| TSH-AI-02-RQ-10 Bằng chứng nghiệm thu | Ít nhất 30 ca tích hợp (SYS-05), ≥20 lỗi model được phân tích, tái lập từ checkout sạch, demo chấp nhận/từ chối và model down; ánh xạ TSH-FR-07 → TSH-MF-07 → TSH-AC-07. | Chưa đạt | Chưa hoàn thành các cổng G0–G4; đồng thời chờ thầy xác nhận C20 (CHO-XAC-NHAN.md) về cách chấm AI (nhóm chọn phương án B làm đủ MF-06/07). |

**Kết luận trung thực:** Hiện chưa có dataset manifest, mã huấn luyện, checkpoint học được, thực nghiệm baseline/ablation hay 30 ca kiểm thử tích hợp cho TSH-AI-02. Báo cáo không giả lập mô hình hay tuyên bố đạt nghiệm thu khi chưa qua các cổng G0–G4.
