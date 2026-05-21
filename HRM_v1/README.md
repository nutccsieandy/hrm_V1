# SmartHRM 智慧人力資源系統

這是一套 PHP + MySQL + Bootstrap RWD 的企業內部 HRM 後台系統雛形。

## 本版調整

已移除側邊欄後面四個欄位：

- 薪資管理
- 績效考核
- 教育訓練
- 系統設定

目前保留核心 HRM 功能：

- 儀表板
- 員工資料管理
- 部門管理
- 考勤管理
- 請假管理

## 功能

- 登入頁
- 儀表板
- 員工資料新增、查詢、修改、刪除
- 部門管理
- 考勤查詢
- 請假新增與審核
- Bootstrap RWD 響應式後台 UI

## 安裝方式

1. 將 `smart_hrm_php_mysql_revised` 放到 XAMPP 的 `htdocs` 目錄。
2. 啟動 Apache 與 MySQL。
3. 開啟 phpMyAdmin。
4. 匯入 `database.sql`。
5. 瀏覽器開啟：

```text
http://localhost/smart_hrm_php_mysql_revised/login.php
```

## 測試帳號

```text
帳號：admin
密碼：admin123
```

## 注意

目前為教學與專題展示版本，登入密碼使用純文字。正式系統應改用 `password_hash()` 與 `password_verify()`。
