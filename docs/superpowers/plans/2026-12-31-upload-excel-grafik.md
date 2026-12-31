# Upload Excel/CSV → Grafik & Tabel — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Let an admin upload an Excel/CSV file per chart so it renders automatically as a Chart.js chart (bar/pie/line) or a table, replacing the manual `label | value` typing.

**Architecture:** Extend each chart block in the `dashboard_contents` JSON from `data:[{label,value}]` to `{chartType, columns[], rows[][]}`. A PHP service parses uploaded spreadsheets into `{columns, rows}`; an AJAX endpoint feeds the live admin preview; `ContentController` saves the structured data (from a hidden JSON field) on submit. Chart.js renders charts on both the public page and the admin preview. A lazy normalizer keeps old-shape saved content working.

**Tech Stack:** Laravel 13 / PHP 8.3, Blade, Tailwind 4 + Vite 8, PostgreSQL, `phpoffice/phpspreadsheet`, `chart.js`, PHPUnit.

**Spec:** `docs/superpowers/specs/2026-12-31-upload-excel-grafik-design.md`

## Global Constraints

- Follow Laravel conventions; run `vendor/bin/pint --dirty --format agent` before each commit.
- Do not add tables/migrations; content stays in `dashboard_contents` id=1 JSON.
- Approved new deps only: `phpoffice/phpspreadsheet`, `chart.js`. No others.
- No external/cloud data egress; everything on-prem.
- Numeric bounds reused from existing code: finite, `>= 0`, `<= 1_000_000_000_000`; max 500 data rows; max 12 series columns.
- UI copy in Indonesian, matching existing admin tone.

## Review Focus

- **CSV with Indonesian number format** (`1.234,5`): parser must yield `1234.5`, not break — covered in Task 1.
- **Old saved content** (blocks with `data` but no `columns/rows/chartType`): must still render — normalizer covered in Task 2.
- **Upload with non-numeric cells in a value column**: rejected with a clear Indonesian message — covered in Task 1 / Task 3.
- **A `pie` chart given multi-series data**: renders using the first series only, no crash — covered in Task 4.
- **Submit with the hidden structured field empty** (admin never uploaded): keeps the chart empty/placeholder, does not error — covered in Task 3.

---

### Task 1: SpreadsheetDatasetParser service + dependency

**Files:**
- Modify: `composer.json` (via `composer require phpoffice/phpspreadsheet`)
- Create: `app/Services/SpreadsheetDatasetParser.php`
- Test: `tests/Feature/SpreadsheetDatasetParserTest.php`

**Interfaces:**
- Produces: `SpreadsheetDatasetParser::parse(UploadedFile $file): array` returning `array{columns: list<string>, rows: list<list<string|int|float>>}`. Throws `Illuminate\Validation\ValidationException` (key `file`) on invalid input. Row cells: index 0 string label, rest int|float.

- [ ] **Step 1: Install dependency** — Run `composer require phpoffice/phpspreadsheet --no-interaction`.
- [ ] **Step 2: Write failing tests** in `SpreadsheetDatasetParserTest.php`:
  - `test_parses_csv_into_columns_and_rows` — a CSV `Kategori,Jumlah\nBandar Lampung,1200\nMetro,800` → `columns == ['Kategori','Jumlah']`, `rows == [['Bandar Lampung',1200],['Metro',800]]`.
  - `test_parses_indonesian_number_format` — cell `1.234,5` → `1234.5`.
  - `test_parses_multi_series` — 3-column header → `columns` length 3, each row length 3.
  - `test_rejects_non_numeric_value_cell` — value cell `abc` → `ValidationException`.
  - `test_rejects_too_many_rows` — 501 data rows → `ValidationException`.
  - `test_rejects_too_many_columns` — 13 series columns → `ValidationException`.
  - `test_rejects_empty_file` — header only / no rows → `ValidationException`.
  - `test_rejects_out_of_range_value` — value `2_000_000_000_000` → `ValidationException`.
  Build files with `UploadedFile::fake()` writing real bytes to a temp path (CSV via `file_put_contents`; XLSX via a small PhpSpreadsheet writer helper in the test).
- [ ] **Step 3: Run** `php artisan test --filter=SpreadsheetDatasetParserTest` — Expected: FAIL (class missing).
- [ ] **Step 4: Implement** `parse()`: load via `IOFactory::load($file->getRealPath())`, read worksheet 1 to array, first row = `columns` (trimmed strings), remaining = `rows`. Normalize each value cell: if string, apply Indonesian normalization (remove `.`, replace `,` with `.`) then validate numeric/bounds; keep int when whole. Enforce limits. Throw `ValidationException::withMessages(['file' => '...'])` with Indonesian messages on any violation.
- [ ] **Step 5: Run** `php artisan test --filter=SpreadsheetDatasetParserTest` — Expected: PASS.
- [ ] **Step 6:** `vendor/bin/pint --dirty --format agent`, then commit `app/Services/SpreadsheetDatasetParser.php`, its test, `composer.json`, `composer.lock`.

---

### Task 2: Block model normalizer (backward compatibility)

**Files:**
- Modify: `app/Models/Dashboard.php`
- Test: `tests/Feature/DashboardBlockNormalizerTest.php`

**Interfaces:**
- Produces: every chart block returned by `Dashboard::homepage()` / `fromArray()` has keys `chartType` (one of bar|bar-horizontal|pie|line|table), `columns` (list<string>), `rows` (list<list>). `chart()` helper signature gains chart type: `chart(string $title, int $span, string $size, string $tone = 'white', string $chartType = 'bar'): array` producing `columns: ['Kategori','Jumlah']`, `rows: []`.

- [ ] **Step 1: Write failing tests** in `DashboardBlockNormalizerTest.php`:
  - `test_old_shape_block_is_normalized` — `fromArray()` on content whose chart block has `['data'=>[['label'=>'A','value'=>5]], 'size'=>'table']` and no `columns`/`chartType` → block gets `chartType==='table'`, `columns===['Kategori','Jumlah']`, `rows===[['A',5]]`.
  - `test_old_non_table_defaults_to_bar` — old block `size!=='table'` with data → `chartType==='bar'`.
  - `test_homepage_defaults_have_structured_keys` — every chart block of `Dashboard::homepage()` has `chartType`, `columns`, `rows` keys.
- [ ] **Step 2: Run** `php artisan test --filter=DashboardBlockNormalizerTest` — Expected: FAIL.
- [ ] **Step 3: Implement** a private `normalizeBlock(array $block): array` called inside `fromArray()` (map over every page's blocks) and update the `chart()` helper + all `reportPages()` calls to pass an explicit `$chartType` (default `bar`, `table` for the `size:'table'` blocks, `line` for the blocks titled "Tren ...", `pie` for "Jenis Kelamin" blocks). Normalizer: if block type chart and no `columns`, derive from legacy `data`; set `chartType` from legacy `size` (`table`→`table`, else `bar`); drop nothing else.
- [ ] **Step 4: Run** `php artisan test --filter=DashboardBlockNormalizerTest` — Expected: PASS.
- [ ] **Step 5:** Pint, then commit `app/Models/Dashboard.php` + test.

---

### Task 3: ContentController — structured save, parse endpoint, template download

**Files:**
- Modify: `app/Http/Controllers/Admin/ContentController.php`, `routes/web.php`
- Test: `tests/Feature/AdminChartDataTest.php`

**Interfaces:**
- Consumes: `SpreadsheetDatasetParser::parse()` (Task 1); normalized blocks (Task 2).
- Produces: routes `admin.content.chart.parse` (`POST /admin/content/{slug}/chart/{index}/parse`) returning JSON `{columns, rows}`; `admin.content.chart.template` (`GET /admin/content/{slug}/chart/{index}/template`) returning a CSV download. `updatePage` reads `blocks[i][chartType]` and `blocks[i][data]` (JSON string `{columns, rows}`), validates, stores into the block.

- [ ] **Step 1: Write failing feature tests** (`actingAs` an admin user; use `User::factory()->admin()`):
  - `test_parse_endpoint_returns_columns_and_rows` — POST a fake CSV → 200 JSON with `columns` + `rows`.
  - `test_parse_endpoint_rejects_bad_file` — non-numeric CSV → 422.
  - `test_update_page_saves_structured_chart_data` — PUT page with `blocks[0][chartType]=pie` and `blocks[0][data]` = `{"columns":["Kategori","Jumlah"],"rows":[["A",5]]}` → `DashboardContent::find(1)` block 0 has that chartType/columns/rows.
  - `test_update_page_with_empty_data_keeps_chart_empty` — `blocks[i][data]` empty → block `rows===[]`, no error, redirect 302.
  - `test_template_endpoint_downloads_csv` — GET → 200, `Content-Disposition: attachment`, body first line contains the chart's column headers.
  - `test_parse_endpoint_requires_admin` — guest → redirect to login.
- [ ] **Step 2: Run** `php artisan test --filter=AdminChartDataTest` — Expected: FAIL.
- [ ] **Step 3: Implement**:
  - Add the two routes inside the existing `admin` + `auth`+`admin` group (parse/template behind auth; follow existing group).
  - `parseChart(Request, slug, index)`: validate `file` (`required,file,mimes:xlsx,xls,csv,txt,max:4096`), call parser, return `response()->json($result)`; `ValidationException` surfaces as 422 automatically.
  - `chartTemplate(slug, index)`: build CSV from the block's current `columns` (fallback `['Kategori','Jumlah']`) + one example row, `response()->streamDownload`.
  - Rewrite the chart branch of `updatePage`: rule `blocks.*.chartType` in the allowed set; `blocks.*.data` `nullable,string`; decode JSON, validate shape with the same bounds as the parser (reuse a shared validator — extract parser's row-validation into a public static `validateColumnsRows(array $columns, array $rows): array` and call it from both). Remove `parseDataset()`.
- [ ] **Step 4: Run** `php artisan test --filter=AdminChartDataTest` — Expected: PASS.
- [ ] **Step 5:** Pint, commit controller + routes + test.

---

### Task 4: Chart.js rendering on the public page

**Files:**
- Modify: `package.json` (via `npm i chart.js`), `resources/js/app.js` (or new `resources/js/charts.js` imported by `app.js`), `resources/views/dashboard/partials/report-page.blade.php`
- Test: `tests/Feature/DashboardChartRenderTest.php`

**Interfaces:**
- Consumes: normalized blocks (Task 2).
- Produces: a `renderCharts(root)` JS function that finds `canvas[data-chart]` under `root` and instantiates Chart.js from its JSON (`{type, columns, rows}`); exported for reuse by the admin preview (Task 5). Palette constant `CHART_COLORS: string[]`.

- [ ] **Step 1: Install** `npm i chart.js`.
- [ ] **Step 2: Write failing feature test** `DashboardChartRenderTest`:
  - `test_chart_block_renders_canvas_with_data` — seed `DashboardContent` id=1 with a page whose block has `chartType:'bar'`, columns, rows; GET `/data/{slug}` → response contains `data-chart` and a `<canvas`.
  - `test_table_block_renders_full_table` — block `chartType:'table'` with 3 columns → response HTML has a `<th>` per column.
  - `test_empty_chart_renders_placeholder` — block with `rows:[]` → response contains "Error Konfigurasi Set Data".
- [ ] **Step 3: Run** `php artisan test --filter=DashboardChartRenderTest` — Expected: FAIL.
- [ ] **Step 4: Implement**:
  - In `report-page.blade.php`, replace the chart-data branch: when `rows !== []`, if `chartType==='table'` render a `<table>` with one `<th>` per `columns` entry and one `<td>` per cell (number-formatted for numeric cells); else render `<canvas data-chart='@json(['type'=>..,'columns'=>..,'rows'=>..])'>`. Keep the existing empty placeholder. Follow the design doc for `bar-horizontal`→bar with horizontal flag passed in the JSON.
  - Add `resources/js/charts.js` exporting `renderCharts(root=document)` + `CHART_COLORS` (from the `dataviz` skill palette — read that skill before writing colors); map `type` to Chart.js config (`bar`; `bar` with `indexAxis:'y'` for horizontal; `pie`; `line`); labels = column 0, one dataset per further column; pie uses first series only. Import and call `renderCharts()` in `app.js`.
- [ ] **Step 5: Run** `php artisan test --filter=DashboardChartRenderTest` — Expected: PASS. Then `npm run build` — Expected: succeeds, manifest written.
- [ ] **Step 6:** Pint (PHP), commit blade, JS, `package.json`, `package-lock.json`, test, built assets if tracked.

---

### Task 5: Admin editor — chart type, upload, template, live Chart.js preview

**Files:**
- Modify: `resources/views/admin/content/page.blade.php`, `resources/js/app.js`, `resources/views/dashboard/partials/report-page.blade.php` (preview templates/attributes)
- Test: manual + the parse endpoint test already in Task 3 (JS not unit-tested).

**Interfaces:**
- Consumes: `renderCharts` + `CHART_COLORS` (Task 4); parse route (Task 3).

- [ ] **Step 1:** In `page.blade.php`, for each chart block add: a **chart-type `<select>`** (`blocks[i][chartType]`, options bar/bar-horizontal/pie/line/table, default = block's current `chartType`); a **file input** (`data-chart-upload="{i}"`, accept `.xlsx,.xls,.csv`); an **"Unduh template"** link to the template route; a **hidden input** `blocks[i][data]` holding JSON `{columns, rows}` seeded from the block (via `@json`). Keep the manual textarea but relabel it as a CSV/TSV paste fallback that also writes the hidden field.
- [ ] **Step 2:** In `app.js` admin-preview section, replace the `label|value` chart preview with: read `blocks[i][data]` hidden field JSON → render via `renderCharts` into the preview block (give the preview block its own `<canvas>`/table container); on file input `change` → `fetch` the parse route (POST FormData with CSRF) → on success write JSON to the hidden field and re-render preview; on 422 show the returned message in the existing `[data-preview-warning]`; on chart-type `<select>` change → re-render preview with the new type. Remove dependence on the old `data-preview-chart-dataset-input` bar/table path (or keep as paste fallback feeding the hidden field).
- [ ] **Step 3:** `npm run build` — Expected: succeeds.
- [ ] **Step 4:** Manual check (document in commit): run `composer run dev` / `npm run dev`, log in at `/admin`, open a page editor, upload a sample CSV, confirm the preview chart updates and saving persists it on the public page. (Covered programmatically by Task 3's save test + Task 4's render test.)
- [ ] **Step 5:** Pint, commit blade + JS.

---

## Notes for the executor

- Create one admin user for tests via `User::factory()->admin()` (factory state already exists). No seeded admin exists.
- `dashboard_contents` is a single row id=1; tests seed it directly with `DashboardContent::create(['id'=>1,'content'=>...])` or via `Dashboard::homepage()->toArray()`.
- Reuse existing Indonesian error-message style and `number_format(... ',', '.')` formatting.
- Run the DB-backed tests against the configured Postgres (or sqlite test env if `phpunit.xml` sets one — check before assuming).
