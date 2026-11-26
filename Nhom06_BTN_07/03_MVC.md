# 03. TÌM HIỂU VỀ MÔ HÌNH MVC

## 1. Khái niệm MVC

MVC (Model – View – Controller) là mô hình kiến trúc phần mềm được sử dụng phổ biến trong quá trình xây dựng các ứng dụng web và ứng dụng có giao diện người dùng.

Mô hình MVC chia ứng dụng thành ba thành phần chính:

- **Model:** Quản lý dữ liệu và xử lý các nghiệp vụ liên quan đến dữ liệu.
- **View:** Hiển thị giao diện và thông tin cho người dùng.
- **Controller:** Tiếp nhận yêu cầu từ người dùng, điều phối hoạt động giữa Model và View.

Mục đích của MVC là phân chia các thành phần trong phần mềm thành những phần riêng biệt, giúp mã nguồn dễ quản lý, dễ bảo trì và thuận tiện khi phát triển thêm chức năng.

## 2. Các thành phần trong mô hình MVC

### 2.1. Model – Thành phần dữ liệu

Model chịu trách nhiệm quản lý dữ liệu và xử lý các nghiệp vụ liên quan đến dữ liệu của hệ thống.

Các nhiệm vụ chính:

- Kết nối và làm việc với cơ sở dữ liệu.
- Truy vấn, thêm, sửa và xóa dữ liệu.
- Kiểm tra và xử lý các quy tắc nghiệp vụ liên quan đến dữ liệu.
- Cung cấp dữ liệu cho Controller.

Ví dụ trong Quản lý giải thể thao sinh viên:

Model quản lý thông tin giải đấu, sinh viên, đội thi đấu và kết quả thi đấu. Khi cần lấy danh sách giải đấu, Model thực hiện truy vấn dữ liệu từ MySQL và trả kết quả cho Controller.

### 2.2. View – Thành phần giao diện

View chịu trách nhiệm hiển thị thông tin và cung cấp giao diện tương tác cho người dùng.

Các nhiệm vụ chính:

- Hiển thị dữ liệu lên màn hình.
- Xây dựng các biểu mẫu nhập liệu.
- Hiển thị danh sách và thông tin chi tiết.
- Tiếp nhận thao tác tương tác thông qua giao diện.

Ví dụ trong SportsHub:

View hiển thị trang danh sách giải đấu, biểu mẫu thêm giải đấu mới và trang chỉnh sửa thông tin giải đấu.

### 2.3. Controller – Thành phần điều khiển

Controller là thành phần trung gian tiếp nhận yêu cầu từ người dùng và điều phối quá trình xử lý giữa Model và View.

Các nhiệm vụ chính:

- Tiếp nhận yêu cầu từ người dùng.
- Kiểm tra dữ liệu đầu vào và quyền truy cập.
- Gọi Model để xử lý dữ liệu.
- Chọn View phù hợp để hiển thị kết quả.
- Trả kết quả xử lý về giao diện.

Ví dụ trong SportsHub:

Khi người quản trị nhấn nút thêm giải đấu, Controller tiếp nhận dữ liệu từ biểu mẫu, kiểm tra thông tin và gọi Model để lưu dữ liệu vào cơ sở dữ liệu.

## 3. Sơ đồ mô hình MVC

Mô hình MVC có thể được biểu diễn như sau:

```text
       NGƯỜI DÙNG
            |
            v
          VIEW
      (Giao diện)
            |
            v
       CONTROLLER
      (Điều khiển)
            |
            v
          MODEL
       (Dữ liệu)
            |
            v
       CƠ SỞ DỮ LIỆU
            |
            v
          MODEL
            |
            v
       CONTROLLER
            |
            v
          VIEW
            |
            v
       NGƯỜI DÙNG
```

Sơ đồ trên minh họa luồng xử lý cơ bản. Trong thực tế, người dùng gửi yêu cầu đến Controller thông qua cơ chế định tuyến (Router); Controller có thể gọi Model để lấy hoặc cập nhật dữ liệu, sau đó lựa chọn View để trả kết quả.

## 4. Nguyên lý hoạt động của mô hình MVC

Quá trình hoạt động của MVC thường diễn ra theo các bước sau:

1. Người dùng thực hiện thao tác trên giao diện View.
2. Yêu cầu được chuyển đến Controller thông qua cơ chế định tuyến.
3. Controller tiếp nhận và kiểm tra yêu cầu.
4. Controller gọi Model để xử lý nghiệp vụ hoặc truy xuất dữ liệu khi cần thiết.
5. Model làm việc với cơ sở dữ liệu và trả kết quả cho Controller.
6. Controller chuyển dữ liệu cần thiết đến View.
7. View hiển thị kết quả cho người dùng.

## 5. Minh họa mô hình MVC trong hệ thống SportsHub

Trong hệ thống SportsHub – Quản lý giải thể thao sinh viên, mô hình MVC có thể được áp dụng vào chức năng quản lý giải đấu.

Ví dụ: Người quản trị muốn xem danh sách các giải đấu.

**Bước 1: View**

Người quản trị truy cập trang quản lý giải đấu và thực hiện thao tác xem danh sách.

**Bước 2: Controller**

Controller tiếp nhận yêu cầu xem danh sách giải đấu và xác định chức năng cần thực hiện.

**Bước 3: Model**

Model truy vấn dữ liệu từ bảng GiaiDau trong cơ sở dữ liệu MySQL.

Câu lệnh SQL minh họa:

```sql
SELECT * FROM GiaiDau;
```

**Bước 4: Controller**

Controller nhận kết quả truy vấn từ Model và chuyển dữ liệu đến View.

**Bước 5: View**

View hiển thị danh sách giải đấu trên giao diện để người quản trị theo dõi.

## 6. Ưu điểm và hạn chế của mô hình MVC

### 6.1. Ưu điểm

- Phân chia rõ ràng giữa dữ liệu, giao diện và xử lý nghiệp vụ.
- Giúp mã nguồn có cấu trúc khoa học, dễ đọc và dễ quản lý.
- Thuận tiện cho việc kiểm tra và sửa lỗi.
- Hỗ trợ nhiều thành viên cùng phát triển các thành phần khác nhau.
- Dễ dàng mở rộng và bổ sung chức năng mới.

### 6.2. Hạn chế

- Cần thời gian để tìm hiểu và tổ chức cấu trúc MVC ban đầu.
- Việc phân chia không hợp lý có thể khiến mã nguồn trở nên phức tạp.
- Đối với các ứng dụng nhỏ, MVC có thể làm tăng số lượng tệp và thành phần cần quản lý.
- Các thành phần Controller, Model và View cần được phối hợp đúng cách để hệ thống hoạt động ổn định.

## 7. So sánh vai trò của Model, View và Controller

| Thành phần      | Vai trò chính        | Ví dụ  |
|---|---|---|
| Model   | Quản lý và xử lý dữ liệu | Truy vấn danh sách giải đấu |
| View    | Hiển thị giao diện | Trang quản lý giải đấu |
| Controller | Điều phối xử lý | Tiếp nhận yêu cầu xem giải đấu |

## 8. Kết luận

MVC là mô hình kiến trúc phần mềm giúp phân chia ứng dụng thành ba thành phần Model, View và Controller. Mỗi thành phần đảm nhận một nhiệm vụ riêng nhưng phối hợp với nhau để tạo nên một hệ thống hoàn chỉnh.

Đối với dự án Quản lý giải thể thao sinh viên, việc áp dụng MVC giúp tổ chức mã nguồn PHP rõ ràng hơn, phân chia chức năng quản lý dữ liệu, giao diện và xử lý yêu cầu. Qua đó, hệ thống thuận tiện hơn trong quá trình phát triển, kiểm thử và bảo trì.