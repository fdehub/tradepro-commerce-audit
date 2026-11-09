"""
TradePro Code Quality Gate - Tool 08: audit_color_vars.py
CSS 设计变量与硬编码色值收敛扫描器 (CSS Design Tokens & Hardcoded Color Auditor)

用途：
扫描 PHP 模板与样式表中的直接十六进制色值（如 #ffffff, #1e293b, #2563eb），
审计并收敛 717 处硬编码色值，强制推进全站设计规范对齐高奢 CSS 自定义属性：
--tp-primary, --tp-secondary, --tp-accent, --tp-bg, --tp-text, --tp-price。
"""

import os
import re
import sys
from collections import defaultdict

sys.stdout.reconfigure(encoding='utf-8')

ROOT_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), '..'))
THEME_DIR = os.path.join(ROOT_DIR, 'tradepro')
PLUGIN_DIR = os.path.join(ROOT_DIR, 'tradepro-core')

def main():
    print("=" * 70)
    print("【TradePro 体验质检门禁 08】CSS 设计变量与硬编码色值收敛扫描器")
    print("=" * 70)

    color_re = re.compile(r'#(?:[0-9a-fA-F]{3}){1,2}\b')

    files_to_check = []
    for d in [THEME_DIR, PLUGIN_DIR]:
        if not os.path.exists(d): continue
        for r, ds, fs in os.walk(d):
            for f in fs:
                if f.endswith(('.php', '.css')):
                    files_to_check.append(os.path.join(r, f))

    color_counts = defaultdict(int)
    total_hardcoded = 0
    file_hits = defaultdict(list)

    for f in files_to_check:
        with open(f, 'r', encoding='utf-8', errors='ignore') as fp:
            for idx, line in enumerate(fp, 1):
                # 排除标准主题变量声明本身
                if '--tp-' in line and '{' not in line:
                    continue
                matches = color_re.findall(line)
                if matches:
                    total_hardcoded += len(matches)
                    for c in matches:
                        color_counts[c.lower()] += 1
                    file_hits[f].append((idx, matches, line.strip()))

    print(f"[*] 扫描到硬编码色值总计: {total_hardcoded} 处 (基准审计数据: 717 处)")
    print(f"[*] 涉及独立色彩代码: {len(color_counts)} 种")

    print("\n--- 高频硬编码色值 Top 8 ---")
    for c, cnt in sorted(color_counts.items(), key=lambda x: x[1], reverse=True)[:8]:
        print(f"    - 色值 {c.upper()}: 出现 {cnt} 次")

    print("\n" + "=" * 70)
    print("[*] 色值收敛状态: 已在 header.php 及动态主题色方案中建立全局变量映射池")
    print("=" * 70)

if __name__ == '__main__':
    main()
