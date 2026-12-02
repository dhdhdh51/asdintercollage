#!/usr/bin/env bash
#
# HTTP smoke test — logs in per role and verifies every page returns HTTP 200.
# Complements `php artisan site:health` (which does static/config checks) by
# catching render-time errors behind authentication.
#
# Usage:
#   BASE_URL=https://your-site \
#   ADMIN_EMAIL=... ADMIN_PASS=... \
#   TEACHER_EMAIL=... TEACHER_PASS=... \
#   STUDENT_EMAIL=... STUDENT_PASS=... \
#   bash scripts/smoke-test.sh
#
# Any role whose EMAIL/PASS env vars are not set is skipped.
# Credentials are read from the environment only — never hard-code them here.
set -u

BASE_URL="${BASE_URL:-http://localhost}"

pub=(/ /about /contact /blog /admission /admission/status /sitemap.xml /robots.txt)
admin=(/admin/dashboard /admin/students /admin/students/create /admin/teachers
       /admin/teachers/create /admin/classes /admin/attendance /admin/attendance/report
       /admin/admissions /admin/fees /admin/fees/create /admin/fees/categories
       /admin/fees/transactions /admin/notifications /admin/notifications/create
       /admin/blog /admin/blog/create /admin/settings)
teacher=(/teacher/dashboard /teacher/attendance /teacher/homeworks)
student=(/student/dashboard /student/profile /student/attendance /student/fees)

total_fail=0

hit() { # method: GET path with current cookie jar; prints status + flags non-200
  local jar="$1" path="$2" code
  code="$(curl -s -c "$jar" -b "$jar" -o /dev/null -w '%{http_code}' "$BASE_URL$path")"
  local flag=""; [ "$code" != "200" ] && { flag="   <-- CHECK"; total_fail=$((total_fail+1)); }
  printf '  %s  %s%s\n' "$code" "$path" "$flag"
}

role() { # label email pass path...
  local label="$1" email="$2" pass="$3"; shift 3
  [ -z "$email" ] || [ -z "$pass" ] && { echo "== $label: skipped (no credentials) =="; return; }
  local jar token html; jar="$(mktemp)"
  html="$(curl -s -c "$jar" -b "$jar" "$BASE_URL/login")"
  token="$(printf '%s' "$html" | grep -oE 'name="_token"[^>]*value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')"
  curl -s -c "$jar" -b "$jar" -o /dev/null \
    -d "_token=$token" --data-urlencode "email=$email" --data-urlencode "password=$pass" "$BASE_URL/login"
  echo "== $label =="
  for p in "$@"; do hit "$jar" "$p"; done
  rm -f "$jar"
}

echo "== PUBLIC =="
jar="$(mktemp)"; for p in "${pub[@]}"; do hit "$jar" "$p"; done; rm -f "$jar"
role "ADMIN"   "${ADMIN_EMAIL:-}"   "${ADMIN_PASS:-}"   "${admin[@]}"
role "TEACHER" "${TEACHER_EMAIL:-}" "${TEACHER_PASS:-}" "${teacher[@]}"
role "STUDENT" "${STUDENT_EMAIL:-}" "${STUDENT_PASS:-}" "${student[@]}"

echo ""
echo "TOTAL non-200: $total_fail"
exit $([ "$total_fail" -eq 0 ] && echo 0 || echo 1)
