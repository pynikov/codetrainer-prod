#!/usr/bin/env python3
"""Read-only HTTP checks for a separate CodeTrainer installation."""
import argparse
import html
import http.cookiejar
import json
import re
import time
import urllib.error
import urllib.parse
import urllib.request

parser = argparse.ArgumentParser()
parser.add_argument('--base', default='http://127.0.0.1:8080')
args = parser.parse_args()
base = args.base.rstrip('/')
opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
checks = []


def request(path, expected=200, fields=None, headers=None):
    data = urllib.parse.urlencode(fields).encode() if fields is not None else None
    message = urllib.request.Request(base + path, data=data, headers=headers or {})
    try:
        response = opener.open(message, timeout=15)
    except urllib.error.HTTPError as error:
        response = error
    status = response.code
    body = response.read().decode('utf-8')
    assert status == expected, (path, status, expected)
    if expected in (200, 400, 401, 403, 404, 405, 413):
        assert body.count('id="wdsr-attribution"') == 1, path
        assert '5043091883' in body and '1255000092995' in body, path
        assert not re.search(r'Fatal error|Warning:|Stack trace:', body), path
    checks.append({'path': path, 'status': status})
    return body


for attempt in range(40):
    try:
        request('/login.php')
        break
    except (OSError, AssertionError):
        if attempt == 39:
            raise
        time.sleep(0.25)

for path in ['/', '/about.php', '/categories.php', '/questions.php', '/materials.php', '/practice.php']:
    request(path)
materials = request('/materials.php')
links = {html.unescape(link) for link in re.findall(r'href="([^"]*lesson=[^"]*)"', materials)}
assert len(links) == 35
for link in sorted(links):
    request('/materials.php' + link if link.startswith('?') else link)

for path, status in [('/profile.php', 401), ('/materials.php?language=missing', 404), ('/practice.php?language=missing', 404), ('/practice.php?question=abc', 400), ('/includes/security.php', 404), ('/router.php', 404), ('/missing', 404), ('/logout', 405)]:
    request(path, status)

for role in ['student', 'admin']:
    body = request('/login.php')
    csrf = re.search(r'name="csrf_token" value="([a-f0-9]{64})"', body)[1]
    request('/login.php', fields={'role': role, 'csrf_token': csrf}, headers={'Origin': base})
    request('/profile.php')
    request('/knowledge_base.php')
    if role == 'student':
        request('/admin/', 403)
    else:
        for path in ['/admin/', '/admin/categories.php', '/admin/questions.php', '/admin/users.php', '/admin/settings.php']:
            request(path)
    request('/logout', 403, fields={'csrf_token': 'invalid'}, headers={'Origin': base})
    body = request('/profile.php')
    csrf = re.search(r'name="csrf_token" value="([a-f0-9]{64})"', body)[1]
    request('/logout.php', 403, fields={'csrf_token': csrf}, headers={'Origin': 'https://other.example.org'})
    request('/logout', fields={'csrf_token': csrf}, headers={'Origin': base})
    request('/profile.php', 401)

print(json.dumps({'status': 'ok', 'http_checks': len(checks), 'materials': len(links), 'database_writes': False}, indent=2))
