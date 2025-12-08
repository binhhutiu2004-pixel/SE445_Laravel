
<?php

namespace App\Helpers;

class ValidationHelper
{
    public static function validateName($name, $min, $max, $fieldName)
    {
        $name = trim($name ?? '');
        if (empty($name)) return ['isValid' => false, 'message' => "$fieldName không được để trống"];
        if (strlen($name) < $min) return ['isValid' => false, 'message' => "$fieldName phải có ít nhất $min ký tự"];
        if (strlen($name) > $max) return ['isValid' => false, 'message' => "$fieldName không được vượt quá $max ký tự"];
        return ['isValid' => true, 'message' => ''];
    }

    public static function validateNumeric($value, $min, $max, $fieldName, $allowZero = false)
    {
        if (!is_numeric($value ?? '')) return ['isValid' => false, 'message' => "$fieldName phải là số"];
        $num = floatval($value);
        if (!$allowZero && $num <= 0) return ['isValid' => false, 'message' => "$fieldName phải > 0"];
        if ($allowZero && $num < 0) return ['isValid' => false, 'message' => "$fieldName không được âm"];
        if ($num > $max) return ['isValid' => false, 'message' => "$fieldName không hợp lý (quá lớn)"];
        return ['isValid' => true, 'message' => ''];
    }

    public static function validateDate($date, $fieldName)
    {
        $date = trim($date ?? '');
        if (empty($date)) return ['isValid' => false, 'message' => "$fieldName không được để trống"];
        $timestamp = strtotime($date);
        if (!$timestamp) return ['isValid' => false, 'message' => "$fieldName không đúng định dạng"];
        if ($timestamp > time()) return ['isValid' => false, 'message' => "$fieldName không được là ngày trong tương lai"];
        return ['isValid' => true, 'message' => ''];
    }

    public static function validateEmail($email)
    {
        $email = trim($email ?? '');
        if (empty($email)) return ['isValid' => false, 'message' => "Email không được để trống"];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return ['isValid' => false, 'message' => "Email không hợp lệ"];
        return ['isValid' => true, 'message' => ''];
    }

    public static function validatePhone($phone)
    {
        $phone = trim($phone ?? '');
        if (empty($phone)) return ['isValid' => false, 'message' => "SĐT không được để trống"];
        $cleanPhone = preg_replace('/[\s-]/', '', $phone);
        if (!preg_match('/^(0|\+84)[3-9][0-9]{8}$/', $cleanPhone)) return ['isValid' => false, 'message' => "SĐT không hợp lệ (phải theo định dạng Việt Nam)"];
        return ['isValid' => true, 'message' => ''];
    }

    public static function validateImage($path)
    {
        $path = trim($path ?? '');
        if (empty($path)) return ['isValid' => false, 'message' => "Thiếu đường dẫn hình ảnh"];
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExtensions)) return ['isValid' => false, 'message' => "Định dạng ảnh không hợp lệ"];
        return ['isValid' => true, 'message' => ''];
    }

    public static function validateCode($code, $fieldName)
    {
        $code = trim($code ?? '');
        if (empty($code)) return ['isValid' => false, 'message' => "$fieldName không được để trống"];
        if (!preg_match('/^[A-Za-z0-9\-_]+$/', $code)) return ['isValid' => false, 'message' => "$fieldName chỉ chứa chữ, số, '-', '_'"];
        return ['isValid' => true, 'message' => ''];
    }

    public static function validateUnit($unit)
    {
        $unit = trim($unit ?? '');
        if (empty($unit)) return ['isValid' => false, 'message' => "Đơn vị tính không được để trống"];
        $validUnits = ['cái', 'chiếc', 'hộp', 'thùng', 'kg', 'g', 'l', 'ml', 'm', 'cm', 'bộ', 'túi', 'chai', 'lon', 'gói'];
        if (!in_array(strtolower($unit), $validUnits)) return ['isValid' => false, 'message' => "Đơn vị tính không hợp lệ"];
        return ['isValid' => true, 'message' => ''];
    }
}
