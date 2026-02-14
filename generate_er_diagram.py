#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
ER図生成スクリプト
勤怠アプリのデータベースER図を画像として生成します
"""

try:
    from PIL import Image, ImageDraw, ImageFont
except ImportError:
    print("Pillowがインストールされていません。インストール中...")
    import subprocess
    import sys
    subprocess.check_call([sys.executable, "-m", "pip", "install", "Pillow"])
    from PIL import Image, ImageDraw, ImageFont

# 画像サイズ
WIDTH = 1600
HEIGHT = 1200
MARGIN = 50
BOX_WIDTH = 300
BOX_HEIGHT = 400
BOX_SPACING = 100

# 画像を作成
img = Image.new('RGB', (WIDTH, HEIGHT), color='white')
draw = ImageDraw.Draw(img)

# フォントの設定（デフォルトフォントを使用）
try:
    font_title = ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf", 20)
    font_normal = ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf", 12)
except:
    font_title = ImageFont.load_default()
    font_normal = ImageFont.load_default()

# テーブル定義
tables = {
    'users': {
        'x': MARGIN + BOX_WIDTH // 2,
        'y': HEIGHT // 2,
        'fields': [
            'id (PK) bigint',
            'name varchar',
            'email varchar (UNIQUE)',
            'email_verified_at timestamp (NULL)',
            'password varchar',
            'role varchar (default: user)',
            'remember_token varchar',
            'created_at timestamp',
            'updated_at timestamp'
        ]
    },
    'attendances': {
        'x': MARGIN + BOX_WIDTH + BOX_SPACING + BOX_WIDTH // 2,
        'y': HEIGHT // 2,
        'fields': [
            'id (PK) bigint',
            'user_id (FK) bigint',
            'date date',
            'start_time time (NULL)',
            'end_time time (NULL)',
            'rest_minutes integer (default: 0)',
            'detail text (NULL)',
            'status tinyint (default: 0)',
            'created_at timestamp',
            'updated_at timestamp',
            'UNIQUE (user_id, date)'
        ]
    },
    'attendance_requests': {
        'x': MARGIN + BOX_WIDTH * 2 + BOX_SPACING * 2 + BOX_WIDTH // 2,
        'y': HEIGHT // 2,
        'fields': [
            'id (PK) bigint',
            'attendance_id (FK) bigint',
            'user_id (FK) bigint',
            'requested_start_time time',
            'requested_end_time time',
            'requested_rest_minutes integer',
            'reason text',
            'approval_status tinyint (default: 0)',
            'approved_by (FK) bigint (NULL)',
            'created_at timestamp',
            'updated_at timestamp'
        ]
    }
}

# テーブルボックスを描画
for table_name, table_info in tables.items():
    x = table_info['x'] - BOX_WIDTH // 2
    y = table_info['y'] - BOX_HEIGHT // 2
    
    # ボックスを描画
    draw.rectangle([x, y, x + BOX_WIDTH, y + BOX_HEIGHT], outline='black', width=2)
    
    # テーブル名を描画（ヘッダー部分）
    header_height = 30
    draw.rectangle([x, y, x + BOX_WIDTH, y + header_height], fill='lightblue', outline='black', width=2)
    draw.text((x + 10, y + 5), table_name, fill='black', font=font_title)
    
    # フィールドを描画
    field_y = y + header_height + 5
    for field in table_info['fields']:
        draw.text((x + 10, field_y), field, fill='black', font=font_normal)
        field_y += 20

# リレーションを描画（矢印）
arrow_size = 10

# users -> attendances (1:N)
x1 = tables['users']['x'] + BOX_WIDTH // 2
y1 = tables['users']['y']
x2 = tables['attendances']['x'] - BOX_WIDTH // 2
y2 = tables['attendances']['y']
draw.line([x1, y1, x2, y2], fill='black', width=2)
# 矢印
draw.polygon([(x2, y2), (x2 - arrow_size, y2 - arrow_size), (x2 - arrow_size, y2 + arrow_size)], fill='black')
draw.text((x1 + (x2 - x1) // 2 - 20, y1 - 20), '1:N', fill='black', font=font_normal)

# users -> attendance_requests (1:N) - 申請者として
x1 = tables['users']['x'] + BOX_WIDTH // 2
y1 = tables['users']['y'] - BOX_HEIGHT // 2 + 50
x2 = tables['attendance_requests']['x'] - BOX_WIDTH // 2
y2 = tables['attendance_requests']['y'] - BOX_HEIGHT // 2 + 50
draw.line([x1, y1, x2, y2], fill='black', width=2)
draw.polygon([(x2, y2), (x2 - arrow_size, y2 - arrow_size), (x2 - arrow_size, y2 + arrow_size)], fill='black')
draw.text((x1 + (x2 - x1) // 2 - 40, y1 - 20), '1:N (申請者)', fill='black', font=font_normal)

# attendances -> attendance_requests (1:N)
x1 = tables['attendances']['x'] + BOX_WIDTH // 2
y1 = tables['attendances']['y']
x2 = tables['attendance_requests']['x'] - BOX_WIDTH // 2
y2 = tables['attendance_requests']['y']
draw.line([x1, y1, x2, y2], fill='black', width=2)
draw.polygon([(x2, y2), (x2 - arrow_size, y2 - arrow_size), (x2 - arrow_size, y2 + arrow_size)], fill='black')
draw.text((x1 + (x2 - x1) // 2 - 20, y1 - 20), '1:N', fill='black', font=font_normal)

# users -> attendance_requests (1:N) - 承認者として（点線）
x1 = tables['users']['x'] + BOX_WIDTH // 2
y1 = tables['users']['y'] + BOX_HEIGHT // 2 - 50
x2 = tables['attendance_requests']['x'] - BOX_WIDTH // 2
y2 = tables['attendance_requests']['y'] + BOX_HEIGHT // 2 - 50
# 点線を描画
for i in range(0, int(((x2-x1)**2 + (y2-y1)**2)**0.5), 10):
    t = i / ((x2-x1)**2 + (y2-y1)**2)**0.5
    px = int(x1 + (x2 - x1) * t)
    py = int(y1 + (y2 - y1) * t)
    if i % 20 < 10:
        draw.ellipse([px-2, py-2, px+2, py+2], fill='black')
draw.polygon([(x2, y2), (x2 - arrow_size, y2 - arrow_size), (x2 - arrow_size, y2 + arrow_size)], fill='black')
draw.text((x1 + (x2 - x1) // 2 - 40, y1 + 20), '1:N (承認者)', fill='black', font=font_normal)

# タイトルを追加
title = "勤怠アプリ ER図"
title_bbox = draw.textbbox((0, 0), title, font=font_title)
title_width = title_bbox[2] - title_bbox[0]
draw.text((WIDTH // 2 - title_width // 2, 10), title, fill='black', font=font_title)

# ファイルに保存
output_file = 'kintai_ER.png'
img.save(output_file)
print(f"ER図を {output_file} として生成しました。")
