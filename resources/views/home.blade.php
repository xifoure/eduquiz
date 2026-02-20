<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>EduQuiz</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        {{-- AOS --}}
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        {{-- VITE --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        {{-- TYPEDJS --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/typed.js/2.0.10/typed.min.js" integrity="sha512-hIlMpy2enepx9maXZF1gn0hsvPLerXoLHdb095CmRY5HG3bZfN7XPBZ14g+TUDH1aGgfLyPHmY9/zuU53smuMw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    </head>
    <body class="antialiased">
        {{-- START : JUMBOTROON --}}
        <header x-cloak x-data="{ openMobileMenu: false }" class="w-full">
            {{-- BG HEADER --}}
            <div class="absolute inset-0 -z-10 w-full h-full">
                <img src="{{ asset('assets/images/home-bg-gradient.png') }}" alt="BG HOME" class="w-full h-full object-cover" />
            </div>
            {{-- START : NAVBAR --}}
            <div data-aos="fade-in" class="w-full flex max-w-screen-custom mx-auto px-4">
                <nav class="w-full flex justify-between items-center py-4 md:py-6 lg:py-9">
                    {{-- LOGO --}}
                    <div>
                        <h1 class="text-3xl font-bold">EduQuiz</h1>
                    </div>
                    {{-- DESKTOP MENU LIST --}}
                    <ul class="hidden lg:flex items-center space-x-6">
                        <li>
                            <a href="#home" class="font-semibold">Home</a>
                        </li>
                        <li>
                            <a href="#feature" class="font-semibold">Feature</a>
                        </li>
                        <li>
                            <a href="#works" class="font-semibold">How It Works</a>
                        </li>
                        <li>
                            <a href="#contact" class="font-semibold">Contact</a>
                        </li>
                    </ul>
                    {{-- RIGHT --}}
                    <div class="flex space-x-3 lg:space-x-0">
                        {{-- LOGIN BTN --}}
                        @auth
                            @php
                                $redirect = '';

                                if (Auth::user()->hasRole('student')) {
                                    $redirect = 'dashboard.user';
                                } else if (Auth::user()->hasRole('organization')) {
                                    $redirect = 'dashboard.organization';
                                } else {
                                    $redirect = 'dashboard';
                                }
                            @endphp
                            <a href="{{ route($redirect) }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none"><path fill="currentColor" d="M4 18a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2" opacity="0.16"/><path stroke="currentColor" stroke-linejoin="round" stroke-width="2" d="M4 18a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2Z"/><circle cx="12" cy="7" r="3" stroke="currentColor" stroke-width="2"/></g></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="flex items-center space-x-2 text-sm transition-all duration-200 hover:bg-white hover:bg-opacity-30 border border-white rounded-full py-0.5 px-2 lg:pr-0.5 lg:pl-6 md:pl-6">
                                <span class="text-white">Login Now</span>
                                <div class="w-8 h-8 md:w-10 md:h-10 flex justify-center items-center rounded-full bg-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" /></svg>
                                </div>
                            </a>
                        @endauth
                        {{-- MOBILE MENU TOGGLE --}}
                        <button x-on:click="openMobileMenu = true" class="w-12 h-12 flex lg:hidden justify-center items-center text-sm transition-all duration-200 hover:bg-white hover:bg-opacity-30 border border-white rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9h16.5m-16.5 6.75h16.5" /></svg>
                        </button>
                    </div>
                </nav>
            </div>
            {{-- END : NAVBAR --}}
            {{-- MOBILE MENU LIST --}}
            <div :class="openMobileMenu ? 'translate-y-0' : '-translate-y-full'" class="w-full h-screen fixed top-0 left-0 z-50 flex lg:hidden bg-white transition-all duration-300">
                <ul class="w-full h-full flex flex-col space-y-5 justify-center items-center text-center">
                    <li class="relative inline-flex group">
                        <a href="#home" class="font-semibold">Home</a>
                        <div class="w-full h-0 absolute bottom-0 left-0 transition-all duration-200 bg-blue-primary group-hover:h-2"></div>
                    </li>
                    <li class="relative inline-flex group">
                        <a href="#feature" class="font-semibold">Feature</a>
                        <div class="w-full h-0 absolute bottom-0 left-0 transition-all duration-200 bg-blue-primary group-hover:h-2"></div>
                    </li>
                    <li class="relative inline-flex group">
                        <a href="#works" class="font-semibold">How It Works</a>
                        <div class="w-full h-0 absolute bottom-0 left-0 transition-all duration-200 bg-blue-primary group-hover:h-2"></div>
                    </li>
                    <li class="relative inline-flex group">
                        <a href="#contact" class="font-semibold">Contact</a>
                        <div class="w-full h-0 absolute bottom-0 left-0 transition-all duration-200 bg-blue-primary group-hover:h-2"></div>
                    </li>
                    <li class="relative inline-flex group pt-10">
                        <button x-on:click="openMobileMenu = false" class="w-10 h-10 flex justify-center items-center transition-all duration-300 border border-blue-primary text-blue-primary hover:bg-blue-primary hover:bg-opacity-30 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                        </button>
                    </li>
                </ul>
            </div>
            {{-- START : HEADER CONTENT --}}
         <section id="home">   <div class="w-full max-w-screen-custom mx-auto flex flex-col items-center justify-center md:justify-start text-center px-4 pt-32">
                <div class="relative w-full">
                    <h1 data-aos="fade-in" class="max-w-2xl mx-auto text-center text-3xl lg:text-5xl font-bold">Level Up Your Knowledge With EduQuiz</h1>
                    <p data-aos="fade-in"data-aos-delay="200" class="max-w-2xl mx-auto text-center pt-3">Create classroom quiz rooms, invite students with a code, and evaluate learning outcomes in one platform.</p>
                    <div class="w-full flex justify-center items-center space-x-3 pt-5">
                        {{-- CREATE CLASSROOM --}}
                        <a data-aos="fade-up" data-aos-delay="400" href="{{ route('login') }}" class="h-12 flex items-center text-sm transition-all duration-200 bg-blue-primary hover:bg-opacity-30 border border-blue-primary rounded-full px-4 md:px-6">
                            <span class="text-white font-semibold">Create Classroom Quiz</span>
                        </a>
                        {{-- JOIN WITH CODE --}}
                        <a data-aos="fade-up" data-aos-delay="600" href="{{ route('login') }}" class="h-12 flex items-center text-sm transition-all duration-200 hover:bg-blue-primary hover:bg-opacity-30 border border-blue-primary rounded-full px-4 md:px-6">
                            <span class="text-blue-primary font-semibold">Join With Code</span>
                        </a>
                    </div>
                    {{-- MICRO ELEMENT --}}
                    <div>
                        {{-- LEFT --}}
                        <div class="w-10 md:w-20 absolute -z-10 -top-5 left-0 animate-bounce">
                            <img src="{{ asset('assets/images/home-decor-person1.svg') }}" alt="" class="animate-bounce duration-100 delay-100" />
                        </div>
                        <div class="w-7 md:w-14 absolute -z-10 -bottom-5 md:-bottom-10 left-10 md:left-14">
                            <img src="{{ asset('assets/images/home-decor-person2.svg') }}" alt="" class="animate-bounce duration-100 delay-100" />
                        </div>
                        {{-- STAR --}}
                        <div class="w-5 md:w-10 absolute -z-10 top-2/3 left-8 md:left-14 transform -translate-y-1/2">
                            <img src="{{ asset('assets/images/star.png') }}" alt="" class="animate-bounce duration-100 delay-100" />
                        </div>
                        <div class="w-5 md:w-10 absolute -z-10 top-2/3 right-8 md:right-14 transform -translate-y-1/2">
                            <img src="{{ asset('assets/images/star.png') }}" alt="" class="animate-bounce duration-100 delay-100" />
                        </div>
                        {{-- RIGHT --}}
                        <div class="w-10 md:w-20 absolute -z-10 top-0 right-0 scale-x-[-1]">
                            <img src="{{ asset('assets/images/home-decor-person1.svg') }}" alt="" class="animate-bounce duration-100 delay-100" />
                        </div>
                        <div class="w-7 md:w-14 absolute -z-10 -bottom-10 md:-bottom-16 right-10 md:right-14 scale-x-[-1]">
                            <img src="{{ asset('assets/images/home-decor-person2.svg') }}" alt="" class="animate-bounce duration-100 delay-100" />
                        </div>
                    </div>
                </div>
                {{-- TYPEFORM --}}
                <div class="w-full bg-blue-50 rounded-xl md:rounded-3xl border border-gray-300 shadow-xl p-5 mt-20 md:mt-32">
                    <div class="w-full flex justify-start whitespace-nowrap bg-white rounded-lg md:rounded-xl border px-4 pt-4 pb-32 md:px-8 md:pt-8">
                        <div id="typed-header-element" class="font-semibold text-gray-600"></div>
                    </div>
                    <div class="w-full grid grid-cols-2 md:grid-cols-4 p-4">
                        {{-- SINGLE GROUP INFO --}}
                        <div class="w-full pt-5">
                            <h1 data-aos="fade-in" data-aos-delay="200" class="text-2xl font-bold">1800+</h1>
                            <p data-aos="fade-in" data-aos-delay="400" class="text-sm leading-loose pt-1">Students Joined</p>
                        </div>
                        {{-- SINGLE GROUP INFO --}}
                        <div class="w-full pt-5">
                            <h1 data-aos="fade-in" data-aos-delay="400" class="text-2xl font-bold">20+</h1>
                            <p data-aos="fade-in" data-aos-delay="600" class="text-sm leading-loose pt-1">School Joined</p>
                        </div>
                        {{-- SINGLE GROUP INFO --}}
                        <div class="w-full pt-5">
                            <h1 data-aos="fade-in" data-aos-delay="600" class="text-2xl font-bold">100+</h1>
                            <p data-aos="fade-in" data-aos-delay="800" class="text-sm leading-loose pt-1">Quizzes</p>
                        </div>
                        {{-- SINGLE GROUP INFO --}}
                        <div class="w-full pt-5">
                            <h1 data-aos="fade-in" data-aos-delay="800" class="text-2xl font-bold">1000+</h1>
                            <p data-aos="fade-in" data-aos-delay="1000" class="text-sm leading-loose pt-1">Happy User</p>
                        </div>
                    </div>
                </div>
            </div>
            {{-- END : HEADER CONTENT --}}
        </header> </section>
        {{-- END : JUMBOTROON --}}

        {{-- START : KEY FEATURES SECTION --}}
        <section id=feature class="w-full">
            <div class="w-full max-w-screen-custom mx-auto flex flex-col items-center text-center px-4 py-32">
                <h1 data-aos="fade-in" class="max-w-2xl mx-auto text-center text-2xl md:text-3xl lg:text-5xl font-semibold">Key Features for Classroom Quizzes</h1>
                <p data-aos="fade-in" data-aos-delay="200" class="max-w-2xl mx-auto text-center pt-3">Designed to support teacher in creating, managing, and evaluating quizzes efficiently</p>
                {{-- 3 GRID --}}
                <div class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 pt-10">
                    {{-- SINGLE COLUMN GRID --}}
                    <div data-aos="fade-up" data-aos-delay="400" class="w-full transition-all duration-300 hover:bg-blue-primary hover:bg-opacity-20 border border-gray-300 hover:border-blue-primary rounded-xl hover:shadow-2xl px-5 py-8">
                        <div class="w-full flex justify-center items-center">
                            <img src="{{ asset('assets/page-icons/docs-bg-orange.svg') }}" alt="" />
                        </div>
                        <div class="pt-5">
                            <h1 class="max-w-2xl mx-auto text-center md:text-2xl font-bold">Easy Quiz Creation</h1>
                            <p class="mx-auto text-sm text-center pt-2">Create multiple-choice quizzes quickly with clear and structured settings</p>
                        </div>
                    </div>
                    {{-- SINGLE COLUMN GRID --}}
                    <div data-aos="fade-up" data-aos-delay="600" class="w-full transition-all duration-300 hover:bg-blue-primary hover:bg-opacity-20 border border-gray-300 hover:border-blue-primary rounded-xl hover:shadow-2xl px-5 py-8">
                        <div class="w-full flex justify-center items-center">
                            <img src="{{ asset('assets/page-icons/people-bg-blue.svg') }}" alt="" />
                        </div>
                        <div class="pt-5">
                            <h1 class="max-w-2xl mx-auto text-center md:text-2xl font-bold">Classroom Quiz Rooms</h1>
                            <p class="mx-auto text-sm text-center pt-2">Create quiz rooms and share access codes so students can join securely</p>
                        </div>
                    </div>
                    {{-- SINGLE COLUMN GRID --}}
                    <div data-aos="fade-up" data-aos-delay="800" class="w-full transition-all duration-300 hover:bg-blue-primary hover:bg-opacity-20 border border-gray-300 hover:border-blue-primary rounded-xl hover:shadow-2xl px-5 py-8">
                        <div class="w-full flex justify-center items-center">
                            <img src="{{ asset('assets/page-icons/chart-bg-green.svg') }}" alt="" />
                        </div>
                        <div class="pt-5">
                            <h1 class="max-w-2xl mx-auto text-center md:text-2xl font-bold">Instant Result & Evaluation</h1>
                            <p class="mx-auto text-sm text-center pt-2">View quiz results insantly and review student performance</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        {{-- END : KEY FEATURES SECTION --}}

        {{-- START : HOW EDUQUIZ WORKS --}}
        <section id=works class="w-full">
            <div class="w-full max-w-screen-custom mx-auto flex flex-col items-center px-4 py-20">
                <h1 data-aos="fade-in" class="max-w-2xl mx-auto text-center text-2xl md:text-3xl lg:text-5xl font-semibold">How EduQuiz Works?</h1>
                <p data-aos="fade-in" data-aos-delay="200" class="max-w-2xl mx-auto text-center pt-3">A simple three-step process to create, share and evaluate classroom quizzes</p>
                {{-- 3 STEP --}}
                <div class="w-full flex flex-col space-y-10 pt-10">
                    {{-- SINGLE ROW --}}
                    <div class="w-full grid grid-cols-1 md:grid-cols-2 px-5 py-8">
                        {{-- LEFT --}}
                        <div data-aos="zoom-in" class="w-full">
                            <img src="{{ asset('assets/images/qe-works-1.png') }}" alt="" />
                        </div>
                        {{-- RIGHT --}}
                        <div class="relative w-full flex items-center md:space-x-8">
                            <img src="{{ asset('assets/page-icons/01.svg') }}" alt="" class="absolute top-1/2 left-0 md:relative md:top-0" />
                            <div class="pt-5">
                                <h1 data-aos="fade-in" data-aos-delay="200" class="md:text-2xl font-bold">Create Account</h1>
                                <p data-aos="fade-in" data-aos-delay="400" class="text-sm leading-loose pt-2">Teachers can easily create multiple-choice questions, organize them by subject, and configure quiz settings such as time limits and availability. This allows quizzes to be prepared in a structured and classroom-ready format.</p>
                            </div>
                        </div>
                    </div>
                    {{-- SINGLE ROW --}}
                    <div class="w-full grid grid-cols-1 md:grid-cols-2 px-5 py-8">
                        {{-- LEFT --}}
                        <div class="relative w-full flex items-center md:space-x-8 order-2 md:order-1">
                            <img src="{{ asset('assets/page-icons/02.svg') }}" alt="" class="absolute top-1/2 left-0 md:relative md:top-0" />
                            <div class="pt-5">
                                <h1 data-aos="fade-up" data-aos-delay="200" class="md:text-2xl font-bold">Share The Code</h1>
                                <p data-aos="fade-up" data-aos-delay="400" class="text-sm leading-loose pt-2">Once the quiz is ready, a classroom quiz room is automatically generated. Teachers can share a unique access code with students, allowing them to join and take the quiz securely without complex setup.</p>
                            </div>
                        </div>
                        {{-- RIGHT --}}
                        <div data-aos="zoom-in" class="w-full order-1 md:order-2">
                            <img src="{{ asset('assets/images/qe-works-2.png') }}" alt="" />
                        </div>
                    </div>
                    {{-- SINGLE ROW --}}
                    <div class="w-full grid grid-cols-1 md:grid-cols-2 px-5 py-8">
                        {{-- LEFT --}}
                        <div data-aos="zoom-in" class="w-full">
                            <img src="{{ asset('assets/images/qe-works-3.png') }}" alt="" />
                        </div>
                        {{-- RIGHT --}}
                        <div class="relative w-full flex items-center md:space-x-8">
                            <img src="{{ asset('assets/page-icons/03.svg') }}" alt="" class="absolute top-1/2 left-0 md:relative md:top-0" />
                            <div class="pt-5">
                                <h1 data-aos="fade-in" data-aos-delay="200" class="md:text-2xl font-bold">Review The Result</h1>
                                <p data-aos="fade-in" data-aos-delay="400" class="text-sm leading-loose pt-2">After students complete the quiz, results are recorded automatically. Teachers can instantly review scores and performance summaries to support learning evaluation and classroom assessment.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        {{-- END : HOW EDUQUIZ WORKS --}}

        {{-- START : FOOTER --}}
        <footer class="w-full relative mt-56">
            {{-- BG FOOTER --}}
            <div class="absolute bottom-0 left-0 -z-10 w-full h-full transform rotate-180">
                <img src="{{ asset('assets/images/home-bg-gradient.png') }}" alt="BG HOME" class="w-full h-full object-cover object-bottom" />
            </div>
            {{-- STICKY ELEMENT --}}
            <div class="w-full max-w-screen-custom h-72 md:h-80 absolute top-0 left-1/2 -translate-y-1/2 -translate-x-1/2 px-4 md:px-20">
                <div class="w-full h-full absolute inset-0 -z-10 px-4">
                    <div class="w-full h-full rounded-xl overflow-hidden shadow-xl">
                        <img src="{{ asset('assets/images/home-bg-gradient.png') }}" alt="" class="w-full h-full object-cover opacity-50" />
                    </div>
                </div>
                <div class="w-full h-full max-w-screen-custom grid grid-cols-1 lg:grid-cols-2 md:gap-5 p-4 lg:p-10">
                    {{-- LEFT --}}
                    <div class="w-full h-full flex flex-col justify-center text-center lg:text-left">
                        <h1 data-aos="fade-in" data-aos-delay="200" class="max-w-2xl text-2xl md:text-4xl font-semibold">Ready to Run Classroom Quizzes with Ease?</h1>
                        <p data-aos="fade-in" data-aos-delay="400" class="max-w-2xl pt-3">Create quiz rooms, invite students, and evaluate learning outcomes in one platform</p>
                    </div>
                    {{-- RIGHT --}}
                    <div class="w-full flex justify-center items-center">
                        <div class="flex items-center space-x-3">
                            {{-- CREATE CLASSROOM --}}
                            <a href="{{ route('login') }}" data-aos="fade-up" data-aos-delay="600" class="flex items-center space-x-2 text-sm font-semibold transition-all duration-200 bg-blue-primary hover:bg-opacity-30 border border-blue-primary rounded-full p-0.5 pl-4 md:pl-6 group">
                                <span class="text-white">Create Quiz</span>
                                <div class="w-8 h-8 md:w-10 md:h-10 flex justify-center items-center rounded-full bg-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" /></svg>
                                </div>
                            </a>
                            {{-- JOIN WITH CODE --}}
                            <a href="{{ route('login') }}" data-aos="fade-up" data-aos-delay="800" class="flex items-center space-x-2 text-sm font-semibold transition-all duration-200 hover:bg-blue-primary hover:bg-opacity-30 border border-blue-primary rounded-full p-0.5 pl-4 md:pl-6 group">
                                <span class="text-blue-primary">Join With Code</span>
                                <div class="w-8 h-8 md:w-10 md:h-10 flex justify-center items-center rounded-full bg-blue-primary text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" /></svg>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            {{-- START : FOOTER CONTENT --}}
            <section id=contact><div class="w-full max-w-screen-custom mx-auto text-sm grid grid-cols-1 lg:grid-cols-2 gap-5 px-4 pt-48 md:pt-56 pb-10 md:pb-20">
                {{-- LEFT --}}
                <div>
                    <h1 class="text-3xl font-bold pb-3">EduQuiz</h1>
                    <p class="md:pr-5 lg:pr-10">Han Creative Media: Jl. Besimahan No.5, Srinahan Tengah, Kalimade, Kec. Kesesi, Kabupaten Pekalongan, Jawa Tengah 51162</p>
                </div>
                {{-- RIGHT --}}
                <div class="w-full grid grid-cols-1 md:grid-cols-3 gap-5">
                    <ul>
                        <li>
                            <a href="#home">Home</a>
                        </li>
                        <li>
                            <a href="#feature">Feature</a>
                        </li>
                    </ul>
                    <ul>
                        <li>
                            <a href="#works">How It Works</a>
                        </li>
                        <li>
                            <a href="#contact">Contact</a>
                        </li>
                    </ul>
                    <ul>
                        <li>
                            <a href="https://wa.me/6287828713886">Phone : 087828713886</a>
                        </li>
                        <li>
                            <a href="mailto:creativemediahan@gmail.com">Email : creativemediahan@gmail.com</a>
                        </li>
                    </ul>
                </div>
            </div>
            {{-- END : FOOTER CONTENT --}}
        </footer></section>
        {{-- END : FOOTER --}}

        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>
            AOS.init()

            let typed = new Typed('#typed-header-element', {
                strings: ['First sentence.', 'a second sentence.'],
                typeSpeed: 50,
                backSpeed: 30,
                backDelay: 1500,
                loop: true
            });
        </script>
    </body>
</html>