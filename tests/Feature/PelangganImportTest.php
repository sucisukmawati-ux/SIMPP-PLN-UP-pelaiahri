<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use ZipArchive;

class PelangganImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_form_requires_authentication(): void
    {
        $this->get(route('pelanggan.import.form'))
            ->assertRedirect(route('login'));
    }

    public function test_pelanggan_page_links_to_the_import_form(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('pelanggan.index'))
            ->assertOk()
            ->assertSee('href="'.route('pelanggan.import.form').'"', false);
    }

    public function test_import_uses_sheet2_and_maps_billing_columns(): void
    {
        $file = $this->workbookUpload(
            [
                ['PETUGAS', 'IDPEL', 'NOMOR HP', 'X', 'Y'],
                ['Petugas Sheet1', '111111111111', '08120000000', '-3.8000000', '114.7000000'],
            ],
            [
                ['IDPEL', 'NOMORKWH', 'NAMA', 'ALAMAT', 'TARIF', 'DAYA', 'KDDK', 'KOORDINAT_X', 'KOORDINAT_Y', 'NO_TLP', 'NO_HP', 'TOTAL TAGIHAN'],
                ['221400088489', '056370258737', 'ASMURI', 'JL DATU DAIM', 'B1', '900', 'AEAAAAA16100', '-3.8037711111', '114.7691011111', '08125550001', '08525550001', '32007'],
                ['221400055494', '050906227253', 'RMH DNS DISBUN II', 'JL KARANG TARUNA', 'R1M', '900', 'AEAAAAB00100', '-3.8202111111', '114.7606011111', '08125550002', '', '484853'],
            ],
        );

        $this->actingAs(User::factory()->create())
            ->post(route('pelanggan.import'), ['file' => $file])
            ->assertRedirect(route('pelanggan.import.form'))
            ->assertSessionHas('status', '2 pelanggan berhasil diimpor.');

        $this->assertDatabaseCount('pelanggan', 2);
        $this->assertDatabaseHas('pelanggan', [
            'id_pelanggan' => '221400088489',
            'idpel' => '221400088489',
            'nama' => 'ASMURI',
            'alamat' => 'JL DATU DAIM',
            'tarif' => 'B1',
            'daya' => 900,
            'total_tagihan' => 32007,
            'nomor_kwh' => '056370258737',
            'kddk' => 'AEAAAAA16100',
            'nomor_telepon' => '08525550001',
            'no_hp' => '08525550001',
            'latitude' => '-3.8037711',
            'longitude' => '114.7691011',
        ]);
        $this->assertDatabaseHas('pelanggan', [
            'id_pelanggan' => '221400055494',
            'nama' => 'RMH DNS DISBUN II',
            'tarif' => 'R1M',
            'daya' => 900,
            'total_tagihan' => 484853,
            'nomor_telepon' => '08125550002',
        ]);
        $this->assertDatabaseMissing('pelanggan', ['id_pelanggan' => '111111111111']);

        $this->get(route('pelanggan.index'))
            ->assertOk()
            ->assertSee('ASMURI')
            ->assertSee('R1M')
            ->assertSee('900 VA')
            ->assertSee('Rp32.007')
            ->assertSee('NOMORKWH')
            ->assertSee('data-nomor-kwh="056370258737"', false)
            ->assertSee('data-kddk="AEAAAAA16100"', false);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total Tagihan Terdata')
            ->assertSee('Rp516.860')
            ->assertSee('ASMURI')
            ->assertDontSee('Ahmad Fauzi');
    }

    public function test_import_still_accepts_the_legacy_single_sheet_format(): void
    {
        $file = $this->workbookUpload([
            ['PETUGAS', 'IDPEL', 'NOMOR HP', 'X', 'Y'],
            ['Petugas Lama', '221400000001', '08120000001', '-3.8000000', '114.7000000'],
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('pelanggan.import'), ['file' => $file])
            ->assertRedirect(route('pelanggan.import.form'))
            ->assertSessionHas('status', '1 pelanggan berhasil diimpor.');

        $this->assertDatabaseHas('pelanggan', [
            'id_pelanggan' => '221400000001',
            'petugas' => 'Petugas Lama',
            'nomor_telepon' => '08120000001',
            'nama' => null,
        ]);
    }

    /**
     * @param  array<int, array<int, string>>  $firstSheet
     * @param  array<int, array<int, string>>|null  $secondSheet
     */
    private function workbookUpload(array $firstSheet, ?array $secondSheet = null): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'pelanggan-import-');

        if ($path === false) {
            throw new \RuntimeException('Unable to create a temporary workbook.');
        }

        $archive = new ZipArchive;

        if ($archive->open($path, ZipArchive::OVERWRITE) !== true) {
            unlink($path);
            throw new \RuntimeException('Unable to create a workbook archive.');
        }

        $secondSheetElement = $secondSheet === null
            ? ''
            : '<sheet name="Sheet2" sheetId="2" r:id="rId2"/>';
        $secondRelationship = $secondSheet === null
            ? ''
            : '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>';

        $archive->addFromString(
            'xl/workbook.xml',
            '<?xml version="1.0" encoding="UTF-8"?>'
                .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                .'<sheets><sheet name="Sheet1" sheetId="1" r:id="rId1"/>'.$secondSheetElement.'</sheets></workbook>',
        );
        $archive->addFromString(
            'xl/_rels/workbook.xml.rels',
            '<?xml version="1.0" encoding="UTF-8"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
                .$secondRelationship.'</Relationships>',
        );
        $archive->addFromString('xl/worksheets/sheet1.xml', $this->worksheetXml($firstSheet));

        if ($secondSheet !== null) {
            $archive->addFromString('xl/worksheets/sheet2.xml', $this->worksheetXml($secondSheet));
        }

        $archive->close();

        $contents = file_get_contents($path);
        unlink($path);

        if ($contents === false) {
            throw new \RuntimeException('Unable to read the temporary workbook.');
        }

        return UploadedFile::fake()->createWithContent('billing.xlsx', $contents);
    }

    /**
     * @param  array<int, array<int, string>>  $rows
     */
    private function worksheetXml(array $rows): string
    {
        $xmlRows = [];

        foreach ($rows as $rowIndex => $values) {
            $cells = [];

            foreach ($values as $columnIndex => $value) {
                $reference = chr(65 + $columnIndex).($rowIndex + 1);
                $escapedValue = htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $cells[] = '<c r="'.$reference.'" t="inlineStr"><is><t>'.$escapedValue.'</t></is></c>';
            }

            $xmlRows[] = '<row r="'.($rowIndex + 1).'">'.implode('', $cells).'</row>';
        }

        return '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'.implode('', $xmlRows).'</sheetData></worksheet>';
    }
}
