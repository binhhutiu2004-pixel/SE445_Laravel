@php
use App\Helpers\ValidationHelper;
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>RabbitMQ Log Viewer</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="refresh" content="5"> <!-- tự refresh mỗi 5s -->
    <style>
        table { border-collapse: collapse; width: 100%; margin-bottom: 2rem; }
        th, td { border: 1px solid #000; padding: 6px 10px; vertical-align: top; }
        th { background: #f2f2f2; }
        td.error { color: red; font-weight: bold; }
        body{font-family:system-ui,Segoe UI,Roboto,Arial;margin:20px;background:#f7f7f7;color:#111}
        header{margin-bottom:12px}
        pre{background:#0b0b0b;color:#e6e6e6;padding:12px;border-radius:6px;overflow:auto;max-height:80vh}
        .meta{color:#666;font-size:13px}
        a.button{display:inline-block;padding:6px 10px;background:#1b1b18;color:#fff;border-radius:4px;text-decoration:none}
    </style>
</head>
<body>
    <h2>Sản Phẩm</h2>
<table border="1">
    <tr><th>MaSP</th><th>TenSP - Before</th><th>TenSP - Rule</th><th>TenSP - After</th><th>MoTa - Before</th><th>MoTa - Rule</th><th>MoTa - After</th><th>GiaBan - Before</th><th>GiaBan - Rule</th><th>GiaBan - After</th><th>Hình ảnh</th><th>Hình ảnh - Rule</th></tr>
    @forelse($sanphams ?? [] as $sp)
        @php
            $nameValidation = ValidationHelper::validateName($sp->TenSP_goc ?? '', 3, 100, "Tên SP");
            $ruleTenSP = $nameValidation['message'] ?? '';
            if (($nameValidation['isValid'] ?? false) && (($sp->TenSP_goc ?? '') !== ($sp->TenSP_chuan ?? ''))) $ruleTenSP = "Đã chuyển đổi tên";

            $descValidation = ValidationHelper::validateName($sp->MoTa_goc ?? '', 1, 1000, "Mô tả");
            $ruleMoTa = $descValidation['message'] ?? '';

            $priceValidation = ValidationHelper::validateNumeric($sp->GiaBan ?? 0, 0, 1000000000, "Giá bán");
            $ruleGiaBan = $priceValidation['message'] ?? '';

            $imageValidation = ValidationHelper::validateImage($sp->HinhAnh_goc ?? '');
            $ruleHinhAnh = $imageValidation['message'] ?? '';
        @endphp
        <tr>
            <td>{{ $sp->MaSP ?? '' }}</td>
            <td>{{ $sp->TenSP_goc ?? '' }}</td>
            <td class="{{ $ruleTenSP ? 'error' : '' }}">{{ $ruleTenSP }}</td>
            <td>{{ ($nameValidation['isValid'] ?? false) ? ($sp->TenSP_chuan ?? '') : 'INVALID' }}</td>

            <td>{{ $sp->MoTa_goc ?? '' }}</td>
            <td class="{{ $ruleMoTa ? 'error' : '' }}">{{ $ruleMoTa }}</td>
            <td>{{ ($descValidation['isValid'] ?? false) ? ($sp->MoTa_chuan ?? '') : 'INVALID' }}</td>

            <td>{{ $sp->GiaBan ?? '' }}</td>
            <td class="{{ $ruleGiaBan ? 'error' : '' }}">{{ $ruleGiaBan }}</td>
            <td>{{ ($priceValidation['isValid'] ?? false) ? $sp->GiaBan : 'INVALID' }}</td>

            <td>
                @if(!empty($sp->HinhAnh_goc))
                    <img src="{{ asset($sp->HinhAnh_goc) }}" width="100" alt="img">
                @else
                    Không có ảnh
                @endif
            </td>
            <td class="{{ $ruleHinhAnh ? 'error' : '' }}">{{ $ruleHinhAnh }}</td>
        </tr>
    @empty
        <tr><td colspan="12">Không có dữ liệu</td></tr>
    @endforelse
</table>

<h2>Khách Hàng</h2>
<table border="1">
    <tr><th>MaKH</th><th>TenKH - Before</th><th>TenKH - Rule</th><th>TenKH - After</th><th>Email - Before</th><th>Email - Rule</th><th>Email - After</th><th>SDT - Before</th><th>SDT - Rule</th><th>SDT - After</th></tr>
    @forelse($khachhangs ?? [] as $kh)
        @php
            $nameValidation = ValidationHelper::validateName($kh->TenKH_goc ?? '', 2, 50, "Tên KH");
            $ruleTenKH = $nameValidation['message'] ?? '';
            if (($nameValidation['isValid'] ?? false) && (($kh->TenKH_goc ?? '') !== ($kh->TenKH_chuan ?? ''))) $ruleTenKH = "Đã chuyển đổi tên";

            $emailValidation = ValidationHelper::validateEmail($kh->Email ?? '');
            $ruleEmail = $emailValidation['message'] ?? '';

            $phoneValidation = ValidationHelper::validatePhone($kh->SDT ?? '');
            $ruleSDT = $phoneValidation['message'] ?? '';
        @endphp
        <tr>
            <td>{{ $kh->MaKH ?? '' }}</td>
            <td>{{ $kh->TenKH_goc ?? '' }}</td><td class="{{ $ruleTenKH ? 'error' : '' }}">{{ $ruleTenKH }}</td><td>{{ ($nameValidation['isValid'] ?? false) ? ($kh->TenKH_chuan ?? '') : 'INVALID' }}</td>
            <td>{{ $kh->Email ?? '' }}</td><td class="{{ $ruleEmail ? 'error' : '' }}">{{ $ruleEmail }}</td><td>{{ ($emailValidation['isValid'] ?? false) ? ($kh->Email ?? '') : 'INVALID' }}</td>
            <td>{{ $kh->SDT ?? '' }}</td><td class="{{ $ruleSDT ? 'error' : '' }}">{{ $ruleSDT }}</td><td>{{ ($phoneValidation['isValid'] ?? false) ? ($kh->SDT ?? '') : 'INVALID' }}</td>
        </tr>
    @empty
        <tr><td colspan="10">Không có dữ liệu</td></tr>
    @endforelse
</table>

<h2>Hóa Đơn</h2>
<table border="1">
    <tr><th>MaHD</th><th>NgayLap - Before</th><th>NgayLap - Rule</th><th>NgayLap - After</th><th>TongTien - Before</th><th>TongTien - Rule</th><th>TongTien - After</th></tr>
    @forelse($hoadons ?? [] as $hd)
        @php
            $dateValidation = ValidationHelper::validateDate($hd->NgayLap ?? '', "Ngày lập");
            $ruleNgayLap = $dateValidation['message'] ?? '';

            $priceValidation = ValidationHelper::validateNumeric($hd->TongTien ?? 0, 0, 1000000000, "Tổng tiền");
            $ruleTongTien = $priceValidation['message'] ?? '';
        @endphp
        <tr>
            <td>{{ $hd->MaHD ?? '' }}</td>
            <td>{{ $hd->NgayLap ?? '' }}</td><td class="{{ $ruleNgayLap ? 'error' : '' }}">{{ $ruleNgayLap }}</td><td>{{ ($dateValidation['isValid'] ?? false) ? ($hd->NgayLap ?? '') : 'INVALID' }}</td>
            <td>{{ $hd->TongTien ?? '' }}</td><td class="{{ $ruleTongTien ? 'error' : '' }}">{{ $ruleTongTien }}</td><td>{{ ($priceValidation['isValid'] ?? false) ? $hd->TongTien : 'INVALID' }}</td>
        </tr>
    @empty
        <tr><td colspan="7">Không có dữ liệu</td></tr>
    @endforelse
</table>

<h2>Kho Hàng</h2>
<table border="1">
    <tr><th>MaSP</th><th>SoLuong - Before</th><th>SoLuong - Rule</th><th>SoLuong - After</th></tr>
    @forelse($khohangs ?? [] as $kho)
        @php
            $qtyValidation = ValidationHelper::validateNumeric($kho->SoLuong ?? 0, 0, 100000, "Số lượng", true);
            $ruleSoLuong = $qtyValidation['message'] ?? '';
        @endphp
        <tr>
            <td>{{ $kho->MaSP ?? '' }}</td>
            <td>{{ $kho->SoLuong ?? '' }}</td><td class="{{ $ruleSoLuong ? 'error' : '' }}">{{ $ruleSoLuong }}</td><td>{{ ($qtyValidation['isValid'] ?? false) ? $kho->SoLuong : 'INVALID' }}</td>
        </tr>
    @empty
        <tr><td colspan="4">Không có dữ liệu</td></tr>
    @endforelse
</table>

<h2>Chi Tiết hóa đơn</h2>
<table border="1">
    <tr><th>MaHD-MaSP</th><th>TenSP - Before</th><th>TenSP - Rule</th><th>TenSP - After</th><th>SoLuong - Before</th><th>SoLuong - Rule</th><th>SoLuong - After</th><th>DonGia - Before</th><th>DonGia - Rule</th><th>DonGia - After</th></tr>
    @forelse($chitiethoadons ?? [] as $ct)
        @php
            $nameValidation = ValidationHelper::validateName($ct->TenSP ?? '', 3, 100, "Tên SP");
            $ruleTenSP = $nameValidation['message'] ?? '';

            $qtyValidation = ValidationHelper::validateNumeric($ct->SoLuong ?? 0, 0, 1000, "Số lượng");
            $ruleSoLuong = $qtyValidation['message'] ?? '';

            $priceValidation = ValidationHelper::validateNumeric($ct->DonGia ?? 0, 0, 100000000, "Đơn giá");
            $ruleDonGia = $priceValidation['message'] ?? '';
        @endphp
        <tr>
            <td>{{ $ct->MaHD ?? '' }}-{{ $ct->MaSP ?? '' }}</td>
            <td>{{ $ct->TenSP ?? '' }}</td><td class="{{ $ruleTenSP ? 'error' : '' }}">{{ $ruleTenSP }}</td><td>{{ ($nameValidation['isValid'] ?? false) ? ($ct->TenSP ?? '') : 'INVALID' }}</td>
            <td>{{ $ct->SoLuong ?? '' }}</td><td class="{{ $ruleSoLuong ? 'error' : '' }}">{{ $ruleSoLuong }}</td><td>{{ ($qtyValidation['isValid'] ?? false) ? $ct->SoLuong : 'INVALID' }}</td>
            <td>{{ $ct->DonGia ?? '' }}</td><td class="{{ $ruleDonGia ? 'error' : '' }}">{{ $ruleDonGia }}</td><td>{{ ($priceValidation['isValid'] ?? false) ? $ct->DonGia : 'INVALID' }}</td>
        </tr>
    @empty
        <tr><td colspan="10">Không có dữ liệu</td></tr>
    @endforelse
</table>

<h2>Kho hàng Tổng (CSV)</h2>
<table border="1">
    <tr><th>MaHH</th><th>TenHH - Before</th><th>TenHH - Rule</th><th>TenHH - After</th><th>MaHH - Before</th><th>MaHH - Rule</th><th>MaHH - After</th><th>DonViTinh - Before</th><th>DonViTinh - Rule</th><th>DonViTinh - After</th><th>GiaGoc - Before</th><th>GiaGoc - Rule</th><th>GiaGoc - After</th><th>SoLuongTon - Before</th><th>SoLuongTon - Rule</th><th>SoLuongTon - After</th></tr>
    @forelse($stocks ?? [] as $stock)
        @php
            $tenHH = $stock['TenHH'] ?? '';
            $maHH = $stock['MaHH'] ?? '';
            $donViTinh = $stock['DonViTinh'] ?? '';
            $giaGoc = $stock['GiaGoc'] ?? 0;
            $soLuongTon = $stock['SoLuongTon'] ?? 0;

            $ruleTenHH = ValidationHelper::validateName($tenHH, 3, 100, "Tên HH")['message'] ?? '';
            $ruleMaHH = ValidationHelper::validateCode($maHH, "Mã HH")['message'] ?? '';
            $ruleDVT = ValidationHelper::validateUnit($donViTinh)['message'] ?? '';
            $ruleGiaGoc = ValidationHelper::validateNumeric($giaGoc, 0, 100000000, "Giá gốc")['message'] ?? '';
            $ruleSLTon = ValidationHelper::validateNumeric($soLuongTon, 0, 100000, "Số lượng tồn", true)['message'] ?? '';
        @endphp
        <tr>
            <td>{{ $maHH }}</td>
            <td>{{ $tenHH }}</td><td class="{{ $ruleTenHH ? 'error' : '' }}">{{ $ruleTenHH }}</td><td>{{ $ruleTenHH ? 'INVALID' : $tenHH }}</td>
            <td>{{ $maHH }}</td><td class="{{ $ruleMaHH ? 'error' : '' }}">{{ $ruleMaHH }}</td><td>{{ $ruleMaHH ? 'INVALID' : $maHH }}</td>
            <td>{{ $donViTinh }}</td><td class="{{ $ruleDVT ? 'error' : '' }}">{{ $ruleDVT }}</td><td>{{ $ruleDVT ? 'INVALID' : $donViTinh }}</td>
            <td>{{ $giaGoc }}</td><td class="{{ $ruleGiaGoc ? 'error' : '' }}">{{ $ruleGiaGoc }}</td><td>{{ $ruleGiaGoc ? 'INVALID' : $giaGoc }}</td>
            <td>{{ $soLuongTon }}</td><td class="{{ $ruleSLTon ? 'error' : '' }}">{{ $ruleSLTon }}</td><td>{{ $ruleSLTon ? 'INVALID' : $soLuongTon }}</td>
        </tr>
    @empty
        <tr><td colspan="16">Không có dữ liệu</td></tr>
    @endforelse
</table>

<h2>Nhập Kho(CSV)</h2>
<table border="1">
    <tr><th>id</th><th>MaHH - Before</th><th>MaHH - Rule</th><th>MaHH - After</th><th>MaNCC - Before</th><th>MaNCC - Rule</th><th>MaNCC - After</th><th>SoLuongNhap - Before</th><th>SoLuongNhap - Rule</th><th>SoLuongNhap - After</th><th>NgayNhap - Before</th><th>NgayNhap - Rule</th><th>NgayNhap - After</th></tr>
    @forelse($nhapkhos ?? [] as $nk)
        @php
            $maHH = $nk['MaHH'] ?? '';
            $maNCC = $nk['MaNCC'] ?? '';
            $soLuongNhap = $nk['SoLuongNhap'] ?? 0;
            $ngayNhap = $nk['NgayNhap'] ?? '';

            $ruleMaHH = ValidationHelper::validateCode($maHH, "Mã HH")['message'] ?? '';
            $ruleMaNCC = ValidationHelper::validateCode($maNCC, "Mã NCC")['message'] ?? '';
            $ruleSLNhap = ValidationHelper::validateNumeric($soLuongNhap, 0, 100000, "Số lượng nhập")['message'] ?? '';
            $ruleNgayNhap = ValidationHelper::validateDate($ngayNhap, "Ngày nhập")['message'] ?? '';
        @endphp
        <tr>
            <td>{{ $nk['id'] ?? '' }}</td>
            <td>{{ $maHH }}</td><td class="{{ $ruleMaHH ? 'error' : '' }}">{{ $ruleMaHH }}</td><td>{{ $ruleMaHH ? 'INVALID' : $maHH }}</td>
            <td>{{ $maNCC }}</td><td class="{{ $ruleMaNCC ? 'error' : '' }}">{{ $ruleMaNCC }}</td><td>{{ $ruleMaNCC ? 'INVALID' : $maNCC }}</td>
            <td>{{ $soLuongNhap }}</td><td class="{{ $ruleSLNhap ? 'error' : '' }}">{{ $ruleSLNhap }}</td><td>{{ $ruleSLNhap ? 'INVALID' : $soLuongNhap }}</td>
            <td>{{ $ngayNhap }}</td><td class="{{ $ruleNgayNhap ? 'error' : '' }}">{{ $ruleNgayNhap }}</td><td>{{ $ruleNgayNhap ? 'INVALID' : $ngayNhap }}</td>
        </tr>
    @empty
        <tr><td colspan="12">Không có dữ liệu</td></tr>
    @endforelse
</table>

<h2>Xuất Kho (CSV)</h2>
<table border="1">
    <tr><th>id</th><th>MaHH - Before</th><th>MaHH - Rule</th><th>MaHH - After</th><th>SoLuongXuat - Before</th><th>SoLuongXuat - Rule</th><th>SoLuongXuat - After</th><th>NgayXuat - Before</th><th>NgayXuat - Rule</th><th>NgayXuat - After</th><th>MaCuaHang - Before</th><th>MaCuaHang - Rule</th><th>MaCuaHang - After</th></tr>
    @forelse($xuatkhos ?? [] as $xk)
        @php
            $maHH = $xk['MaHH'] ?? '';
            $soLuongXuat = $xk['SoLuongXuat'] ?? 0;
            $ngayXuat = $xk['NgayXuat'] ?? '';
            $maCuaHang = $xk['MaCuaHang'] ?? '';

            $ruleMaHH = ValidationHelper::validateCode($maHH, "Mã HH")['message'] ?? '';
            $ruleSLXuat = ValidationHelper::validateNumeric($soLuongXuat, 0, 100000, "Số lượng xuất")['message'] ?? '';
            $ruleNgayXuat = ValidationHelper::validateDate($ngayXuat, "Ngày xuất")['message'] ?? '';
            $ruleMaCH = ValidationHelper::validateCode($maCuaHang, "Mã cửa hàng")['message'] ?? '';
        @endphp
        <tr>
            <td>{{ $xk['id'] ?? '' }}</td>
            <td>{{ $maHH }}</td><td class="{{ $ruleMaHH ? 'error' : '' }}">{{ $ruleMaHH }}</td><td>{{ $ruleMaHH ? 'INVALID' : $maHH }}</td>
            <td>{{ $soLuongXuat }}</td><td class="{{ $ruleSLXuat ? 'error' : '' }}">{{ $ruleSLXuat }}</td><td>{{ $ruleSLXuat ? 'INVALID' : $soLuongXuat }}</td>
            <td>{{ $ngayXuat }}</td><td class="{{ $ruleNgayXuat ? 'error' : '' }}">{{ $ruleNgayXuat }}</td><td>{{ $ruleNgayXuat ? 'INVALID' : $ngayXuat }}</td>
            <td>{{ $maCuaHang }}</td><td class="{{ $ruleMaCH ? 'error' : '' }}">{{ $ruleMaCH }}</td><td>{{ $ruleMaCH ? 'INVALID' : $maCuaHang }}</td>
        </tr>
    @empty
        <tr><td colspan="13">Không có dữ liệu</td></tr>
    @endforelse
</table>

    <header>
        <h1>RabbitMQ Log Viewer</h1>
        <div class="meta">File: <code>storage/logs/rabbitmq.log</code>
            @if($modified)
                — last modified: {{ $modified }}
            @endif
        </div>
        <p><a class="button" href="{{ url()->current() }}">Refresh</a></p>
    </header>

    <main>
        <pre>{{ $log }}</pre>
    </main>
</body>
</html>
