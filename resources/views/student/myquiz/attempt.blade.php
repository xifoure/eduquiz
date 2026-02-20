<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attempt Quiz - {{ $quiz->quiz_name }}</title>

    {{-- Fonts & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- 1. INTEGRASI MATHJAX --}}
    <script src="https://polyfill.io/v3/polyfill.min.js?features=es6"></script>
    <script>
        window.MathJax = {
            tex: {
                inlineMath: [['$', '$'], ['\\(', '\\)']],
                displayMath: [['$$', '$$'], ['\\[', '\\]']],
                processEscapes: true
            },
            options: {
                processHtmlClass: 'mathjax-render'
            },
            startup: { typeset: false } // Kita panggil manual setelah render gambar
        };
    </script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .quiz-scroll::-webkit-scrollbar { width: 6px; }
        .quiz-scroll::-webkit-scrollbar-thumb { background-color: #E5E7EB; border-radius: 4px; }

        .option-radio:checked + div {
            background-color: #EFF6FF;
            border-color: #2563EB;
            box-shadow: 0 0 0 1px #2563EB;
        }

        .option-radio:checked + div .option-badge {
            background-color: #2563EB;
            color: #ffffff;
        }

        .timer-critical {
            color: #DC2626 !important;
            border-color: #FECACA !important;
            background-color: #FEF2F2 !important;
            animation: pulse 1s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .5; }
        }

        /* Styling tambahan untuk gambar yang dirender otomatis */
        .auto-render-img {
            max-height: 250px;
            display: block;
            margin: 15px 0;
            border-radius: 12px;
            border: 1px solid #E5E7EB;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body class="bg-[#F3F4F6] min-h-screen flex items-center justify-center py-10 px-4">

    <div class="w-full max-w-[633px] h-[706px] bg-white rounded-2xl shadow-md flex flex-col overflow-hidden relative">

        {{-- HEADER --}}
        <div class="flex justify-between items-center px-8 py-5 border-b border-gray-200 bg-white h-[90px] shrink-0 z-10">
            <div class="flex items-baseline gap-1">
                <span class="text-[#2563EB] font-bold text-2xl">{{ $questions->currentPage() }}</span>
                <span class="text-[#6B7280] font-normal text-[17px]">/ {{ $questions->total() }}</span>
            </div>

            <div id="timer-box" class="flex items-center gap-2 px-5 py-2.5 bg-[#F0FDF4] border border-[#86EFAC] rounded-[10px] text-[#15803D] font-bold text-[17px] transition-colors duration-300">
                <i class="far fa-clock"></i>
                <span id="countdown">{{ $remainingSeconds }}</span>s
            </div>
        </div>

        {{-- AREA SOAL --}}
        <div class="quiz-scroll flex-1 overflow-y-auto p-8 flex flex-col gap-6">

            @foreach($questions as $question)

                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <h2 class="text-[#9CA3AF] font-semibold text-[13px] uppercase tracking-wider mb-2">Pertanyaan</h2>
                    {{-- 2. TAMBAHKAN CLASS mathjax-render DAN ID KHUSUS --}}
                    <div class="text-[#1F2937] font-semibold text-[17px] leading-[29px] mathjax-render" id="question-text">
                        {{ $question->question_text ?? $question->content }}
                    </div>

                    {{-- 3. JIKA ADA MEDIA DARI DATABASE (FILE UPLOAD) --}}
                    @if($question->media_path)
                        <img src="{{ asset('storage/' . $question->media_path) }}" class="mt-4 rounded-xl max-h-64 object-contain border border-gray-100 shadow-sm">
                    @endif
                </div>

                <form id="quiz-form" action="{{ route('student.myquiz.save_answer', $quiz->id) }}" method="POST" class="flex flex-col gap-3">
                    @csrf
                    <input type="hidden" name="question_id" value="{{ $question->id }}">

                    @if ($questions->hasMorePages())
                        <input type="hidden" name="next_url" value="{{ $questions->nextPageUrl() }}">
                    @else
                        <input type="hidden" name="next_url" value="{{ route('student.myquiz.finish', $quiz->id) }}">
                    @endif

                    @foreach($question->answers as $index => $option)
                        @php
                            $letters = ['A', 'B', 'C', 'D', 'E'];
                            $letter = $letters[$index] ?? '?';
                            $isChecked = ($existingAnswer && $existingAnswer->answer_id == $option->id) ? 'checked' : '';
                        @endphp

                        <label class="cursor-pointer group relative">
                            <input type="radio" name="answer_id" value="{{ $option->id }}" class="option-radio hidden" {{ $isChecked }}>

                            <div class="flex items-center p-4 border border-gray-200 rounded-xl bg-white transition-all hover:border-blue-400 group-hover:shadow-sm">
                                <div class="option-badge w-9 h-9 flex items-center justify-center bg-[#F3F4F6] rounded-lg text-gray-500 font-bold mr-4 shrink-0 transition-colors">
                                    {{ $letter }}
                                </div>
                                {{-- 4. TAMBAHKAN CLASS mathjax-render PADA JAWABAN --}}
                                <div class="text-[#1F2937] text-[15px] font-medium leading-snug flex-1 mathjax-render answer-text">
                                    {{ $option->answer_text ?? $option->content }}
                                </div>
                            </div>
                        </label>
                    @endforeach
                </form>

            @endforeach
        </div>

        {{-- FOOTER NAVIGASI --}}
        <div class="flex justify-end items-center px-8 py-5 border-t border-gray-200 bg-white h-[86px] shrink-0 z-10">
            <button id="btn-submit" onclick="document.getElementById('quiz-form').submit();"
                class="flex items-center gap-2 px-8 py-3 bg-[#2563EB] hover:bg-[#1D4ED8] text-white rounded-[10px] font-bold text-[14px] shadow-lg shadow-blue-100 transition-all active:scale-95">
                {{ $questions->hasMorePages() ? 'Next Question' : 'Finish Quiz' }}
                <i class="fas {{ $questions->hasMorePages() ? 'fa-arrow-right' : 'fa-flag-checkered' }} text-xs ml-1"></i>
            </button>
        </div>

    </div>

    {{-- SCRIPT: TIMER, IMAGE RENDERER & MATHJAX --}}
    <script>
        // 5. FUNGSI RENDER GAMBAR DARI URL
        function renderImagesInText(text) {
            if (!text) return "";
            const imgRegex = /(https?:\/\/.*\.(?:png|jpg|jpeg|gif|webp|svg))/gi;
            return text.replace(imgRegex, (url) => `<img src="${url}" class="auto-render-img">`);
        }

        function triggerMathJax() {
            if (window.MathJax && window.MathJax.typeset) {
                window.MathJax.typeset();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Proses Pertanyaan & Jawaban
            const questionEl = document.getElementById('question-text');
            const answerEls = document.querySelectorAll('.answer-text');

            if (questionEl) questionEl.innerHTML = renderImagesInText(questionEl.innerHTML);
            answerEls.forEach(el => el.innerHTML = renderImagesInText(el.innerHTML));

            // Panggil MathJax setelah DOM & Gambar siap
            setTimeout(triggerMathJax, 100);

            // LOGIKA TIMER
            let timeLeft = {{ $remainingSeconds }};
            const timerDisplay = document.getElementById('countdown');
            const timerBox = document.getElementById('timer-box');
            const quizForm = document.getElementById('quiz-form');
            const btnSubmit = document.getElementById('btn-submit');

            const countdownInterval = setInterval(() => {
                timeLeft--;
                timerDisplay.textContent = timeLeft;

                if (timeLeft <= 10) {
                    timerBox.classList.add('timer-critical');
                }

                if (timeLeft <= 0) {
                    clearInterval(countdownInterval);
                    handleTimeOut();
                }
            }, 1000);

            function handleTimeOut() {
                if(btnSubmit) {
                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Time\'s up!';
                }
                quizForm.submit();
            }
        });
    </script>

</body>
</html>
