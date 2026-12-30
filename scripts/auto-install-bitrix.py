#!/usr/bin/env python3
"""Automates the official 1C-Bitrix web installer wizard over HTTP."""
import http.cookiejar
import re
import sys
import urllib.parse
import urllib.request

BASE = "http://localhost:8095/"
cj = http.cookiejar.CookieJar()
opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))


def fetch(url: str, data: dict | None = None) -> str:
    if data is not None:
        encoded = urllib.parse.urlencode(data).encode("utf-8")
        req = urllib.request.Request(url, data=encoded, method="POST")
    else:
        req = urllib.request.Request(url)
    with opener.open(req, timeout=180) as r:
        return r.read().decode("utf-8", errors="replace")


def parse_form(html: str) -> dict:
    fields: dict[str, str] = {}
    for m in re.finditer(r'<input\b([^>]+)>', html, re.I):
        attrs = dict(re.findall(r'(\w+)\s*=\s*"([^"]*)"', m.group(1)))
        name = attrs.get("name")
        itype = attrs.get("type", "text").lower()
        if not name:
            continue
        if itype in ("hidden", "text", "password"):
            fields.setdefault(name, attrs.get("value", ""))
        elif itype == "radio" and "checked" in m.group(1).lower():
            fields[name] = attrs.get("value", "")
        elif itype == "checkbox" and "checked" in m.group(1).lower():
            fields[name] = attrs.get("value", "Y")
    return fields


html = fetch(BASE)
for i in range(120):
    fields = parse_form(html)
    step = fields.get("CurrentStepID", "")
    next_step = fields.get("NextStepID", "")
    print(f"[step {i}] CurrentStepID={step!r} NextStepID={next_step!r}", flush=True)

    if not step or step in ("select_wizard", "finish"):
        print("[bitrix-installer] Completed core installation! Final step:", step)
        break

    if step == "agreement":
        fields["__wiz_agree_license"] = "Y"
    elif step == "check_license_key":
        fields["__wiz_lic_key_variant"] = ""
    elif step in ("database", "create_database"):
        fields["__wiz_host"] = "db"
        fields["__wiz_user"] = "bitrix"
        fields["__wiz_password"] = "bitrix_pass"
        fields["__wiz_database"] = "bitrix"
        fields["__wiz_create_user"] = "N"
        fields["__wiz_create_database"] = "N"
        fields["__wiz_create_database_type"] = "innodb"
        fields["__wiz_file_access_perms"] = "0644"
        fields["__wiz_folder_access_perms"] = "0755"
    elif step == "create_modules":
        # Drive Bitrix CAjaxForm.Post({nextStep, nextStepStage, ...}) loop
        cur_mod = fields.get("__wiz_nextStep", "main")
        cur_stage = fields.get("__wiz_nextStepStage", "database")
        for j in range(400):
            post_data = dict(fields)
            post_data["__wiz_nextStep"] = cur_mod
            post_data["__wiz_nextStepStage"] = cur_stage
            resp = fetch(BASE, post_data)
            m_next = re.search(
                r"ajaxForm\.Post\(\s*\{[^}]*['\"]nextStep['\"]\s*:\s*['\"]([^'\"]*)['\"][^}]*['\"]nextStepStage['\"]\s*:\s*['\"]([^'\"]*)['\"]",
                resp,
            )
            if m_next:
                cur_mod, cur_stage = m_next.group(1), m_next.group(2)
                if cur_mod == "__finish":
                    print(f"  [module {j}] __finish -> running final stage", flush=True)
                    post_data["__wiz_nextStep"] = "__finish"
                    post_data["__wiz_nextStepStage"] = cur_stage
                    fetch(BASE, post_data)
                    break
                if j % 5 == 0 or cur_stage in ("finish", "skip", "database"):
                    print(f"  [module {j}] {cur_mod} -> {cur_stage}", flush=True)
                continue
            if "StopAjax" in resp or "EnableSubmit" in resp or "create_admin" in resp or "SubmitForm" in resp:
                print(f"  [modules done at {j}] resp={resp.strip()[:200]}", flush=True)
                break
            print("  [module resp snippet]:", resp[:500], flush=True)
            break
        fields["NextStepID"] = "create_admin"
        fields["StepNext"] = "Далее"
        html = fetch(BASE, fields)
        continue
    elif step == "create_admin":
        fields["__wiz_login"] = "admin"
        fields["__wiz_admin_password"] = "AdminVelorah!2026"
        fields["__wiz_admin_password_confirm"] = "AdminVelorah!2026"
        fields["__wiz_email"] = "admin@velorah.studio"
        fields["__wiz_user_name"] = "Valeriya"
        fields["__wiz_user_surname"] = "Cherniavskaya"

    fields["StepNext"] = "Далее"
    html = fetch(BASE, fields)
    new_step = parse_form(html).get("CurrentStepID", "")
    if new_step == step:
        print("  STUCK on step:", step)
        m_err = re.search(r'class="[^"]*error[^"]*"[^>]*>(.*?)</div>', html, re.S | re.I)
        if m_err:
            print("  ERROR:", re.sub(r'<[^>]+>', ' ', m_err.group(1)).strip()[:400])
        print("  INPUTS:", "\n  ".join(re.findall(r'<input[^>]+>', html)[:25]))
        sys.exit(1)
