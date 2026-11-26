# 02. TÌM HIỂU VỀ API

## 1. Khái niệm API

API (Application Programming Interface) là giao diện lập trình ứng dụng, cho phép các phần mềm hoặc thành phần khác nhau giao tiếp và trao đổi dữ liệu với nhau.

API đóng vai trò trung gian giúp một ứng dụng có thể gửi yêu cầu đến ứng dụng hoặc máy chủ khác để lấy dữ liệu, thêm dữ liệu, cập nhật dữ liệu hoặc thực hiện các chức năng được cung cấp.

Ví dụ: Trong hệ thống Quản lý giải thể thao sinh viên, khi người dùng muốn xem danh sách các giải thể thao, giao diện có thể gửi yêu cầu đến API. Máy chủ tiếp nhận yêu cầu, truy vấn cơ sở dữ liệu và trả về danh sách giải đấu dưới dạng JSON.

## 2. Cách thức hoạt động của API

API thường hoạt động theo mô hình Client – Server, gồm các bước cơ bản:

1. **Client gửi yêu cầu:** Người dùng thực hiện một thao tác trên giao diện ứng dụng.
2. **Gửi Request:** Ứng dụng gửi yêu cầu đến địa chỉ API thông qua giao thức HTTP hoặc HTTPS.
3. **Server xử lý:** Máy chủ tiếp nhận yêu cầu, kiểm tra dữ liệu và thực hiện xử lý.
4. **Truy xuất dữ liệu:** Nếu cần thiết, máy chủ truy vấn hoặc cập nhật dữ liệu trong cơ sở dữ liệu.
5. **Trả về Response:** Máy chủ gửi kết quả về cho Client, thường dưới dạng JSON.
6. **Hiển thị kết quả:** Ứng dụng nhận dữ liệu và hiển thị cho người dùng.

## 3. Các thành phần cơ bản của API

### 3.1. Endpoint

Endpoint là địa chỉ cụ thể mà ứng dụng sử dụng để gửi yêu cầu đến API.

Ví dụ:

```text
/api/giaidau
```

Địa chỉ này có thể được sử dụng để truy xuất thông tin về các giải đấu trong hệ thống.

### 3.2. Request

Request là yêu cầu được Client gửi đến Server.

Một Request thường bao gồm:

- URL: Địa chỉ API cần truy cập.
- Method: Phương thức HTTP được sử dụng.
- Headers: Chứa thông tin bổ sung như loại dữ liệu hoặc mã xác thực.
- Body: Chứa dữ liệu gửi lên Server đối với các yêu cầu cần truyền dữ liệu.

### 3.3. Response

Response là phản hồi được Server gửi lại cho Client sau khi xử lý yêu cầu.

Response thường bao gồm:

- Status Code: Mã trạng thái cho biết kết quả xử lý.
- Headers: Thông tin mô tả phản hồi.
- Body: Nội dung dữ liệu được trả về.

Ví dụ về Response dạng JSON:

```json
{
    "status": "success",
    "message": "Lấy danh sách giải đấu thành công",
    "data": [
        {
            "ma_giai": 1,
            "ten_giai": "Giải bóng đá sinh viên 2026",
            "ngay_to_chuc": "2026-12-15"
        }
    ]
}
```

## 4. Các phương thức HTTP thường sử dụng trong API

API thường sử dụng các phương thức HTTP để xác định hành động cần thực hiện đối với dữ liệu.

| Phương thức | Chức năng | Ví dụ trong Quản lý giải thể thao  |
|---|---|---|
| GET       | Lấy dữ liệu         | Xem danh sách giải đấu     |
| POST      | Tạo dữ liệu mới     | Thêm giải đấu              |
| PUT | Cập nhật toàn bộ dữ liệu của tài nguyên | Cập nhật thông tin giải đấu |
| PATCH | Cập nhật một phần dữ liệu | Thay đổi ngày tổ chức    |
| DELETE    | Xóa dữ liệu         | Xóa giải đấu               |

## 5. Các mã trạng thái HTTP thường gặp

Mã trạng thái HTTP cho biết kết quả xử lý yêu cầu của Server.

| Mã trạng thái                 | Ý nghĩa |
|---|---|
| 200 OK            | Yêu cầu được xử lý thành công |
| 201 Created       | Tạo dữ liệu thành công |
| 400 Bad Request   | Yêu cầu không hợp lệ |
| 401 Unauthorized  | Chưa xác thực hoặc xác thực không hợp lệ |
| 403 Forbidden     | Không có quyền truy cập |
| 404 Not Found     | Không tìm thấy tài nguyên |
| 500 Internal Server Error | Máy chủ gặp lỗi khi xử lý |

## 6. Minh họa API trong hệ thống SportsHub

Trong hệ thống Quản lý giải thể thao sinh viên, API có thể được sử dụng để hỗ trợ các chức năng quản lý giải đấu.

Ví dụ, xây dựng API lấy danh sách giải đấu:

**Bước 1: Client gửi yêu cầu**

```http
GET /api/giaidau
```

**Bước 2: Server xử lý yêu cầu**

Máy chủ PHP tiếp nhận yêu cầu, kết nối đến cơ sở dữ liệu MySQL và thực hiện câu lệnh truy vấn:

```sql
SELECT * FROM GiaiDau;
```

**Bước 3: Server trả về kết quả**

Dữ liệu được chuyển thành JSON và gửi về cho Client.

```json
{
    "status": "success",
    "data": [
        {
            "ma_giai": 1,
            "ten_giai": "Giải bóng đá sinh viên 2026"
        },
        {
            "ma_giai": 2,
            "ten_giai": "Giải cầu lông sinh viên 2026"
        }
    ]
}
```

**Bước 4: Client hiển thị dữ liệu**

Ứng dụng nhận kết quả từ API và hiển thị danh sách giải đấu trên giao diện để người dùng theo dõi.

## 7. Ưu điểm và hạn chế của API

### 7.1. Ưu điểm

- Giúp các ứng dụng và hệ thống có thể giao tiếp, trao đổi dữ liệu với nhau.
- Hỗ trợ chia sẻ dữ liệu giữa nhiều nền tảng khác nhau.
- Giúp phân chia chức năng giữa giao diện và máy chủ.
- Có thể tái sử dụng các chức năng đã xây dựng.
- Thuận tiện cho việc mở rộng và phát triển hệ thống.

### 7.2. Hạn chế

- Cần có kết nối mạng đối với các API hoạt động qua Internet.
- Có thể phát sinh lỗi khi Server không phản hồi hoặc dữ liệu truyền không hợp lệ.
- Cần chú ý đến vấn đề bảo mật và xác thực người dùng.
- Việc thiết kế và quản lý API cần tuân theo quy tắc thống nhất để tránh khó khăn khi bảo trì.

## 8. Kết luận

API là thành phần quan trọng trong phát triển phần mềm hiện đại, giúp các ứng dụng có thể giao tiếp và trao đổi dữ liệu thông qua những quy tắc nhất định.

Trong dự án Quản lý giải thể thao sinh viên, API có thể được sử dụng để kết nối giao diện người dùng với máy chủ PHP và cơ sở dữ liệu MySQL. Qua đó, hệ thống có thể cung cấp dữ liệu giải đấu, hỗ trợ các thao tác quản lý và tạo điều kiện để mở rộng ứng dụng trong tương lai.