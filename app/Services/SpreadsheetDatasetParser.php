<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Csv as CsvReader;
use Throwable;

class SpreadsheetDatasetParser
{
    public const MAX_ROWS = 500;

    public const MAX_SERIES = 12;

    public const MAX_VALUE = 1_000_000_000_000;

    /**
     * Parse an uploaded spreadsheet into a dataset.
     *
     * @return array{columns: list<string>, rows: list<list<string|int|float>>}
     *
     * @throws ValidationException
     */
    public function parse(UploadedFile $file, string $errorKey = 'file'): array
    {
        $raw = $this->readRows($file, $errorKey);

        $raw = array_values(array_filter(
            $raw,
            static fn (array $row): bool => collect($row)->contains(
                static fn ($cell): bool => trim((string) $cell) !== '',
            ),
        ));

        if (count($raw) < 2) {
            throw ValidationException::withMessages([
                $errorKey => 'File harus memiliki baris judul kolom dan minimal satu baris data.',
            ]);
        }

        $columns = array_map(static fn ($cell): string => trim((string) $cell), $raw[0]);

        while ($columns !== [] && end($columns) === '') {
            array_pop($columns);
        }

        if (in_array('', $columns, true)) {
            throw ValidationException::withMessages([
                $errorKey => 'Setiap kolom pada baris judul harus diberi nama.',
            ]);
        }

        $columnCount = count($columns);
        $rows = [];

        foreach (array_slice($raw, 1) as $rawRow) {
            $label = trim((string) ($rawRow[0] ?? ''));

            if ($label === '') {
                throw ValidationException::withMessages([
                    $errorKey => 'Kolom pertama (kategori) tidak boleh kosong pada baris data.',
                ]);
            }

            $row = [$label];

            for ($index = 1; $index < $columnCount; $index++) {
                $row[] = $this->normalizeValue($rawRow[$index] ?? null, $errorKey);
            }

            $rows[] = $row;
        }

        self::validateColumnsRows($columns, $rows, $errorKey);

        return ['columns' => array_values($columns), 'rows' => $rows];
    }

    /**
     * Validate the structure and bounds of a dataset.
     *
     * @param  list<string>  $columns
     * @param  list<list<mixed>>  $rows
     *
     * @throws ValidationException
     */
    public static function validateColumnsRows(array $columns, array $rows, string $errorKey = 'file'): void
    {
        $fail = static function (string $message) use ($errorKey): void {
            throw ValidationException::withMessages([$errorKey => $message]);
        };

        $columnCount = count($columns);

        if ($columnCount < 2) {
            $fail('Data harus memiliki kolom kategori dan minimal satu kolom angka.');
        }

        if ($columnCount - 1 > self::MAX_SERIES) {
            $fail('Maksimal '.self::MAX_SERIES.' kolom angka untuk setiap grafik.');
        }

        if ($rows === []) {
            $fail('Data harus memiliki minimal satu baris.');
        }

        if (count($rows) > self::MAX_ROWS) {
            $fail('Maksimal '.self::MAX_ROWS.' baris data untuk setiap grafik.');
        }

        foreach ($rows as $row) {
            if (count($row) !== $columnCount) {
                $fail('Setiap baris data harus memiliki jumlah kolom yang sama dengan baris judul.');
            }

            if (trim((string) $row[0]) === '') {
                $fail('Kolom pertama (kategori) tidak boleh kosong pada baris data.');
            }

            for ($index = 1; $index < $columnCount; $index++) {
                $value = $row[$index];

                if (! is_int($value) && ! is_float($value) && ! (is_string($value) && is_numeric($value))) {
                    $fail('Nilai data harus berupa angka.');
                }

                $number = (float) $value;

                if (! is_finite($number) || $number < 0 || $number > self::MAX_VALUE) {
                    $fail('Nilai data harus angka positif yang tidak lebih dari 1 triliun.');
                }
            }
        }
    }

    /**
     * @return list<list<string|null>>
     *
     * @throws ValidationException
     */
    private function readRows(UploadedFile $file, string $errorKey): array
    {
        $path = $file->getRealPath();

        if ($path === false || ! is_readable($path)) {
            throw ValidationException::withMessages([$errorKey => 'File tidak dapat dibaca.']);
        }

        $extension = strtolower($file->getClientOriginalExtension());

        try {
            if (in_array($extension, ['csv', 'txt', ''], true)) {
                $reader = new CsvReader;
                $reader->setDelimiter($this->detectDelimiter($path));
                $reader->setInputEncoding('UTF-8');
                $spreadsheet = $reader->load($path);
            } else {
                $spreadsheet = IOFactory::load($path);
            }

            /** @var list<list<string|null>> $rows */
            $rows = $spreadsheet->getActiveSheet()->toArray(null, true, false, false);
            $spreadsheet->disconnectWorksheets();

            return $rows;
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable) {
            throw ValidationException::withMessages([
                $errorKey => 'File tidak dikenali. Gunakan format Excel (.xlsx/.xls) atau CSV.',
            ]);
        }
    }

    private function detectDelimiter(string $path): string
    {
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return ',';
        }

        $firstLine = fgets($handle) ?: '';
        fclose($handle);
        $firstLine = preg_replace('/^\xEF\xBB\xBF/', '', $firstLine) ?? $firstLine;

        $candidates = [',' => substr_count($firstLine, ','), ';' => substr_count($firstLine, ';'), "\t" => substr_count($firstLine, "\t")];
        arsort($candidates);
        $best = array_key_first($candidates);

        return ($best !== null && $candidates[$best] > 0) ? $best : ',';
    }

    /**
     * @throws ValidationException
     */
    private function normalizeValue(mixed $value, string $errorKey): int|float
    {
        if (is_string($value)) {
            $text = trim($value);
            $text = str_replace('.', '', $text);
            $text = str_replace(',', '.', $text);

            if ($text === '' || ! is_numeric($text)) {
                throw ValidationException::withMessages([$errorKey => 'Nilai data harus berupa angka.']);
            }

            $value = (float) $text;
        }

        if (! is_int($value) && ! is_float($value)) {
            throw ValidationException::withMessages([$errorKey => 'Nilai data harus berupa angka.']);
        }

        $number = (float) $value;

        if (! is_finite($number) || $number < 0 || $number > self::MAX_VALUE) {
            throw ValidationException::withMessages([
                $errorKey => 'Nilai data harus angka positif yang tidak lebih dari 1 triliun.',
            ]);
        }

        return floor($number) === $number ? (int) $number : $number;
    }
}
