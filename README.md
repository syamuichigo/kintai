# kintai
二回目模擬案件「勤怠アプリ」

## 環境構築
**Dockerビルド**
1. git clone git@github.com:syamuichigo/kintai.git
2. DockerDesktopアプリを立ち上げる
3. docker-compose up -d --build
* MySQLはOSによって起動しない場合があるのでそれぞれのPCに合わせてdocker-compose.ymlファイルを編集してください

**Laravel環境構築**
1. docker-compose exec php bash
2. composer install
3. .env.exampleファイルから.envを作成
4. .envに以下の環境変数を追加
``` text
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass
```
5. アプリケーションキーの作成
``` bash
php artisan key:generate
```
6. マイグレーションの実行
``` bash
php artisan migrate
```
7. シーディングの実行
``` bash
php artisan db:seed
```
## 使用技術(実行環境)
- PHP8.3.0
- Laravel8.83.27
- MySQL8.0.26

## Mailtrap設定
Mailtrapは開発環境でメールをテストするためのツールです。

**Mailtrapアカウントの準備**
1. https://mailtrap.io/ でアカウントを作成
2. Inboxes > Integrations > Laravel からSMTP認証情報を取得

**Laravelのメール設定（.envファイル）**
``` text
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

**Mailtrap Web UI**
メールの確認は以下のURLからアクセスできます
https://mailtrap.io/inboxes

## ER図
- ![ER図](./docs/kintai_ER.png)

## URL
- 管理者：http://localhost/admin
- 開発環境：http://localhost/
- phpMyAdmin：http://localhost:8080/

## ダミーユーザー
**管理者**
- メールアドレス：admin@example.com
- パスワード：password
**一般ユーザー**
- メールアドレス：usera@example.com
- パスワード：password
一般ユーザーは10個作成。
user(a)@example.com
カッコ内をa～jまで変更可。
パスワードは統一