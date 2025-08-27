<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran - PPDB [Nama Sekolah]</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts (Poppins) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome (for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f4f8;
        }
        .form-step {
            display: none;
            animation: fadeIn 0.5s;
        }
        .form-step.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .input-error {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 2px #fecaca;
        }
        
        /* Progress Bar Styling */
        #progressBarContainer {
            position: relative;
        }
        #progressBarContainer::before {
            content: '';
            position: absolute;
            top: 16px;
            left: 0;
            right: 0;
            height: 4px;
            background-color: #e2e8f0;
            z-index: 1;
        }
        #progressBar {
            position: absolute;
            top: 16px;
            left: 0;
            height: 4px;
            background-color: #22c55e;
            width: 0%;
            transition: width 0.4s ease-in-out;
            z-index: 2;
        }
        .progress-step {
            @apply flex flex-col items-center text-center relative z-10;
        }
        .progress-step .step-icon {
            @apply w-8 h-8 rounded-full bg-slate-300 text-slate-500 flex items-center justify-center font-bold transition-all duration-300 border-2 border-white;
        }
        .progress-step .step-label {
            @apply mt-1 text-xs leading-tight text-slate-500 transition-all duration-300;
        }
        .progress-step .step-icon i {
            @apply text-sm;
        }
        
        @media (min-width: 768px) {
            #progressBarContainer::before, #progressBar {
                top: 24px;
            }
            .progress-step .step-icon {
                @apply w-12 h-12 border-4;
            }
            .progress-step .step-label {
                @apply mt-2 text-sm leading-normal;
            }
            .progress-step .step-icon i {
                @apply text-lg;
            }
        }
        
        .progress-step.active .step-icon {
            @apply bg-blue-600 text-white scale-110 border-blue-100;
        }
        .progress-step.active .step-label {
            @apply text-blue-600 font-semibold;
        }
        .progress-step.completed .step-icon {
            @apply bg-green-500 text-white;
        }
        .progress-step.completed .step-label {
            @apply text-slate-800;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-4xl mx-auto bg-white rounded-2xl shadow-2xl">
        <!-- Form -->
        <form action="{{ route('pendaftaran.store') }}" method="POST" class="overflow-hidden">
            @csrf
            
            <!-- Progress Bar -->
            <div class="p-6 md:p-8 border-b text-center">
                <div id="progressBarContainer" class="relative">
                    <div id="progressBar"></div>
                    <div class="flex justify-between items-start">
                        <!-- URUTAN BARU -->
                        <div class="progress-step active" data-step="1">
                            <div class="step-icon"><i class="fas fa-id-card"></i></div>
                            <div class="step-label">Data Diri</div>
                        </div>
                        <div class="progress-step" data-step="2">
                            <div class="step-icon"><i class="fas fa-users"></i></div>
                            <div class="step-label">Orang Tua</div>
                        </div>
                        <div class="progress-step" data-step="3">
                            <div class="step-icon"><i class="fas fa-school-flag"></i></div>
                            <div class="step-label">Sekolah</div>
                        </div>
                        <div class="progress-step" data-step="4">
                            <div class="step-icon"><i class="fas fa-map-location-dot"></i></div>
                            <div class="step-label">Alamat</div>
                        </div>
                        <div class="progress-step" data-step="5">
                            <div class="step-icon"><i class="fas fa-user-shield"></i></div>
                            <div class="step-label">Akun</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6 md:p-8">
                <!-- Notifikasi Error Global dari Server (setelah submit) -->
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                        <strong class="font-bold">Harap perbaiki error berikut:</strong>
                        <ul class="mt-2 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- ======================================================= -->
                <!-- === URUTAN FORMULIR SUDAH DIUBAH SESUAI LOGIKA BARU === -->
                <!-- ======================================================= -->

                <!-- Step 1: Data Diri Siswa -->
                <div class="form-step active" data-step="1">
                    <h2 class="text-2xl font-bold text-slate-800 mb-6">Langkah 1: Data Diri Calon Siswa</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label for="nama_lengkap" class="block mb-1 font-semibold text-slate-700">Nama Lengkap (Sesuai Ijazah)</label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Nama lengkap Anda" value="{{ old('nama_lengkap') }}" required>
                        </div>
                        <div>
                            <label for="nisn" class="block mb-1 font-semibold text-slate-700">NISN (10 Digit)</label>
                            <input type="text" id="nisn" name="nisn" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Nomor Induk Siswa Nasional" value="{{ old('nisn') }}" required>
                        </div>
                        <div>
                            <label for="jenis_kelamin" class="block mb-1 font-semibold text-slate-700">Jenis Kelamin</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" required>
                                <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" @if(old('jenis_kelamin') == 'Laki-laki') selected @endif>Laki-laki</option>
                                <option value="Perempuan" @if(old('jenis_kelamin') == 'Perempuan') selected @endif>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label for="tempat_lahir" class="block mb-1 font-semibold text-slate-700">Tempat Lahir</label>
                            <input type="text" id="tempat_lahir" name="tempat_lahir" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Kota tempat lahir" value="{{ old('tempat_lahir') }}" required>
                        </div>
                        <div>
                            <label for="tanggal_lahir" class="block mb-1 font-semibold text-slate-700">Tanggal Lahir</label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" value="{{ old('tanggal_lahir') }}" required>
                        </div>
                         <div class="md:col-span-2">
                            <label for="no_wa" class="block mb-1 font-semibold text-slate-700">Nomor WhatsApp</label>
                            <p class="text-xs text-slate-500 mb-2">Wajib diisi dan harus nomor yang aktif untuk informasi pendaftaran.</p>
                            <input type="tel" id="no_wa" name="no_wa" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Contoh: 081234567890" value="{{ old('no_wa') }}" required>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Data Orang Tua -->
                <div class="form-step" data-step="2">
                    <h2 class="text-2xl font-bold text-slate-800 mb-6">Langkah 2: Data Orang Tua</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="nama_ayah" class="block mb-1 font-semibold text-slate-700">Nama Ayah</label>
                            <input type="text" id="nama_ayah" name="nama_ayah" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Nama lengkap ayah" value="{{ old('nama_ayah') }}" required>
                        </div>
                        <div>
                            <label for="nama_ibu" class="block mb-1 font-semibold text-slate-700">Nama Ibu</label>
                            <input type="text" id="nama_ibu" name="nama_ibu" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Nama lengkap ibu" value="{{ old('nama_ibu') }}" required>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Asal Sekolah & Jurusan -->
                <div class="form-step" data-step="3">
    <h2 class="text-2xl font-bold text-slate-800 mb-6">Langkah 3: Info Pendaftaran</h2>
    <div class="space-y-4">
        <div>
            <label for="asal_sekolah" class="block mb-1 font-semibold text-slate-700">Asal Sekolah (SMP/MTs)</label>
            <input type="text" id="asal_sekolah" name="asal_sekolah" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Contoh: SMP Negeri 1 Bandung" value="{{ old('asal_sekolah') }}" required>
        </div>

        {{-- INI BAGIAN YANG DITAMBAHKAN --}}
        <div>
            <label for="jalur_id" class="block mb-1 font-semibold text-slate-700">Jalur Pendaftaran</label>
            <select id="jalur_id" name="jalur_id" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg">
                <option value="">-- Pilih Jalur Pendaftaran --</option>
                {{-- Pastikan variabel $jalurs dikirim dari Controller --}}
                @foreach($jalurs as $jalur)
                    <option value="{{ $jalur->id }}" @if(old('jalur_id') == $jalur->id) selected @endif>{{ $jalur->nama }}</option>
                @endforeach
            </select>
        </div>
        {{-- BATAS PENAMBAHAN --}}

        <div>
            <label for="jurusan_id" class="block mb-1 font-semibold text-slate-700">Pilihan Jurusan</label>
            <select id="jurusan_id" name="jurusan_id" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" required>
                <option value="" disabled selected>Pilih Jurusan yang Diinginkan</option>
                {{-- Pastikan variabel $jurusans dikirim dari Controller --}}
                @foreach($jurusans as $jurusan)
                    <option value="{{ $jurusan->id }}" @if(old('jurusan_id') == $jurusan->id) selected @endif>{{ $jurusan->nama_jurusan }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

                <!-- Step 4: Alamat -->
                <div class="form-step" data-step="4">
    <h2 class="text-2xl font-bold text-slate-800 mb-6">Langkah 4: Alamat Lengkap</h2>
    
    {{-- Alamat Jalan/Kampung/RT/RW --}}
    <div class="mb-4">
        <label for="alamat" class="block mb-1 font-semibold text-slate-700">Alamat (Sesuai Kartu Keluarga)</label>
        <p class="text-xs text-slate-500 mb-2">Isi dengan nama jalan, nomor rumah, RT/RW, dan nama kampung/dusun.</p>
        <textarea id="alamat" name="alamat" rows="3" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Contoh: Jl. Merdeka No. 10, RT 01/RW 02, Kp. Sukajadi" required>{{ old('alamat') }}</textarea>
    </div>

    {{-- Grid untuk Desa, Kecamatan, dst. --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="desa" class="block mb-1 font-semibold text-slate-700">Desa / Kelurahan</label>
            <input type="text" id="desa" name="desa" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Contoh: Sukajadi" value="{{ old('desa') }}">
        </div>
        <div>
            <label for="kecamatan" class="block mb-1 font-semibold text-slate-700">Kecamatan</label>
            <input type="text" id="kecamatan" name="kecamatan" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Contoh: Sukasari" value="{{ old('kecamatan') }}">
        </div>
        <div>
            <label for="kabupaten" class="block mb-1 font-semibold text-slate-700">Kabupaten / Kota</label>
            <input type="text" id="kabupaten" name="kabupaten" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Contoh: Kota Bandung" value="{{ old('kabupaten') }}">
        </div>
        <div>
            <label for="provinsi" class="block mb-1 font-semibold text-slate-700">Provinsi</label>
            <input type="text" id="provinsi" name="provinsi" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Contoh: Jawa Barat" value="{{ old('provinsi') }}">
        </div>
        <div class="md:col-span-2">
            <label for="kode_pos" class="block mb-1 font-semibold text-slate-700">Kode Pos</label>
            <input type="text" id="kode_pos" name="kode_pos" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Contoh: 40153" value="{{ old('kode_pos') }}">
        </div>
    </div>
</div>

                <!-- Step 5: Informasi Akun -->
                <div class="form-step" data-step="5">
                    <h2 class="text-2xl font-bold text-slate-800 mb-6">Langkah 5: Informasi Akun</h2>
                    <p class="text-slate-600 mb-4 -mt-4">Satu langkah terakhir! Buat akun untuk menyimpan data Anda dan memantau status pendaftaran.</p>
                    <div class="space-y-4">
                        <div>
                            <label for="username" class="block mb-1 font-semibold text-slate-700">Username</label>
                            <p class="text-xs text-slate-500 mb-2">Akan digunakan untuk login. Hanya boleh huruf, angka, _ dan -</p>
                            <input type="text" id="username" name="username" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Buat username unik" value="{{ old('username') }}" required>
                        </div>
                        <div>
                            <label for="password" class="block mb-1 font-semibold text-slate-700">Password</label>
                             <p class="text-xs text-slate-500 mb-2">Minimal 8 karakter agar aman.</p>
                            <input type="password" id="password" name="password" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Minimal 8 karakter" required>
                        </div>
                        <div>
                            <label for="password_confirmation" class="block mb-1 font-semibold text-slate-700">Konfirmasi Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg" placeholder="Ulangi password" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="p-6 md:p-8 border-t flex justify-between items-center bg-slate-50 rounded-b-2xl">
                <button type="button" id="prevBtn" class="bg-slate-200 text-slate-800 font-bold py-2 px-6 rounded-lg hover:bg-slate-300 transition-colors" style="display: none;">Kembali</button>
                <button type="button" id="nextBtn" class="bg-blue-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-blue-700 transition-colors ml-auto">Selanjutnya</button>
                <button type="submit" id="submitBtn" class="bg-green-500 text-white font-bold py-2 px-6 rounded-lg hover:bg-green-600 transition-colors ml-auto" style="display: none;">Kirim Pendaftaran</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const submitBtn = document.getElementById('submitBtn');
            const formSteps = document.querySelectorAll('.form-step');
            const progressSteps = document.querySelectorAll('.progress-step');
            const progressBar = document.getElementById('progressBar');
            
            let currentStep = 1;
            const totalSteps = formSteps.length;

            nextBtn.addEventListener('click', () => {
                if (validateCurrentStep()) {
                    if (currentStep < totalSteps) {
                        currentStep++;
                        updateFormSteps();
                    }
                }
            });

            prevBtn.addEventListener('click', () => {
                if (currentStep > 1) {
                    currentStep--;
                    updateFormSteps();
                }
            });

            function validateCurrentStep() {
                let isValid = true;
                const currentFormStep = document.querySelector(`.form-step[data-step="${currentStep}"]`);
                const requiredInputs = currentFormStep.querySelectorAll('[required]');

                requiredInputs.forEach(input => {
                    input.classList.remove('input-error');
                    if (input.value.trim() === '') {
                        isValid = false;
                        input.classList.add('input-error');
                    }
                });
                return isValid;
            }

            document.querySelectorAll('[required]').forEach(input => {
                input.addEventListener('input', () => {
                    if (input.value.trim() !== '') {
                        input.classList.remove('input-error');
                    }
                });
            });

            function updateFormSteps() {
                formSteps.forEach(step => {
                    step.classList.remove('active');
                });
                formSteps[currentStep - 1].classList.add('active');

                const progressWidth = ((currentStep - 1) / (totalSteps - 1)) * 100;
                progressBar.style.width = `${progressWidth}%`;

                progressSteps.forEach((step, index) => {
                    step.classList.remove('active', 'completed');
                    if (index < currentStep) {
                        step.classList.add('completed');
                    } else if (index === currentStep - 1) {
                        step.classList.add('active');
                    }
                });

                prevBtn.style.display = (currentStep === 1) ? 'none' : 'block';
                nextBtn.style.display = (currentStep === totalSteps) ? 'none' : 'block';
                submitBtn.style.display = (currentStep === totalSteps) ? 'block' : 'none';
            }

            const anyErrors = @json($errors->any());
            if (anyErrors) {
                let errorStep = 1;
                const errorFields = @json($errors->keys());
                
                for (let i = 0; i < totalSteps; i++) {
                    const stepFields = Array.from(formSteps[i].querySelectorAll('[name]')).map(el => el.name);
                    if (stepFields.some(field => errorFields.includes(field))) {
                        errorStep = i + 1;
                        break;
                    }
                }
                currentStep = errorStep;
                updateFormSteps();
            } else {
                updateFormSteps();
            }
        });
    </script>
</body>
</html>
