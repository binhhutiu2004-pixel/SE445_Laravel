<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    private function convertNameToVietnamese($name)
    {
        if (empty($name)) {
            return $name;
        }

        $dictionary = [
            "nguyen"=>"Nguyễn", "tran"=>"Trần", "le"=>"Lê", "pham"=>"Phạm",
            "hoang"=>"Hoàng", "huynh"=>"Huỳnh", "phan"=>"Phan", "vu"=>"Vũ",
            "vo"=>"Võ", "dang"=>"Đặng", "bui"=>"Bùi", "do"=>"Đỗ", "ho"=>"Hồ",
            "duong"=>"Dương", "ly"=>"Lý", "van"=>"Văn", "thi"=>"Thị",
            "thanh"=>"Thành", "tuan"=>"Tuấn", "anh"=>"Ánh", "hung"=>"Hùng",
            "khanh"=>"Khánh","t"=>"Thị","v"=>"Văn","ngyuen"=>"Nguyễn"
        ];

        $parts = preg_split('/\s+/', strtolower(trim($name)));
        $result = [];

        foreach ($parts as $part) {
            $key = strtolower($part);
            if (isset($dictionary[$key])) {
                $result[] = $dictionary[$key];
            } else {
                $result[] = ucfirst(strtolower($part));
            }
        }

        return implode(" ", $result);
    }

    private function readCsv(string $filePath): array
    {
        $data = [];

        // Check if file exists and is readable
        if (!file_exists($filePath) || !is_readable($filePath)) {
            Log::warning("CSV file not found or not readable: " . $filePath);
            return $data;
        }

        try {
            if (($handle = fopen($filePath, 'r')) !== false) {
                $header = fgetcsv($handle, 1000, ',');

                // Skip if header is empty
                if ($header === false) {
                    fclose($handle);
                    Log::warning("CSV file has no valid header: " . $filePath);
                    return $data;
                }

                while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                    if ($header && count($row) === count($header)) {
                        $data[] = array_combine($header, $row);
                    }
                }
                fclose($handle);
            }
        } catch (\Exception $e) {
            Log::error("Error reading CSV file: " . $filePath . " Error: " . $e->getMessage());
        }

        return $data;
    }

    public function index()
    {
        try {
            // --- Lấy và xử lý dữ liệu từ bảng SanPham ---
            $sanphams = DB::connection('mysql')->table('sanpham')->get()->map(function($item) {
                $item->TenSP_goc = $item->TenSP ?? '';
                $item->TenSP_chuan = $this->convertNameToVietnamese($item->TenSP_goc);

                $item->MoTa_goc = $item->MoTa ?? '';
                $item->MoTa_chuan = $item->MoTa_goc;

                $item->HinhAnh_goc = $item->HinhAnh ?? '';
                $item->HinhAnh_chuan = $item->HinhAnh_goc;
                return $item;
            });

            // --- Lấy và xử lý dữ liệu từ bảng KhachHang ---
            $khachhangs = DB::connection('mysql')->table('khachhang')->get()->map(function($item) {
                $item->TenKH_goc = $item->TenKH ?? '';
                $item->TenKH_chuan = !empty($item->TenKH_goc)
                    ? $this->convertNameToVietnamese($item->TenKH_goc)
                    : null;
                return $item;
            });

            // --- Lấy dữ liệu từ các bảng khác ---
            $hoadons = DB::connection('mysql')->table('hoadon')->get();
            $khohangs = DB::connection('mysql')->table('khohang')->get();

            $chitiethoadons = DB::connection('mysql')->table('chitiethoadon')->get()->map(function($item) {
                $item->TenSP_goc = $item->TenSP ?? '';
                $item->TenSP_chuan = !empty($item->TenSP_goc)
                    ? $this->convertNameToVietnamese($item->TenSP_goc)
                    : null;
                return $item;
            });

            // --- Đọc dữ liệu từ các file CSV ---
            $stocks = $this->readCsv(base_path('data/khotong.csv'));
            $nhapkhos = $this->readCsv(base_path('data/nhapkho.csv'));
            $xuatkhos = $this->readCsv(base_path('data/xuatkho.csv'));

            return view('product.index', compact(
                'sanphams',
                'khachhangs',
                'hoadons',
                'khohangs',
                'chitiethoadons',
                'stocks',
                'nhapkhos',
                'xuatkhos'
            ));

        } catch (\Exception $e) {
            Log::error("Error in ProductController@index: " . $e->getMessage());

            // Return a view with error message or redirect with error
            return view('product.index')->with('error', 'Đã xảy ra lỗi khi tải dữ liệu: ' . $e->getMessage());
        }
    }
}
