@extends('layouts.admin')
@section('title', 'Profile Settings | إعدادات الحساب')

@section('content')
<div class="p-8 font-sans" x-data="profilePage" :dir="dir" :lang="locale">
    
    <style>
        [lang="ar"] { font-family: 'Cairo', sans-serif; }
    </style>

    <div class="max-w-4xl mx-auto space-y-8">
        
        <!-- 1. Profile Details -->
        <div>
            <h1 class="text-2xl font-black text-white mb-8" x-text="t('profile_settings')"></h1>
            
            <div class="bg-slate-800 border border-slate-700 rounded-2xl p-8">
                <form action="{{ route('teacher.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <!-- Images Section (Avatar & Cover) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 border-b border-slate-700 pb-8">
                        
                        <!-- Avatar Upload -->
                        <div x-data="{ photoName: null, photoPreview: '{{ $user->avatar ? asset($user->avatar) : '' }}' }">
                            <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('avatar')"></label>
                            
                            <div class="bg-black/20 border-2 border-dashed border-slate-600 rounded-xl p-6 text-center hover:bg-black/30 transition-colors relative group h-64 flex flex-col items-center justify-center">
                                <!-- Preview Area -->
                                <div class="w-32 h-32 rounded-full bg-slate-700 overflow-hidden mb-3 relative border-4 border-slate-800 shadow-lg">
                                    <template x-if="photoPreview">
                                        <img :src="photoPreview" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!photoPreview">
                                        <div class="w-full h-full flex items-center justify-center text-slate-500 text-3xl font-bold bg-slate-900">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                    </template>
                                </div>
                                
                                <!-- Input -->
                                <input type="file" name="avatar" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                       @change="const file = $event.target.files[0]; 
                                                if(file){ 
                                                    const reader = new FileReader(); 
                                                    reader.onload = (e) => { photoPreview = e.target.result; }; 
                                                    reader.readAsDataURL(file); 
                                                }">
                                
                                <span class="text-xs text-emerald-500 font-bold mt-2" x-text="t('click_change')"></span>
                                <p class="text-[10px] text-slate-500 mt-1">JPG, PNG (Max 5MB)</p>
                            </div>
                            @error('avatar') <span class="text-red-400 text-xs block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Cover Image Upload -->
                        <div x-data="{ coverName: null, coverPreview: '{{ $user->cover_image ? asset($user->cover_image) : '' }}' }">
                            <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('cover')"></label>
                            
                            <div class="bg-black/20 border-2 border-dashed border-slate-600 rounded-xl p-4 text-center hover:bg-black/30 transition-colors relative group h-64 flex flex-col items-center justify-center">
                                <!-- Preview Area -->
                                <div class="w-full h-32 rounded-lg bg-slate-700 overflow-hidden mb-3 relative border border-slate-600 shadow-lg">
                                    <template x-if="coverPreview">
                                        <img :src="coverPreview" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!coverPreview">
                                        <div class="w-full h-full flex items-center justify-center text-slate-500 bg-slate-900">
                                            <i class="fa-regular fa-image text-3xl"></i>
                                        </div>
                                    </template>
                                </div>
                                
                                <!-- Input -->
                                <input type="file" name="cover_image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                       @change="const file = $event.target.files[0]; 
                                                if(file){ 
                                                    const reader = new FileReader(); 
                                                    reader.onload = (e) => { coverPreview = e.target.result; }; 
                                                    reader.readAsDataURL(file); 
                                                }">
                                
                                <span class="text-xs text-emerald-500 font-bold mt-2" x-text="t('click_change_cover')"></span>
                                <p class="text-[10px] text-slate-500 mt-1" x-text="t('wide_dims')"></p>
                            </div>
                            @error('cover_image') <span class="text-red-400 text-xs block mt-1">{{ $message }}</span> @enderror
                        </div>

                    </div>

                    <!-- Text Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-2">
                            <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('full_name')"></label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-white focus:border-emerald-500 outline-none transition-colors">
                            @error('name') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-span-2">
                            <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('email')"></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-white focus:border-emerald-500 outline-none transition-colors">
                            @error('email') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-span-2">
                            <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('bio')"></label>
                            <textarea name="bio" rows="4" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-white focus:border-emerald-500 outline-none transition-colors" :placeholder="t('bio_placeholder')">{{ old('bio', $user->bio) }}</textarea>
                            @error('bio') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-span-2 border-t border-slate-700 pt-6 mt-2">
                            <h3 class="text-sm font-bold text-white mb-4 text-slate-300" x-text="t('change_password')"></h3>
                            <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('new_password')"></label>
                            <input type="password" name="password" :placeholder="t('password_hint')" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-white focus:border-emerald-500 outline-none transition-colors">
                            @error('password') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-700 flex justify-end">
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-emerald-500/20 transition-all w-full md:w-auto flex items-center justify-center gap-2">
                            <i class="fa-solid fa-check"></i> <span x-text="t('save_changes')"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 2. Stages Management -->
        <div>
            <h1 class="text-2xl font-black text-white mb-8" x-text="t('educational_stages')"></h1>
            
            <div class="bg-slate-800 border border-slate-700 rounded-2xl p-8">
                
                <!-- Add New Stage -->
                <form action="{{ route('teacher.stages.store') }}" method="POST" class="mb-8 bg-slate-900/50 p-6 rounded-xl border border-slate-700/50">
                    @csrf
                    <div class="flex gap-4 items-end">
                        <div class="flex-1">
                            <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('stage_name')"></label>
                            <input type="text" name="name" class="w-full bg-slate-800 border border-slate-600 rounded-xl p-3 text-white focus:border-indigo-500 outline-none transition-colors" placeholder="e.g., Primary 1, Grade 10">
                        </div>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-indigo-500/20 transition-all flex items-center gap-2">
                            <i class="fa-solid fa-plus"></i> <span x-text="t('add_stage')"></span>
                        </button>
                    </div>
                    @error('name') <span class="text-red-400 text-xs block mt-2">{{ $message }}</span> @enderror
                </form>

                <!-- List Stages -->
                <div class="space-y-3">
                    @forelse($stages as $stage)
                        <div class="flex justify-between items-center bg-slate-700/30 p-4 rounded-xl border border-slate-700 group hover:border-slate-600 transition-all">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-indigo-500/10 text-indigo-400 flex items-center justify-center">
                                    <i class="fa-solid fa-graduation-cap"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-white">{{ $stage->name }}</h3>
                                    <p class="text-[10px] text-slate-500">{{ $stage->courses_count ?? 0 }} Courses</p>
                                </div>
                            </div>
                            
                            <form action="{{ route('teacher.stages.destroy', $stage->id) }}" method="POST" @submit="if(!confirm('Are you sure? This will not delete courses but unassign them.')) event.preventDefault()">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-slate-500 hover:text-red-400 transition-colors p-2">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-500">
                            <i class="fa-solid fa-layer-group text-4xl mb-2 opacity-50"></i>
                            <p x-text="t('no_stages')"></p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- 3. Vodafone Cash Numbers -->
        <div>
            <h1 class="text-2xl font-black text-white mb-8" x-text="t('payment_methods')"></h1>
            
            <div class="bg-slate-800 border border-slate-700 rounded-2xl p-8">
                
                <!-- Add Number Form -->
                <form action="{{ route('teacher.vodafone-cash.store') }}" method="POST" class="mb-8 bg-slate-900/50 p-6 rounded-xl border border-slate-700/50">
                    @csrf
                    <div class="flex gap-4 items-end">
                        <div class="flex-1">
                            <label class="block text-xs font-bold text-slate-400 mb-2" x-text="t('vodafone_number')"></label>
                            <input type="text" name="number" class="w-full bg-slate-800 border border-slate-600 rounded-xl p-3 text-white focus:border-emerald-500 outline-none transition-colors" placeholder="010xxxxxxxx" required>
                        </div>
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2">
                            <i class="fa-solid fa-plus"></i> <span x-text="t('add_number')"></span>
                        </button>
                    </div>
                    @error('number') <span class="text-red-400 text-xs block mt-2">{{ $message }}</span> @enderror
                </form>

                <!-- List Numbers -->
                <div class="space-y-3">
                    @forelse($vodafoneNumbers as $vf)
                        <div class="flex justify-between items-center bg-slate-700/30 p-4 rounded-xl border border-slate-700 group hover:border-slate-600 transition-all">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-red-600/10 text-red-500 flex items-center justify-center">
                                    <i class="fa-solid fa-mobile-screen"></i>
                                </div>
                                <h3 class="font-bold text-white font-mono text-lg tracking-wider">{{ $vf->number }}</h3>
                            </div>
                            
                            <form action="{{ route('teacher.vodafone-cash.destroy', $vf->id) }}" method="POST" @submit="if(!confirm('Delete this number?')) event.preventDefault()">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-slate-500 hover:text-red-400 transition-colors p-2" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-500">
                            <i class="fa-solid fa-mobile-screen text-4xl mb-2 opacity-50"></i>
                            <p x-text="t('no_numbers')"></p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('profilePage', () => ({
            get locale() { return localStorage.getItem('app_locale') || 'ar'; },
            get dir() { return this.locale === 'ar' ? 'rtl' : 'ltr'; },

            t(key) {
                const dict = {
                    profile_settings: { ar: 'إعدادات الملف الشخصي', en: 'Profile Settings' },
                    educational_stages: { ar: 'المراحل الدراسية', en: 'Educational Stages' },
                    stage_name: { ar: 'اسم المرحلة', en: 'Stage Name' },
                    add_stage: { ar: 'إضافة مرحلة', en: 'Add Stage' },
                    no_stages: { ar: 'لا توجد مراحل مضافة بعد', en: 'No stages added yet' },
                    avatar: { ar: 'الصورة الشخصية (Avatar)', en: 'Profile Picture (Avatar)' },
                    click_change: { ar: 'اضغط لتغيير الصورة', en: 'Click to change photo' },
                    cover: { ar: 'غلاف الملف الشخصي (Cover)', en: 'Profile Cover' },
                    click_change_cover: { ar: 'اضغط لتغيير الغلاف', en: 'Click to change cover' },
                    wide_dims: { ar: 'يفضل أبعاد عريضة (1200x400)', en: 'Wide dimensions preferred (1200x400)' },
                    full_name: { ar: 'الاسم الكامل', en: 'Full Name' },
                    email: { ar: 'البريد الإلكتروني', en: 'Email Address' },
                    bio: { ar: 'نبذة عنك (Bio)', en: 'Bio' },
                    bio_placeholder: { ar: 'اكتب نبذة مختصرة عن خبراتك ومؤهلاتك...', en: 'Write a brief summary of your experience...' },
                    change_password: { ar: 'تغيير كلمة المرور', en: 'Change Password' },
                    new_password: { ar: 'كلمة المرور الجديدة', en: 'New Password' },
                    password_hint: { ar: 'اتركه فارغاً إذا كنت لا تريد التغيير', en: 'Leave blank if you don\'t want to change' },
                    save_changes: { ar: 'حفظ التغييرات', en: 'Save Changes' },
                    payment_methods: { ar: 'أرقام الدفع (فودافون كاش)', en: 'Payment Numbers (Vodafone Cash)' },
                    vodafone_number: { ar: 'رقم فودافون كاش', en: 'Vodafone Cash Number' },
                    add_number: { ar: 'إضافة رقم', en: 'Add Number' },
                    no_numbers: { ar: 'لم يتم إضافة أرقام دفع بعد', en: 'No payment numbers added yet' },
                };
                return dict[key] ? (dict[key][this.locale] || dict[key]['ar']) : key;
            }
        }));
    });
</script>
@endsection