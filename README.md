# アプリケーション名（FashionablyLate）

お問い合わせフォーム

## 作成した目的
確認テストを通して、教材で学んだことのアウトプット、復習箇所を洗い出すこと。

## 機能一覧
* お問い合わせ入力フォーム（バリデーション機能付き）
* 確認画面、完了画面の表示
* 管理者ログイン・登録機能（Laravel Fortify使用）
* 管理画面（お問い合わせ一覧、詳細表示、検索、削除、CSV出力）

## 使用技術（実行環境）
* **PHP**: 8.1.34
* **Laravel**: 8.83.29
* **MySQL (MariaDB)**: 11.8.3
* **Laravel Fortify**: (認証機能に使用)
* **Docker / Docker Compose**: (開発環境の構築に使用)

## テーブル設計
### ER図
![ER図](./er-diagram.png)

## 環境構築
以下の手順で環境構築を行ってください。

1. リポジトリをクローンする
   git clone [あなたのリポジトリURL]

2. Dockerコンテナを立ち上げる
   docker-compose up -d --build

3. PHPコンテナ内に入る
   docker-compose exec php bash

4. 依存パッケージをインストールする
   composer install

5. .envファイルの作成とキーの生成
   cp .env.example .env
   php artisan key:generate

6. データベースのマイグレーションとシーディング
   php artisan migrate:fresh --seed
