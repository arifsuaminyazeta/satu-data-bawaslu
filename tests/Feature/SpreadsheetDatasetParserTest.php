<?php

namespace Tests\Feature;

use App\Services\SpreadsheetDatasetParser;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class SpreadsheetDatasetParserTest extends TestCase
{
    private function parser(): SpreadsheetDatasetParser
    {
        return new SpreadsheetDatasetParser;
    }

    private function csv(string $contents, string $name = 'data.csv'): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'ds').'.csv';
        file_put_contents($path, $contents);

        return new UploadedFile($path, $name, 'text/csv', null, true);
    }

    /**
     * @param  list<list<string|int|float>>  $rows
     */
    private function xlsx(array $rows): UploadedFile
    {
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getActiveSheet()->fromArray($rows, null, 'A1');
        $path = tempnam(sys_get_temp_dir(), 'ds').'.xlsx';
        (new Xlsx($spreadsheet))->save($path);

        return new UploadedFile($path, 'data.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
    }

    public function test_parses_csv_into_columns_and_rows(): void
    {
        $result = $this->parser()->parse($this->csv("Kategori,Jumlah\nBandar Lampung,1200\nMetro,800\n"));

        $this->assertSame(['Kategori', 'Jumlah'], $result['columns']);
        $this->assertSame([['Bandar Lampung', 1200], ['Metro', 800]], $result['rows']);
    }

    public function test_parses_xlsx_into_columns_and_rows(): void
    {
        $result = $this->parser()->parse($this->xlsx([['Kategori', 'Jumlah'], ['A', 5], ['B', 7]]));

        $this->assertSame(['Kategori', 'Jumlah'], $result['columns']);
        $this->assertSame([['A', 5], ['B', 7]], $result['rows']);
    }

    public function test_parses_indonesian_number_format(): void
    {
        $result = $this->parser()->parse($this->csv("Kategori;Jumlah\nX;1.234,5\n"));

        $this->assertSame(['Kategori', 'Jumlah'], $result['columns']);
        $this->assertSame([['X', 1234.5]], $result['rows']);
    }

    public function test_parses_multi_series(): void
    {
        $result = $this->parser()->parse($this->csv("Wilayah,Laki-laki,Perempuan\nMetro,10,12\n"));

        $this->assertSame(['Wilayah', 'Laki-laki', 'Perempuan'], $result['columns']);
        $this->assertSame([['Metro', 10, 12]], $result['rows']);
    }

    public function test_rejects_non_numeric_value_cell(): void
    {
        $this->expectException(ValidationException::class);

        $this->parser()->parse($this->csv("Kategori,Jumlah\nMetro,abc\n"));
    }

    public function test_rejects_too_many_rows(): void
    {
        $lines = "Kategori,Jumlah\n";
        for ($i = 0; $i < 501; $i++) {
            $lines .= "Baris {$i},{$i}\n";
        }

        $this->expectException(ValidationException::class);

        $this->parser()->parse($this->csv($lines));
    }

    public function test_rejects_too_many_columns(): void
    {
        $header = 'Kategori';
        $row = 'Metro';
        for ($i = 1; $i <= 13; $i++) {
            $header .= ",Seri {$i}";
            $row .= ',1';
        }

        $this->expectException(ValidationException::class);

        $this->parser()->parse($this->csv($header."\n".$row."\n"));
    }

    public function test_rejects_empty_file(): void
    {
        $this->expectException(ValidationException::class);

        $this->parser()->parse($this->csv("Kategori,Jumlah\n"));
    }

    public function test_rejects_out_of_range_value(): void
    {
        $this->expectException(ValidationException::class);

        $this->parser()->parse($this->csv("Kategori,Jumlah\nMetro,2000000000000\n"));
    }
}
