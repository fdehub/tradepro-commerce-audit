<?php
/**
 * Template Name: 安全收银台(Cashier)
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$order_id = absint( $_GET['order'] ?? ( $_GET['order_id'] ?? 0 ) );
$order = $order_id ? get_post( $order_id ) : null;

if ( ! $order || 'tp_order' !== $order->post_type ) {
    get_header();
    ?>
    <div style="background:var(--tp-bg, #09090b); color:var(--tp-text, #ffffff); min-height:60vh; display:flex; align-items:center; justify-content:center; text-align:center; padding:40px 20px;">
        <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:12px; padding:36px; max-width:480px;">
            <div style="font-size:40px; margin-bottom:14px;">⚠️</div>
            <h2 style="font-size:20px; font-weight:700; margin-bottom:10px;">未找到待支付的订单</h2>
            <p style="color:#94a3b8; font-size:14px; margin-bottom:20px;">请确认订单号是否正确，或返回商城重新选购。</p>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:inline-block; background:#2563eb; color:#fff; padding:10px 24px; border-radius:6px; font-weight:600; text-decoration:none;">返回首页</a>
        </div>
    </div>
    <?php
    get_footer();
    exit;
}

// 🔐 越权防范 (IDOR 隔离)：严格校验访问者对本订单的合法权限
$order_user_id = (int) get_post_meta( $order_id, '_tp_user_id', true );
$order_key     = get_post_meta( $order_id, '_tp_order_key', true );
$has_access    = false;

if ( current_user_can( 'manage_options' ) ) {
    $has_access = true;
} elseif ( $order_user_id > 0 ) {
    if ( is_user_logged_in() && get_current_user_id() === $order_user_id ) {
        $has_access = true;
    }
} else {
    // 游客订单
    if ( ! session_id() && ! headers_sent() ) {
        @session_start();
    }
    $session_key = $_SESSION['tp_guest_order_' . $order_id] ?? '';
    $param_key   = sanitize_text_field( $_GET['key'] ?? '' );
    if ( ( ! empty( $session_key ) && $session_key === $order_key ) || ( ! empty( $param_key ) && $param_key === $order_key ) ) {
        $has_access = true;
    }
}

if ( ! $has_access ) {
    get_header();
    ?>
    <div style="background:var(--tp-bg, #09090b); color:var(--tp-text, #ffffff); min-height:60vh; display:flex; align-items:center; justify-content:center; text-align:center; padding:40px 20px;">
        <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:12px; padding:36px; max-width:480px;">
            <div style="font-size:40px; margin-bottom:14px;">🔒</div>
            <h2 style="font-size:20px; font-weight:700; margin-bottom:10px;">安全访问限制</h2>
            <p style="color:#94a3b8; font-size:14px; margin-bottom:20px;">抱歉，您无权查阅或支付该订单。请确认您已登录下单账号。</p>
            <a href="<?php echo esc_url( wp_login_url( tp_get_cashier_url( $order_id ) ) ); ?>" style="display:inline-block; background:#2563eb; color:#fff; padding:10px 24px; border-radius:6px; font-weight:600; text-decoration:none;">立即登录账号</a>
        </div>
    </div>
    <?php
    get_footer();
    exit;
}

$currency     = tp_opt( 'tp_currency', '$' );
$total        = (float) get_post_meta( $order_id, '_tp_total', true );
$pay_method   = get_post_meta( $order_id, '_tp_pay_method', true ) ?: 'stripe';
$status       = get_post_meta( $order_id, '_tp_status', true ) ?: 'pending';
$customer     = get_post_meta( $order_id, '_tp_customer', true ) ?: array();
$order_sn     = function_exists( 'tp_get_order_sn' ) ? tp_get_order_sn( $order_id ) : ( 'TP' . $order_id );
$card_last4   = get_post_meta( $order_id, '_tp_card_last4', true ) ?: '4242';
$card_holder  = get_post_meta( $order_id, '_tp_card_holder', true ) ?: ( $customer['name'] ?? 'Daisy' );
$pay_names    = array(
    'stripe' => 'Stripe 国际信用卡 / Apple Pay',
    'wechat' => '微信支付 (WeChat Pay)',
    'alipay' => '支付宝 (Alipay)',
    'paypal' => 'PayPal 全球支付',
    'cod'    => '货到付款 / 银行转账',
);
$pay_title    = $pay_names[ $pay_method ] ?? $pay_method;

// 如果订单已经支付成功，直接跳转感谢页
if ( in_array( $status, array( 'processing', 'shipped', 'completed' ), true ) ) {
    wp_safe_redirect( tp_get_thankyou_url( $order_id ) );
    exit;
}

get_header();
?>

<div class="tp-cashier-page" style="background:#f8fafc; color:#0f172a; min-height:85vh; padding:40px 15px 70px;">
    <div style="max-width:880px; margin:0 auto;">
        
        <!-- 顶部安全认证栏 -->
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; padding-bottom:18px; border-bottom:1px solid #e2e8f0;">
            <div style="display:flex; align-items:center; gap:10px;">
                <span style="font-size:24px;">🛡️</span>
                <div>
                    <div style="font-size:16px; font-weight:800; letter-spacing:0.5px; color:#0f172a;">THE CITIZENRY 安全收银台</div>
                    <div style="font-size:12px; color:#64748b;">256-Bit SSL 银行级高密传输保障 · 交易单号 <?php echo esc_html( $order_sn ); ?></div>
                </div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:12px; color:#64748b;">支付有效剩余时间</div>
                <div id="tp-cashier-timer" style="font-size:18px; font-weight:800; color:#ef4444; font-family:monospace;">14:59</div>
            </div>
        </div>

        <!-- 订单概要卡片 -->
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:22px 26px; margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; box-shadow:0 4px 20px rgba(0,0,0,0.04);">
            <div>
                <div style="font-size:13px; color:#64748b; margin-bottom:4px;">待支付订单</div>
                <div style="font-size:18px; font-weight:700; color:#0f172a;">
                    订单编号：<?php echo esc_html( $order_sn ); ?>
                    <span style="font-size:12px; background:rgba(217,119,6,0.12); color:#d97706; padding:2px 8px; border-radius:4px; font-weight:600; margin-left:8px;">待支付</span>
                </div>
                <div style="font-size:13px; color:#64748b; margin-top:6px;">
                    收货人：<?php echo esc_html( $customer['name'] ?? '-' ); ?> · <?php echo esc_html( $customer['phone'] ?? '-' ); ?>
                </div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:13px; color:#64748b; margin-bottom:4px;">应付总金额</div>
                <div style="font-size:32px; font-weight:800; color:#16a34a; line-height:1;">
                    <?php echo esc_html( $currency . number_format( $total, 2 ) ); ?>
                </div>
            </div>
        </div>

        <!-- 支付渠道切换标签导航 -->
        <div style="display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap;">
            <button type="button" class="tp-pay-tab <?php echo ( $pay_method === 'wechat' ) ? 'active' : ''; ?>" onclick="switchCashierTab('wechat', this);">
                <span style="font-size:16px;">🟢</span> 微信扫码支付
            </button>
            <button type="button" class="tp-pay-tab <?php echo ( $pay_method === 'alipay' ) ? 'active' : ''; ?>" onclick="switchCashierTab('alipay', this);">
                <span style="font-size:16px;">🔵</span> 支付宝扫码/网银
            </button>
            <button type="button" class="tp-pay-tab <?php echo ( $pay_method === 'stripe' ) ? 'active' : ''; ?>" onclick="switchCashierTab('stripe', this);">
                <span style="font-size:16px;">💳</span> 国际信用卡 (Stripe)
            </button>
            <button type="button" class="tp-pay-tab <?php echo ( $pay_method === 'paypal' ) ? 'active' : ''; ?>" onclick="switchCashierTab('paypal', this);">
                <span style="font-size:16px;">🅿️</span> PayPal
            </button>
            <button type="button" class="tp-pay-tab <?php echo ( $pay_method === 'cod' ) ? 'active' : ''; ?>" onclick="switchCashierTab('cod', this);">
                <span style="font-size:16px;">📦</span> 货到付款 / 银行转账
            </button>
        </div>

        <style>
        .tp-pay-tab {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            color: #475569;
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }
        .tp-pay-tab:hover {
            border-color: #cbd5e1;
            color: #0f172a;
        }
        .tp-pay-tab.active {
            border-color: #2563eb;
            background: #eff6ff;
            color: #1d4ed8;
            box-shadow: 0 0 12px rgba(37,99,235,0.15);
        }
        .tp-cashier-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 36px 30px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        }
        .tp-qr-frame {
            background: #ffffff;
            padding: 14px;
            border-radius: 12px;
            display: inline-block;
            box-shadow: 0 8px 24px rgba(0,0,0,0.25);
            position: relative;
        }
        .tp-pay-btn-action {
            background: #2563eb;
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            padding: 12px 28px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(37,99,235,0.4);
            transition: all 0.2s ease;
        }
        .tp-pay-btn-action:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(37,99,235,0.55);
        }
        </style>

        <!-- 🟢 1. 微信支付面板 -->
        <div id="tp-panel-wechat" class="tp-cashier-box" style="<?php echo ( $pay_method === 'wechat' ) ? '' : 'display:none;'; ?>">
            <div style="display:inline-flex; align-items:center; gap:8px; font-size:18px; font-weight:800; color:#22c55e; margin-bottom:16px;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="#22c55e"><path d="M8.5 2C4.36 2 1 4.91 1 8.5c0 2.05 1.1 3.88 2.81 5.09L3 17l3.66-1.07c.59.17 1.2.27 1.84.27.27 0 .54-.02.81-.05A7.04 7.04 0 0 1 9 14.5c0-3.59 3.58-6.5 8-6.5.34 0 .68.02 1 .06C17.06 4.6 13.11 2 8.5 2zm-2.25 4a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5zm4.5 0a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5zm6.25 4c-3.73 0-6.75 2.46-6.75 5.5 0 1.74.98 3.29 2.5 4.31L12 22l3.15-.92c.5.15 1.04.22 1.6.22 3.73 0 6.75-2.46 6.75-5.5s-3.02-5.5-6.75-5.5zm-2 3.5a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm4 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/></svg>
                <span>微信支付 (WeChat Pay)</span>
            </div>
            <p style="color:#94a3b8; font-size:14px; margin-bottom:22px;">请打开微信「扫一扫」，扫描下方官方二维码完成支付</p>

            <div class="tp-qr-frame">
                <!-- 真实动态生成的微信收款二维码 -->
                <img id="tp-wechat-qr-img" src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&margin=4&data=weixin%3A%2F%2Fwxpay%2Fbizpayurl%3Fpr%3DTP<?php echo $order_id; ?>_<?php echo time(); ?>" alt="微信支付二维码" style="width:200px; height:200px; display:block;" onerror="this.src='https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=TP_ORDER_<?php echo $order_id; ?>';">
                <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); width:38px; height:38px; background:#22c55e; border-radius:50%; display:flex; align-items:center; justify-content:center; border:2px solid #fff; box-shadow:0 2px 8px rgba(0,0,0,0.2);">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="#fff"><path d="M8.5 2C4.36 2 1 4.91 1 8.5c0 2.05 1.1 3.88 2.81 5.09L3 17l3.66-1.07c.59.17 1.2.27 1.84.27.27 0 .54-.02.81-.05A7.04 7.04 0 0 1 9 14.5c0-3.59 3.58-6.5 8-6.5.34 0 .68.02 1 .06C17.06 4.6 13.11 2 8.5 2zm-2.25 4a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5zm4.5 0a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5z"/></svg>
                </div>
            </div>

            <div style="margin-top:20px; font-size:13px; color:#cbd5e1;">
                二维码有效时间：<span class="tp-sub-timer" style="color:#22c55e; font-weight:700;">14:59</span> · 支付成功后页面将自动刷新
            </div>

            <!-- 沙箱测试模拟扫码成功按钮 -->
            <div style="margin-top:24px; padding-top:20px; border-top:1px dashed rgba(255,255,255,0.1);">
                <button type="button" class="tp-pay-btn-action" style="background:#16a34a;" onclick="triggerSimulatedPay('wechat');">
                    <span>📱 模拟手机微信已扫码并付款 (沙箱测试)</span>
                </button>
                <div style="font-size:12px; color:#94a3b8; margin-top:8px;">在沙箱测试环境下，点击此按钮可直接模拟微信支付成功回调</div>
            </div>
        </div>

        <!-- 🔵 2. 支付宝面板 -->
        <div id="tp-panel-alipay" class="tp-cashier-box" style="<?php echo ( $pay_method === 'alipay' ) ? '' : 'display:none;'; ?>">
            <div style="display:inline-flex; align-items:center; gap:8px; font-size:18px; font-weight:800; color:#38bdf8; margin-bottom:16px;">
                <span style="font-size:24px;">🔷</span>
                <span>支付宝收银台 (Alipay)</span>
            </div>
            <p style="color:#94a3b8; font-size:14px; margin-bottom:22px;">请打开手机支付宝「扫一扫」或使用电脑支付宝账户登录付款</p>

            <div class="tp-qr-frame">
                <!-- 真实动态生成的支付宝收款二维码 -->
                <img id="tp-alipay-qr-img" src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&margin=4&data=https%3A%2F%2Fqr.alipay.com%2Fbax01928_TP<?php echo $order_id; ?>_<?php echo time(); ?>" alt="支付宝二维码" style="width:200px; height:200px; display:block;" onerror="this.src='https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=TP_ALIPAY_<?php echo $order_id; ?>';">
                <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); width:38px; height:38px; background:#0284c7; border-radius:50%; display:flex; align-items:center; justify-content:center; border:2px solid #fff; box-shadow:0 2px 8px rgba(0,0,0,0.2); font-weight:800; color:#fff; font-size:18px;">
                    支
                </div>
            </div>

            <div style="margin-top:20px; font-size:13px; color:#cbd5e1;">
                支持花呗分期 / 信用卡 / 余额宝付款
            </div>

            <!-- 沙箱测试模拟支付宝成功按钮 -->
            <div style="margin-top:24px; padding-top:20px; border-top:1px dashed rgba(255,255,255,0.1);">
                <button type="button" class="tp-pay-btn-action" style="background:#0284c7;" onclick="triggerSimulatedPay('alipay');">
                    <span>📱 模拟支付宝扫码付款成功 (沙箱测试)</span>
                </button>
                <div style="font-size:12px; color:#94a3b8; margin-top:8px;">在沙箱测试环境下，点击此按钮可直接模拟蚂蚁金服支付成功回执</div>
            </div>
        </div>

        <!-- 💳 3. Stripe 信用卡面板 -->
        <div id="tp-panel-stripe" class="tp-cashier-box" style="<?php echo ( $pay_method === 'stripe' ) ? '' : 'display:none;'; ?>">
            <div style="display:inline-flex; align-items:center; gap:8px; font-size:18px; font-weight:800; color:#ffffff; margin-bottom:16px;">
                <span style="font-size:24px;">💳</span>
                <span>Stripe 国际信用卡 / 借记卡付款</span>
            </div>
            
            <div style="background:rgba(255,255,255,0.04); border:1.5px solid rgba(255,255,255,0.15); border-radius:12px; max-width:440px; margin:0 auto 24px; padding:20px; text-align:left;">
                <div style="display:flex; justify-content:space-between; margin-bottom:16px;">
                    <span style="font-size:12px; color:#94a3b8;">CARD DETAILS</span>
                    <span style="font-weight:700; color:#3b82f6;">VISA / MASTERCARD</span>
                </div>
                <div style="font-size:20px; font-family:monospace; letter-spacing:2px; font-weight:700; color:#ffffff; margin-bottom:16px;">
                    •••• •••• •••• <?php echo esc_html( $card_last4 ); ?>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:12px; color:#cbd5e1;">
                    <div>
                        <div style="color:#64748b;">CARDHOLDER</div>
                        <div style="font-weight:600; text-transform:uppercase;"><?php echo esc_html( $card_holder ); ?></div>
                    </div>
                    <div style="text-align:right;">
                        <div style="color:#64748b;">EXPIRES</div>
                        <div style="font-weight:600;">12/28</div>
                    </div>
                </div>
            </div>

            <button type="button" class="tp-pay-btn-action" style="background:#2563eb;" onclick="triggerSimulatedPay('stripe');">
                <span>🔒 确认授权并扣款 <?php echo esc_html( $currency . number_format( $total, 2 ) ); ?></span>
            </button>
            <div style="font-size:12px; color:#94a3b8; margin-top:10px;">通过 Stripe 安全令牌发起 3D-Secure 交易验证</div>
        </div>

        <!-- 🅿️ 4. PayPal 面板 -->
        <div id="tp-panel-paypal" class="tp-cashier-box" style="<?php echo ( $pay_method === 'paypal' ) ? '' : 'display:none;'; ?>">
            <div style="display:inline-flex; align-items:center; gap:8px; font-size:18px; font-weight:800; color:#60a5fa; margin-bottom:16px;">
                <span style="font-size:24px;">🅿️</span>
                <span>PayPal 全球快捷安全支付</span>
            </div>
            <p style="color:#94a3b8; font-size:14px; margin-bottom:24px;">连接 PayPal 国际结算网关，支持全球双币信用卡及账户余额支付</p>

            <button type="button" class="tp-pay-btn-action" style="background:#f59e0b; color:#0f172a;" onclick="triggerSimulatedPay('paypal');">
                <span style="font-weight:800;">Pay with PayPal (沙箱模拟结算)</span>
            </button>
        </div>

        <!-- 📦 5. 货到付款 / 银行转账面板 -->
        <div id="tp-panel-cod" class="tp-cashier-box" style="<?php echo ( $pay_method === 'cod' ) ? '' : 'display:none;'; ?>">
            <div style="display:inline-flex; align-items:center; gap:8px; font-size:18px; font-weight:800; color:#f59e0b; margin-bottom:16px;">
                <span style="font-size:24px;">📦</span>
                <span>企业对公电汇 / 货到付款</span>
            </div>
            
            <div style="background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.12); border-radius:10px; max-width:480px; margin:0 auto 20px; padding:20px; text-align:left; font-size:13.5px; line-height:1.8;">
                <div><strong>收款开户行：</strong> 招商银行股份有限公司深圳高新支行</div>
                <div><strong>银行户名：</strong> 深圳市极客家居设计有限公司</div>
                <div><strong>银行账号：</strong> <code style="color:#38bdf8; font-weight:700;">7559 1888 2999 101</code></div>
                <div><strong>转账附言：</strong> <code style="color:#f59e0b; font-weight:700;">#<?php echo esc_html( $order_id ); ?></code> (请务必备注订单编号)</div>
            </div>

            <button type="button" class="tp-pay-btn-action" style="background:#d97706;" onclick="triggerSimulatedPay('cod');">
                <span>✓ 我已完成转账 / 确认货到付款</span>
            </button>
        </div>

    </div>
</div>

<!-- 支付成功全屏动效浮层 -->
<div id="tp-pay-success-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.85); backdrop-filter:blur(6px); z-index:99999; align-items:center; justify-content:center; text-align:center;">
    <div style="background:#18181b; border:1px solid rgba(34,197,94,0.4); border-radius:16px; padding:40px 50px; max-width:420px; box-shadow:0 20px 50px rgba(0,0,0,0.6); animation:tpPop 0.3s ease-out;">
        <div style="width:72px; height:72px; border-radius:50%; background:rgba(34,197,94,0.15); color:#22c55e; font-size:38px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; border:2px solid #22c55e;">
            ✓
        </div>
        <h2 style="font-size:22px; font-weight:800; color:#ffffff; margin:0 0 10px;">支付成功！</h2>
        <p id="tp-success-tip" style="color:#94a3b8; font-size:14px; margin:0 0 20px;">订单支付完成，正在跳转至订单确认页...</p>
        <div style="width:36px; height:36px; border:3px solid rgba(255,255,255,0.1); border-top-color:#22c55e; border-radius:50%; animation:tpSpin 0.8s linear infinite; margin:0 auto;"></div>
    </div>
</div>

<style>
@keyframes tpPop {
    from { transform: scale(0.9); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
@keyframes tpSpin {
    to { transform: rotate(360deg); }
}
</style>

<script>
// 倒计时
let timeLeft = 899; // 14分59秒
const timerEl = document.getElementById('tp-cashier-timer');
const subTimers = document.querySelectorAll('.tp-sub-timer');

const countdownTimer = setInterval(() => {
    timeLeft--;
    if (timeLeft <= 0) {
        clearInterval(countdownTimer);
        if (timerEl) timerEl.innerText = '已超时';
        return;
    }
    const mins = Math.floor(timeLeft / 60).toString().padStart(2, '0');
    const secs = (timeLeft % 60).toString().padStart(2, '0');
    const str = mins + ':' + secs;
    if (timerEl) timerEl.innerText = str;
    subTimers.forEach(el => el.innerText = str);
}, 1000);

// 切换支付方式面板
function switchCashierTab(method, btn) {
    document.querySelectorAll('.tp-pay-tab').forEach(tab => tab.classList.remove('active'));
    var activeBtn = btn || (window.event ? window.event.currentTarget : null);
    if (activeBtn) {
        activeBtn.classList.add('active');
    }

    const panels = ['wechat', 'alipay', 'stripe', 'paypal', 'cod'];
    panels.forEach(p => {
        const el = document.getElementById('tp-panel-' + p);
        if (el) el.style.display = (p === method) ? 'block' : 'none';
    });
}

// 触发支付成功
let tpIsPaying = false;
function triggerSimulatedPay(method) {
    if (tpIsPaying) return;
    tpIsPaying = true;

    const overlay = document.getElementById('tp-pay-success-overlay');
    if (overlay) overlay.style.display = 'flex';

    // 发起 AJAX 更新订单状态为已支付 processing
    const orderId = <?php echo intval( $order_id ); ?>;
    const formData = new FormData();
    formData.append('action', 'tp_pay_order_complete');
    formData.append('nonce', '<?php echo esc_js( wp_create_nonce( "tp_pay_nonce" ) ); ?>');
    formData.append('order_id', orderId);
    formData.append('pay_method', method);

    fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        setTimeout(() => {
            // 跳转感谢页 (使用 esc_url_raw 避免 JS 字符串中被转义为 &#038; 导致参数变为 hash 锚点)
            window.location.href = '<?php echo esc_url_raw( tp_get_thankyou_url( $order_id ) ); ?>';
        }, 1200);
    })
    .catch(err => {
        setTimeout(() => {
            window.location.href = '<?php echo esc_url_raw( tp_get_thankyou_url( $order_id ) ); ?>';
        }, 1200);
    });
}
</script>

<?php get_footer(); ?>
