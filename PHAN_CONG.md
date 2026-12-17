PHÂN CÔNG CÔNG VIỆC NHÓM 
1. Thông tin chung
- Đề tài: Xây dựng hệ thống quản lý giải thể thao sinh viên SportsHub
- Nhóm: Nhóm 06
- Nhóm trưởng: Hoàng Kinh Thư
- Mục tiêu: quản lý giải đấu thể thao sinh viên, đăng ký tham gia giải, quản lý đội thi đấu, lịch thi đấu và kết quả.

STT	Thành viên	Vai trò
1	Thành viên 1 – Lò Trung Thực	Phát triển chức năng quản lý sinh viên và tài khoản
2	Thành viên 2 – Tòng Văn Học	Phát triển chức năng quản lý môn thể thao và giải đấu; phụ trách cơ sở dữ liệu
3	Thành viên 3 – Ong Xay Po Tho	Phát triển chức năng đăng ký giải và quản lý đội tham gia
4	Thành viên 4 – Hoàng Kinh Thư	Nhóm trưởng; quản lý lịch thi đấu, kết quả và tổng hợp tài liệu


2. Phân công công việc chi tiết
2.1. Thành viên 1 – Quản lý tài khoản và sinh viên
Nhiệm vụ
- Phụ trách các bảng TaiKhoan và SinhVien.
- Xây dựng chức năng quản lý tài khoản và thông tin sinh viên.
- Thực hiện các thao tác CRUD: xem danh sách, thêm, sửa và xóa dữ liệu theo phạm vi được giao.
- Phối hợp kiểm tra chức năng đăng nhập và phân quyền người quản lý.
- Viết phần mô tả hệ thống, đối tượng sử dụng và chức năng liên quan đến tài khoản, sinh viên.
- Phụ trách sơ đồ Use Case hoặc phối hợp hoàn thiện sơ đồ Use Case tổng thể.
Sản phẩm bàn giao
- Mã nguồn các trang/chức năng quản lý tài khoản và sinh viên.
- Các câu lệnh SQL hoặc phần dữ liệu mẫu liên quan đến hai bảng được giao.
- Nội dung mô tả chức năng và hướng dẫn sử dụng phần việc phụ trách.
- Kết quả kiểm thử các chức năng CRUD.
2.2. Thành viên 2 – Quản lý môn thể thao và giải đấu
Nhiệm vụ
- Phụ trách các bảng MonTheThao và GiaiDau.
- Xây dựng chức năng quản lý môn thể thao và giải đấu.
- Thực hiện các thao tác CRUD: xem danh sách, thêm, sửa và xóa dữ liệu theo phạm vi được giao.
- Xây dựng hoặc phối hợp xây dựng sơ đồ cơ sở dữ liệu (ERD).
- Phụ trách tổng hợp cấu trúc và nội dung file database.sql, phối hợp với các thành viên để bảo đảm khóa chính, khóa ngoại và dữ liệu mẫu thống nhất.
- Viết phần mô tả chức năng quản lý môn thể thao và giải đấu.
Sản phẩm bàn giao
- Mã nguồn các trang/chức năng quản lý môn thể thao và giải đấu.
- Cấu trúc và dữ liệu mẫu cho các bảng được giao.
- Sơ đồ ERD và file database.sql đã phối hợp kiểm tra.
- Kết quả kiểm thử các chức năng CRUD.
2.3. Thành viên 3 – Đăng ký giải và quản lý đội tham gia
Nhiệm vụ
- Phụ trách các bảng DangKyGiai và DoiThamGia.
- Xây dựng chức năng đăng ký tham gia giải đấu và quản lý đội tham gia.
- Thực hiện các thao tác CRUD phù hợp với nghiệp vụ: xem danh sách, tạo đăng ký, cập nhật thông tin và xóa dữ liệu khi được phép.
- Xử lý hoặc phối hợp xử lý trạng thái đăng ký, kiểm tra sinh viên đã đăng ký giải hay chưa.
- Phụ trách sơ đồ Activity và Sequence cho quy trình đăng ký tham gia giải đấu.
- Viết phần mô tả chức năng đăng ký giải và quản lý đội.
Sản phẩm bàn giao
- Mã nguồn chức năng đăng ký giải và quản lý đội tham gia.
- Cấu trúc và dữ liệu mẫu cho các bảng được giao.
- Sơ đồ Activity, Sequence và phần thuyết minh liên quan.
- Kết quả kiểm thử quy trình đăng ký và các trường hợp dữ liệu không hợp lệ.
2.4. Thành viên 4 – Quản lý lịch thi đấu, kết quả và tổng hợp
Vai trò: Nhóm trưởng.

Nhiệm vụ
- Thiết kế cấu trúc tổng thể và phối hợp thống nhất cách tổ chức hệ thống.
- Phụ trách bảng TranDau, bao gồm thông tin trận đấu, thời gian, địa điểm, hai đội thi đấu, tỷ số và trạng thái trận đấu.
- Xây dựng chức năng quản lý lịch thi đấu và kết quả trận đấu.
- Thực hiện CRUD: xem danh sách, thêm trận đấu, sửa thông tin trận đấu, xóa trận đấu khi phù hợp và cập nhật tỷ số/trạng thái.
- Phụ trách các sơ đồ Class, State và Deployment.
- Tổng hợp nội dung thiết kế, rà soát tính thống nhất giữa mô tả chức năng, sơ đồ, cơ sở dữ liệu và mã nguồn.
- Tổng hợp và hoàn thiện README.md, phối hợp hoàn thiện PHAN_CONG.md, DONG_GOP.md và tài liệu nộp nhóm.
- Điều phối việc tích hợp mã nguồn, kiểm tra và chạy thử toàn hệ thống.
Sản phẩm bàn giao
- Mã nguồn chức năng quản lý lịch thi đấu và kết quả.
- Cấu trúc và dữ liệu mẫu cho bảng TranDau.
- Sơ đồ Class, State, Deployment và phần thuyết minh.
- File README.md và bản thiết kế tổng hợp.
- Kết quả kiểm thử các chức năng xem, thêm, sửa, xóa trận đấu và cập nhật kết quả.
3. Phân công theo bảng dữ liệu
Cơ sở dữ liệu QuanLyGiaiTheThao gồm 7 bảng. Phân công phụ trách chính như sau:
Bảng dữ liệu	Thành viên phụ trách	Nội dung chính
TaiKhoan	Thành viên 1	Tài khoản, mật khẩu đã mã hóa, vai trò và trạng thái
SinhVien	Thành viên 1	Thông tin sinh viên
MonTheThao	Thành viên 2	Danh mục môn thể thao
GiaiDau	Thành viên 2	Thông tin giải đấu
DoiThamGia	Thành viên 3	Danh sách đội tham gia giải
DangKyGiai	Thành viên 3	Thông tin và trạng thái đăng ký giải
TranDau	Thành viên 4	Lịch thi đấu, tỷ số và trạng thái trận đấu


Các thành viên chịu trách nhiệm kiểm tra khóa chính, khóa ngoại, kiểu dữ liệu và tính hợp lệ của dữ liệu thuộc phạm vi mình phụ trách. Việc thay đổi cấu trúc bảng có liên quan đến bảng khác phải được trao đổi trước khi cập nhật vào file SQL chung.
4. Phân công sơ đồ và tài liệu thiết kế
Sản phẩm	Người phụ trách chính	Phối hợp
Use Case Diagram	Thành viên 1	Thành viên 4 rà soát tổng thể
ERD và database.sql	Thành viên 2	Thành viên 1, 3, 4
Activity Diagram	Thành viên 3	Thành viên 4 rà soát
Sequence Diagram	Thành viên 3	Thành viên 4 rà soát
Class Diagram	Thành viên 4	Cả nhóm cung cấp lớp và thuộc tính
State Diagram	Thành viên 4	Thành viên 3 cung cấp nghiệp vụ đăng ký; thành viên 2 cung cấp trạng thái giải
Deployment Diagram	Thành viên 4	Cả nhóm thống nhất công nghệ triển khai
README.md và tài liệu tổng hợp	Thành viên 4	Cả nhóm cung cấp nội dung phần việc


5. Quy định phối hợp và tích hợp
- Mỗi thành viên phát triển và kiểm tra phần việc được giao trước khi tích hợp vào nhánh chung.
- Thống nhất sử dụng cơ sở dữ liệu QuanLyGiaiTheThao và đúng 7 bảng: TaiKhoan, SinhVien, MonTheThao, GiaiDau, DoiThamGia, DangKyGiai, TranDau.
- Các chức năng PHP phải sử dụng chung cấu hình kết nối cơ sở dữ liệu và tuân thủ cấu trúc thư mục của dự án.
- Khi thay đổi tên bảng, tên cột, khóa hoặc trạng thái dữ liệu, thành viên thực hiện phải thông báo cho nhóm trưởng và các thành viên liên quan.
- Trước khi nộp, cả nhóm phối hợp kiểm tra việc import database.sql, chạy các chức năng chính và rà soát lỗi liên kết giữa các trang.
- Khi làm việc với GitHub, mỗi thành viên cập nhật mã nguồn của mình, thực hiện pull trước khi chỉnh sửa và không tự ý ghi đè thay đổi của thành viên khác.
6. Công nghệ và công cụ sử dụng chung
- Ngôn ngữ phía máy chủ: PHP.
- Giao diện: HTML, CSS, JavaScript.
- Cơ sở dữ liệu: MariaDB.
- Môi trường chạy thử: XAMPP với Apache và MariaDB.
- Quản lý cơ sở dữ liệu: phpMyAdmin.
- Soạn thảo mã nguồn: Visual Studio Code.
- Quản lý mã nguồn: Git và GitHub.
- Thiết kế sơ đồ: Draw.io.
7. Xác nhận phân công
Các thành viên có trách nhiệm thực hiện đúng phần việc được giao, chủ động phối hợp khi có chức năng hoặc dữ liệu liên quan, đồng thời bàn giao mã nguồn và tài liệu để nhóm tích hợp, kiểm thử và hoàn thiện sản phẩm.
