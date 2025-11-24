% Tạo một mảng các giá trị x từ 0 đến 2*pi
x = 0:pi/100:2*pi;

% Tính giá trị y dựa trên hàm sin
y = sin(x);

% Vẽ đồ thị
plot(x, y);

% Đặt tiêu đề cho đồ thị
title('Đồ thị hàm Sin(x)');
xlabel('Trục x');
ylabel('Trục y');
grid on;