@extends('layouts.organization')

@section('content')
    {{-- Library Eksternal --}}
    <script src="https://polyfill.io/v3/polyfill.min.js?features=es6"></script>
    <script>
        window.MathJax = {
            tex: {
                inlineMath: [['$', '$'], ['\\(', '\\)']],
                displayMath: [['$$', '$$'], ['\\[', '\\]']],
                processEscapes: true
            },
            options: {
                processHtmlClass: 'mathjax-render',
                ignoreHtmlClass: 'tex2jax_ignore'
            },
            startup: { typeset: false }
        };
    </script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

    <style>
        :root { --edu-blue-dark: #4F46E5; --edu-blue-light: #818CF8; --edu-bg: #F9FAFB; }
        body { background-color: var(--edu-bg); font-family: 'Inter', sans-serif; }
        #choiceModal, #excelUploadModal { z-index: 9999; }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }

        .question-nav-btn, #btn-add-question { transition: all 0.2s ease; cursor: pointer; }
        .btn-active-question {
            background-color: transparent !important;
            color: #4F46E5 !important;
            border-color: #4F46E5 !important;
            border-style: solid !important;
            box-shadow: 0 0 0 3px rgba(199, 210, 254, 0.6) !important;
            transform: scale(1.05);
            z-index: 10;
        }

        .hidden-force { display: none !important; }
        .mathjax-render { line-height: 1.6; }
        .auto-render-img { max-height: 250px; display: block; margin: 10px 0; border-radius: 8px; border: 1px solid #e5e7eb; background: white; }

        /* CSS KHUSUS UNTUK MENYEMBUNYIKAN INPUT SAAT MODE PREVIEW AKTIF */
        .input-hidden-visual { height: 0 !important; padding: 0 !important; opacity: 0 !important; pointer-events: none !important; margin: 0 !important; border: none !important; }
        .input-raw-transparent { color: transparent !important; caret-color: black !important; }
    </style>

    <div class="flex flex-col md:flex-row h-screen overflow-hidden bg-[#F9FAFB]">

        {{-- [KIRI] SIDEBAR NAVIGASI --}}
        <div class="w-full md:w-80 bg-white border-r border-gray-200 flex flex-col z-20 shadow-[4px_0_24px_rgba(0,0,0,0.02)]">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center gap-2 mb-3">
                    @if($isEditable)
                        <span class="px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-600 text-[10px] font-bold uppercase tracking-wider border border-indigo-100">Editor</span>
                    @else
                        <span class="px-2.5 py-1 rounded-md bg-green-50 text-green-600 text-[10px] font-bold uppercase tracking-wider border border-green-100">Preview</span>
                    @endif
                    <span class="text-[10px] font-bold text-gray-400 bg-gray-50 px-2 py-1 rounded-md uppercase border border-gray-100">{{ $questionBank->visibility }}</span>
                </div>
                <h2 class="font-extrabold text-gray-900 text-lg leading-snug truncate" title="{{ $questionBank->name }}">
                    {{ $questionBank->name }}
                </h2>
                <p class="text-xs text-gray-400 mt-1 font-medium mb-4">Mapel: {{ $questionBank->category->name }}</p>

                <div class="flex items-center justify-between px-4 py-3 bg-indigo-50/50 rounded-xl border border-indigo-100">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Posisi</span>
                    <span id="sidebar-status-text" class="text-xs font-black text-indigo-600">Pilih Soal</span>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-5 custom-scrollbar bg-gray-50/50">
                <div class="grid grid-cols-4 gap-2.5">
                    @if($isEditable)
                    <button onclick="checkAndNavigate(null, true)" id="btn-add-question"
                        class="w-full aspect-square rounded-xl border-2 border-dashed border-indigo-200 text-indigo-400 hover:bg-indigo-50 hover:border-indigo-400 flex flex-col items-center justify-center transition-all group bg-white">
                        <i class="fas fa-plus text-sm mb-1 group-hover:scale-110 transition-transform"></i>
                        <span class="text-[9px] font-bold uppercase">Baru</span>
                    </button>
                    @endif

                    @foreach($questionBank->questions as $index => $q)
                        <button onclick="checkAndNavigate({{ $q->id }}, false, {{ $loop->iteration }})"
                            id="btn-q-{{ $q->id }}"
                            class="question-nav-btn w-full aspect-square rounded-xl font-bold text-sm transition-all border bg-white text-gray-500 border-gray-200 shadow-sm">
                            {{ $loop->iteration }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="p-5 border-t border-gray-200 bg-white flex flex-col gap-3">
                @if($isEditable)
                <button type="button" onclick="openExcelModal()"
                    class="flex items-center justify-center w-full py-3 rounded-xl bg-green-50 text-green-700 font-bold text-xs tracking-wide hover:bg-green-100 border border-green-200 transition shadow-sm">
                    <i class="fas fa-file-excel mr-2 text-lg"></i> IMPORT EXCEL
                </button>
                @endif

                <button onclick="confirmBack('{{ route('organization.questions.index') }}')"
                    class="flex items-center justify-center w-full py-3 rounded-xl bg-gray-900 text-white font-bold text-xs tracking-wide hover:bg-gray-800 transition shadow-lg shadow-gray-200">
                    <i class="fas fa-arrow-left mr-2"></i> KEMBALI KE LIST
                </button>
            </div>
        </div>

        {{-- [KANAN] AREA KONTEN --}}
        <div class="flex-1 flex flex-col h-full overflow-hidden relative">
            <div class="flex-1 overflow-y-auto p-6 md:p-10 pb-32 custom-scrollbar">

                {{-- FORM EDITOR --}}
                <form id="questionForm" onsubmit="saveQuestion(event)" enctype="multipart/form-data" class="{{ !$isEditable ? 'hidden' : '' }} tex2jax_ignore">
                    @csrf
                    <input type="hidden" name="question_id" id="question_id" value="">
                    <input type="hidden" name="is_image_deleted" id="is_image_deleted" value="0">

                    <div class="max-w-4xl mx-auto bg-white rounded-[24px] shadow-sm border border-gray-200 p-8 md:p-10 relative">
                        <div class="flex justify-between items-center mb-8 pb-6 border-b border-gray-100">
                            <h3 class="font-black text-gray-800 text-2xl flex items-center gap-3" id="formTitle">
                                <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 text-lg"><i class="fas fa-pen-nib"></i></span>
                                Buat Soal Baru
                            </h3>
                            @if($isEditable)
                            <button type="button" onclick="confirmDelete()" id="btnDelete" class="hidden px-4 py-2 bg-red-50 text-red-600 rounded-lg text-xs font-bold hover:bg-red-600 hover:text-white transition-colors flex items-center gap-2">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>
                            @endif
                        </div>

                        <div class="space-y-4 mb-10">
                            <div class="flex justify-between items-end">
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Pertanyaan</label>
                                <label class="cursor-pointer inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 text-xs font-bold transition">
                                    <i class="fas fa-image"></i> <span id="label_q_img">Tambah Gambar</span>
                                    <input type="file" name="question_image" accept="image/*" class="hidden" onchange="previewImage(this, 'preview_q', 'label_q_img')">
                                </label>
                            </div>

                            {{-- TEXTAREA PERTANYAAN --}}
                            <textarea name="question_text" id="question_text" rows="4"
                                class="w-full p-6 rounded-2xl border-2 border-gray-100 bg-gray-50 focus:bg-white focus:border-indigo-500 transition text-gray-800 font-medium text-lg leading-relaxed resize-none placeholder-gray-300"
                                placeholder="Ketik pertanyaan di sini... (Gunakan $ atau $$ untuk rumus)"></textarea>

                            {{-- LIVE PREVIEW EDITOR PERTANYAAN --}}
                            <div class="mt-2 p-6 bg-white rounded-2xl border-2 border-indigo-100 shadow-sm hidden-force" id="preview_container_wrapper_q" onclick="focusInput('question_text')">
                                <div class="flex justify-between items-center mb-4">
                                    <span class="text-[10px] font-black text-indigo-400 uppercase tracking-widest block">Live Preview Rumus & Gambar (Klik untuk Edit)</span>
                                    <span class="text-[9px] bg-indigo-50 text-indigo-500 px-2 py-0.5 rounded font-bold uppercase">Visual Mode</span>
                                </div>
                                <div id="live_preview_q" class="mathjax-render text-gray-800 font-medium text-lg leading-relaxed min-h-[1.5rem]"></div>
                                <div id="container_preview_q" class="hidden-force mt-4 relative inline-block group">
                                    <img id="preview_q" src="" class="h-40 rounded-2xl border-2 border-gray-100 object-cover bg-white shadow-sm">
                                    <button type="button" onclick="removeImage('q')" class="absolute -top-2 -right-2 bg-red-500 text-white w-6 h-6 rounded-full shadow-md hover:bg-red-600 flex items-center justify-center transition opacity-0 group-hover:opacity-100">
                                        <i class="fas fa-times text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-4">Pilihan Jawaban</label>
                            @foreach(['A', 'B', 'C', 'D', 'E'] as $index => $opt)
                            <div class="flex items-start gap-4 p-2 transition-all hover:bg-gray-50 rounded-2xl group border border-transparent hover:border-gray-200">
                                <div class="pt-4 pl-2">
                                    <label class="cursor-pointer relative">
                                        <input type="radio" name="correct_answer" value="{{ $index }}" class="peer sr-only">
                                        <div class="w-6 h-6 border-2 border-gray-300 rounded-full peer-checked:bg-green-500 peer-checked:border-green-500 transition-all flex items-center justify-center text-white shadow-sm">
                                            <i class="fas fa-check text-[10px] opacity-0 peer-checked:opacity-100"></i>
                                        </div>
                                    </label>
                                </div>
                                <div class="flex-1 bg-white border-2 border-gray-100 rounded-xl p-4 focus-within:border-indigo-300 transition-all shadow-sm">
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="text-xs h-6 flex items-center justify-center rounded-lg bg-gray-100 px-2 text-gray-500 font-black">{{ $opt }}</span>
                                        <div class="flex bg-gray-100 rounded-lg p-1 gap-1">
                                            <label class="cursor-pointer px-3 py-1 rounded-md bg-white shadow-sm text-[10px] font-bold text-gray-800 transition-all" id="btn_text_{{ $index }}">
                                                <input type="radio" name="options[{{ $index }}][type]" value="text" class="hidden" checked onchange="toggleInputType({{ $index }}, 'text')"> Teks
                                            </label>
                                            <label class="cursor-pointer px-3 py-1 rounded-md text-gray-400 hover:text-gray-600 text-[10px] font-bold transition-all" id="btn_image_{{ $index }}">
                                                <input type="radio" name="options[{{ $index }}][type]" value="image" class="hidden" onchange="toggleInputType({{ $index }}, 'image')"> Gbr
                                            </label>
                                            <input type="hidden" name="options[{{ $index }}][existing_image]" id="val_img_existing_{{ $index }}">
                                        </div>
                                    </div>
                                    <div id="input_text_{{ $index }}" class="relative">
                                        <input type="text" name="options[{{ $index }}][text]" id="val_text_{{ $index }}"
                                            class="option-input-field w-full px-0 py-2 border-0 border-b border-transparent focus:border-indigo-500 focus:ring-0 bg-transparent text-sm font-medium transition-all"
                                            placeholder="Ketik jawaban..." data-index="{{ $index }}">

                                        {{-- LIVE PREVIEW JAWABAN --}}
                                        <div id="live_preview_ans_{{ $index }}" class="mathjax-render mt-1 text-gray-800 font-semibold min-h-[1.2rem] hidden" onclick="focusInput('val_text_{{ $index }}')"></div>
                                    </div>
                                    <div id="input_image_{{ $index }}" class="hidden">
                                        <div class="flex items-center gap-4">
                                            <label class="cursor-pointer flex items-center justify-center gap-2 px-4 py-3 border-2 border-dashed border-gray-200 rounded-xl text-gray-400 hover:text-indigo-500 hover:border-indigo-300 hover:bg-indigo-50 transition text-xs font-bold w-full">
                                                <i class="fas fa-cloud-upload-alt text-lg"></i> <span id="label_img_{{ $index }}">Pilih Gambar</span>
                                                <input type="file" name="options[{{ $index }}][image]" accept="image/*" class="hidden" onchange="previewImage(this, 'preview_{{ $index }}', 'label_img_{{ $index }}', {{ $index }})">
                                            </label>
                                            <div id="container_preview_{{ $index }}" class="hidden-force relative group">
                                                <img id="preview_{{ $index }}" src="" class="h-14 w-14 rounded-lg border border-gray-200 object-cover">
                                                <button type="button" onclick="removeImage({{ $index }})" class="absolute -top-2 -right-2 bg-red-500 text-white w-5 h-5 rounded-full shadow hover:bg-red-600 flex items-center justify-center text-[10px] opacity-0 group-hover:opacity-100 transition"><i class="fas fa-times"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div id="saveActionContainer" class="fixed bottom-10 right-10 z-50">
                            <button type="submit" id="btnSave" class="px-12 py-5 bg-blue-600 text-white rounded-[2rem] font-black shadow-2xl hover:bg-blue-700 transition-all flex items-center gap-4">
                                <i class="fas fa-save text-xl"></i>
                                <span class="tracking-widest uppercase text-xs">Simpan Soal</span>
                            </button>
                        </div>
                    </div>
                </form>

                {{-- VIEW PREVIEW UTAMA --}}
                <div id="previewContainer" class="{{ $isEditable ? 'hidden' : '' }} max-w-4xl mx-auto bg-white rounded-[24px] shadow-sm border border-gray-200 p-8 md:p-12 relative">
                    <div class="mb-12">
                        <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2"><span class="w-8 h-[1px] bg-gray-200"></span> Pertanyaan</h4>
                        <div class="text-gray-800 text-lg font-medium leading-relaxed mathjax-render" id="view_question_text">
                            <span class="text-gray-300 italic">Pilih nomor soal untuk melihat detail.</span>
                        </div>
                        <img id="view_question_image" src="" class="hidden mt-6 max-h-80 rounded-2xl border border-gray-200 shadow-sm object-contain bg-gray-50">
                    </div>
                    <div>
                        <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2"><span class="w-8 h-[1px] bg-gray-200"></span> Pilihan Jawaban</h4>
                        <div class="grid gap-3" id="view_answers_list"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($isEditable)
    {{-- MODAL PILIHAN --}}
    <div id="choiceModal" class="hidden fixed inset-0 flex items-center justify-center bg-slate-900/80 backdrop-blur-sm transition-all duration-300 z-50">
        <div class="bg-white w-full max-w-2xl rounded-[32px] p-10 shadow-2xl relative">
            <div class="text-center mb-8">
                <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 text-blue-500 text-3xl shadow-xl"><i class="fas fa-rocket"></i></div>
                <h3 class="text-3xl font-black text-gray-800 mb-2">Siap Membuat Kuis?</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <button onclick="selectMethod('manual')" class="group text-left p-8 rounded-[24px] border-2 border-gray-100 hover:border-blue-500 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl bg-blue-600 text-white flex items-center justify-center text-xl mb-4 shadow-lg group-hover:scale-110 transition-transform"><i class="fas fa-keyboard"></i></div>
                    <h4 class="font-bold text-gray-800 text-lg mb-1 group-hover:text-blue-700">Input Manual</h4>
                </button>
                <button onclick="selectMethod('excel')" class="group text-left p-8 rounded-[24px] border-2 border-gray-100 hover:border-green-500 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl bg-green-600 text-white flex items-center justify-center text-xl mb-4 shadow-lg group-hover:scale-110 transition-transform"><i class="fas fa-file-excel"></i></div>
                    <h4 class="font-bold text-gray-800 text-lg mb-1 group-hover:text-green-700">Import Excel</h4>
                </button>
            </div>
            <button onclick="closeChoiceModal()" class="absolute top-6 right-6 text-gray-300 hover:text-gray-500 transition"><i class="fas fa-times text-xl"></i></button>
        </div>
    </div>

    {{-- MODAL EXCEL --}}
    <div id="excelUploadModal" class="hidden fixed inset-0 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm transition-all duration-300 z-50">
        <div class="bg-white w-full max-w-lg rounded-[24px] p-8 shadow-2xl relative border border-gray-100">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 text-green-600 text-2xl"><i class="fas fa-file-excel"></i></div>
                <h3 class="text-xl font-black text-gray-800">Import Soal Excel</h3>
            </div>
            <a href="{{ route('organization.questions.template') }}" class="flex items-center justify-center gap-2 w-full py-3 bg-gray-100 text-gray-600 rounded-xl font-bold text-xs mb-6"><i class="fas fa-download"></i> DOWNLOAD TEMPLATE</a>
            <form id="excelForm" onsubmit="handleExcelUpload(event)">
                @csrf
                <input type="file" name="file_excel" id="file_excel" accept=".xlsx, .xls" class="hidden" onchange="updateExcelLabel(this)">
                <label for="file_excel" class="p-8 border-2 border-dashed border-gray-300 rounded-2xl bg-gray-50 text-center block cursor-pointer hover:border-green-500 transition-all group">
                    <span id="excel_filename" class="text-xs font-bold text-gray-400 block uppercase tracking-widest group-hover:text-green-600">Klik untuk Pilih File</span>
                </label>
                <div class="flex gap-3 mt-8">
                    <button type="button" onclick="closeExcelModal()" class="flex-1 py-3 bg-white text-gray-500 rounded-xl font-bold text-xs border border-gray-200">Batal</button>
                    <button type="submit" id="btnUploadExcel" class="flex-1 py-3 bg-green-600 text-white rounded-xl font-bold text-xs shadow-lg shadow-green-200 hover:bg-green-700">Import</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <script>
    const API_STORE = "{{ route('organization.questions.items.store', $questionBank->id) }}";
    const API_IMPORT = "{{ route('organization.questions.import', $questionBank->id) }}";
    const BASE_API = "{{ url('dashboard/organization/questions/' . $questionBank->id . '/items') }}";
    const STORAGE_URL = "{{ asset('storage') }}";
    const IS_EDITABLE = {{ $isEditable ? 'true' : 'false' }};

    let isDirty = false;
    const questionForm = document.getElementById('questionForm');

    function renderImagesInText(text) {
        if (!text) return "";
        const imgRegex = /(https?:\/\/.*\.(?:png|jpg|jpeg|gif|webp|svg))/gi;
        return text.replace(imgRegex, (url) => `<img src="${url}" class="auto-render-img">`);
    }

    function triggerMathJax(targetId = null) {
        if (window.MathJax && window.MathJax.typesetPromise) {
            const target = targetId ? [document.getElementById(targetId)] : null;
            MathJax.typesetPromise(target).catch((err) => console.log('MathJax Error:', err));
        }
    }

    // Helper untuk fokus kembali ke input saat preview diklik
    function focusInput(id) {
        const input = document.getElementById(id);
        if (input) {
            input.classList.remove('input-hidden-visual');
            input.classList.remove('input-raw-transparent');
            input.focus();
        }
    }

    if(IS_EDITABLE) {
        questionForm.addEventListener('input', () => isDirty = true);
        questionForm.addEventListener('change', () => isDirty = true);

        // --- LIVE PREVIEW PERTANYAAN ---
        document.getElementById('question_text').addEventListener('input', function() {
            const val = this.value;
            const wrapper = document.getElementById('preview_container_wrapper_q');
            const preview = document.getElementById('live_preview_q');

            if (val.trim() !== "" && (val.includes('$') || val.includes('http'))) {
                wrapper.classList.remove('hidden-force');
                preview.innerHTML = renderImagesInText(val);
                triggerMathJax('live_preview_q');
                this.classList.add('input-hidden-visual');
            } else if (val.trim() === "") {
                wrapper.classList.add('hidden-force');
                this.classList.remove('input-hidden-visual');
            }
        });

        // Klik wrapper preview untuk edit kembali
        document.getElementById('preview_container_wrapper_q').addEventListener('click', function() {
            focusInput('question_text');
            this.classList.add('hidden-force');
        });

        // --- LIVE PREVIEW JAWABAN (FIX DOUBLE TEXT) ---
        document.querySelectorAll('.option-input-field').forEach(input => {
            input.addEventListener('input', function() {
                const idx = this.dataset.index;
                const val = this.value;
                const preview = document.getElementById(`live_preview_ans_${idx}`);

                if (val.trim() !== "") {
                    preview.classList.remove('hidden');
                    preview.innerHTML = renderImagesInText(val);
                    triggerMathJax(`live_preview_ans_${idx}`);

                    // Gunakan class hidden-visual agar teks input asli tidak menumpuk dengan preview
                    this.classList.add('input-hidden-visual');
                } else {
                    preview.classList.add('hidden');
                    this.classList.remove('input-hidden-visual');
                }
            });

            // Tambahkan fitur klik pada preview jawaban agar bisa edit kembali
            const idx = input.dataset.index;
            const previewEl = document.getElementById(`live_preview_ans_${idx}`);
            previewEl.addEventListener('click', function() {
                this.classList.add('hidden');
                focusInput(input.id);
            });
        });
    }

    function openChoiceModal() { document.getElementById('choiceModal').classList.remove('hidden'); }
    function closeChoiceModal() { document.getElementById('choiceModal').classList.add('hidden'); }

    function selectMethod(method) {
        closeChoiceModal();
        if (method === 'manual') {
            checkAndNavigate(null, true);
            setTimeout(() => focusInput('question_text'), 100);
        } else if (method === 'excel') {
            setTimeout(openExcelModal, 300);
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        if (IS_EDITABLE && document.querySelectorAll('.question-nav-btn').length === 0) {
            openChoiceModal();
        }
    });

    function checkAndNavigate(id, isReset = false, qNumber = null) {
        if (isDirty) {
            if(confirm("Ada perubahan yang belum disimpan. Tetap pindah?")) {
                isDirty = false;
                isReset ? resetForm() : loadQuestion(id, qNumber);
            }
        } else {
            isReset ? resetForm() : loadQuestion(id, qNumber);
        }
    }

    function updateActiveButton(activeId) {
        document.querySelectorAll('.question-nav-btn').forEach(b => b.classList.remove('btn-active-question'));
        const btnAdd = document.getElementById('btn-add-question');
        if(btnAdd) btnAdd.classList.remove('btn-active-question');

        if (activeId === 'add') { if(btnAdd) btnAdd.classList.add('btn-active-question'); }
        else { const btn = document.getElementById(`btn-q-${activeId}`); if(btn) btn.classList.add('btn-active-question'); }
    }

    async function loadQuestion(id, qNumber) {
        if (!id) return;
        document.getElementById('sidebar-status-text').innerText = `Soal No. ${qNumber}`;
        updateActiveButton(id);

        try {
            const res = await fetch(`${BASE_API}/${id}`);
            if(!res.ok) throw new Error("Gagal memuat soal");
            const data = await res.json();
            resetForm();

            if (IS_EDITABLE) {
                document.getElementById('question_id').value = data.id;
                const qInput = document.getElementById('question_text');
                qInput.value = data.content;

                // Memicu event input agar logika visual mode berjalan otomatis
                qInput.dispatchEvent(new Event('input'));

                document.getElementById('formTitle').innerText = `Edit Soal #${qNumber}`;
                document.getElementById('btnDelete').classList.remove('hidden');

                if (data.media_path) {
                    document.getElementById('preview_q').src = `${STORAGE_URL}/${data.media_path}`;
                    document.getElementById('container_preview_q').classList.remove('hidden-force');
                    document.getElementById('preview_container_wrapper_q').classList.remove('hidden-force');
                    qInput.classList.add('input-hidden-visual');
                }

                const labels = ['A', 'B', 'C', 'D', 'E'];
                data.answers.forEach(ans => {
                    const idx = labels.indexOf(ans.option);
                    if (idx !== -1) {
                        if (ans.is_correct) document.querySelector(`input[name="correct_answer"][value="${idx}"]`).checked = true;
                        if (ans.type === 'image') {
                            toggleInputType(idx, 'image');
                            document.getElementById(`preview_${idx}`).src = `${STORAGE_URL}/${ans.content}`;
                            document.getElementById(`container_preview_${idx}`).classList.remove('hidden-force');
                        } else {
                            toggleInputType(idx, 'text');
                            const inputField = document.getElementById(`val_text_${idx}`);
                            inputField.value = ans.content;
                            // Memicu event input untuk menyembunyikan field asli dan menampilkan preview
                            inputField.dispatchEvent(new Event('input'));
                        }
                    }
                });
            } else {
                document.getElementById('view_question_text').innerHTML = renderImagesInText(data.content);
                const imgView = document.getElementById('view_question_image');
                if (data.media_path) {
                    imgView.src = `${STORAGE_URL}/${data.media_path}`;
                    imgView.classList.remove('hidden');
                } else { imgView.classList.add('hidden'); }

                let htmlAnswers = '';
                data.answers.sort((a,b) => a.option.localeCompare(b.option)).forEach(ans => {
                    let contentHtml = (ans.type === 'image')
                        ? `<img src="${STORAGE_URL}/${ans.content}" class="h-20 object-contain rounded border">`
                        : `<span class="mathjax-render">${renderImagesInText(ans.content)}</span>`;
                    htmlAnswers += `<div class="flex items-center gap-4 p-4 rounded-2xl border-2 ${ans.is_correct ? 'border-green-500 bg-green-50' : 'border-gray-200 bg-white'} mb-2">
                        <span class="font-bold text-gray-400">${ans.option}.</span><div class="flex-1">${contentHtml}</div></div>`;
                });
                document.getElementById('view_answers_list').innerHTML = htmlAnswers;
            }
            setTimeout(() => triggerMathJax(), 100);
            isDirty = false;
        } catch (e) { alert(e.message); }
    }

    function resetForm() {
        document.getElementById('questionForm').reset();
        document.getElementById('question_id').value = '';
        document.getElementById('formTitle').innerText = 'Buat Soal Baru';
        document.getElementById('btnDelete').classList.add('hidden');

        const qInput = document.getElementById('question_text');
        qInput.classList.remove('input-hidden-visual');
        qInput.value = '';

        document.getElementById('live_preview_q').innerHTML = '';
        document.getElementById('preview_container_wrapper_q').classList.add('hidden-force');
        document.querySelectorAll('[id^="live_preview_ans_"]').forEach(el => { el.innerHTML = ''; el.classList.add('hidden'); });
        document.querySelectorAll('.option-input-field').forEach(el => el.classList.remove('input-hidden-visual'));
        document.querySelectorAll('[id^="container_preview_"]').forEach(el => el.classList.add('hidden-force'));

        // Reset tipe input ke teks untuk semua pilihan
        for(let i=0; i<5; i++) toggleInputType(i, 'text');

        isDirty = false;
    }

    async function saveQuestion(e) {
        e.preventDefault();
        const btn = document.getElementById('btnSave');
        const originalContent = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

        try {
            const res = await fetch(API_STORE, {
                method: 'POST', body: new FormData(e.target),
                headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}", 'Accept': 'application/json' }
            });
            if (res.ok) { isDirty = false; window.location.reload(); }
            else { throw new Error("Gagal menyimpan soal"); }
        } catch (err) {
            alert(err.message);
            btn.disabled = false;
            btn.innerHTML = originalContent;
        }
    }

    function toggleInputType(idx, type) {
        if(!IS_EDITABLE) return;
        const isT = type === 'text';
        document.getElementById(`input_text_${idx}`).classList.toggle('hidden', !isT);
        document.getElementById(`input_image_${idx}`).classList.toggle('hidden', isT);

        const radioType = document.querySelector(`input[name="options[${idx}][type]"][value="${type}"]`);
        if(radioType) radioType.checked = true;

        // Styling tab buttons Gbr/Teks
        const btnText = document.getElementById(`btn_text_${idx}`);
        const btnImg = document.getElementById(`btn_image_${idx}`);
        if(isT) {
            btnText.className = "cursor-pointer px-3 py-1 rounded-md bg-white shadow-sm text-[10px] font-bold text-gray-800 transition-all";
            btnImg.className = "cursor-pointer px-3 py-1 rounded-md text-gray-400 hover:text-gray-600 text-[10px] font-bold transition-all";
        } else {
            btnImg.className = "cursor-pointer px-3 py-1 rounded-md bg-white shadow-sm text-[10px] font-bold text-gray-800 transition-all";
            btnText.className = "cursor-pointer px-3 py-1 rounded-md text-gray-400 hover:text-gray-600 text-[10px] font-bold transition-all";
        }
    }

    function previewImage(input, imgId, labelId, idx = null) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById(imgId).src = e.target.result;
                document.getElementById(idx !== null ? `container_preview_${idx}` : 'container_preview_q').classList.remove('hidden-force');
                if (idx === null) {
                    document.getElementById('preview_container_wrapper_q').classList.remove('hidden-force');
                    document.getElementById('question_text').classList.add('input-hidden-visual');
                }
            };
            reader.readAsDataURL(input.files[0]);
            isDirty = true;
        }
    }

    function removeImage(type) {
        if (type === 'q') {
            document.querySelector('input[name="question_image"]').value = '';
            document.getElementById('container_preview_q').classList.add('hidden-force');
            document.getElementById('is_image_deleted').value = '1';
            const qTxt = document.getElementById('question_text');
            if (qTxt.value.trim() === "" || (!qTxt.value.includes('$') && !qTxt.value.includes('http'))) {
                document.getElementById('preview_container_wrapper_q').classList.add('hidden-force');
                qTxt.classList.remove('input-hidden-visual');
            }
        } else {
            document.querySelector(`input[name="options[${type}][image]"]`).value = '';
            document.getElementById(`val_img_existing_${type}`).value = '';
            document.getElementById(`container_preview_${type}`).classList.add('hidden-force');
        }
        isDirty = true;
    }

    function confirmBack(url) {
        if(isDirty) {
            if(confirm("Ada perubahan yang belum disimpan. Keluar?")) window.location.href = url;
        } else {
            window.location.href = url;
        }
    }

    function confirmDelete() { if(confirm("Hapus soal ini secara permanen?")) deleteQuestion(); }

    async function deleteQuestion() {
        const id = document.getElementById('question_id').value;
        try {
            const res = await fetch(`${BASE_API}/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" }
            });
            if(res.ok) window.location.reload();
        } catch (e) { alert("Gagal menghapus soal"); }
    }

    function openExcelModal() { document.getElementById('excelUploadModal').classList.remove('hidden'); }
    function closeExcelModal() { document.getElementById('excelUploadModal').classList.add('hidden'); }
    function updateExcelLabel(input) { if (input.files[0]) document.getElementById('excel_filename').innerText = input.files[0].name; }

    async function handleExcelUpload(e) {
        e.preventDefault();
        const btn = document.getElementById('btnUploadExcel');
        btn.disabled = true;
        btn.innerText = 'Mengimport...';
        try {
            const res = await fetch(API_IMPORT, {
                method: 'POST', body: new FormData(e.target),
                headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}", 'Accept': 'application/json' }
            });
            if (res.ok) window.location.reload();
            else alert("Format file tidak sesuai");
        } catch (err) { alert("Gagal"); }
        finally { btn.disabled = false; btn.innerText = 'Import'; }
    }
</script>
@endsection
