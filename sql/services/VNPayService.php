<?php
/**
 * VNPay Sandbox Service
 * Tài liệu: https://sandbox.vnpayment.vn/
 */
class VNPayService
{
    private $vnp_TmnCode = 'LDTLC32P';
    private $vnp_HashSecret = 'MNJ1078XI2LSQSCDVDO4BGHVGXGO4R9H';
    private $vnp_Url = 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html';
    private $vnp_ReturnUrl;

    public function __construct()
    {
        $this->vnp_ReturnUrl = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . BASE_URL . 'index.php?controller=order&action=vnpayReturn';
    }

    public function createPaymentUrl($orderId, $amount)
    {
        // Đặt timezone Việt Nam (VNPay yêu cầu)
        date_default_timezone_set('Asia/Ho_Chi_Minh');

        // Tạo mã giao dịch unique
        $txnRef = $orderId . '_' . time();

        // Fix IP localhost (::1 → 127.0.0.1)
        $ipAddr = $_SERVER['REMOTE_ADDR'];
        if ($ipAddr == '::1')
            $ipAddr = '127.0.0.1';

        $inputData = [
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $this->vnp_TmnCode,
            "vnp_Amount" => intval(round($amount)) * 100,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $ipAddr,
            "vnp_Locale" => "vn",
            "vnp_OrderInfo" => "Thanh toan don hang BookStore " . $orderId,
            "vnp_OrderType" => "other",
            "vnp_ReturnUrl" => $this->vnp_ReturnUrl,
            "vnp_TxnRef" => $txnRef,
            "vnp_ExpireDate" => date('YmdHis', strtotime('+30 minutes')),
        ];
        ksort($inputData);
        $query = "";
        $hashdata = "";
        $i = 0;
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&';
                $query .= '&';
            }
            $hashdata .= urlencode($key) . "=" . urlencode($value);
            $query .= urlencode($key) . "=" . urlencode($value);
            $i = 1;
        }
        $vnpSecureHash = hash_hmac('sha512', $hashdata, $this->vnp_HashSecret);
        return $this->vnp_Url . "?" . $query . '&vnp_SecureHash=' . $vnpSecureHash;
    }

    public function validateSignature($data)
    {
        $vnp_SecureHash = $data['vnp_SecureHash'] ?? '';
        $inputData = [];
        foreach ($data as $key => $value) {
            if (substr($key, 0, 4) == "vnp_" && $key !== 'vnp_SecureHash') {
                $inputData[$key] = $value;
            }
        }
        ksort($inputData);
        $hashdata = "";
        $i = 0;
        foreach ($inputData as $key => $value) {
            if ($i == 1)
                $hashdata .= '&';
            $hashdata .= urlencode($key) . "=" . urlencode($value);
            $i = 1;
        }
        $checkHash = hash_hmac('sha512', $hashdata, $this->vnp_HashSecret);
        return $checkHash === $vnp_SecureHash;
    }
}
