@extends('layouts.admin')

@section('content')
    {{-- Library Eksternal --}}
    <script src="https://polyfill.io/v3/polyfill.min.js?features=es6"></script>

    {{-- Konfigurasi MathJax untuk Rumus Matematika --}}
    <script>
        window.MathJax = {
            tex: {
                inlineMath: [
                    ['$$', '$$'],
                    ['\\(', '\\)']
                ]
            },
            startup: {
                typeset: false
            }
        };
    </script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

    <style>
        :root {
            --edu-blue-dark: #1E56A0;
            --edu-blue-light: #3E8BFF;
            --edu-bg: #F8FAFC;
        }

        body {
            background-color: var(--edu-bg);
            font-family: 'Inter', sans-serif;
        }

        #choiceModal,
        #excelUploadModal {
            z-index: 9999;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 10px;
        }

        /* Navigasi Button Styling */
        .question-nav-btn,
        #btn-add-question {
            transition: all 0.3s ease;
            border: 2px solid #F1F5F9;
            cursor: pointer;
        }

        /* State Aktif untuk Nomor & Tombol Tambah */
        .btn-active-question {
            background: linear-gradient(135deg, var(--edu-blue-dark), var(--edu-blue-light)) !important;
            color: white !important;
            border-color: transparent !important;
            transform: scale(1.05);
            box-shadow: 0 10px 15px -3px rgba(30, 86, 160, 0.3);
        }

        .editor-card {
            border-radius: 2.5rem;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }

        /* Global FIX untuk menyembunyikan elemen pratinjau kosong */
        .hidden-force {
            display: none !important;
        }
    </style>

    <div class="flex flex-col md:flex-row h-screen overflow-hidden bg-slate-50">
        {{-- SIDEBAR NAVIGASI NOMOR SOAL --}}
        <div class="w-full md:w-80 bg-white border-r border-slate-200 flex flex-col z-20 shadow-sm">
            <div class="p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg"><i
                            class="fas fa-layer-group"></i></div>
                    <h2 class="font-black text-slate-800 text-xl tracking-tighter">EduQuiz</h2>
                </div>
                <div class="bg-blue-50 rounded-2xl p-4 border border-blue-100">
                    <h3 class="font-black text-blue-900 text-sm truncate">{{ $questionBank->name }}</h3>
                    <p class="text-[10px] text-blue-400 font-bold uppercase mt-1">{{ $questionBank->category->name }}</p>
                </div>
            </div>
            <div class="flex-1 overflow-y-auto px-8 pb-8 custom-scrollbar">
                <div class="grid grid-cols-4 gap-3">
                    {{-- Tombol Tambah Soal Baru --}}
                    <button onclick="checkAndNavigate(null, true)" id="btn-add-question"
                        class="w-full aspect-square rounded-2xl border-2 border-dashed border-blue-200 text-blue-400 hover:bg-blue-50 transition-all flex items-center justify-center bg-white group">
                        <i class="fas fa-plus group-hover:rotate-90"></i>
                    </button>
                    {{-- List Nomor Soal --}}
                    @foreach ($questionBank->questions as $index => $q)
                        <button onclick="checkAndNavigate({{ $q->id }}, false, {{ $loop->iteration }})"
                            id="btn-q-{{ $q->id }}"
                            class="question-nav-btn w-full aspect-square rounded-2xl font-black text-sm bg-white text-slate-400 border-2">
                            {{ $loop->iteration }}
                        </button>
                    @endforeach
                </div>
            </div>
            <div class="p-6">
                @php $backRoute = Auth::user()->hasRole('admin') ? route('admin.bank-soal.index') : route('organization.questions.index'); @endphp
                <button onclick="confirmBack('{{ $backRoute }}')"
                    class="flex items-center justify-center w-full py-4 rounded-2xl bg-slate-900 text-white font-black text-xs tracking-widest hover:bg-slate-800 shadow-xl transition-all">
                    <i class="fas fa-chevron-left mr-2"></i> KEMBALI
                </button>
            </div>
        </div>

        {{-- AREA EDITOR UTAMA --}}
        <div class="flex-1 flex flex-col h-full overflow-hidden">
            <div class="flex-1 overflow-y-auto p-6 md:p-12 pb-32 custom-scrollbar">
                <form id="questionForm" onsubmit="saveQuestion(event)" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="question_id" id="question_id" value="">
                    <div class="max-w-4xl mx-auto bg-white editor-card p-12 relative shadow-xl">
                        <div class="flex justify-between items-start mb-12">
                            <h3 class="text-3xl font-black text-slate-800" id="formTitle">Buat Soal Baru</h3>
                            <button type="button" onclick="confirmDelete()" id="btnDelete"
                                class="hidden w-12 h-12 bg-red-50 text-red-500 rounded-2xl hover:bg-red-500 hover:text-white transition-all flex items-center justify-center">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>

                        {{-- TEXT PERTANYAAN --}}
                        <div class="mb-12">
                            <textarea name="question_text" id="question_text" rows="4"
                                class="w-full p-8 rounded-[2.5rem] border-slate-100 bg-slate-50 focus:bg-white focus:ring-4 focus:ring-blue-100 border-2 transition-all text-slate-700 font-medium text-lg shadow-inner"
                                placeholder="Tulis butir soal di sini... (Gunakan $$ untuk rumus matematika)"></textarea>
                            <div class="mt-6">
                                <label
                                    class="cursor-pointer inline-flex items-center gap-4 px-8 py-4 bg-white border-2 border-slate-100 rounded-2xl hover:border-blue-500 transition-all shadow-sm">
                                    <i class="fas fa-camera text-blue-500"></i>
                                    <span id="label_q_img"
                                        class="text-xs font-black text-slate-600 uppercase tracking-widest">Tambah
                                        Media</span>
                                    <input type="file" name="question_image" accept="image/*" class="hidden"
                                        onchange="previewImage(this, 'preview_q', 'label_q_img')">
                                </label>
                                <div id="container_preview_q" class="hidden-force mt-4 relative inline-block">
                                    <img id="preview_q" src=""
                                        class="h-32 rounded-3xl border-4 border-white shadow-xl object-cover"
                                        onerror="this.parentElement.classList.add('hidden-force')">
                                    <button type="button" onclick="removeImage('q')"
                                        class="absolute -top-3 -right-3 bg-red-500 text-white w-8 h-8 rounded-full border-4 border-white shadow-lg hover:bg-red-600 transition"><i
                                            class="fas fa-times text-xs"></i></button>
                                </div>
                            </div>
                        </div>

                        {{-- PILIHAN JAWABAN (A-E) --}}
                        <div class="grid gap-6">
                            @foreach (['A', 'B', 'C', 'D', 'E'] as $index => $opt)
                                <div
                                    class="p-6 rounded-[2rem] bg-slate-50 border-2 border-transparent hover:border-blue-100 transition-all group">
                                    <div class="flex items-center gap-6">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="correct_answer" value="{{ $index }}"
                                                class="peer hidden">
                                            <div
                                                class="w-12 h-12 rounded-full border-2 border-slate-200 flex items-center justify-center bg-white peer-checked:bg-green-500 peer-checked:border-green-500 transition-all shadow-md">
                                                <i
                                                    class="fas fa-check text-white text-sm opacity-0 peer-checked:opacity-100"></i>
                                            </div>
                                        </label>
                                        <div class="flex-1">
                                            <div class="flex justify-between items-center mb-3">
                                                <span
                                                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Opsi
                                                    {{ $opt }}</span>
                                                <div class="flex bg-white rounded-xl p-1 shadow-sm border border-slate-100">
                                                    <button type="button"
                                                        onclick="toggleInputType({{ $index }}, 'text')"
                                                        id="btn_text_{{ $index }}"
                                                        class="px-4 py-1.5 rounded-lg text-[10px] font-black transition-all bg-blue-600 text-white shadow-sm">TEKS</button>
                                                    <button type="button"
                                                        onclick="toggleInputType({{ $index }}, 'image')"
                                                        id="btn_image_{{ $index }}"
                                                        class="px-4 py-1.5 rounded-lg text-[10px] font-black transition-all text-slate-400">GAMBAR</button>
                                                    <input type="radio" name="options[{{ $index }}][type]"
                                                        value="text" class="hidden" id="radio_text_{{ $index }}"
                                                        checked>
                                                    <input type="radio" name="options[{{ $index }}][type]"
                                                        value="image" class="hidden" id="radio_image_{{ $index }}">
                                                    <input type="hidden"
                                                        name="options[{{ $index }}][existing_image]"
                                                        id="val_img_existing_{{ $index }}">
                                                </div>
                                            </div>
                                            <div id="input_text_{{ $index }}">
                                                <input type="text" name="options[{{ $index }}][text]"
                                                    id="val_text_{{ $index }}"
                                                    class="w-full bg-white px-6 py-4 rounded-2xl border-2 border-slate-100 focus:border-blue-400 transition-all text-sm font-medium"
                                                    placeholder="Teks jawaban...">
                                            </div>
                                            <div id="input_image_{{ $index }}" class="hidden">
                                                <div class="flex items-center gap-4">
                                                    <label
                                                        class="flex-1 border-2 border-dashed border-slate-200 rounded-2xl p-4 flex items-center justify-center cursor-pointer hover:bg-white transition-all bg-slate-100/50">
                                                        <i class="fas fa-cloud-upload-alt text-slate-400 mr-2"></i>
                                                        <span class="text-[10px] font-black text-slate-400 uppercase"
                                                            id="label_img_{{ $index }}">Unggah Gambar</span>
                                                        <input type="file" name="options[{{ $index }}][image]"
                                                            accept="image/*" class="hidden"
                                                            onchange="previewImage(this, 'preview_{{ $index }}', 'label_img_{{ $index }}', {{ $index }})">
                                                    </label>
                                                    <div id="container_preview_{{ $index }}"
                                                        class="relative hidden-force">
                                                        <img id="preview_{{ $index }}" src=""
                                                            class="w-16 h-16 rounded-xl object-cover border-2 border-white shadow-lg"
                                                            onerror="this.parentElement.classList.add('hidden-force')">
                                                        <button type="button" onclick="removeImage({{ $index }})"
                                                            class="absolute -top-2 -right-2 bg-red-500 text-white w-6 h-6 rounded-full border-2 border-white shadow-md hover:bg-red-600 flex items-center justify-center">
                                                            <i class="fas fa-times text-[10px]"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- TOMBOL SIMPAN (FLOATING) --}}
                        <div id="saveActionContainer"
                            class="{{ session('show_choice_modal') ? 'hidden' : '' }} fixed bottom-10 right-10 z-50">
                            <button type="submit" id="btnSave"
                                class="px-12 py-5 bg-blue-600 text-white rounded-[2rem] font-black shadow-2xl shadow-blue-300 hover:bg-blue-700 hover:-translate-y-2 transition-all flex items-center gap-4">
                                <i class="fas fa-save text-xl"></i>
                                <span class="tracking-widest uppercase text-xs">Simpan Soal</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL 1: PILIHAN METODE (Logic Fix) --}}
    @if (session('show_choice_modal') && count($questionBank->questions) === 0)
        <div id="choiceModal"
            class="fixed z-10 inset-0 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm transition-all duration-300">
            <div class="bg-white w-full max-w-2xl rounded-[3rem] p-12 shadow-2xl relative pointer-events-auto text-center">
                <div
                    class="w-20 h-20 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce">
                    <i class="fas fa-rocket text-3xl"></i>
                </div>
                <h2 class="text-3xl font-black text-slate-800 tracking-tight">Siap Membuat Kuis?</h2>
                <p class="text-slate-500 mt-2">Pilih cara ternyaman Anda untuk mengisi soal EduQuiz.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-10">
                    <button onclick="closeChoiceModal()"
                        class="group p-8 rounded-[2rem] border-2 border-slate-100 hover:border-blue-500 hover:bg-blue-50/50 transition-all text-left">
                        <div
                            class="w-12 h-12 bg-blue-600 text-white rounded-xl flex items-center justify-center mb-4 shadow-lg group-hover:scale-110">
                            <i class="fas fa-keyboard"></i>
                        </div>
                        <h3 class="font-black text-slate-800 text-lg">Input Manual</h3>
                        <p class="text-[10px] text-slate-400 mt-2 font-bold uppercase">Editor Satu Per Satu</p>
                    </button>
                    <button onclick="openExcelModal()"
                        class="group p-8 rounded-[2rem] border-2 border-slate-100 hover:border-green-500 hover:bg-green-50/50 transition-all text-left">
                        <div
                            class="w-12 h-12 bg-green-600 text-white rounded-xl flex items-center justify-center mb-4 shadow-lg group-hover:scale-110">
                            <i class="fas fa-file-excel"></i>
                        </div>
                        <h3 class="font-black text-slate-800 text-lg">Import Excel</h3>
                        <p class="text-[10px] text-slate-400 mt-2 font-bold uppercase">Unggah Massal</p>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL 2: UPLOAD EXCEL --}}
    <div id="excelUploadModal"
        class="hidden fixed z-20 inset-0 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm transition-all duration-300">
        <div class="bg-white w-full max-w-lg rounded-[3rem] p-10 shadow-2xl relative">
            <h3 class="text-2xl font-black text-slate-800 text-center">Import Via Excel</h3>
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 my-6">
                <h4 class="text-[10px] font-black text-amber-600 uppercase mb-2"><i class="fas fa-info-circle"></i>
                    Ketentuan Format</h4>
                <ul class="text-[11px] text-amber-800 space-y-1 font-medium">
                    <li>• <strong>Rumus:</strong> Gunakan penanda <code>$$</code> (contoh: <code>$$x^2$$</code>)</li>
                    <li>• <strong>Gambar:</strong> Masukkan <code>Direct URL</code> (.jpg/.png) ke kolom Excel</li>
                </ul>
            </div>
            @php $templateRoute = Auth::user()->hasRole('admin') ? route('admin.bank-soal.template') : route('organization.questions.template'); @endphp
            <a href="{{ $templateRoute }}"
                class="flex items-center justify-center gap-3 w-full py-4 bg-blue-600 text-white rounded-2xl font-black text-xs shadow-lg mb-4 hover:bg-blue-700 transition">
                <i class="fas fa-file-download text-lg"></i> DOWNLOAD TEMPLATE EXCEL
            </a>
            <form id="excelForm" onsubmit="handleExcelUpload(event)">
                @csrf
                <input type="file" name="file_excel" id="file_excel" accept=".xlsx, .xls" class="hidden"
                    onchange="updateExcelLabel(this)">
                <label for="file_excel"
                    class="p-8 border-2 border-dashed border-slate-200 rounded-[2rem] bg-slate-50 text-center block cursor-pointer hover:border-blue-400 transition-all group">
                    <i class="fas fa-cloud-upload-alt text-4xl text-slate-300 mb-2 group-hover:text-blue-500"></i>
                    <span id="excel_filename"
                        class="text-xs font-bold text-slate-400 block uppercase tracking-widest group-hover:text-slate-600">Pilih
                        File Hasil Edit</span>
                </label>
                <div class="flex gap-4 mt-8">
                    <button type="button" onclick="closeExcelModal()"
                        class="flex-1 py-4 bg-slate-100 text-slate-500 rounded-2xl font-black text-xs uppercase hover:bg-slate-200">Batal</button>
                    <button type="submit" id="btnUploadExcel"
                        class="flex-1 py-4 bg-green-600 text-white rounded-2xl font-black text-xs uppercase shadow-lg shadow-green-200 hover:bg-green-700">Mulai
                        Import</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Konfigurasi Rute Dinamis berdasarkan Role
        @if (Auth::user()->hasRole('admin'))
            const API_STORE = "{{ route('admin.bank-soal.items.store', $questionBank->id) }}";
            const API_IMPORT = "{{ route('admin.bank-soal.import', $questionBank->id) }}";
            const BASE_API = "{{ url('dashboard/bank-soal/' . $questionBank->id . '/items') }}";
        @else
            const API_STORE = "{{ route('organization.questions.items.store', $questionBank->id) }}";
            const API_IMPORT = "{{ route('organization.questions.import', $questionBank->id) }}";
            const BASE_API = "{{ url('dashboard/organization/questions/' . $questionBank->id . '/items') }}";
        @endif

        let isDirty = false;
        const questionForm = document.getElementById('questionForm');

        questionForm.addEventListener('input', () => isDirty = true);
        questionForm.addEventListener('change', () => isDirty = true);

        // FUNGSI NAVIGASI & DIRTY CHECK
        function checkAndNavigate(id, isReset = false, qNumber = null) {
            if (!isDirty) {
                isReset ? resetForm() : loadQuestion(id, qNumber);
                return;
            }
            Swal.fire({
                title: 'Simpan Perubahan?',
                text: "Simpan sebelum berpindah?",
                icon: 'warning',
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: 'Simpan',
                denyButtonText: 'Jangan Simpan',
                confirmButtonColor: '#1E56A0',
            }).then((result) => {
                if (result.isConfirmed) saveQuestionSilent(id, isReset, qNumber);
                else if (result.isDenied) {
                    isDirty = false;
                    isReset ? resetForm() : loadQuestion(id, qNumber);
                }
            });
        }

        // LOAD DATA SOAL (AJAX)
        async function loadQuestion(id, qNumber) {
            resetForm(false);
            document.querySelectorAll('.question-nav-btn').forEach(b => b.classList.remove('btn-active-question'));
            document.getElementById('btn-add-question').classList.remove('btn-active-question');

            const activeBtn = document.getElementById(`btn-q-${id}`);
            if (activeBtn) activeBtn.classList.add('btn-active-question');

            try {
                const res = await fetch(`${BASE_API}/${id}`);
                const data = await res.json();
                document.getElementById('question_id').value = data.id;
                document.getElementById('question_text').value = data.content;
                document.getElementById('formTitle').innerText = 'Edit Soal #' + qNumber;
                document.getElementById('btnDelete').classList.remove('hidden');

                if (data.media_path) {
                    document.getElementById('preview_q').src = `{{ asset('storage') }}/${data.media_path}`;
                    document.getElementById('container_preview_q').classList.remove('hidden-force');
                }

                const labels = ['A', 'B', 'C', 'D', 'E'];
                data.answers.forEach(ans => {
                    let idx = labels.indexOf(ans.option);
                    if (idx !== -1) {
                        if (ans.is_correct) document.querySelector(
                            `input[name="correct_answer"][value="${idx}"]`).checked = true;
                        if (ans.type === 'image') {
                            toggleInputType(idx, 'image');
                            if (ans.content) {
                                document.getElementById(`preview_${idx}`).src =
                                    `{{ asset('storage') }}/${ans.content}`;
                                document.getElementById(`container_preview_${idx}`).classList.remove(
                                    'hidden-force');
                                document.getElementById(`val_img_existing_${idx}`).value = ans.content;
                            }
                        } else {
                            document.getElementById(`val_text_${idx}`).value = ans.content;
                        }
                    }
                });
                if (window.MathJax) setTimeout(() => window.MathJax.typesetPromise(), 100);
                isDirty = false;
            } catch (e) {
                Swal.fire('Error', 'Gagal memuat soal.', 'error');
            }
        }

        // RESET FORM (TAMBAH SOAL BARU)
        function resetForm(highlightAdd = true) {
            questionForm.reset();
            document.getElementById('question_id').value = '';
            document.getElementById('formTitle').innerText = 'Buat Soal Baru';
            document.getElementById('btnDelete').classList.add('hidden');
            document.getElementById('container_preview_q').classList.add('hidden-force');
            document.getElementById('label_q_img').innerText = 'TAMBAH MEDIA';

            document.querySelectorAll('.question-nav-btn').forEach(b => b.classList.remove('btn-active-question'));
            const addBtn = document.getElementById('btn-add-question');
            if (highlightAdd) addBtn.classList.add('btn-active-question');
            else addBtn.classList.remove('btn-active-question');

            [0, 1, 2, 3, 4].forEach(i => {
                toggleInputType(i, 'text');
                document.getElementById(`container_preview_${i}`).classList.add('hidden-force');
                document.getElementById(`preview_${i}`).src = '';
                document.getElementById(`val_img_existing_${i}`).value = '';
                document.getElementById(`label_img_${i}`).innerText = 'UNGGAH GAMBAR';
            });
            isDirty = false;
        }

        // TOGGLE MODE TEKS/GAMBAR
        function toggleInputType(idx, type) {
            const isT = type === 'text';
            document.getElementById(`input_text_${idx}`).classList.toggle('hidden', !isT);
            document.getElementById(`input_image_${idx}`).classList.toggle('hidden', isT);
            document.getElementById(`radio_text_${idx}`).checked = isT;
            document.getElementById(`radio_image_${idx}`).checked = !isT;

            const btnText = document.getElementById(`btn_text_${idx}`);
            const btnImg = document.getElementById(`btn_image_${idx}`);
            btnText.className = isT ? 'px-4 py-1.5 rounded-lg text-[10px] font-black bg-blue-600 text-white shadow-sm' :
                'px-4 py-1.5 rounded-lg text-[10px] font-black text-slate-400';
            btnImg.className = !isT ? 'px-4 py-1.5 rounded-lg text-[10px] font-black bg-blue-600 text-white shadow-sm' :
                'px-4 py-1.5 rounded-lg text-[10px] font-black text-slate-400';

            if (isT) {
                document.getElementById(`container_preview_${idx}`).classList.add('hidden-force');
            }
        }

        // PREVIEW GAMBAR
        function previewImage(input, imgId, labelId, idx = null) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    const previewEl = document.getElementById(imgId);
                    previewEl.src = e.target.result;
                    const containerId = idx !== null ? `container_preview_${idx}` : 'container_preview_q';
                    document.getElementById(containerId).classList.remove('hidden-force');
                    document.getElementById(labelId).innerText = input.files[0].name.substring(0, 10) + '...';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // HAPUS GAMBAR
        function removeImage(type) {
            if (type === 'q') {
                document.querySelector('input[name="question_image"]').value = '';
                document.getElementById('container_preview_q').classList.add('hidden-force');
                document.getElementById('preview_q').src = '';
                document.getElementById('label_q_img').innerText = 'TAMBAH MEDIA';
            } else {
                document.querySelector(`input[name="options[${type}][image]"]`).value = '';
                document.getElementById(`val_img_existing_${type}`).value = '';
                document.getElementById(`container_preview_${type}`).classList.add('hidden-force');
                document.getElementById(`preview_${type}`).src = '';
                document.getElementById(`label_img_${type}`).innerText = 'UNGGAH GAMBAR';
            }
            isDirty = true;
        }

        // IMPORT EXCEL (PROFESSIONAL LOADING)
        async function handleExcelUpload(e) {
            e.preventDefault();
            const btn = document.getElementById('btnUploadExcel');
            const originalBtnText = btn.innerHTML;
            const fileInput = document.getElementById('file_excel');

            if (!fileInput.files.length) {
                Swal.fire({
                    icon: 'warning',
                    title: 'File Kosong',
                    text: 'Pilih file Excel dulu!',
                    confirmButtonColor: '#F59E0B'
                });
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> MEMPROSES...';

            try {
                const res = await fetch(API_IMPORT, {
                    method: 'POST',
                    body: new FormData(e.target),
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Accept': 'application/json'
                    }
                });

                if (!res.ok) throw new Error(`Server Error: ${res.status}`);
                const result = await res.json();

                if (result.status === 'success') {
                    isDirty = false;
                    closeExcelModal();

                    await Swal.fire({
                        icon: 'success',
                        title: 'Import Berhasil!',
                        text: result.message,
                        timer: 1500,
                        showConfirmButton: false,
                        allowOutsideClick: false
                    });

                    Swal.fire({
                        title: 'Menyegarkan Data...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                            window.location.reload();
                        }
                    });
                } else {
                    throw new Error(result.message || 'Gagal memproses data.');
                }
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Import',
                    text: err.message
                });
                btn.disabled = false;
                btn.innerHTML = originalBtnText;
            }
        }

        // SIMPAN SOAL
        async function saveQuestion(e) {
            e.preventDefault();
            const correctAnswer = document.querySelector('input[name="correct_answer"]:checked');
            if (!correctAnswer) {
                Swal.fire('Peringatan', 'Pilih kunci jawaban!', 'warning');
                return;
            }

            const btn = document.getElementById('btnSave');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> MENYIMPAN...';

            try {
                const res = await fetch(API_STORE, {
                    method: 'POST',
                    body: new FormData(questionForm),
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.status === 'success') {
                    isDirty = false;
                    Swal.fire({
                        icon: 'success',
                        title: 'Tersimpan!',
                        timer: 1000,
                        showConfirmButton: false
                    }).then(() => window.location.reload());
                } else {
                    Swal.fire('Gagal', data.message, 'error');
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            } catch (err) {
                Swal.fire('Error', 'Sistem error.', 'error');
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }

        async function saveQuestionSilent(id, isReset, qNumber) {
            if (!document.querySelector('input[name="correct_answer"]:checked')) return;
            try {
                await fetch(API_STORE, {
                    method: 'POST',
                    body: new FormData(questionForm),
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Accept': 'application/json'
                    }
                });
                isDirty = false;
                isReset ? resetForm() : loadQuestion(id, qNumber);
            } catch (e) {}
        }

        // MODAL CONTROL
        function closeChoiceModal() {
            const modal = document.getElementById('choiceModal');
            if (modal) modal.classList.add('hidden');
            document.getElementById('saveActionContainer')?.classList.remove('hidden');
            document.getElementById('question_text')?.focus();
        }

        function openExcelModal() {
            document.getElementById('excelUploadModal').classList.remove('hidden');
        }

        function closeExcelModal() {
            document.getElementById('excelUploadModal').classList.add('hidden');
        }

        function updateExcelLabel(input) {
            if (input.files[0]) document.getElementById('excel_filename').innerText = input.files[0].name;
        }

        // ACTION CONFIRMATIONS
        function confirmBack(url) {
            if (!isDirty) window.location.href = url;
            else Swal.fire({
                title: 'Keluar?',
                text: "Data belum disimpan!",
                icon: 'warning',
                showDenyButton: true,
                showCancelButton: true
            }).then((res) => {
                if (res.isConfirmed) saveQuestionSilent(null, false, null);
                else if (res.isDenied) window.location.href = url;
            });
        }

        function confirmDelete() {
            Swal.fire({
                title: 'Hapus Soal?',
                icon: 'warning',
                showCancelButton: true
            }).then((res) => {
                if (res.isConfirmed) deleteQuestion();
            });
        }
        async function deleteQuestion() {
            const id = document.getElementById('question_id').value;
            try {
                await fetch(`${BASE_API}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    }
                });
                window.location.reload();
            } catch (e) {
                Swal.fire('Gagal', 'Gagal hapus', 'error');
            }
        }
    </script>
@endsection
