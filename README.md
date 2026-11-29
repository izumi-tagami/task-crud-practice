# task-crud-practice

## 概要
COACHTECH 教材 Tutorial 11-2「タスク管理APIのCRUD実装」で作成した成果物です。
TaskControllerを作成し、Postmanで動作確認をしました。

## 使用技術
- PHP 8.x
- Laravel 10.x
- REST API（CRUD）
- API Resources、FormRequest（バリデーション）
（**他に使ったものがあれば追記してください**）

## 学んだこと
- TaskControllerにCRUD操作のコードを書けるようになった。
- HTTPデータコードを正しく理解できた。
- PostmanでGET,POST,PUT,DELETEのテストを行い正しく操作できた。

## 動作確認
GET：http://localhost/api/tasks/1（200成功）
POST：http://localhost/api/tasks/（201成功）
PUT:http://localhost/api/tasks/1（200成功）、http://localhost/api/tasks/9999（422）
DELETE：http://localhost/api/tasks/1（204成功）
# task-crud-practice
