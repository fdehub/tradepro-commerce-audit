"""
TradePro Code Quality Gate - Tool 02: audit_fake_ajax.py
后端 AJAX 行为真实性扫描器 (Backend AJAX Persistence & Mock Auditor)

用途：
对独立站核心后端 AJAX 路由进行代码级扫描，
区分“真正完成数据库持久化写入的真实接口”与“仅仅返回 Mock JSON 假数据的假接口”，
确保进入生产环境的每一个异步请求都具有完整的业务闭环。
"""

import os
import re
import sys

sys.stdout.reconfigure(encoding='utf-8')

ROOT_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), '..'))
AJAX_FILE = os.path.join(ROOT_DIR, 'tradepro-core', 'inc', 'admin-ajax-handlers.php')

def main():
    print("=" * 70)
    print("【TradePro 体验质检门禁 02】后端 AJAX 行为真实性扫描器")
    print("=" * 70)

    if not os.path.exists(AJAX_FILE):
        print(f"[-] 错误: 未找到目标文件 {AJAX_FILE}")
        return

    with open(AJAX_FILE, 'r', encoding='utf-8', errors='ignore') as f:
        code = f.read()

    funcs = re.split(r'\n(?=function tp_ajax_)', code)
    print(f"[*] 扫描到接口定义总数: {len(funcs) - 1} 个 Handler")

    fake_handlers = []
    real_handlers = []

    write_signatures = [
        'update_option', 'update_post_meta', 'wp_update_post', 'wp_delete_post',
        'wp_trash_post', '$wpdb->', 'add_post_meta', 'fputcsv', 'wp_insert_post',
        'tp_add_order_log', 'tp_update_order', 'wp_set_password', 'wp_mail'
    ]

    for fn in funcs[1:]:
        header = fn.split('{')[0].strip()
        fn_name_m = re.search(r'function (tp_ajax_[a-zA-Z0-9_]+)', header)
        name = fn_name_m.group(1) if fn_name_m else 'unknown'
        if name in ['tp_ajax_check_auth']:
            continue

        body = '{'.join(fn.split('{')[1:])
        has_real_write = any(w in body for w in write_signatures)
        lines = [l.strip() for l in fn.strip().splitlines() if l.strip()]

        if not has_real_write:
            fake_handlers.append((name, lines))
        else:
            real_handlers.append(name)

    print(f"[*] 真实写入持久化接口 (Real Handlers): {len(real_handlers)} 个")
    print(f"[*] 无持久化写入/只读/纯Mock接口 (Mock Handlers): {len(fake_handlers)} 个")

    if fake_handlers:
        print("\n--- 待收敛的纯 Mock/非持久化接口清单 ---")
        for name, lines in fake_handlers:
            print(f"    ! [MOCK INTERCEPTED] {name}")
            for l in lines[1:4]:
                print(f"        {l}")

    print("\n" + "=" * 70)
    print(f"[*] 真实持久化率: {len(real_handlers) / (len(real_handlers) + len(fake_handlers)) * 100:.1f}%")
    print("=" * 70)

if __name__ == '__main__':
    main()
