 1. Hoàng Kinh Thư, Lò Trung Thực: làm nhiệm vụ 3 và 4
 2. Tòng Văn Học, Ông Xai Po Tho : làm nhiệm vụ 1 và 2
 # Nhiệm vụ 1:
## 1.điều kiện :Với ví dụ A, thử điểm 5, 6.5 và 8; giải thích vì sao 6.5 và 8 thuộc các nhánh tương ứng.Với ví dụ B, thử trạng thái 1, 2 và 9; giải thích vai trò của default và điều gì xảy ra nếu bỏ break sau case 2. Khôi phục mã sau khi thử.

 VD a:
 Điểm 5: cần cố gắng
 Điểm 6.5: khá Vì trong code nếu điểm >= 8 mới là giỏi , nên 6.5 thuộc khoảng từ 6.5->8 nên  không được giỏi.
 Điểm 8: giỏi vì điểm đạt điều kiện từ 8 trở lên.

 VD b:
Trạng thái 1: mới tạo
trạng thái 2: Đang xử lý
Trạng thái 9: không xác định

Vai trò của default: dùng để xử lý trường hợp không khớp với bất kì case nào trong câu lệnh switch. Nếu bỏ break sau case 2 chường trình vẫn tiếp tục chạy  các câu lệnh nhưng kết quả sẽ là không xác định.

## 2.Vòng lặp:Với ví dụ C, dự đoán dãy in ra, số lần lặp và giá trị $i sau vòng lặp; so sánh <= 5 với < 5. Với ví dụ D, dự đoán dãy in ra, số lần lặp và giá trị $n sau vòng lặp; giải thích vì sao đổi phép trừ thành phép cộng làm vòng lặp không dừng. Không bắt buộc chạy phiên bản không dừng.

VD c:
Dãy in ra: 10 10 10 10 10 
Số lần lặp: 5
Giá trị $i sau vòng lặp: 6
So sánh hai điều kiện:
 $i <= 5: Vòng lặp chạy 5 lần, từ 1 đến 5.
 $i < 5: Vòng lặp chạy 4 lần, từ 1 đến 4.

VD d:
Dãy in ra: 10 7 4 1
Số lần lặp: 4
Giá trị $n sau vòng lặp: -2
Giải thích: Phép trừ giúp $n giảm dần để đạt điều kiện dừng, còn phép cộng khiến $n tăng mãi nên tạo ra vòng lặp vô hạn. 

# Nhiệm vụ 2:
Cả 2 chương trình đều cho kết quả:
Giá trị 1: Mới tạo
Giá trị 2: Đang xử lý 
Giá trị 9: Không xác định

Giải thích: break dùng để kết thúc câu lệnh switch ngay sau khi thực hiện xong nhánh case phù hợp. Nhờ đó, chương trình không tiếp tục chạy sang các nhánh bên dưới.

# Nhiệm vụ 3:
3.2
Giá trị khởi tạo:$i=1
Điều kiện tiếp tục $i  <=$soluong
Bước tăng $i++
Dừng khi $i>$soluong
3.3
Cả 2 khi cho $soluong=0 thì đều không in
Cả 2 khi cho $soluong=1 đều in ra công việc 1
Cả 2 khi cho $soluong=5 đều in ra công việc 1, công việc 2,...,công việc 5

