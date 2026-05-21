# 員工出勤請假系統

這是獨立於 HRM 後台的「員工前台系統」，員工可以自行打卡與申請請假。

## 功能

- 員工登入
- 員工首頁
- 上班打卡
- 下班打卡
- 查詢個人打卡紀錄
- 申請請假
- 查詢個人請假紀錄
- RWD 響應式 UI

## 與後台共用資料庫

本系統使用後台 HRM 的 `smart_hrm` 資料庫。

共用資料表：

- employees
- departments
- attendance
- leave_requests

新增資料表：

- employee_accounts

## 安裝方式

1. 先安裝後台 HRM 系統，並匯入後台的 `database.sql`。
2. 將本資料夾放到 XAMPP 的 `htdocs`。
3. 匯入本專案的 `database_employee_portal.sql`。
4. 開啟：

```text
http://localhost/smart_hrm_employee_attendance_leave/login.php
```

## 測試帳號

```text
E001 / 123456
E002 / 123456
E003 / 123456
E004 / 123456
```

## 打卡規則

- 上班時間晚於 09:00:00，狀態會記為「遲到」。
- 下班時間早於 18:00:00，狀態會記為「早退」。
- 一天只能上班打卡一次、下班打卡一次。
