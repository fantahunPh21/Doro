# Birnihigo Poultry ERP — User Manual

**Organization:** Birnihigo Integrated Farms PLC ([birnihigofarms.com](https://www.birnihigofarms.com/))  
**Operations Base:** Awash Sebat, Afar Region, Ethiopia | **Liaison Office:** Garad Building, Kazanchis, Addis Ababa  
**Platform:** Laravel 13 + Filament 5 (`birnihigo-erp`)

---

## 1. Signing In, Profile & Security

1. Open `/admin` (locally `http://127.0.0.1:8000/admin` or on production `https://birnihigo.qenzogames.com/admin`).
2. Sign in with your assigned email and password (default seeded admin: `admin@birnihigofarms.com` / `birnihigo123`).
3. **Top-Right User Menu**:
   - **Profile**: Update your Name and Email.
   - **Change Password**: Opens a modal requiring your **Current Password**, **New Password** (min 8 characters), and **Confirm New Password**.
   - **Theme Toggle**: Switch between Light Mode and **Birnihigo Dark Mode** (`#1C1309`).
   - **Sign out**: Ends your session.

---

## 2. Dashboard & Notifications

- **KPI Overview (8 Cards)**: Active Batches, Total Active Birds, Pending Vaccinations, Active Feed Formulas, Eggs Produced Today, Feed Consumed Today (Kg), Mortality Today, and Culled Today.
- **Charts**:
  - *7-Day Feed Consumed (Kg) & Mortality* bar chart.
  - *Live Birds by Shed (Awash Sebat)* doughnut chart.
- **Active Flock Performance Table**: Live summary of active batches with Shed, Breed, Source, Live Birds, Mortality, Feed (Kg), FCR, and CFCR. Click any batch row to open it.
- **Notification Bell (Top-Right)**: Receives persistent database alerts for:
  - **Cold-Chain HACCP Alerts** (temperature above `target_max_temp_c`).
  - **Low Stock Alerts** (when a `Bin` drops to `<= 100` on Material Issue).
  - **Processing Batch Submitted** confirmations.
  - **Due / Overdue Vaccinations** (via `php artisan poultry:send-alerts`).

---

## 3. Setup & Settings (System Manager)

- **Companies** (`Setup & Settings -> Companies`): Configure company name, abbreviation (`BIF`), currency (`ETB`), country (`Ethiopia`), and upload a **Company Logo** (automatically updates both the topbar logo and browser tab favicon).
- **Poultry Settings** (`Setup & Settings -> Poultry Settings`): Configure `Eggs Per Tray` (default `30`), Default Company, Operations Site (`Awash Sebat, Afar Region`), Liaison Office, Hatchery Capacity (`115,000` eggs), Feed Mill Capacity (`6 t/hr`), Processing Capacity (`2,000 birds/hr`), and Halal/HACCP references.
- **Roles & Permissions** (`Setup & Settings -> Roles & Permissions`): Create or edit roles and select exact allowed modules & pages from the searchable checklist.
- **Users** (`Setup & Settings -> Users`): Create users, assign one or more Roles, and optionally grant direct module/page permissions.

---

## 4. Inventory & Manufacturing (ERP Core)

- **UOMs & UOM Conversion Factors**: Define units (`Kg`, `Nos`, `Bag`, `Tray`) and conversion factors (e.g., `1 Bag = 50 Kg`, `1 Tray = 30 Nos`).
- **Items & Item Groups**: Manage raw materials (`RAW-MAIZE`, `RAW-SOYA`, `RAW-PREMIX`), feeds (`BIF-FEED-STARTER`), processed meat (`BIF-WHOLE-HALAL`, `BIF-BREAST-FILLET`), day-old chicks, and organic fertilizer.
- **Warehouses & Bins**: View real-time stock quantities, moving-average valuation rates, and stock values per `(Item, Warehouse)` in **Bins**.
- **Stock Entries**: Create `Material Receipt`, `Material Issue`, `Material Transfer`, or `Manufacture` entries with line items. Use row actions **Submit** (updates `Bin` & `StockLedgerEntry`, enforcing non-negative stock) and **Cancel** (reverses stock).
- **BOMs & Work Orders**: Manage Bills of Materials and click **Complete** on a Work Order to consume raw materials from `Source Warehouse` and receive finished feed into `Target Warehouse`.

---

## 5. Flock Management

1. **Sheds & Breeds**: Define sheds (e.g., `Awash Broiler House 1`–`4`, capacity `25,000`, `Default Feed Warehouse`) and breeds (`Cobb 500`, `Ross 308`).
2. **Benchmarks**: Set standard mortality %, feed per bird (g), and body weight (g) by breed and age in days.
3. **Batches**:
   - Create a `Poultry Batch` (`PB-YYYY-#####`). Shed capacity is validated automatically, and `Feed Warehouse` defaults from the shed.
   - If `Flock Source` is `Contract`, select a **Farmer** and **Growing Charge Scheme**.
   - On creation, `Vaccination Due List` rows are automatically generated from the active breed template.
   - Performance metrics (`Current Bird Count`, `Total Mortality`, `Cumulative Feed Kg`, `FCR`, `CFCR`) are derived strictly from submitted Daily Logs.
   - Use **Close Batch** when the flock cycle ends, or **Calc Growing Charge** for contract flocks.
4. **Daily Logs**:
   - Record one log per batch per date (`DL-YYYY-#####`) with cause-coded **Mortality Entries**, **Cull Count**, **Feed Consumed** (in Kg or alternate UOM such as `Bag`), **Average Body Weight (g)**, **Egg Entries** (auto-computing opening/closing counts, trays, `HDEP %`, and `Damage %`), and **Expenses**.
   - Click **Submit** to post a `Material Issue` Stock Entry for feed and recalculate batch performance.

---

## 6. Vaccination

1. **Vaccination Schedule Template**: Define breed-specific schedules with age in days, vaccine name, route, and dosage.
2. **Vaccination Due List**: View `Pending` and `Completed` dues per batch.
3. **Vaccination Records**: Log an administered vaccine linked to a due row and click **Submit** to mark the due item `Completed` (cancelling reverts it to `Pending`).

---

## 7. Feed Mill

1. **Feed Formulas**: Define recipe batch size (`Kg`), raw materials/additives (auto-computing inclusion `%`), and nutrient profiles. Click **Create / Update BOM** to sync an ERP `Bom`.
2. **Feed Production**: Plan production batches (computing `Planned Qty Kg` and `Yield %` against `Actual Output Kg`) and click **Create Work Order** to generate the manufacturing Work Order.

---

## 8. Hatchery & Contract Farming

- **Hatchery & Hatches**: Track egg sets (`115,000`-egg Awash Sebat Hatchery), incubation dates, `Estimated Chicks`, and `Actual Chicks`.
- **Chick Transfers**: Transfer hatched chicks into a `Poultry Batch` and click **Submit** (validated against remaining un-transferred chicks on the hatch).
- **Farmers & Growing Charge Schemes**: Maintain outgrower partners and weight-bracket payout rates (`ETB/Kg`).

---

## 9. Processing, Cold Chain & Circular Economy

1. **Processing Batches**: Record Halal-certified, HACCP-cleared slaughtering from a `Poultry Batch` (validated against live un-processed birds), dressed output weights/packaging (`Vacuum-Sealed`, `Blast-Frozen Carton`, etc.), and target cold-storage warehouse. Click **Submit** to compute `Dressing Yield %` and post a `Material Receipt` Stock Entry into cold storage.
2. **Cold Chain Checkpoints**: Log stage (`Blast Freezing`, `Cold Storage`, `In Transit`, `Distribution Hub`, `Export Dispatch`), location, seal number, and temperature (`°C`). Status automatically evaluates to `Compliant` or `Alert` (triggering a danger notification if above `Target Max Temp`).
3. **Organic Fertilizer**: Record raw poultry litter collected and processed organic fertilizer (`Kg`), computing `Conversion Yield %`. Click **Submit** to receive bagged fertilizer into ERP inventory.

---

## 10. Sales & Reports

- **Customers & Egg Sales**: Manage buyers and record egg sales (`PoultryEggSale`), validated against net available egg stock per grade (`Produced - Sold`).
- **Poultry & ERP Reports** (`Reports -> Poultry & ERP Reports`):
  - Includes 14 interactive reports: *Batch Analysis, Mortality, Feed Consumption, Bodyweight, Egg Production, Net Egg Stock, Growing Charges, Chick Stock, Feed Production Summary, Compare Formula, Vaccination, Processing & Cold Chain Traceability, Organic Fertilizer Summary,* and *Inventory Bin Balance*.
  - Filter by **Flock Batch** and **Date Range**, and export any report to **Excel (`.xlsx`)**, **PDF (`.pdf`)**, or **CSV (`.csv`)**.
