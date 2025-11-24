<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\LoaiThuoc;
use App\Models\Thuoc;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Tạo 5 loại thuốc bằng cách sử dụng DB::table
        $loaiThuocData = [
            ['TenLoaiThuoc' => 'Kháng sinh', 'MoTa' => 'Thuốc điều trị nhiễm khuẩn.'],
            ['TenLoaiThuoc' => 'Giảm đau', 'MoTa' => 'Thuốc giảm đau và hạ sốt.'],
            ['TenLoaiThuoc' => 'Tim mạch', 'MoTa' => 'Thuốc điều trị bệnh tim mạch.'],
            ['TenLoaiThuoc' => 'Hô hấp', 'MoTa' => 'Thuốc điều trị bệnh hô hấp.'],
            ['TenLoaiThuoc' => 'Tiêu hóa', 'MoTa' => 'Thuốc hỗ trợ tiêu hóa.']
        ];
        
        DB::table('loaithuoc')->insert($loaiThuocData);

        // 2. Tạo 10 thuốc ngẫu nhiên
        $tenThuoc = ['Amoxicillin', 'Paracetamol', 'Aspirin', 'Salbutamol', 'Omeprazole'];
        $nhomDuongTinh = ['Kháng sinh beta-lactam', 'Giảm đau không opioid', 'NSAID', 'Thuốc giãn phế quản', 'Ức chế bơm proton'];
        $moTaThuoc = [
            'Thuốc điều trị nhiễm khuẩn.',
            'Thuốc giảm đau và hạ sốt.',
            'Thuốc chống viêm và đông máu.',
            'Thuốc điều trị hen suyễn.',
            'Thuốc điều trị loét dạ dày.'
        ];
        
        // Lấy danh sách ID của LoaiThuoc đã tạo
        $loaiThuocIds = DB::table('loaithuoc')->pluck('MaLoaiThuoc')->toArray();
        
        for ($i = 0; $i < 10; $i++) {
            Thuoc::create([
                'TenThuoc' => $tenThuoc[array_rand($tenThuoc)],
                'NgaySX' => now()->subDays(rand(1, 730))->toDateString(),
                'NhomDuongTinh' => $nhomDuongTinh[array_rand($nhomDuongTinh)],
                'MoTa' => $moTaThuoc[array_rand($moTaThuoc)],
                'MaLoaiThuoc' => $loaiThuocIds[array_rand($loaiThuocIds)],
            ]);
        }
    }
}