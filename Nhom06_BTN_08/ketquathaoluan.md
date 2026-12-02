## 1.kết quả đã đạt được của nhóm tính tới thời điểm này 
- Nhóm đang thực hiện project sportHub Hệ thống quản lý giải thể thao sinh viên
- nhóm đã xác các đối tượng sử dụng chính gồm sinh viên và người quản lý
- các nghiệm vụ được định hướng gồm quản lý sinh viên, môn thể thao, giải đấu và thông tin đăng ký tham gia.
- Nhóm có định hướng xây dựng ứng dụng bằng PHP và MySQL
- Nhóm tiếp tục hoàn thiện cơ sở dữ liệu, giao diện và các chức năng theo phân công.
## 2. kết quả thảo luận 
1. include và require đều dùng để nạp nội dung một tệp PHP vào tệp hiện tại 
2. khi không tìm thấy tệp, include phát sinh cảnh báo và thường cho phép tiếp tục chạy; require gây lỗi nghiêm trọng và dừng luồng thực thi hiện tại.
3. include_once và require_once có cơ chế tránh nạp cùng một tệp nhiều lần.
4. với sportHub nhóm dùng require_once cho tệp kết nối/cấu hình bắt buộc và dùng include và include_once cho thành phần giao diện phù hợp.
5. nên sử dụng _DIR_ để xây dựng đường dẫn ổn định và kiểm tra lại đường dẫn sau khi di chuyển tệp
