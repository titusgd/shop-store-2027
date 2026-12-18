# 購物平台 2027（shop-store-2027）MVP 開發 Todo List

- **依據文件**：`documents/` 下五份定稿規格（決策紀錄、電商實務規則、MVP 功能規格書 v0.1、系統架構與資料庫設計 v0.1、UI/UX 設計規範與頁面規劃 v0.1）
- **交付規範**：採**小 PR、分階段交付（PR #2 ～ PR #7）**；每張 PR 皆須通過 PHPUnit Feature／Unit 測試、Laravel Pint 檢查、確認無 `.env` 或密鑰外洩，由 PM 審查後以 Squash and merge 合併至 `main`。
- **開發原則**：
  - **時區**：資料庫與 `app.timezone` 維持 `UTC`，新增 `app.business_timezone = Asia/Taipei`（UTC+8）供前後台顯示與排程基準使用。
  - **繁簡雙語（`zh-TW` / `zh-CN`）**：採獨立翻譯表與兩岸電商用詞語系檔分開維護，缺譯 fallback 回 `zh-TW`。
  - **多幣別（`TWD` / `CNY`）**：以 `TWD` 為基準，`DECIMAL(12,2)`＋`bcmath`（`ROUND_HALF_UP`，TWD 0 位小數／CNY 2 位小數）；單品換算進位後乘數量加總，再加上進位後運費；訂單建立即鎖定快照。
  - **架構與前端**：金額／庫存／訂單狀態機等核心邏輯一律寫在 Service 層；前後台皆採 Laravel Blade + Tailwind CSS v4 + Alpine.js（手機優先 RWD，以 `375px` / `1280px` 驗收）。

---

## 階段一：地基與後台商品（AC-01 ～ AC-13）

### PR #2（階段一 A）｜核心地基、雙 Guard 認證與後台基礎設定
**模組**：全域共用 3.1～3.3、B-01、B-05、B-06、B-07、B-08（系統參數與管理者帳號）｜**驗收**：AC-01～AC-03、AC-05～AC-07、AC-12、AC-13

- [ ] **時區、多語系與幣別服務**：
  - `app.timezone = UTC`、`app.business_timezone = Asia/Taipei` 與時間顯示輔助。
  - 繁簡語系 Middleware（`zh-TW` / `zh-CN`）、兩岸獨立電商用詞語系檔、缺譯 fallback 回 `zh-TW`。
  - `CurrencyService`（`bcmath`、`ROUND_HALF_UP`、TWD 整數／CNY 兩位小數）。
- [ ] **核心 Migrations & Seeders**：
  - 建立 `currencies`、`system_settings`、`shipping_zones`（+ `shipping_zone_translations`）、`offline_payment_accounts`、`admins`。
  - Seeder 預置 TWD／CNY、四區配送（`TW_MAIN` 100 TWD / 7 天、`TW_ISLAND` 220 TWD / 7 天、`CN_MAINLAND` 350 TWD / 14 天、`OVERSEAS_OTHER` 600 TWD / 14 天預設停用）、`system_settings`（`payment_due_hours=48`、`payment_reject_extend_hours=24`、`proof_image_required=0`，不重複存自動結案天數）、預設 `super_admin`。
- [ ] **雙 Guard 認證與權限隔離（B-01）**：前台 `web` 與後台 `admin` 認證分離、`/admin/login` 與 `/admin/*` 保護、`super_admin` 與 `operator` Policy（一般會員與 `operator` 越權回 403，AC-07）。
- [ ] **Design Tokens、共用元件與後台版型（B-01）**：`resources/css/app.css` `@theme` 定義色票（`#FAF9F6` / `#2C2A27` / `#7C6A58`）與字型（`Noto Sans TC`/`SC`＋`Inter`＋`tabular-nums`）；抽出 `<x-ui.button>`、`<x-ui.badge>`、`<x-ui.input>`、`<x-ui.toast>`、`<x-order-status-badge>`；完成後台側欄／頂欄與儀表板骨架。
- [ ] **B-05 配送區域與運費設定（限 `super_admin`）**：四區分區多語系 CRUD、運費（TWD）、`auto_complete_days` 單一來源、預留 `free_shipping_threshold_twd`、停用不顯示（AC-06、AC-13）。
- [ ] **B-06 幣別與匯率設定（限 `super_admin`）**：`rate_from_twd` 維護與即時生效，不影響歷史訂單快照（AC-03、AC-05）。
- [ ] **B-07 線下收款帳戶設定（限 `super_admin`）**：依幣別維護 TWD／CNY 收款資訊與 CNY QR Code 上傳；啟用中幣別的最後一組啟用帳戶不可停用或刪除（AC-12）。
- [ ] **B-08 系統參數與管理者帳號（限 `super_admin`）**：系統參數（付款期限 12～168 小時、退回順延時數、憑證是否必填）與管理者帳號管理（會員管理於 PR #5 補齊）。
- [ ] **測試**：`CurrencyService` 精度進位、雙 Guard 隔離、`super_admin` vs `operator` 403、分區與最後收款帳戶保護、Seeder 冪等測試。

### PR #3（階段一 B）｜後台分類、商品、多規格 SKU 與庫存管理
**模組**：全域 3.4、B-02、B-03｜**驗收**：AC-08～AC-11

- [ ] **商品與庫存 Migrations & Models**：`categories`（+ `category_translations`）、`products`（+ `product_translations`、`product_images`）、`product_options`、`product_option_values`（+ translations）、`product_skus`（+ `product_sku_translations`）、`inventory_logs`。
- [ ] **B-02 商品分類管理**：多語系分類 CRUD、階層／排序、啟停用；底下仍有關聯商品時阻擋刪除並提示原因（AC-08）。
- [ ] **B-03 商品與多規格 SKU 管理**：多語系 Tab 編輯器、單規格（預設 SKU）與多規格（顏色 × 尺寸等）建立、唯一 `sku_code`、獨立 `price_twd` 與 `stock`、圖片上傳驗證（JPG/PNG/WebP ≤ 5MB、排序與刪除）、上下架與 SKU 啟停用（下架／停用前台回 404，AC-09、AC-11）。
- [ ] **B-03 庫存異動稽核**：後台手動調整庫存必填原因，強制記錄 `before_qty`、`after_qty`、`change_qty`、`type=manual_adjust`、操作管理者與備註至 `inventory_logs`，並提供異動紀錄查詢（AC-10）。
- [ ] **測試**：分類刪除保護、SKU 唯一性、圖片格式與大小驗證、下架／停用 404、多語系 fallback、`inventory_logs` 稽核測試。

---

## 階段二：前台瀏覽與會員系統（AC-04～AC-06、AC-14～AC-19）

### PR #4（階段二 A）｜日系簡約前台版型、首頁、分類搜尋與商品詳情頁
**模組**：F-01、F-02、F-03、F-04｜**驗收**：AC-01～AC-06、AC-11、AC-14～AC-16

- [ ] **F-01 全站共用版型與語系／幣別切換**：日系簡約選物店風格、Sticky Header（`56px` / `68px`）、繁簡與 TWD／CNY 即時切換（存 Session/Cookie）且停留原頁、缺譯 fallback（AC-01～AC-03）。
- [ ] **F-02 首頁**：主視覺、精選分類入口、最新上架商品列表（`<x-product-card>` `4:5` 比例，僅顯示上架商品與有效 SKU 價格）。
- [ ] **F-03 分類與雙語搜尋頁**：分類篩選（手機 Bottom Sheet 篩選抽屜）、繁簡雙語關鍵字搜尋（同時命中繁中與簡中翻譯欄位）、排序（最新／價格低到高／價格高到低）與分頁（AC-14）。
- [ ] **F-04 多規格商品詳情頁**：多圖輪播、Alpine.js 即時切換規格更新售價與庫存、庫存 0 標示缺貨禁止加購、數量上下限前後端驗證、手機底部固定加入購物車 CTA、下架回 404（AC-11、AC-15、AC-16）。
- [ ] **測試**：語系 fallback 與幣別切換持久性、雙語搜尋排序分頁、下架商品／SKU 404 與禁止加購測試。

### PR #5（階段二 B）｜會員系統、跨境收件地址簿與後台會員管理
**模組**：F-05、B-08（會員管理）｜**驗收**：AC-18、AC-19

- [ ] **會員與地址 Migrations & Models**：`users`（含停權欄位）、`user_addresses`（相容台灣 `+886`／中國大陸 `+86` 跨境欄位：國家／地區、省市區、詳細地址、郵遞區號、國碼、預設地址）。
- [ ] **F-05 前台會員認證與地址簿**：註冊、登入、登出、忘記／重設密碼、個人資料修改；停權會員阻擋登入且既有 Session 即時失效；台灣／大陸地址簿 CRUD 與預設地址切換，以 Policy 防 IDOR（AC-18、AC-19）。
- [ ] **B-08 後台會員管理**：會員列表／查詢、檢視基本資料與歷史訂單、停權與復權切換。
- [ ] **測試**：註冊／登入／停權即時失效、地址簿 CRUD 與跨帳號 IDOR 403 防護測試。

---

## 階段三：購物車、下單、對帳出貨與排程（AC-17、AC-20～AC-40）

### PR #6（階段三 A）｜購物車、跨境結帳下單與防超賣
**模組**：F-06、F-07、付款抽象層（`PaymentGatewayInterface`）｜**驗收**：AC-04、AC-17、AC-20～AC-26

- [ ] **購物車／訂單／付款 Migrations & Models**：`carts`、`cart_items`、`orders`、`order_items`、`order_status_logs`、`payments`。
- [ ] **F-06 購物車**：訪客 Session 購物車、登入／註冊後自動合併同 SKU（不超過可用庫存）、修改數量與移除、下架或庫存不足異常標示與阻擋結帳、未登入結帳導向登入後返回（AC-17、AC-20、AC-21）。
- [ ] **F-07 單頁分區結帳頁與下單（`InventoryService` + `OrderService`）**：
  - 依收件地篩選配送區（`TW` 僅顯示台灣區、`CN` 顯示跨境與關稅／實名清關提示）（AC-22）。
  - 交易內依 `product_sku_id` 排序悲觀鎖（`SELECT ... FOR UPDATE`）原子預扣庫存防超賣防 Deadlock，寫入 `inventory_logs`（`order_reserve`）（AC-23、AC-24）。
  - 鎖定訂單快照：幣別、匯率、小數位數、商品／SKU 名稱、單品換算價、運費、`grand_total_twd`、收件地址快照、配送區 `auto_complete_days`、付款截止時間（預設 +48h 標示 UTC+8），並清空已結帳品項（AC-04、AC-25、AC-26）。
  - 透過 `PaymentGatewayInterface`（`OfflineBankTransferGateway`）建立線下付款 `payments` 紀錄與初始 `order_status_logs`，並寄送多語系訂單成立通知信。
- [ ] **測試**：訪客合併購物車、改匯率不影響歷史快照、庫存不足阻擋、併發搶最後 1 件防超賣測試。

### PR #7（階段三 B）｜匯款回報、後台對帳出貨、排程與全量驗收
**模組**：F-08、B-01（營收與待辦數據補齊）、B-04、J-01、J-02、Email 通知｜**驗收**：AC-26～AC-40

- [ ] **F-08 訂單中心與線下匯款回報**：
  - 下單完成頁與訂單詳情頁共用 `<x-payment-info-card>`（4 步進度條、依鎖定幣別顯示收款帳戶＋一鍵複製、48h 截止時間、退回原因磚紅警示盒）（AC-25）。
  - 匯款回報表單（金額、時間、後五碼／流水號、憑證圖 JPG/PNG/WebP ≤ 5MB 存私有磁碟，透過 Policy 授權路由串流讀取，非本人／非管理者回 403），送出轉 `payment_verifying` / `reported`（AC-27、AC-28）。
  - 買家僅於 `pending_payment + unpaid` 可取消並原子回補庫存；`shipped` 可點「確認收貨」轉 `completed`（AC-29、AC-35）。
- [ ] **B-04 後台並排對帳、出貨與取消**：
  - 訂單篩選、並排核對畫面（訂單金額＋買家回報資訊＋憑證預覽）、完整 `order_status_logs` 歷程檢視（AC-39）。
  - **確認收款**（含未回報直接確認收款）→ `processing` / `paid`，寄確認收款信（AC-30、AC-32）。
  - **退回重填**（必填原因）→ 回到 `pending_payment` / `unpaid`，`payment_due_at` 順延 `max(原截止, now()) + 24 小時`，寄退回通知信（AC-31）。
  - **出貨**（必填物流商與追蹤單號）→ `shipped`，寄出貨通知信（AC-33）。
  - **後台取消**（含已付款訂單必填原因轉 `cancelled` / `refunded`）→ 訂單行鎖冪等回補庫存並寫入 `inventory_logs`（`order_cancel_release`）（AC-34）。
  - 補齊 **B-01** 儀表板待對帳／待出貨統計與跨幣別營收統計（以 `grand_total_twd` 加總）（AC-26）。
- [ ] **J-01 & J-02 系統排程與多語系 Email**：
  - `orders:cancel-expired`（每 10 分鐘、`withoutOverlapping()`）：交易內加行鎖二次確認仍為 `pending_payment + unpaid` 才取消並冪等回補庫存，**絕不誤殺** `payment_verifying`（AC-36、AC-37）。
  - `orders:auto-complete`（每日台灣時間 03:00）：依 `shipping_zones.auto_complete_days` 自動結案並寫入 `system` 日誌（AC-38）。
  - 完整 5 種多語系 Email 通知（下單成立、確認收款、退回重填、已出貨、逾期取消）。
- [ ] **整合與 RWD 驗收測試**：憑證 403、退回順延 24h、重複取消冪等、排程防誤殺、全量 AC-01～AC-40 驗證，以及 `375px`/`390px` 手機與 `1280px+` 桌機 RWD 無溢位／主要點擊熱區 ≥ `44×44px` 檢查（AC-40）。

---

## 上線前營運準備（營運落地檢查）

- [ ] 確認正式環境 TWD／CNY 收款帳戶資訊、收款 QR Code 與初始匯率。
- [ ] 確認各配送分區正式運費（台灣本島／離島／中國大陸）與自動結案天數（台灣 7 天／跨境 14 天）。
- [ ] 審核 5 種訂單狀態 Email 通知的繁簡文案（成立、收款確認、退回重填、出貨、取消）與中國大陸清關提示文案。
- [ ] 若需保密，確認 GitHub `titusgd/shop-store-2027` 權限設定（Private / Public）。
