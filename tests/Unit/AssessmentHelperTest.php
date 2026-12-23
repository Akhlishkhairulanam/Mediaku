<?php

namespace Tests\Unit;

use App\Support\AssessmentHelper;
use PHPUnit\Framework\TestCase;

class AssessmentHelperTest extends TestCase
{
    public function test_show_if_evaluates_all_supported_operators(): void
    {
        $answers = [
            'sumber_pengisi' => 'pendamping',
            'ada_keluhan' => 'ya',
            'riwayat_penyakit' => ['asma', 'lainnya'],
            'suhu_tubuh' => 37.5,
            'berat_badan' => '',
        ];

        $this->assertTrue(AssessmentHelper::evaluateShowIf(['field' => 'sumber_pengisi', 'equals' => 'pendamping'], $answers));
        $this->assertFalse(AssessmentHelper::evaluateShowIf(['field' => 'sumber_pengisi', 'equals' => 'pasien'], $answers));

        $this->assertTrue(AssessmentHelper::evaluateShowIf(['field' => 'ada_keluhan', 'in' => ['ya', 'ragu']], $answers));
        $this->assertFalse(AssessmentHelper::evaluateShowIf(['field' => 'ada_keluhan', 'in' => ['tidak']], $answers));

        $this->assertTrue(AssessmentHelper::evaluateShowIf(['field' => 'riwayat_penyakit', 'includes' => 'asma'], $answers));
        $this->assertFalse(AssessmentHelper::evaluateShowIf(['field' => 'riwayat_penyakit', 'includes' => 'diabetes'], $answers));

        $this->assertTrue(AssessmentHelper::evaluateShowIf(['field' => 'suhu_tubuh', 'filled' => true], $answers));
        $this->assertFalse(AssessmentHelper::evaluateShowIf(['field' => 'berat_badan', 'filled' => true], $answers));

        $this->assertTrue(AssessmentHelper::evaluateShowIf([
            'any' => [
                ['field' => 'suhu_tubuh', 'filled' => true],
                ['field' => 'berat_badan', 'filled' => true],
            ],
        ], $answers));

        $this->assertFalse(AssessmentHelper::evaluateShowIf([
            'all' => [
                ['field' => 'suhu_tubuh', 'filled' => true],
                ['field' => 'berat_badan', 'filled' => true],
            ],
        ], $answers));
    }

    public function test_format_answer_display_distinguishes_empty_no_and_filled(): void
    {
        $question = [
            'id' => 'ada_keluhan',
            'label' => 'Apakah Anda memiliki keluhan?',
            'options' => [
                ['value' => 'ya', 'label' => 'Ya'],
                ['value' => 'tidak', 'label' => 'Tidak'],
            ],
        ];

        $empty = AssessmentHelper::formatAnswerDisplay($question, null);
        $this->assertSame('empty', $empty['state']);
        $this->assertSame('Belum diisi', $empty['text']);

        $no = AssessmentHelper::formatAnswerDisplay($question, 'tidak');
        $this->assertSame('no', $no['state']);
        $this->assertSame('Tidak', $no['text']);

        $yes = AssessmentHelper::formatAnswerDisplay($question, 'ya');
        $this->assertSame('filled', $yes['state']);
        $this->assertSame('Ya', $yes['text']);
    }

    public function test_normalize_status_supports_object_and_string(): void
    {
        $fromObject = AssessmentHelper::normalizeStatus([
            'kode' => 'perlu_klarifikasi',
            'label' => 'Perlu Klarifikasi',
        ]);
        $this->assertSame('perlu_klarifikasi', $fromObject['kode']);
        $this->assertSame('Perlu Klarifikasi', $fromObject['label']);

        $fromString = AssessmentHelper::normalizeStatus('menunggu_peninjauan');
        $this->assertSame('menunggu_peninjauan', $fromString['kode']);
        $this->assertSame('Menunggu Peninjauan', $fromString['label']);
    }

    public function test_extract_options_synthesizes_scale_range_and_normalizes_errors(): void
    {
        $scaleQuestion = [
            'id' => 'frekuensi',
            'type' => 'scale',
            'min' => 1,
            'max' => 5,
            'label_min' => 'Jarang',
            'label_max' => 'Sangat Sering',
        ];

        $opts = AssessmentHelper::extractOptions($scaleQuestion);
        $this->assertCount(5, $opts);
        $this->assertSame('1 — Jarang', $opts[0]['label']);
        $this->assertSame('5 — Sangat Sering', $opts[4]['label']);

        $assocErrors = AssessmentHelper::normalizeApiErrors([
            'keluhan_utama' => ['Wajib diisi.'],
            'jumlah_hari' => 'Harus 0–7.',
        ]);
        $this->assertSame('Wajib diisi.', $assocErrors['keluhan_utama']);
        $this->assertSame('Harus 0–7.', $assocErrors['jumlah_hari']);

        $listErrors = AssessmentHelper::normalizeApiErrors([
            ['field' => 'waktu_mulai', 'message' => 'Pilih waktu mulai keluhan.'],
        ]);
        $this->assertSame('Pilih waktu mulai keluhan.', $listErrors['waktu_mulai']);
    }
}
