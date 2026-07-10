const express = require('express')
const cors = require('cors')
const app = express()
const port = 3000

const { VNPay, ignoreLogger, ProductCode, VnpLocale, dateFormat } = require('vnpay');

// Enable CORS for web requests
app.use(cors({ origin: '*', methods: ['GET', 'POST', 'OPTIONS'], allowedHeaders: ['Content-Type'] }))
app.options('*', cors());
app.use(express.json())

// Lưu trữ thông tin order tạm thời (trong thực tế nên dùng database)
const pendingOrders = new Map();

async function buildPaymentUrl(opts = {}) {
    const vnpay = new VNPay({
        tmnCode: process.env.VNPAY_TMN_CODE || 'C8A8OQSJ',
        secureSecret: process.env.VNPAY_HASH_SECRET || 'AAUNWC7FG4HD46C3H0NHL41KD3IICNCA',
        vnpayHost: process.env.VNPAY_URL || 'https://sandbox.vnpayment.vn',
        testMode: true,
        hashAlgorithm: 'SHA512',
        loggerFn: ignoreLogger,
    });

    const amount = Number(opts.amount) || 1;
    const txnRef = String(opts.txnRef ?? Date.now());
    const orderInfo = String(opts.orderInfo ?? `Thanh toan don hang ${txnRef}`);
    const ip = String(opts.ip ?? '127.0.0.1');
    const returnUrl = String(opts.returnUrl ?? 'http://localhost:3000/api/check-payment-vnpay');

    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);

    console.log(`Building VNPay URL with amount: ${amount}, txnRef: ${txnRef}`);

    const vnpayResponse = vnpay.buildPaymentUrl({
        // VNPay expects amount in VND x 100
        vnp_Amount: Math.max(1, Math.round(Number(amount))) * 100,
        vnp_IpAddr: ip,
        vnp_TxnRef: txnRef,
        vnp_OrderInfo: orderInfo,
        vnp_OrderType: ProductCode.Other,
        vnp_ReturnUrl: returnUrl,
        vnp_Locale: VnpLocale.VN,
        vnp_CreateDate: dateFormat(new Date()),
        vnp_ExpireDate: dateFormat(tomorrow),
    });
    return vnpayResponse;
}

app.post('/api/create-qr', async(req, res) => {
    try {
        const clientIpRaw = req.headers['x-forwarded-for'] || req.socket.remoteAddress || '127.0.0.1';
        const clientIp = String(clientIpRaw).includes('::1') ? '127.0.0.1' : String(clientIpRaw).split(',')[0].trim();
        const { amount, txnRef, orderInfo, returnUrl, email, cartId } = req.body || {};
        
        console.log(`POST /api/create-qr - email: ${email}, cartId: ${cartId}, amount: ${amount}`);
        
        // Lưu thông tin order để callback sử dụng
        if (email && cartId) {
            pendingOrders.set(txnRef, { email, cartId, paymentMethod: 'vnpay' });
            console.log(`Saved pending order: ${txnRef} -> ${email}, ${cartId}`);
        }
        
        const url = await buildPaymentUrl({ amount, txnRef, orderInfo, returnUrl, ip: clientIp });
        res.set('Access-Control-Allow-Origin', '*');
        return res.status(200).send(url);
    } catch (error) {
        console.error('Error in POST /api/create-qr:', error);
        res.status(500).send('Internal server error');
    }
});

// Simple GET to avoid preflight on web
app.get('/api/create-qr', async (req, res) => {
    try {
        const { amount, txnRef, orderInfo, returnUrl, email, cartId } = req.query || {};
        const clientIpRaw = req.headers['x-forwarded-for'] || req.socket.remoteAddress || '127.0.0.1';
        const clientIp = String(clientIpRaw).includes('::1') ? '127.0.0.1' : String(clientIpRaw).split(',')[0].trim();
        
        console.log(`GET /api/create-qr - email: ${email}, cartId: ${cartId}, amount: ${amount}`);
        
        // Lưu thông tin order để callback sử dụng
        if (email && cartId) {
            pendingOrders.set(txnRef, { email, cartId, paymentMethod: 'vnpay' });
            console.log(`Saved pending order: ${txnRef} -> ${email}, ${cartId}`);
        }
        
        const url = await buildPaymentUrl({ amount, txnRef, orderInfo, returnUrl, ip: clientIp });
        res.set('Access-Control-Allow-Origin', '*');
        return res.status(200).send(url);
    } catch (error) {
        console.error('Error in GET /api/create-qr:', error);
        res.status(500).send('Internal server error');
    }
});

app.get('/api/check-payment-vnpay', async (req, res) => {
    try {
        console.log('=== VNPAY CALLBACK RECEIVED ===');
        console.log('Payment check endpoint reached:', req.query);
        console.log('All query parameters:', Object.keys(req.query));
        console.log('Response Code:', req.query.vnp_ResponseCode);
        console.log('Transaction Status:', req.query.vnp_TransactionStatus);
        console.log('Amount:', req.query.vnp_Amount);
        console.log('Order Info:', req.query.vnp_OrderInfo);
        console.log('Transaction Ref:', req.query.vnp_TxnRef);
        
        // Lấy thông tin từ VNPay callback
        const { 
            vnp_Amount, 
            vnp_BankCode, 
            vnp_BankTranNo, 
            vnp_CardType, 
            vnp_OrderInfo, 
            vnp_ResponseCode,
            vnp_TxnRef,
            vnp_TransactionNo,
            vnp_TransactionStatus
        } = req.query;
        
        // Kiểm tra trạng thái thanh toán
        if (vnp_ResponseCode === '00' && vnp_TransactionStatus === '00') {
            console.log('Payment successful!');
            console.log('Amount:', vnp_Amount, 'VND');
            console.log('Order Info:', vnp_OrderInfo);
            console.log('Transaction Ref:', vnp_TxnRef);
            
            // Lấy thông tin order đã lưu
            const orderInfo = pendingOrders.get(vnp_TxnRef);
            if (!orderInfo) {
                console.log('No pending order found for:', vnp_TxnRef);
                const errorUrl = 'http://localhost:8000/orders?payment=error&reason=no_order_info';
                return res.redirect(errorUrl);
            }
            
            const { email, cartId, paymentMethod } = orderInfo;
            console.log('Payment successful for:', { email, cartId, paymentMethod });
            
            // Xóa thông tin order tạm thời
            pendingOrders.delete(vnp_TxnRef);
            
            // Redirect về trang orders với thông báo thành công
            const successUrl = 'http://localhost:8000/orders?payment=success&amount=' + (vnp_Amount / 100);
            res.redirect(successUrl);
            
        } else {
            console.log('Payment failed or pending');
            console.log('Response Code:', vnp_ResponseCode);
            console.log('Transaction Status:', vnp_TransactionStatus);
            
            // Redirect về trang orders với thông báo thất bại
            const failUrl = 'http://localhost:8000/orders?payment=failed&reason=' + (vnp_ResponseCode || 'unknown');
            res.redirect(failUrl);
        }
    } catch (error) {
        console.error('Error processing payment callback:', error);
        res.redirect('http://localhost:8000/orders?payment=error');
    }
});

app.listen(port, () => {
    console.log(`VNPay service listening on port ${port}`);
});
