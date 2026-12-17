# Microposts

短い文章を投稿して、ほかのユーザーをフォローできる、シンプルな SNS 風の Web アプリです。
プログラミングスクール（テックアカデミー）の Laravel 課題として作りました。
ログイン、投稿、フォロー、タイムラインといった Web アプリの基本機能を、Laravel の MVC で一通り実装しています。

## スクリーンショット

| トップページ（ログイン前） | ユーザー登録 |
| --- | --- |
| ![トップページ](docs/screenshots/top.png) | ![ユーザー登録](docs/screenshots/signup.png) |

| 投稿フォームと投稿一覧 | フォロー中のユーザー一覧 |
| --- | --- |
| ![投稿一覧](docs/screenshots/home.png) | ![フォロー中一覧](docs/screenshots/followings.png) |

## 主な機能

- **ユーザー登録・ログイン・ログアウト**（Laravel Breeze）
- **投稿**：255 文字までの投稿と、自分の投稿の削除（他人の投稿は削除できないようにチェック）
- **フォロー / フォロー解除**：自分自身はフォローできず、同じ人を 2 回フォローできないようにしている
- **タイムライン**：自分とフォロー中のユーザーの投稿を新しい順に表示
- **ユーザー一覧・ユーザー詳細**：詳細ページでは、投稿数・フォロー数・フォロワー数をタブに表示
- **フォロー中 / フォロワー一覧**
- **ページネーション**（1 ページ 10 件）
- **プロフィール画像**：メールアドレスから Gravatar の画像を表示

## 使用技術

| 分類 | 技術 |
| --- | --- |
| バックエンド | PHP 8.2 / Laravel 10 |
| 認証 | Laravel Breeze |
| フロントエンド | Blade / Tailwind CSS / daisyUI / Vite |
| データベース | MySQL 8 |
| 開発環境 | Docker（Laravel Sail） |
| その他 | Gravatar（creativeorange/gravatar） |

## テーブル構成

```
users            ユーザー（Breeze 標準）
  └─ microposts  投稿（user_id, content）
user_follow      フォロー関係（user_id → follow_id）
```

- `users` と `microposts` は 1 対多
- フォローは `users` 同士の多対多で、中間テーブル `user_follow` を使用
  - `user_id` と `follow_id` の組み合わせにユニーク制約をつけて、同じ人を重複してフォローできないようにしている
  - ユーザーが削除されたら、フォロー関係も一緒に削除（`onDelete('cascade')`）

## 工夫した点・学んだこと

- **タイムラインの取得**：フォロー中のユーザーの ID 一覧に自分の ID を加え、`whereIn` でまとめて投稿を取得した。
- **権限チェック**：投稿を削除する前に、ログイン中のユーザーが投稿の持ち主かどうかを確認している。
- **ルーティング**：投稿・フォロー・ユーザー一覧はログインしたユーザーだけが使えるよう、`auth` ミドルウェアでまとめて保護している。
- **リレーション**：`hasMany` と `belongsToMany` を使い、フォロー中・フォロワーの一覧や件数を、モデルのメソッドから取得できるようにした。

## ローカルでの起動方法

Docker Desktop が必要です。

```bash
git clone https://github.com/yuito-code/microposts-2.git
cd microposts-2

# PHP の依存パッケージをインストール（PHP が入っていなくても Docker で実行できる）
docker run --rm -v "$(pwd)":/var/www/html -w /var/www/html \
  laravelsail/php82-composer:latest composer install --ignore-platform-reqs

cp .env.example .env
```

`.env` のデータベース設定を Sail 用に変更します。

```
DB_HOST=mysql
DB_USERNAME=sail
DB_PASSWORD=password
```

```bash
./vendor/bin/sail up -d            # コンテナを起動
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate  # テーブルを作成
./vendor/bin/sail npm install
./vendor/bin/sail npm run build    # CSS / JS をビルド
```

ブラウザで http://localhost を開きます。終了するときは `./vendor/bin/sail down` を実行します。

## 今後やりたいこと

- 投稿の編集機能
- お気に入り（いいね）機能
- Feature テストの追加
