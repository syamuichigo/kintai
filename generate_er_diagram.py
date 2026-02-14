#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
ER図生成スクリプト
勤怠アプリのデータベースER図を画像として生成します
"""

try:
    from graphviz import Digraph
except ImportError:
    print("graphvizがインストールされていません。インストール中...")
    import subprocess
    import sys
    subprocess.check_call([sys.executable, "-m", "pip", "install", "graphviz"])
    from graphviz import Digraph

# ER図を作成
dot = Digraph(comment='勤怠アプリ ER図', format='png')
dot.attr(rankdir='LR', size='12,8')
dot.attr('node', shape='record', style='rounded')

# usersテーブル
users_table = '''users|
{id (PK)|bigint|
name|varchar|
email|varchar (UNIQUE)|
email_verified_at|timestamp (NULL)|
password|varchar|
role|varchar (default: user)|
remember_token|varchar|
created_at|timestamp|
updated_at|timestamp}'''

# attendancesテーブル
attendances_table = '''attendances|
{id (PK)|bigint|
user_id (FK)|bigint|
date|date|
start_time|time (NULL)|
end_time|time (NULL)|
rest_minutes|integer (default: 0)|
detail|text (NULL)|
status|tinyint (default: 0)|
created_at|timestamp|
updated_at|timestamp|
UNIQUE (user_id, date)}'''

# attendance_requestsテーブル
attendance_requests_table = '''attendance_requests|
{id (PK)|bigint|
attendance_id (FK)|bigint|
user_id (FK)|bigint|
requested_start_time|time|
requested_end_time|time|
requested_rest_minutes|integer|
reason|text|
approval_status|tinyint (default: 0)|
approved_by (FK)|bigint (NULL)|
created_at|timestamp|
updated_at|timestamp}'''

# テーブルを追加
dot.node('users', users_table)
dot.node('attendances', attendances_table)
dot.node('attendance_requests', attendance_requests_table)

# リレーションを追加
# users -> attendances (1:N)
dot.edge('users', 'attendances', label='1:N', style='solid')

# users -> attendance_requests (1:N) - 申請者として
dot.edge('users', 'attendance_requests', label='1:N\n(申請者)', style='solid')

# attendances -> attendance_requests (1:N)
dot.edge('attendances', 'attendance_requests', label='1:N', style='solid')

# users -> attendance_requests (1:N) - 承認者として
dot.edge('users', 'attendance_requests', label='1:N\n(承認者)', style='dashed', constraint='false')

# ファイルに出力
output_file = 'er_diagram'
dot.render(output_file, cleanup=True)
print(f"ER図を {output_file}.png として生成しました。")
