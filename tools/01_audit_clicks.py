"""
TradePro Code Quality Gate - Tool 01: audit_clicks.py
DOM 点击事件与未定义函数扫描器 (DOM Events & Undefined Handlers Auditor)

用途：
自动化扫描主题和插件模板中所有 <a> 和 <button> 元素，
精准拦截：
1. 假交互与占位文案（"开发中"、"敬请期待"、"暂未开放"等）；
2. 死链接（href="#"、href="javascript:void(0)" 等未绑事件空链接）；
3. 未在前端 JS 中定义就直接调用的 onclick 函数；
4. 缺少 onclick、data-* 或 type="submit" 的 Dead Button（死按钮）。
"""

import os
import re
import sys
from collections import defaultdict

sys.stdout.reconfigure(encoding='utf-8')

ROOT_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), '..'))
THEME_DIR = os.path.join(ROOT_DIR, 'tradepro')
PLUGIN_DIR = os.path.join(ROOT_DIR, 'tradepro-core')

def scan_files(base_dirs, exts=('.php', '.js', '.html')):
    all_files = []
    for b in base_dirs:
        if not os.path.exists(b):
            continue
        for root, dirs, files in os.walk(b):
            for f in files:
                if any(f.endswith(ext) for ext in exts):
                    all_files.append(os.path.join(root, f))
    return all_files

def main():
    print("=" * 70)
    print("【TradePro 体验质检门禁 01】DOM 点击事件与未定义函数扫描器")
    print("=" * 70)

    files = scan_files([THEME_DIR, PLUGIN_DIR])
    print(f"[*] 扫描文件总数: {len(files)} 个文件")

    # 提取所有 JS 函数定义 (支持 function foo(), const bar = () => {}, window.baz = ...)
    defined_functions = set()
    fn_regex = re.compile(r'function\s+([a-zA-Z0-9_$]+)\s*\(')
    var_fn_regex = re.compile(r'(?:var|let|const|window\.)([a-zA-Z0-9_$]+)\s*=\s*(?:function|\([^)]*\)\s*=>)')
    
    file_contents = {}
    for f in files:
        try:
            with open(f, 'r', encoding='utf-8', errors='ignore') as fp:
                c = fp.read()
                file_contents[f] = c
                for m in fn_regex.finditer(c):
                    defined_functions.add(m.group(1))
                for m in var_fn_regex.finditer(c):
                    defined_functions.add(m.group(1))
        except Exception as e:
            pass

    print(f"[*] 解析到前端作用域 JS 函数定义: {len(defined_functions)} 个")

    # 1. 扫描假交互与占位关键词
    keywords = ["开发中", "暂未开放", "敬请期待", "建设中", "功能完善中", "功能尚未", "即将上线", "功能建设"]
    keyword_hits = []
    for f, c in file_contents.items():
        lines = c.splitlines()
        for idx, line in enumerate(lines, 1):
            for kw in keywords:
                if kw in line:
                    keyword_hits.append((f, idx, kw, line.strip()))

    print(f"\n[1] 占位与假交互关键词拦截结果: 发现 {len(keyword_hits)} 处")
    for f, idx, kw, line in keyword_hits:
        rel = os.path.relpath(f, ROOT_DIR)
        print(f"    ! [{kw}] {rel}:{idx} -> {line[:100]}")

    # 2. 扫描无有效跳转的死链接
    dead_link_regex = re.compile(r'<a\s+[^>]*href=[\'"](#|javascript:void\(0\);?|javascript:;?)[\'"][^>]*>', re.IGNORECASE)
    dead_links = []
    for f, c in file_contents.items():
        lines = c.splitlines()
        for idx, line in enumerate(lines, 1):
            m = dead_link_regex.search(line)
            if m:
                # 检查同标签内是否有 onclick
                tag = m.group(0)
                if 'onclick' not in tag.lower():
                    dead_links.append((f, idx, tag, line.strip()))

    print(f"\n[2] 无 onclick 事件的纯死链接 (Dead Links): 发现 {len(dead_links)} 处")
    for f, idx, tag, line in dead_links[:10]:
        rel = os.path.relpath(f, ROOT_DIR)
        print(f"    ! {rel}:{idx} -> {tag[:80]}")
    if len(dead_links) > 10:
        print(f"    ... 以及其余 {len(dead_links) - 10} 处")

    # 3. 检查 onclick 调用的函数是否存在于定义集合中
    onclick_regex = re.compile(r'onclick=[\'"]([^\'"]+)[\'"]', re.IGNORECASE)
    onclick_hits = []
    for f, c in file_contents.items():
        lines = c.splitlines()
        for idx, line in enumerate(lines, 1):
            for m in onclick_regex.finditer(line):
                onclick_hits.append((f, idx, m.group(1).strip(), line.strip()))

    unknown_onclicks = []
    standard_builtins = {'alert', 'confirm', 'prompt', 'history', 'location', 'console', 'window', 'event', 'this'}
    for f, idx, expr, line in onclick_hits:
        fn_call_match = re.match(r'([a-zA-Z0-9_$]+)\s*\(', expr)
        if fn_call_match:
            fn_name = fn_call_match.group(1)
            if fn_name not in standard_builtins and fn_name not in defined_functions:
                unknown_onclicks.append((f, idx, fn_name, expr, line))

    print(f"\n[3] 未定义的悬空点击函数 (Undefined Handlers): 发现 {len(unknown_onclicks)} 处")
    for f, idx, fn_name, expr, line in unknown_onclicks:
        rel = os.path.relpath(f, ROOT_DIR)
        print(f"    ! {rel}:{idx} -> 函数 [{fn_name}] 未定义 (onclick=\"{expr}\")")

    # 4. 扫描没有任何事件监听与 submit 行为的死按钮 (Dead Buttons)
    button_regex = re.compile(r'<button\b([^>]*)>(.*?)(?:</button>|$)', re.IGNORECASE)
    dead_buttons = []
    for f, c in file_contents.items():
        if not f.endswith('.php'):
            continue
        lines = c.splitlines()
        for idx, line in enumerate(lines, 1):
            for m in button_regex.finditer(line):
                attrs = m.group(1)
                text = m.group(2).strip()
                has_onclick = 'onclick' in attrs.lower()
                has_type_submit = 'type="submit"' in attrs.lower() or "type='submit'" in attrs.lower()
                has_data = 'data-' in attrs.lower()
                if not has_onclick and not has_type_submit and not has_data:
                    dead_buttons.append((f, idx, text[:30], attrs[:60]))

    print(f"\n[4] 缺少交互绑定的死按钮 (Dead Buttons): 发现 {len(dead_buttons)} 处")
    for f, idx, text, attrs in dead_buttons[:10]:
        rel = os.path.relpath(f, ROOT_DIR)
        print(f"    ! {rel}:{idx} text: '{text}' attrs: {attrs}")
    if len(dead_buttons) > 10:
        print(f"    ... 以及其余 {len(dead_buttons) - 10} 处")

    print("\n" + "=" * 70)
    print(f"[*] 质检总结: 假交互={len(keyword_hits)} | 死链={len(dead_links)} | 悬空函数={len(unknown_onclicks)} | 死按钮={len(dead_buttons)}")
    print("=" * 70)

if __name__ == '__main__':
    main()
