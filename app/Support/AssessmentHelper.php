<?php

namespace App\Support;

use Carbon\Carbon;
use Throwable;

class AssessmentHelper
{
    /**
     * Ekstrak kode & label dari field status API (mendukung bentuk object {kode, label} maupun string).
     */
    public static function normalizeStatus(mixed $status, string $fallbackKode = ''): array
    {
        if (is_array($status)) {
            $kode = (string) ($status['kode'] ?? $status['code'] ?? $status['value'] ?? $fallbackKode);
            $label = (string) ($status['label'] ?? $status['nama'] ?? self::statusLabel($kode));

            return ['kode' => $kode, 'label' => $label];
        }

        $kode = is_string($status) ? $status : $fallbackKode;

        return [
            'kode' => $kode,
            'label' => self::statusLabel($kode),
        ];
    }

    public static function statusLabel(string $kode): string
    {
        return match ($kode) {
            'draft' => 'Draf (Belum Dikirim)',
            'terkirim' => 'Terkirim',
            'belum_dikirim' => 'Belum Dikirim',
            'menunggu_peninjauan' => 'Menunggu Peninjauan',
            'sedang_ditinjau' => 'Sedang Ditinjau',
            'perlu_klarifikasi' => 'Perlu Klarifikasi',
            'klarifikasi_dijawab' => 'Klarifikasi Sudah Dijawab',
            'sudah_ditinjau' => 'Sudah Ditinjau',
            default => $kode !== '' ? ucwords(str_replace('_', ' ', $kode)) : 'Tidak Diketahui',
        };
    }

    /**
     * Warna badge semantik sesuai Design System MedikaKu berdasarkan kode status resmi API.
     */
    public static function statusBadgeStyle(string $kode): array
    {
        return match ($kode) {
            'draft', 'belum_dikirim' => [
                'classes' => 'bg-surface-container-high text-on-surface border-outline',
                'icon' => 'edit_note',
            ],
            'terkirim' => [
                'classes' => 'bg-info-container text-info border-info/30',
                'icon' => 'send',
            ],
            'menunggu_peninjauan' => [
                'classes' => 'bg-surface-container text-text-muted border-outline-variant',
                'icon' => 'hourglass_top',
            ],
            'sedang_ditinjau' => [
                'classes' => 'bg-info-container text-info border-info/30',
                'icon' => 'clinical_notes',
            ],
            'perlu_klarifikasi' => [
                'classes' => 'bg-warning-container text-warning border-warning/40',
                'icon' => 'help',
            ],
            'klarifikasi_dijawab' => [
                'classes' => 'bg-soft-teal text-on-soft-teal border-secondary/30',
                'icon' => 'mark_chat_read',
            ],
            'sudah_ditinjau' => [
                'classes' => 'bg-success-container text-success border-success/30',
                'icon' => 'verified',
            ],
            default => [
                'classes' => 'bg-surface-container text-text-muted border-outline-variant',
                'icon' => 'info',
            ],
        };
    }

    public static function followUpMeta(mixed $jenis): array
    {
        $kode = is_array($jenis)
            ? self::toText($jenis['kode'] ?? $jenis['code'] ?? $jenis['value'] ?? $jenis)
            : self::toText($jenis);

        return match ($kode) {
            'jadwalkan_konsultasi' => [
                'label' => 'Jadwalkan Konsultasi',
                'icon' => 'calendar_month',
                'classes' => 'bg-info-container text-info border-info/30',
                'description' => 'Memerlukan tatap muka daring dengan dokter melalui telekonsultasi.',
            ],
            'pemantauan_mandiri' => [
                'label' => 'Pemantauan Mandiri',
                'icon' => 'monitor_heart',
                'classes' => 'bg-soft-teal text-on-soft-teal border-secondary/30',
                'description' => 'Pasien memantau gejala secara mandiri di rumah sesuai arahan.',
            ],
            'rujuk_faskes' => [
                'label' => 'Rujuk Faskes',
                'icon' => 'local_hospital',
                'classes' => 'bg-warning-container text-warning border-warning/40',
                'description' => 'Diperlukan rujukan ke rumah sakit atau fasilitas kesehatan tingkat lanjut.',
            ],
            'kunjungan_langsung' => [
                'label' => 'Kunjungan Langsung',
                'icon' => 'emergency',
                'classes' => 'bg-error-container text-error border-error/30',
                'description' => 'Pemeriksaan fisik secara langsung di klinik atau rumah sakit.',
            ],
            'tidak_perlu' => [
                'label' => 'Tidak Perlu Tindak Lanjut',
                'icon' => 'task_alt',
                'classes' => 'bg-success-container text-success border-success/30',
                'description' => 'Kondisi dinyatakan stabil dan tidak membutuhkan tindak lanjut tambahan.',
            ],
            default => [
                'label' => $kode !== '' ? ucwords(str_replace('_', ' ', $kode)) : 'Belum Ditentukan',
                'icon' => 'medical_services',
                'classes' => 'bg-surface-container text-text-muted border-outline-variant',
                'description' => 'Menunggu arahan tindak lanjut dari tenaga kesehatan.',
            ],
        };
    }

    public static function initials(?string $name): string
    {
        $clean = trim((string) $name);
        if ($clean === '') {
            return 'PS';
        }

        $parts = preg_split('/\s+/', $clean) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : 'PS';
    }

    /**
     * Ekstrak nilai skor, batas maksimal, kategori, rentang, dan keterangan dari struktur hasil API
     * (mendukung skor berbentuk scalar maupun objek {total, maks, kategori: {kode, label, rentang}, keterangan}).
     */
    public static function extractScore(array $primary, array $fallback = []): array
    {
        $hasil = is_array($primary['hasil'] ?? null)
            ? $primary['hasil']
            : (is_array($fallback['hasil'] ?? null) ? $fallback['hasil'] : $primary);

        $rawSkor = $hasil['skor']
            ?? $hasil['total_skor']
            ?? $primary['skor']
            ?? $primary['total_skor']
            ?? $fallback['skor']
            ?? null;

        $total = null;
        $maks = $hasil['skor_maksimal'] ?? $hasil['max_skor'] ?? $hasil['maks'] ?? 21;
        $rawKategori = $hasil['kategori'] ?? $hasil['kategori_label'] ?? $primary['kategori'] ?? $fallback['kategori'] ?? null;
        $rawKeterangan = $hasil['interpretasi'] ?? $hasil['penjelasan'] ?? $hasil['keterangan'] ?? null;
        $rentang = '';

        if (is_array($rawSkor)) {
            $candidateTotal = $rawSkor['total'] ?? $rawSkor['skor'] ?? $rawSkor['nilai'] ?? $rawSkor['value'] ?? null;
            if (is_int($candidateTotal) || is_float($candidateTotal) || (is_string($candidateTotal) && trim($candidateTotal) !== '')) {
                $total = $candidateTotal;
            }
            $candidateMaks = $rawSkor['maks'] ?? $rawSkor['maksimal'] ?? $rawSkor['max'] ?? $maks;
            if (is_int($candidateMaks) || is_float($candidateMaks) || (is_string($candidateMaks) && trim($candidateMaks) !== '')) {
                $maks = $candidateMaks;
            }
            if (array_key_exists('kategori', $rawSkor) && $rawSkor['kategori'] !== null) {
                $rawKategori = $rawSkor['kategori'];
            }
            if (! empty($rawSkor['keterangan'] ?? $rawSkor['interpretasi'] ?? $rawSkor['penjelasan'] ?? null)) {
                $rawKeterangan = $rawSkor['keterangan'] ?? $rawSkor['interpretasi'] ?? $rawSkor['penjelasan'];
            }
        } elseif (is_int($rawSkor) || is_float($rawSkor) || (is_string($rawSkor) && trim($rawSkor) !== '')) {
            $total = $rawSkor;
        }

        if (is_array($rawKategori)) {
            $rentang = self::toText($rawKategori['rentang'] ?? null);
        }

        return [
            'total' => $total,
            'maks' => is_array($maks) ? 21 : $maks,
            'kategori' => self::toText($rawKategori),
            'rentang' => $rentang,
            'keterangan' => self::toText($rawKeterangan),
        ];
    }

    /**
     * Konversi aman nilai API (string, angka, maupun object/array seperti {nama, peran}) menjadi teks siap tampil.
     */
    public static function toText(mixed $value, string $fallback = ''): string
    {
        if ($value === null || $value === '') {
            return $fallback;
        }

        if (is_string($value) || is_int($value) || is_float($value)) {
            $str = trim((string) $value);

            return $str !== '' ? $str : $fallback;
        }

        if (is_bool($value)) {
            return $value ? 'Ya' : 'Tidak';
        }

        if (is_array($value)) {
            foreach (['nama', 'name', 'label', 'judul', 'teks', 'text', 'pesan', 'deskripsi', 'keterangan', 'kode', 'value', 'id'] as $key) {
                if (isset($value[$key]) && ! is_array($value[$key]) && trim((string) $value[$key]) !== '') {
                    $primary = trim((string) $value[$key]);
                    if ($key === 'nama' && ! empty($value['peran']) && ! is_array($value['peran'])) {
                        return $primary . ' (' . ucfirst((string) $value['peran']) . ')';
                    }

                    return $primary;
                }
            }

            $parts = [];
            foreach ($value as $item) {
                $text = self::toText($item);
                if ($text !== '') {
                    $parts[] = $text;
                }
            }

            return count($parts) > 0 ? implode(', ', $parts) : $fallback;
        }

        return $fallback;
    }

    public static function formatDateTime(mixed $value): string
    {
        $str = self::toText($value);
        if ($str === '') {
            return '—';
        }

        try {
            return Carbon::parse($str)->locale('id')->translatedFormat('d M Y, H:i') . ' WIB';
        } catch (Throwable) {
            return $str;
        }
    }

    public static function formatDate(?string $value): string
    {
        if (! $value) {
            return '—';
        }

        try {
            return Carbon::parse($value)->locale('id')->translatedFormat('l, d F Y');
        } catch (Throwable) {
            return $value;
        }
    }

    /**
     * Evaluasi kondisi show_if dari definisi API (equals, in, includes, filled, any, all).
     */
    public static function evaluateShowIf(mixed $rule, array $answers): bool
    {
        if (empty($rule) || ! is_array($rule)) {
            return true;
        }

        // Composite operators: any / all
        if (isset($rule['all']) && is_array($rule['all'])) {
            foreach ($rule['all'] as $subRule) {
                if (! self::evaluateShowIf($subRule, $answers)) {
                    return false;
                }
            }

            return true;
        }

        if (isset($rule['any']) && is_array($rule['any'])) {
            foreach ($rule['any'] as $subRule) {
                if (self::evaluateShowIf($subRule, $answers)) {
                    return true;
                }
            }

            return false;
        }

        $field = (string) ($rule['field'] ?? $rule['question_id'] ?? $rule['id'] ?? '');
        if ($field === '') {
            return true;
        }

        $value = $answers[$field] ?? null;

        if (array_key_exists('equals', $rule)) {
            return self::looseEquals($value, $rule['equals']);
        }

        if (array_key_exists('in', $rule) && is_array($rule['in'])) {
            foreach ($rule['in'] as $candidate) {
                if (self::looseEquals($value, $candidate)) {
                    return true;
                }
            }

            return false;
        }

        if (array_key_exists('includes', $rule)) {
            if (! is_array($value)) {
                return false;
            }

            foreach ($value as $item) {
                if (self::looseEquals($item, $rule['includes'])) {
                    return true;
                }
            }

            return false;
        }

        if (array_key_exists('filled', $rule)) {
            $isFilled = self::isFilled($value);

            return (bool) $rule['filled'] ? $isFilled : ! $isFilled;
        }

        return true;
    }

    public static function isFilled(mixed $value): bool
    {
        if ($value === null) {
            return false;
        }
        if (is_string($value)) {
            return trim($value) !== '';
        }
        if (is_array($value)) {
            return count($value) > 0;
        }

        return true;
    }

    private static function looseEquals(mixed $a, mixed $b): bool
    {
        if ($a === null || $b === null) {
            return $a === $b;
        }

        return (string) $a === (string) $b;
    }

    /**
     * Format nilai jawaban untuk ditampilkan pada halaman Review / Hasil
     * dengan membedakan jelas antara nilai terisi, "Tidak", dan "Belum diisi".
     */
    public static function formatAnswerDisplay(array $question, mixed $value): array
    {
        if (! self::isFilled($value)) {
            return [
                'state' => 'empty',
                'text' => 'Belum diisi',
                'items' => [],
            ];
        }

        $options = self::extractOptions($question);
        $optionMap = [];
        foreach ($options as $opt) {
            if (is_array($opt)) {
                $optVal = (string) ($opt['value'] ?? $opt['kode'] ?? $opt['id'] ?? '');
                $optLabel = (string) ($opt['label'] ?? $opt['teks'] ?? $optVal);
                if ($optVal !== '') {
                    $optionMap[$optVal] = $optLabel;
                }
            }
        }

        if (is_array($value)) {
            $labels = array_map(
                static fn ($v) => $optionMap[(string) $v] ?? (string) $v,
                $value
            );

            return [
                'state' => 'filled',
                'text' => implode(', ', $labels),
                'items' => $labels,
            ];
        }

        $strVal = (string) $value;
        $label = $optionMap[$strVal] ?? $strVal;
        $satuan = (string) ($question['satuan'] ?? $question['unit'] ?? '');
        if ($satuan !== '' && ! str_contains(mb_strtolower($label), mb_strtolower($satuan))) {
            $label .= ' ' . $satuan;
        }

        $isNo = in_array(mb_strtolower($strVal), ['tidak', 'no', 'false'], true);

        return [
            'state' => $isNo ? 'no' : 'filled',
            'text' => $label,
            'items' => [],
        ];
    }

    /**
     * Ekstrak array sections dari berbagai variasi struktur GET /forms/{id}.
     */
    public static function extractSections(array $form): array
    {
        $sections = $form['sections'] ?? $form['bagian'] ?? [];

        if (! is_array($sections) || empty($sections)) {
            $questions = $form['questions'] ?? $form['pertanyaan'] ?? [];
            if (is_array($questions) && ! empty($questions)) {
                return [[
                    'id' => 'bagian_utama',
                    'kode' => 'A',
                    'judul' => $form['judul'] ?? $form['title'] ?? 'Pertanyaan Formulir',
                    'deskripsi' => $form['deskripsi'] ?? $form['description'] ?? '',
                    'show_if' => null,
                    'questions' => $questions,
                ]];
            }

            return [];
        }

        $normalized = [];
        foreach (array_values($sections) as $index => $sec) {
            if (! is_array($sec)) {
                continue;
            }
            $questions = $sec['questions'] ?? $sec['pertanyaan'] ?? [];
            $normalized[] = [
                'id' => (string) ($sec['id'] ?? 'sec_' . ($index + 1)),
                'kode' => (string) ($sec['kode'] ?? chr(65 + $index)),
                'judul' => (string) ($sec['judul'] ?? $sec['title'] ?? $sec['nama'] ?? 'Bagian ' . ($index + 1)),
                'deskripsi' => (string) ($sec['deskripsi'] ?? $sec['description'] ?? ''),
                'show_if' => $sec['show_if'] ?? null,
                'questions' => is_array($questions) ? array_values($questions) : [],
            ];
        }

        return $normalized;
    }

    /**
     * Ekstrak daftar opsi pertanyaan, termasuk sintesis opsi skala min..max jika API tidak mengirim array options.
     */
    public static function extractOptions(array $question): array
    {
        $options = $question['options'] ?? $question['opsi'] ?? [];
        if (is_array($options) && count($options) > 0) {
            return array_values($options);
        }

        $type = strtolower((string) ($question['type'] ?? $question['tipe'] ?? ''));
        if ($type === 'scale' && isset($question['min'], $question['max']) && is_numeric($question['min']) && is_numeric($question['max'])) {
            $min = (int) $question['min'];
            $max = (int) $question['max'];
            if ($max >= $min && ($max - $min) <= 20) {
                $labelMin = (string) ($question['label_min'] ?? $question['min_label'] ?? '');
                $labelMax = (string) ($question['label_max'] ?? $question['max_label'] ?? '');
                $generated = [];
                for ($i = $min; $i <= $max; $i++) {
                    $label = (string) $i;
                    if ($i === $min && $labelMin !== '') {
                        $label = "{$i} — {$labelMin}";
                    } elseif ($i === $max && $labelMax !== '') {
                        $label = "{$i} — {$labelMax}";
                    }
                    $generated[] = ['value' => $i, 'label' => $label];
                }

                return $generated;
            }
        }

        return [];
    }

    /**
     * Normalisasi struktur error validasi API (mendukung map associative maupun list objek).
     */
    public static function normalizeApiErrors(mixed $errors): array
    {
        if (! is_array($errors)) {
            return [];
        }

        $normalized = [];
        foreach ($errors as $key => $value) {
            if (is_int($key) && is_array($value)) {
                $field = (string) ($value['field'] ?? $value['question_id'] ?? $value['id'] ?? "error_{$key}");
                $msg = (string) ($value['message'] ?? $value['pesan'] ?? $value['error'] ?? '');
                if ($msg !== '') {
                    $normalized[$field] = $msg;
                }
            } elseif (is_string($key)) {
                if (is_array($value)) {
                    $normalized[$key] = implode(', ', array_map('strval', $value));
                } elseif ($value !== null && $value !== '') {
                    $normalized[$key] = (string) $value;
                }
            }
        }

        return $normalized;
    }
}
