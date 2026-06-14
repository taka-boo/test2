もぎたて（商品登録・一覧表示・検索ページ）

■環境構築
１.リポジトリの設定
　git clone git@github.com:Estra-Coachtech/laravel-docker-template.git
　mv laravel-docker-template test2

２.dockerの設定
　docker-compose up -d --build

３.larabelのインストール
　docker-compose exec php bash
　composer insatll

４.".env"ファイルの作成
　cp .env.example .env
　.envファイルの変数変更
　　　DB_CONNECTION=mysql
　　- DB_HOST=127.0.0.1
　　+ DB_HOST=mysql
　　　DB_PORT=3306
　　- DB_DATABASE=laravel
　　- DB_USERNAME=root
　　- DB_PASSWORD=
　　+ DB_DATABASE=laravel_db
　　+ DB_USERNAME=laravel_user
　　+ DB_PASSWORD=laravel_pass

５.アプリケーションの実行
　php artisan key:generate

６.マイグレーションの実行
　php artisan migrate

７.シーディングの実行
　php artisan db:seed

■使用技術
　・PHP 8.1.34
　・Laravel 8.83.8
　・MqSQL MariaDB 11.8.6
　・nginx 1.21.1

■ER図
　![ER図](./test2-er.png)

■URL
　・開発環境：http://localhost/products/
　・phpMyAdmin:：http://localhost:8080/
