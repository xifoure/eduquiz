<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Imports\QuestionImport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class QuestionItemController extends Controller
{
    // --- [REVISI] Method Show yang Aman (Anti Error HTML) ---
    public function show($bankId, $questionId)
    {
        try {
            // Gunakan find() agar tidak otomatis throw 404 HTML page
            $question = Question::with('answers')->find($questionId);

            if (!$question) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data soal tidak ditemukan (ID: ' . $questionId . ')'
                ], 404);
            }

            return response()->json($question);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request, $bankId)
    {
        // 1. Cek Gambar Lama (Agar validasi teks tidak error saat edit)
        $hasExistingImage = false;

        if ($request->filled('question_id')) {
            $existingQ = Question::find($request->question_id);
            if ($existingQ && !empty($existingQ->media_path) && $request->input('is_image_deleted') != '1') {
                $hasExistingImage = true;
            }
        }

        // 2. Rules Dinamis
        $rules = [
            'correct_answer' => 'required',
            'question_image' => 'nullable|image|max:2048',
        ];

        if ($hasExistingImage || $request->hasFile('question_image')) {
            $rules['question_text'] = 'nullable|string';
        } else {
            $rules['question_text'] = 'required|string';
        }

        $request->validate($rules, [
            'question_text.required' => 'Teks pertanyaan wajib diisi jika tidak ada gambar.',
            'correct_answer.required' => 'Pilih salah satu kunci jawaban.',
            'question_image.image' => 'File harus berupa format gambar.',
        ]);

        DB::beginTransaction();
        try {
            $questionData = [
                'question_bank_id' => $bankId,
                'content' => $request->question_text,
                'type' => 'single_choice',
            ];

            $question = Question::find($request->question_id);

            // Hapus Gambar Lama
            if ($request->input('is_image_deleted') == '1') {
                if ($question && $question->media_path) {
                    Storage::disk('public')->delete($question->media_path);
                }
                $questionData['media_path'] = null;
            }

            // Upload Gambar Baru
            if ($request->hasFile('question_image')) {
                if ($question && $question->media_path) {
                    Storage::disk('public')->delete($question->media_path);
                }
                $questionData['media_path'] = $request->file('question_image')->store('questions', 'public');
            }

            // Simpan Soal
            $question = Question::updateOrCreate(['id' => $request->question_id], $questionData);

            // Simpan Jawaban
            $labels = ['A', 'B', 'C', 'D', 'E'];
            $processedAnswerIds = [];

            foreach ($labels as $index => $label) {
                $input = $request->options[$index] ?? null;
                if (!$input) continue;

                $type = $input['type'] ?? 'text';
                $existingAnswer = Answer::where('question_id', $question->id)->where('option', $label)->first();
                $content = null;

                if ($type === 'image') {
                    if ($request->hasFile("options.{$index}.image")) {
                        if ($existingAnswer && $existingAnswer->type === 'image') {
                            Storage::disk('public')->delete($existingAnswer->content);
                        }
                        $content = $request->file("options")[$index]['image']->store('answers', 'public');
                    } else {
                        $content = $input['existing_image'] ?? null;
                    }
                } else {
                    if ($existingAnswer && $existingAnswer->type === 'image') {
                        Storage::disk('public')->delete($existingAnswer->content);
                    }
                    $content = $input['text'] ?? null;
                }

                if (!empty($content)) {
                    $answer = Answer::updateOrCreate(
                        ['question_id' => $question->id, 'option' => $label],
                        [
                            'type' => $type,
                            'content' => $content,
                            'is_correct' => ($index == $request->correct_answer) ? 1 : 0
                        ]
                    );
                    $processedAnswerIds[] = $answer->id;
                }
            }

            Answer::where('question_id', $question->id)->whereNotIn('id', $processedAnswerIds)->delete();

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Berhasil disimpan']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    public function importExcel(Request $request, $bankId)
    {
        try {
            $request->validate(['file_excel' => 'required|mimes:xlsx,xls']);
            Excel::import(new QuestionImport($bankId), $request->file('file_excel'));
            return response()->json(['status' => 'success', 'message' => 'Impor berhasil!']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    public function downloadTemplate()
    {
        return Excel::download(new class implements WithMultipleSheets {
            public function sheets(): array {
                return [
                    new class implements FromArray, WithTitle {
                        public function array(): array { return [['Pertanyaan', 'Opsi A', 'Opsi B', 'Opsi C', 'Opsi D', 'Opsi E', 'Kunci (A/B/C/D/E)']]; }
                        public function title(): string { return 'Template Soal'; }
                    },
                    new class implements FromArray, WithTitle {
                        public function array(): array {
                            return [['PETUNJUK'], ['1. RUMUS: Gunakan $$...$$'], ['2. GAMBAR: Masukkan Link Direct URL'], ['3. KUNCI: Isi satu huruf kapital (A-E)']];
                        }
                        public function title(): string { return 'Cara Pengisian'; }
                    }
                ];
            }
        }, 'template_eduquiz.xlsx');
    }

    public function destroy($bankId, $questionId)
    {
        $q = Question::with('answers')->findOrFail($questionId);
        if ($q->media_path) Storage::disk('public')->delete($q->media_path);
        foreach ($q->answers as $a) {
            if ($a->type === 'image') Storage::disk('public')->delete($a->content);
        }
        $q->delete();
        return response()->json(['status' => 'success']);
    }
}
