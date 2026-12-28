# 在庫管理システム

## 1. システムの概要
商品の登録・入庫・出庫およびその履歴を管理できる在庫管理システムです。
「いつ・誰が・何を・何個」入出庫したかの履歴記録に加え、在庫数がマイナスになる出庫の防止や発注点以下の在庫アラートといった業務ルールを実装しています。

## 2. 環境構築の手順
Docker / Laravel Sail を使用して環境を構築します。

### 1) リポジトリのクローン
```bash
git clone [https://github.com/hono315/kubo-honoka_inventory.git](https://github.com/hono315/kubo-honoka_inventory.git)
cd kubo-honoka_inventory
```

### 2) 環境設定ファイルのコピー
`.env.example` をコピーして `.env` を作成します。
```bash
cp .env.example .env
```

### 3) Laravel Sail のインストール・設定
```bash
composer require laravel/sail --dev
php artisan sail:install
```
※選択肢が表示されたら `mysql` を選択してください。

### 4) コンテナの起動
```bash
./vendor/bin/sail up -d
```

### 5) アプリケーションキーの生成
```bash
./vendor/bin/sail artisan key:generate
```

### 6) マイグレーション・初期データ投入（Seeder）
```bash
./vendor/bin/sail artisan migrate --seed
```

### 7) ストレージのシンボリックリンク作成（商品画像アップロード用）
```bash
./vendor/bin/sail artisan storage:link
```

### 8) 画面の表示
ブラウザで以下のURLにアクセスしてください。
- http://localhost

## 3. テスト用アカウント
| ユーザー名 | メールアドレス | パスワード |
| :--- | :--- | :--- |
| テストユーザー1 | `example1@example.com` | `p12345678` |
| テストユーザー2 | `example2@example.com` | `p12345678` |

## 4. 実装した機能の一覧

## 5. 工夫したところ・苦労したところ
1. READEMEの記載
　-READMEを自分で細かく記載したことがなかったので書き方などがわからなかった