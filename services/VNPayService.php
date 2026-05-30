<?php
/**
 * VNPay Sandbox Payment Service
 * Tích hợp thanh toán VNPay cho BookStore
 */
class VNPayService {
    private $vnp_TmnCode;
    private $vnp_HashSecret;
    private $vnp_Url;
    private $vnp_ReturnUrl;

    public function __construct() {
        // === THÔNG TIN SANDBOX VNPAY ===
        $this->vnp_TmnCode    = 'xxx';
        $this->vnp_HashSecret = 'xxx';
        $this->vnp_Url        = 'xxx';
        $this->vnp_ReturnUrl  = $this->getBaseUrl() . 'index.php?controller=order&action=vnpayReturn';
    }

    /**
     * Tạo URL thanh toán VNPay
     * @param int $orderId - ID đơn hàng
     * @param float $amount - Số tiền thanh toán (VND)
     * @return string - URL redirect sang VNPay
     */
    public function createPaymentUrl($orderId, $amount) {
        date_default_timezone_set('Asia/Ho_Chi_Minh');

        // Tạo mã giao dịch duy nhất: orderId_timestamp
        $vnp_TxnRef = $orderId . '_' . time();

        $inputData = [
            "vnp_Version"    => "2.1.0",
            "vnp_TmnCode"    => $this->vnp_TmnCode,
            "vnp_Amount"     => intval($amount) * 100, // VNPay yêu cầu nhân 100
            "vnp_Command"    => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode"   => "VND",
            "vnp_IpAddr"     => $this->getClientIp(),
            "vnp_Locale"     => "vn",
            "vnp_OrderInfo"  => "Thanh toan don hang BookStore #" . $orderId,
            "vnp_OrderType"  => "billpayment",
            "vnp_ReturnUrl"  => $this->vnp_ReturnUrl,
            "vnp_TxnRef"     => $vnp_TxnRef,
            "vnp_ExpireDate" => date('YmdHis', strtotime('+30 minutes')),
        ];

        // Sắp xếp theo key (yêu cầu VNPay)
        ksort($inputData);

        // Tạo query string
        $query = "";
        $hashdata = "";
        $i = 0;
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        // Tạo chữ ký HMAC SHA512
        $vnpSecureHash = hash_hmac('sha512', $hashdata, $this->vnp_HashSecret);
        $vnp_Url = $this->vnp_Url . "?" . $query . 'vnp_SecureHash=' . $vnpSecureHash;

        return $vnp_Url;
    }

    /**
     * Xác thực chữ ký từ VNPay trả về
     * @param array $data - $_GET data từ VNPay callback
     * @return bool
     */
    public function validateSignature($data) {
        $vnp_SecureHash = $data['vnp_SecureHash'] ?? '';

        // Loại bỏ các tham số hash ra khỏi dữ liệu
        $inputData = [];
        foreach ($data as $key => $value) {
            if (substr($key, 0, 4) == "vnp_" && $key !== 'vnp_SecureHash' && $key !== 'vnp_SecureHashType') {
                $inputData[$key] = $value;
            }
        }

        // Sắp xếp theo key
        ksort($inputData);

        // Tạo lại hash string
        $hashData = "";
        $i = 0;
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        // So sánh chữ ký
        $secureHash = hash_hmac('sha512', $hashData, $this->vnp_HashSecret);
        return $secureHash === $vnp_SecureHash;
    }

    /**
     * Lấy IP client (xử lý IPv6 localhost)
     */
    private function getClientIp() {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        // Chuyển IPv6 localhost (::1) thành IPv4
        if ($ip === '::1') {
            $ip = '127.0.0.1';
        }
        return $ip;
    }

    /**
     * Tự động detect base URL
     */
    private function getBaseUrl() {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $protocol . '://' . $host . '/bookstore/';
    }
}
