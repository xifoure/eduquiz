@extends('layouts.guest')

@section('content')
    <div x-data="registerFlow()" class="w-full">

        <div :class="step === 2 ? 'pt-20' : ''" class="flex flex-col items-center mb-6">
            <div x-show="step === 1"
                class="w-12 h-12 flex justify-center items-center bg-blue-600 text-white text-2xl font-bold rounded-lg mb-4">
                E
            </div>

            <template x-if="step === 1">
                <div class="text-center">
                    <h1 class="text-2xl font-bold text-gray-900">Create Your EduQuiz Account</h1>
                    <p class="text-gray-500 text-sm mt-1">Access your classroom quizzes and continue your learning
                        activities.</p>
                </div>
            </template>

            <template x-if="step === 2">
                <div class="text-center w-full relative pt-20">
                    <button @click="step = 1"
                        class="absolute left-0 top-1 text-sm text-gray-600 hover:text-gray-900 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                        Back
                    </button>
                    <div
                        class="w-12 h-12 mx-auto flex justify-center items-center bg-blue-600 text-white text-2xl font-bold rounded-lg mb-4">
                        E</div>
                    <h1 class="text-xl font-bold text-gray-900">Account Information</h1>
                    <p class="text-gray-500 text-sm mt-1">Fill in your details to create your account</p>
                </div>
            </template>

            <template x-if="step === 3">
                <div class="text-center w-full relative">
                    <button @click="step = 2"
                        class="absolute left-0 top-1 text-sm text-gray-600 hover:text-gray-900 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                        Back
                    </button>
                    <div
                        class="w-12 h-12 mx-auto flex justify-center items-center bg-blue-600 text-white text-2xl font-bold rounded-lg mb-4">
                        E</div>
                    <h1 class="text-xl font-bold text-gray-900">Phone Verification</h1>
                    <p class="text-gray-500 text-sm mt-1">Verify your WhatsApp number to complete registration</p>
                </div>
            </template>
        </div>

        <form method="POST" action="{{ route('register') }}" :class="step === 2 ? 'pb-20' : ''" class="w-full">
            @csrf

            <input type="hidden" name="role" x-model="role">

            {{-- Error Global --}}
            @if ($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-sm p-3 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- STEP 1: PILIH ROLE --}}
            <div x-show="step === 1" class="space-y-4" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform scale-95"
                x-transition:enter-end="opacity-100 transform scale-100">

                <div @click="setRole('organization')"
                    class="cursor-pointer group border rounded-xl p-4 flex items-center space-x-4 hover:border-blue-500 hover:bg-blue-50 transition-all duration-200">
                    <div
                        class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 group-hover:bg-blue-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                            </path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900">Organization</h3>
                        <p class="text-sm text-gray-500">Create and manage quizzes for students</p>
                    </div>
                </div>

                <div @click="setRole('user')"
                    class="cursor-pointer group border rounded-xl p-4 flex items-center space-x-4 hover:border-blue-500 hover:bg-blue-50 transition-all duration-200">
                    <div
                        class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 group-hover:bg-blue-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 14l9-5-9-5-9 5 9 5z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z">
                            </path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900">Student</h3>
                        <p class="text-sm text-gray-500">Take quizzes and track your progress</p>
                    </div>
                </div>

                <div class="mt-8 text-center text-sm text-gray-600">
                    Already have an account? <a href="{{ route('login') }}"
                        class="text-blue-600 font-semibold hover:underline">Sign in</a>
                </div>

                <div class="flex justify-center space-x-2 mt-6">
                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                    <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                    <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                </div>
            </div>

            {{-- STEP 2: ISI BIODATA --}}
            <div x-show="step === 2" class="space-y-4" style="display: none;"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-10"
                x-transition:enter-end="opacity-100 translate-x-0">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="name" :value="old('name')" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm"
                        placeholder="e.g. John Cena">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" :value="old('email')" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm"
                        placeholder="jhon.cena@gmail.com">
                </div>

                {{-- --- INPUT ALAMAT (KHUSUS ORGANIZATION) --- --}}
                <div x-show="role === 'organization'" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Organization Address</label>
                    <textarea name="address" rows="2" :required="role === 'organization'"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm"
                        placeholder="Full address of your organization/school">{{ old('address') }}</textarea>
                </div>
                {{-- ------------------------------------------ --}}

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm"
                        placeholder="••••••••••••••">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm"
                        placeholder="••••••••••••••">
                </div>

                <div class="pt-4">
                    <button type="button" @click="validateStep2"
                        class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow transition duration-200">
                        Continue
                    </button>
                </div>

                <div class="flex justify-center space-x-2 mt-6">
                    <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                    <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                </div>
            </div>

            {{-- STEP 3: OTP --}}
            <div x-show="step === 3" class="space-y-4" style="display: none;"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-10"
                x-transition:enter-end="opacity-100 translate-x-0">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp Number</label>
                    <div class="flex gap-2">
                        <input type="text" name="whatsapp" :value="old('whatsapp')" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm"
                            placeholder="+62 82xxxxxxxxx" x-model="whatsappNumber">

                        <button type="button" @click="sendOtp" :disabled="otpCooldown > 0 || !whatsappNumber"
                            :class="{ 'opacity-50 cursor-not-allowed': otpCooldown > 0 || !
                                whatsappNumber, 'hover:bg-blue-700': otpCooldown === 0 && whatsappNumber }"
                            class="whitespace-nowrap px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg shadow transition duration-200 min-w-[120px]">
                            <span x-text="otpCooldown > 0 ? `Ulangi (${otpCooldown}s)` : 'Kirim Kode'"></span>
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Pastikan nomor aktif WhatsApp.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Verification Code</label>
                    <input type="text" name="otp_whatsapp" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm"
                        placeholder="Contoh: 123456">

                    <p x-show="otpSent" x-transition class="text-xs text-green-600 mt-1 flex items-center font-medium">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Kode OTP telah dikirim. Silahkan masukan kode OTP yang diterima.
                    </p>

                    @error('otp_whatsapp')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="text-right">
                    <button type="button" @click="sendOtp" x-show="otpCooldown === 0 && whatsappNumber"
                        class="text-xs text-blue-600 hover:underline">
                        Tidak menerima kode? Kirim ulang
                    </button>
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow transition duration-200">
                        Verify & Complete Registration
                    </button>
                </div>

                <div class="mt-4 text-center text-sm text-gray-600">
                    Already have an account? <a href="{{ route('login') }}"
                        class="text-blue-600 font-semibold hover:underline">Sign in</a>
                </div>

                <div class="flex justify-center space-x-2 mt-6">
                    <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                    <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                </div>
            </div>

        </form>
    </div>

    <script>
        function registerFlow() {
            return {
                step: 1,
                role: '',
                whatsappNumber: '',
                otpCooldown: 0,
                otpSent: false,
                old(key) {
                    return '';
                },

                init() {
                    // KEMBALIKAN KE FORM INPUT JIKA ADA ERROR VALIDASI
                    @if (old('role'))
                        this.role = '{{ old('role') }}';
                        this.step = 2; // Paksa step 2 agar user lihat error fieldnya
                    @endif

                    @if (old('whatsapp'))
                        this.whatsappNumber = '{{ old('whatsapp') }}';
                    @endif
                },

                setRole(selectedRole) {
                    this.role = selectedRole;
                    this.step = 2;
                },

                validateStep2() {
                    // Validasi Frontend Sederhana
                    const inputs = document.querySelectorAll('[x-show="step === 2"] input, [x-show="step === 2"] textarea');
                    let valid = true;

                    inputs.forEach(input => {
                        // Cek jika field sedang visible (tidak hidden) dan required
                        // Jika Student: Address hidden -> offsetParent null -> tidak divalidasi
                        if (input.offsetParent !== null && input.hasAttribute('required') && !input.value) {
                            valid = false;
                            input.classList.add('border-red-500');
                        } else {
                            input.classList.remove('border-red-500');
                        }
                    });

                    if (valid) {
                        this.step = 3;
                    }
                },

                sendOtp() {
                    if (!this.whatsappNumber || this.otpCooldown > 0) return;

                    axios.post('/send-otp-registration', {
                            whatsapp: this.whatsappNumber
                        })
                        .then(() => {
                            this.otpSent = true;
                            this.otpCooldown = 5;

                            let timer = setInterval(() => {
                                this.otpCooldown--;
                                if (this.otpCooldown <= 0) clearInterval(timer);
                            }, 1000);
                        })
                        .catch(error => {
                            alert('Gagal mengirim OTP. Coba lagi.');
                            console.error(error);
                        });
                }
            }
        }
    </script>
@endsection
