# Cài đặt các thư viện cần thiết:
# pip install requests gspread pandas

import requests
import gspread
import pandas as pd
from datetime import datetime

# ====================================================================
# CẤU HÌNH
# ====================================================================

# 1. MARKETSTACK CONFIG
API_KEY = "974b1e7d8a5783ef9a38fcc8e2cd65d4"  # Khóa API của bạn
STOCK_SYMBOL = "AAPL"  # Mã cổ phiếu muốn theo dõi
MARKETSTACK_URL = "http://api.marketstack.com/v1/eod"

# 2. GOOGLE SHEETS CONFIG
# Đảm bảo file credentials.json nằm cùng thư mục với file Python này
SERVICE_ACCOUNT_FILE = 'credentials.json' 
# Tên của file Google Sheet (Ví dụ: "Stock Dashboard Project")
SPREADSHEET_NAME = "My Stock Data Dashboard"
# Tên sheet sẽ ghi dữ liệu vào
SHEET_NAME = "StockData_Python" 

# ====================================================================
# BƯỚC 1: GỌI MARKETSTACK API
# ====================================================================
def fetch_stock_data(symbol, api_key):
    """Lấy dữ liệu giá cổ phiếu lịch sử từ Marketstack API."""
    params = {
        'access_key': api_key,
        'symbols': symbol,
        'limit': 100, # Lấy 100 bản ghi gần nhất
    }
    
    try:
        response = requests.get(MARKETSTACK_URL, params=params)
        response.raise_for_status() # Báo lỗi nếu status code là 4xx hoặc 5xx
        data = response.json()
        
        if 'data' in data and data['data']:
            print(f"Đã nhận được {len(data['data'])} bản ghi cho {symbol}.")
            return data['data']
        else:
            print(f"LỖI API Marketstack: Không tìm thấy dữ liệu hoặc cấu trúc không hợp lệ.")
            print(data.get('error'))
            return None
            
    except requests.exceptions.RequestException as e:
        print(f"LỖI KẾT NỐI API Marketstack: {e}")
        return None

# ====================================================================
# BƯỚC 3: GHI DỮ LIỆU VÀO GOOGLE SHEETS
# ====================================================================
def write_to_google_sheet(data_list, spreadsheet_name, sheet_name, creds_file):
    """Sử dụng gspread để ghi dữ liệu đã chuẩn hóa vào Google Sheets."""
    
    if not data_list:
        print("Không có dữ liệu để ghi vào Google Sheet.")
        return

    try:
        # Xác thực với Google bằng Service Account
        gc = gspread.service_account(filename=creds_file)
        
        # Mở Spreadsheet
        try:
            sh = gc.open(spreadsheet_name)
        except gspread.SpreadsheetNotFound:
            print(f"LỖI: Không tìm thấy Google Sheet có tên '{spreadsheet_name}'. Vui lòng kiểm tra lại tên hoặc tạo Sheet mới.")
            return

        # Tạo hoặc chọn Sheet/Worksheet
        try:
            worksheet = sh.worksheet(sheet_name)
        except gspread.WorksheetNotFound:
            worksheet = sh.add_worksheet(title=sheet_name, rows=1, cols=len(data_list[0]))
            print(f"Đã tạo Sheet mới có tên: {sheet_name}")

        # Chuẩn bị dữ liệu cho DataFrame
        df = pd.DataFrame(data_list)
        
        # Chỉ lấy các cột cần thiết và đổi tên cột date
        df = df[['date', 'symbol', 'open', 'high', 'low', 'close', 'volume']]
        df = df.rename(columns={'date': 'Date', 'symbol': 'Symbol', 'open': 'Open', 
                                'high': 'High', 'low': 'Low', 'close': 'Close', 'volume': 'Volume'})

        # Chuyển đổi DataFrame sang list of lists (bao gồm cả headers)
        values_to_upload = [df.columns.values.tolist()] + df.values.tolist()

        # Ghi dữ liệu vào Sheet
        worksheet.clear() # Xóa nội dung cũ
        worksheet.update(values_to_upload, 'A1') # Bắt đầu ghi từ A1
        
        # Định dạng cột Date (nếu cần)
        # Gspread không hỗ trợ định dạng ngày tháng dễ dàng, 
        # việc này nên làm thủ công trong Google Sheets sau khi ghi.

        print(f"ĐÃ HOÀN TẤT! Đã ghi {len(df)} dòng vào Sheet '{sheet_name}' trong Spreadsheet '{spreadsheet_name}'.")

    except Exception as e:
        print(f"LỖI Ghi vào Google Sheets: {e}")


# ====================================================================
# HÀM CHÍNH
# ====================================================================
if __name__ == "__main__":
    
    # 1. Lấy dữ liệu
    stock_data_raw = fetch_stock_data(STOCK_SYMBOL, API_KEY)
    
    if stock_data_raw:
        # 2. Ghi dữ liệu vào Google Sheets
        write_to_google_sheet(
            stock_data_raw, 
            SPREADSHEET_NAME, 
            SHEET_NAME, 
            SERVICE_ACCOUNT_FILE
        )
