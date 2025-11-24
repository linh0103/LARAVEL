<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeederTinh extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Dữ liệu tĩnh cho bảng loaithuoc
        $loaiThuocData = [
            ['TenLoaiThuoc' => 'Kháng sinh', 'MoTa' => 'Thuốc điều trị nhiễm khuẩn.'],
            ['TenLoaiThuoc' => 'Giảm đau', 'MoTa' => 'Thuốc giảm đau và hạ sốt.'],
            ['TenLoaiThuoc' => 'Tim mạch', 'MoTa' => 'Thuốc điều trị bệnh tim mạch.'],
            ['TenLoaiThuoc' => 'Hô hấp', 'MoTa' => 'Thuốc điều trị bệnh hô hấp.'],
            ['TenLoaiThuoc' => 'Tiêu hóa', 'MoTa' => 'Thuốc hỗ trợ tiêu hóa.']
        ];
        DB::table('loaithuoc')->insert($loaiThuocData);

        // Dữ liệu tĩnh cho bảng thuoc
        $thuocData = [
            [
                'TenThuoc' => 'Amoxicillin 500mg',
                'NgaySX' => '2024-05-01',
                'NhomDuongTinh' => 'Kháng sinh beta-lactam',
                'MoTa' => 'Thuốc điều trị nhiễm khuẩn.',
                'MaLoaiThuoc' => 1 // ID của Kháng sinh
            ],
            [
                'TenThuoc' => 'Paracetamol 250mg',
                'NgaySX' => '2023-11-15',
                'NhomDuongTinh' => 'Giảm đau không opioid',
                'MoTa' => 'Thuốc giảm đau và hạ sốt.',
                'MaLoaiThuoc' => 2 // ID của Giảm đau
            ],
            [
                'TenThuoc' => 'Aspirin 81mg',
                'NgaySX' => '2024-02-20',
                'NhomDuongTinh' => 'NSAID',
                'MoTa' => 'Thuốc chống viêm và đông máu.',
                'MaLoaiThuoc' => 3 // ID của Tim mạch
            ],
            [
                'TenThuoc' => 'Salbutamol 100mg',
                'NgaySX' => '2024-04-10',
                'NhomDuongTinh' => 'Thuốc giãn phế quản',
                'MoTa' => 'Thuốc điều trị hen suyễn.',
                'MaLoaiThuoc' => 4 // ID của Hô hấp
            ],
            [
                'TenThuoc' => 'Omeprazole 20mg',
                'NgaySX' => '2024-03-05',
                'NhomDuongTinh' => 'Ức chế bơm proton',
                'MoTa' => 'Thuốc điều trị loét dạ dày.',
                'MaLoaiThuoc' => 5 // ID của Tiêu hóa
            ]
        ];
        DB::table('thuoc')->insert($thuocData);
    }
}