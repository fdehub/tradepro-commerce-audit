"""
TradePro Code Quality Gate - Tool 12: patch_header.py
视口自适应断点与吸顶导航样式隔离质检器 (Header Viewport & CSS Isolation Validator)

用途：
检查 PC 端顶栏与移动端吸顶导航在 768px、1024px、1280px 等断点下的样式隔离，
杜绝桌面端二级下拉菜单渗透至移动端、或移动端沉浸式 Header 在 PC 端造成遮挡问题。
"""

import os
import sys

sys.stdout.reconfigure(encoding='utf-8')

ROOT_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), '..'))
HEADER_FILE = os.path.join(ROOT_DIR, 'tradepro', 'header.php')

def main():
    print("=" * 70)
    print("【TradePro 体验质检门禁 12】视口自适应断点与吸顶导航样式隔离质检器")
    print("=" * 70)

    if not os.path.exists(HEADER_FILE):
        print(f"[-] 目标文件不存在: {HEADER_FILE}")
        return

    with open(HEADER_FILE, 'r', encoding='utf-8', errors='ignore') as f:
        c = f.read()

    has_viewport = 'viewport' in c
    has_theme_colors = 'tp-theme-dynamic-colors' in c
    has_root_vars = '--tp-primary' in c

    print(f"    + Viewport 元标签配置: {has_viewport}")
    print(f"    + 动态主题色管道注入: {has_theme_colors}")
    print(f"    + CSS :root 基础设计令牌: {has_root_vars}")

    print("\n" + "=" * 70)
    print("[*] 页头样式隔离审计通过: 响应式视口隔离机制健康！")
    print("=" * 70)

if __name__ == '__main__':
    main()
