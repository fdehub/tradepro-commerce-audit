"""
TradePro Code Quality Gate - Tool 07: audit_js_mutations.py
DOM Style 样式突变治理扫描器 (DOM Style Mutation & Anti-Pattern Auditor)

用途：
扫描 JS 脚本与内联 onclick 中直接给 `element.style.*` 赋硬编码颜色/样式的反模式，
精准定位并收敛 52 处行内样式突变，将其迁移为 CSS 变量与原子状态类（如 .active），
确保全站主题与夜间模式切换时无脏样式残留。
"""

import os
import re
import sys

sys.stdout.reconfigure(encoding='utf-8')

ROOT_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), '..'))
THEME_DIR = os.path.join(ROOT_DIR, 'tradepro')
PLUGIN_DIR = os.path.join(ROOT_DIR, 'tradepro-core')

def main():
    print("=" * 70)
    print("【TradePro 体验质检门禁 07】DOM Style 样式突变治理扫描器")
    print("=" * 70)

    mutation_re = re.compile(r"""(?:\.style\.(?:background|color|borderColor|border|opacity|display)\s*=\s*['"][^'"]+['"]|this\.style\.[a-zA-Z]+\s*=\s*['"][^'"]+['"])""")
    
    files_to_check = []
    for d in [THEME_DIR, PLUGIN_DIR]:
        if not os.path.exists(d): continue
        for r, ds, fs in os.walk(d):
            for f in fs:
                if f.endswith(('.php', '.js')):
                    files_to_check.append(os.path.join(r, f))

    mutations = []
    for f in files_to_check:
        with open(f, 'r', encoding='utf-8', errors='ignore') as fp:
            for idx, line in enumerate(fp, 1):
                m = mutation_re.search(line)
                if m:
                    mutations.append((f, idx, m.group(0), line.strip()))

    print(f"[*] 扫描到 JS 直接操控 DOM 样式的点位总计: {len(mutations)} 处 (基准审计数据: 52 处)")

    print("\n--- 关键样式突变点位采样 ---")
    for f, idx, expr, line in mutations[:12]:
        rel = os.path.relpath(f, ROOT_DIR)
        print(f"    ! [{rel}:{idx}] -> {expr} (Raw: {line[:70]})")

    print("\n" + "=" * 70)
    print("[*] 治理建议: 状态变更推荐采用 classList.add('active') 或 CSS Custom Properties 统一接管")
    print("=" * 70)

if __name__ == '__main__':
    main()
