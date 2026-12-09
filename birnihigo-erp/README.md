# Birnihigo Poultry ERP (`birnihigo-erp`)

A standalone **Laravel 13 + Filament 5** ERP built for **Birnihigo Integrated Farms PLC** ([birnihigofarms.com](https://www.birnihigofarms.com/) — _"Where Integrity Is Farmed"_), implementing an ERPNext-compatible inventory, manufacturing, and party engine alongside full poultry, meat processing, cold-chain traceability, and circular-economy organic fertilizer workflows.

## Architecture

```mermaid
flowchart TB
    Operators(("Farm Operators")) -->|creates and operates| Batch

    subgraph Reporting["Reporting Insights (PoultryReports.php & PoultryStatsOverview.php)"]
        RepGrow["Growing Charges Report"]
        RepBatch["Batch Analysis Report"]
        RepDash["Farm Dashboard Totals (PoultryStatsOverview.php)"]
        RepEgg["Net Egg Stock Report"]
        RepFormula["Compare Formula Report"]
        RepProc["Processing & Cold-Chain Report"]
    end

    subgraph Flock["Flock Operations"]
        Breed["Poultry Breed Master (PoultryBreed.php)"]
        Batch["Poultry Batch Flock (PoultryBatch.php)"]
        Shed["Poultry Shed Master (PoultryShed.php)"]
        DailyLog["Poultry Daily Log (PoultryDailyLog.php)"]
        Settings["Poultry Settings (PoultrySettings.php)"]
        Benchmark["Poultry Benchmark Standards (PoultryBenchmark.php)"]
        EggSale["Egg Sale (PoultryEggSale.php)"]
    end

    subgraph FeedMill["Feed Mill"]
        Formula["Feed Formula Recipe (PoultryFeedFormula.php)"]
        FeedProd["Feed Production Run (PoultryFeedProduction.php)"]
    end

    subgraph ContractHatchery["Contract & Hatchery"]
        ChickTransfer["Chick Transfer (PoultryChickTransfer.php)"]
        Hatch["Poultry Hatch Record (PoultryHatch.php)"]
        Hatchery["Poultry Hatchery (Awash Sebat)"]
        Scheme["Growing Charge Scheme (PoultryGrowingChargeScheme.php)"]
        Farmer["Contract Farmer (PoultryFarmer.php)"]
    end

    subgraph Vaccination["Vaccination"]
        VaxRecord["Vaccination Record (PoultryVaccinationRecord.php)"]
        VaxTemplate["Vaccination Schedule Template"]
        VaxDue["Vaccination Due List (PoultryVaccinationDue.php)"]
    end

    subgraph Processing["Birnihigo Processing, Cold-Chain & Circular Economy"]
        ProcBatch["Processing Batch (PoultryProcessingBatch.php)"]
        ColdChain["Cold-Chain Checkpoint (PoultryColdChainCheckpoint.php)"]
        Fertilizer["Organic Fertilizer (PoultryOrganicFertilizer.php)"]
    end

    ERP["ERP Stock & Manufacturing (StockService.php & ManufacturingService.php)"]

    RepGrow -->|queries contract batches| Batch
    RepBatch -->|queries batch table| Batch
    RepDash -->|sums today logs| DailyLog
    RepEgg -->|queries egg production| DailyLog
    RepEgg -->|queries egg sales| EggSale
    RepFormula -->|queries feed formulas| Formula
    RepProc -->|queries processing & cold chain| ProcBatch

    DailyLog -->|recalculates performance| Batch
    DailyLog -->|reads eggs per tray| Settings
    DailyLog -->|queries benchmarks| Benchmark
    DailyLog -->|creates Stock Entry| ERP

    Batch -->|reads capacity & warehouse| Shed
    Batch -->|calls rate lookup| Scheme
    Batch -->|validates contract farmer| Farmer
    Batch -->|loads breed template| VaxTemplate
    Batch -->|creates due rows| VaxDue

    ChickTransfer -->|moves chicks into batch| Batch
    ChickTransfer -->|validates against hatch| Hatch
    Hatch -->|records hatch output| Hatchery

    VaxRecord -->|closes due vaccination| VaxDue
    VaxTemplate -->|generates schedule| VaxDue

    Formula -->|creates BOM & Work Order| ERP
    FeedProd -->|wraps Work Order| ERP

    ProcBatch -->|processes live birds| Batch
    ProcBatch -->|creates cold-storage Stock Entry| ERP
    ColdChain -->|tracks HACCP temps| ProcBatch
    Fertilizer -->|collects litter| Batch
    Fertilizer -->|creates fertilizer Stock Entry| ERP
```

## Operations Footprint

- **Production Base:** Awash Sebat, Afar Region, Ethiopia (115,000-egg hatchery, 4 broiler houses, 6 t/hr feed mill, 2,000+ birds/hr Halal & HACCP processing & blast-freezing cold storage)
- **Corporate Liaison Office:** Garad Building, Kazanchis, Addis Ababa
- **Default Admin Login:** `admin@birnihigofarms.com` / `birnihigo123`

## Local Setup

```powershell
cd birnihigo-erp
php artisan migrate
php artisan db:seed
php artisan serve
```

Then open `http://127.0.0.1:8000/admin` (or serve `birnihigo-erp/public` via Laragon for faster multi-threaded loading).

## Testing

```powershell
php artisan test --filter=BirnihigoErpTest
```
