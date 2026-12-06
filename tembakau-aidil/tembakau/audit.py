import re

with open('static/index.html', 'r', encoding='utf-8') as f:
    html = f.read()

with open('static/js/app.js', 'r', encoding='utf-8') as f:
    js = f.read()

# 1. Check functions called in HTML attributes
attr_calls = re.findall(r'on\w+=[\'"]([a-zA-Z0-9_]+)\(', html)
print(f"Total function calls in index.html attributes: {len(attr_calls)}")
missing_html = []
for c in set(attr_calls):
    pattern = rf'\b(function\s+{c}\b|{c}\s*=)'
    if not re.search(pattern, js):
        missing_html.append(c)
print(f"Missing in app.js from index.html: {missing_html}")

# 2. Check functions called inside dynamically created HTML in JS
js_calls = re.findall(r'on\w+=[\'"]([a-zA-Z0-9_]+)\(', js)
js_calls += re.findall(r'on\w+=\\\'([a-zA-Z0-9_]+)\(', js)
js_calls += re.findall(r'on\w+=\\\"([a-zA-Z0-9_]+)\(', js)
missing_js = []
for c in set(js_calls):
    pattern = rf'\b(function\s+{c}\b|{c}\s*=)'
    if not re.search(pattern, js):
        missing_js.append(c)
print(f"Missing in app.js from dynamic templates: {missing_js}")

# 3. Check all element IDs referenced in app.js: do they exist in index.html?
dom_ids = re.findall(r'document\.getElementById\([\'"]([^\'"]+)[\'"]\)', js)
missing_ids = []
for dom_id in set(dom_ids):
    if f'id="{dom_id}"' not in html and f"id='{dom_id}'" not in html:
        missing_ids.append(dom_id)
print(f"Total element IDs checked: {len(dom_ids)}")
print(f"Missing element IDs in index.html: {missing_ids}")
