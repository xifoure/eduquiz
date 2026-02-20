<?php

namespace App\Imports;

use App\Models\Question;
use App\Models\Answer;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class QuestionImport implements ToCollection, WithMultipleSheets
{
    protected $bankId;

    public function __construct($bankId) {
        $this->bankId = $bankId;
    }

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function collection(Collection $rows)
    {
        foreach ($rows->skip(1) as $row) {

            // Filter baris kosong
            if (!isset($row[0]) || trim($row[0]) === '' || !isset($row[6]) || trim($row[6]) === '') {
                continue;
            }

            $originalContent = trim($row[0]);
            $questionContent = $originalContent;
            $mediaPath = null;

            // LOGIKA DETEKSI GAMBAR PADA SOAL
            // Jika konten HANYA berupa URL gambar, pindahkan ke media_path
            if ($this->isUrl($originalContent)) {
                $downloaded = $this->uploadFromUrl($originalContent, 'questions');
                if ($downloaded) {
                    $mediaPath = $downloaded;
                    $questionContent = "Perhatikan gambar berikut untuk menjawab soal.";
                }
            }
            // Jika konten mengandung teks/rumus LaTeX, biarkan apa adanya di $questionContent

            // Simpan Soal
            $question = Question::create([
                'question_bank_id' => $this->bankId,
                'content'          => $questionContent,
                'type'             => 'single_choice',
                'media_path'       => $mediaPath,
            ]);

            $labels = ['A', 'B', 'C', 'D', 'E'];
            $correctLetter = strtoupper(trim($row[6]));

            foreach ($labels as $index => $label) {
                $ansRaw = $row[$index + 1] ?? null;

                if ($ansRaw === null || trim($ansRaw) === '') continue;

                $ansContent = trim($ansRaw);
                $type = 'text'; // Default adalah text (bisa teks biasa atau LaTeX)

                // LOGIKA DETEKSI GAMBAR PADA JAWABAN
                if ($this->isUrl($ansContent)) {
                    $downloadedPath = $this->uploadFromUrl($ansContent, 'answers');
                    if ($downloadedPath) {
                        $ansContent = $downloadedPath;
                        $type = 'image';
                    }
                }

                Answer::create([
                    'question_id' => $question->id,
                    'option'      => $label,
                    'type'        => $type,
                    'content'     => $ansContent,
                    'is_correct'  => ($label === $correctLetter) ? 1 : 0
                ]);
            }
        }
    }

    /**
     * Memastikan string adalah URL Gambar yang valid
     */
    private function isUrl($string) {
        if (!filter_var($string, FILTER_VALIDATE_URL)) {
            return false;
        }

        // Memastikan berakhiran ekstensi gambar
        return preg_match('/\.(jpg|jpeg|png|webp|gif|svg)$/i', $string);
    }

    private function uploadFromUrl($url, $folder) {
        try {
            $response = Http::timeout(15)->get($url);
            if ($response->successful()) {
                $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'png';
                $filename = $folder . '/' . Str::random(25) . '.' . $extension;
                Storage::disk('public')->put($filename, $response->body());
                return $filename;
            }
        } catch (\Exception $e) {
            return null;
        }
        return null;
    }
}
