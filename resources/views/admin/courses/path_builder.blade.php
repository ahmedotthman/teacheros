@extends('layouts.admin')
@section('title', 'بناء مسار الكورس')

@section('content')
<div class="h-full overflow-y-auto p-8" dir="rtl">
    
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-route text-emerald-500"></i>
                <span>بناء المسار: <span class="text-emerald-600">{{ $course->title }}</span></span>
            </h2>
            <p class="text-slate-500 text-sm mt-1">رتب الدروس والامتحانات عشان تعمل رحلة تعليمية ممتعة للطلاب.</p>
        </div>
        <button id="savePathBtn" class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2 transform active:scale-95">
            <i class="fa-solid fa-save"></i>
            <span>حفظ مسار الكون</span>
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <!-- SIDEBAR: Available Content (Source) -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm sticky top-6">
                <div class="p-5 border-b border-slate-100 bg-slate-50/50 rounded-t-2xl">
                    <h5 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-box-open text-slate-400"></i>
                        المحتوى المتاح
                    </h5>
                    <p class="text-xs text-slate-500 mt-1">اسحب من هنا وحط في المسار على الشمال</p>
                </div>
                
                <div class="p-4 max-h-[70vh] overflow-y-auto custom-scrollbar bg-slate-50" id="availableList">
                    
                    <!-- Lessons Loop -->
                    @foreach($availableLessons as $lesson)
                        <div class="draggable-item bg-white p-4 rounded-xl border border-slate-200 shadow-sm mb-3 cursor-move hover:border-emerald-400 hover:shadow-md transition-all group relative"
                             data-id="{{ $lesson->id }}" 
                             data-type="lesson">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-cyan-100 text-cyan-600 flex items-center justify-center shrink-0 group-hover:bg-cyan-500 group-hover:text-white transition-colors">
                                    <i class="fa-solid {{ $lesson->icon ?? 'fa-play' }}"></i>
                                </div>
                                <div>
                                    <h6 class="font-bold text-slate-700 text-sm">{{ $lesson->title }}</h6>
                                    <span class="text-[10px] font-bold bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full mt-1 inline-block">درس</span>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Exams Loop -->
                    @foreach($availableExams as $exam)
                        <div class="draggable-item bg-white p-4 rounded-xl border border-amber-200 shadow-sm mb-3 cursor-move hover:border-amber-400 hover:shadow-md transition-all group relative"
                             data-id="{{ $exam->id }}" 
                             data-type="exam">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 group-hover:bg-amber-500 group-hover:text-white transition-colors">
                                    <i class="fa-solid fa-trophy"></i>
                                </div>
                                <div>
                                    <h6 class="font-bold text-slate-700 text-sm">{{ $exam->title }}</h6>
                                    <span class="text-[10px] font-bold bg-amber-100 text-amber-600 px-2 py-0.5 rounded-full mt-1 inline-block">امتحان (وحش)</span>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if($availableLessons->isEmpty() && $availableExams->isEmpty())
                        <div class="text-center py-8 text-slate-400">
                            <i class="fa-regular fa-folder-open text-2xl mb-2"></i>
                            <p class="text-xs">مفيش محتوى تاني متاح.</p>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        <!-- MAIN AREA: The Path (Target) -->
        <div class="lg:col-span-2">
            <div class="bg-slate-900 rounded-2xl shadow-xl overflow-hidden relative min-h-[600px] flex flex-col">
                
                <!-- Background Decoration -->
                <div class="absolute inset-0 z-0 opacity-20 pointer-events-none" 
                     style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;">
                </div>

                <div class="p-5 bg-slate-800/80 backdrop-blur border-b border-slate-700 z-10 flex justify-between items-center sticky top-0">
                    <h5 class="font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-rocket text-emerald-400"></i>
                        مسار التعلم (الكون)
                    </h5>
                    <div class="text-xs font-mono text-slate-400">
                        البداية <i class="fa-solid fa-arrow-left mx-1"></i> النهاية
                    </div>
                </div>

                <!-- Sortable Container -->
                <div id="pathContainer" class="p-8 flex-1 flex flex-col items-center gap-4 z-10 relative">
                    
                    <!-- Vertical Line (Visual Connector) -->
                    <div class="absolute top-0 bottom-0 left-1/2 w-1 bg-slate-700 -translate-x-1/2 z-0"></div>

                    @foreach($existingNodes as $node)
                        @php 
                            $isExam = $node->nodeable_type === 'App\Models\Exam';
                            $item = $node->nodeable;
                        @endphp
                        
                        <div class="path-node-card relative z-10 w-full max-w-md bg-white p-4 rounded-xl border-r-4 {{ $isExam ? 'border-amber-400' : 'border-cyan-400' }} shadow-lg cursor-grab active:cursor-grabbing flex items-center justify-between group animate-fade"
                             data-id="{{ $item->id }}" 
                             data-type="{{ $isExam ? 'exam' : 'lesson' }}">
                            
                            <!-- Grip Handle -->
                            <div class="text-slate-300 cursor-grab px-2">
                                <i class="fa-solid fa-grip-vertical"></i>
                            </div>

                            <!-- Content -->
                            <div class="flex-1 px-3">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded {{ $isExam ? 'bg-amber-100 text-amber-700' : 'bg-cyan-100 text-cyan-700' }}">
                                        {{ $isExam ? 'امتحان' : 'درس' }}
                                    </span>
                                </div>
                                <h6 class="font-bold text-slate-800 text-sm">{{ $item->title }}</h6>
                            </div>

                            <!-- Delete Button -->
                            <button class="remove-btn w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-colors flex items-center justify-center shadow-sm" title="حذف من المسار">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </div>
                    @endforeach

                    @if($existingNodes->isEmpty())
                        <div id="emptyPlaceholder" class="text-center mt-20 text-slate-500 z-10 bg-slate-800/80 p-6 rounded-2xl border border-slate-700 backdrop-blur-sm">
                            <i class="fa-solid fa-ghost text-4xl mb-3 text-slate-600"></i>
                            <h4 class="font-bold text-slate-300">الكون فاضي يا كبير!</h4>
                            <p class="text-sm mt-1">اسحب الدروس من القائمة اليمين وحطها هنا.</p>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

<!-- SortableJS Logic -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // 1. Sidebar List (Source)
        new Sortable(document.getElementById('availableList'), {
            group: {
                name: 'universe',
                pull: 'clone', // Clone items so they stay in sidebar too
                put: false     // Don't let items be dropped back here
            },
            sort: false, // Don't sort the sidebar
            animation: 150,
            ghostClass: 'opacity-50',
            dragClass: 'scale-105'
        });

        // 2. Path Container (Target)
        const pathSortable = new Sortable(document.getElementById('pathContainer'), {
            group: 'universe',
            animation: 150,
            ghostClass: 'opacity-40', // Class applied to the placeholder
            handle: '.path-node-card, .draggable-item', // Drag by whole card
            
            // When an item is added (dropped)
            onAdd: function (evt) {
                const item = evt.item;
                const type = item.dataset.type;
                const isExam = type === 'exam';

                // Remove placeholder if it exists
                document.getElementById('emptyPlaceholder')?.remove();

                // TRANSFORM THE LOOK: From Sidebar style to Path Node style
                // We completely rewrite the HTML of the dropped item to match the path cards
                const title = item.querySelector('h6').innerText;
                const borderClass = isExam ? 'border-amber-400' : 'border-cyan-400';
                const badgeClass = isExam ? 'bg-amber-100 text-amber-700' : 'bg-cyan-100 text-cyan-700';
                const badgeText = isExam ? 'امتحان' : 'درس';

                item.className = `path-node-card relative z-10 w-full max-w-md bg-white p-4 rounded-xl border-r-4 ${borderClass} shadow-lg cursor-grab flex items-center justify-between group mb-4`;
                
                item.innerHTML = `
                    <div class="text-slate-300 cursor-grab px-2"><i class="fa-solid fa-grip-vertical"></i></div>
                    <div class="flex-1 px-3">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded ${badgeClass}">${badgeText}</span>
                        </div>
                        <h6 class="font-bold text-slate-800 text-sm">${title}</h6>
                    </div>
                    <button class="remove-btn w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-colors flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-trash-can text-xs"></i>
                    </button>
                `;
            }
        });

        // 3. Delete Logic (Delegated Event)
        document.getElementById('pathContainer').addEventListener('click', function(e) {
            const btn = e.target.closest('.remove-btn');
            if (btn) {
                if(confirm('متأكد عايز تشيل ده من المسار؟')) {
                    btn.closest('.path-node-card').remove();
                }
            }
        });

        // 4. Save Logic
        document.getElementById('savePathBtn').addEventListener('click', function() {
            const btn = this;
            const originalText = btn.innerHTML;
            
            // Loading State
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> جاري الحفظ...';
            btn.disabled = true;

            const items = [];
            const nodes = document.querySelectorAll('#pathContainer .path-node-card');
            
            nodes.forEach((node, index) => {
                items.push({
                    id: node.dataset.id,
                    type: node.dataset.type,
                    order: index + 1
                });
            });

            // AJAX Request
            fetch('{{ route("admin.courses.path.store", $course) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ items: items })
            })
            .then(response => response.json())
            .then(data => {
                // Success State
                btn.innerHTML = '<i class="fa-solid fa-check"></i> تم الحفظ!';
                btn.classList.remove('bg-emerald-500', 'hover:bg-emerald-600');
                btn.classList.add('bg-green-600');
                
                setTimeout(() => {
                    location.reload();
                }, 1000);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حصل مشكلة أثناء الحفظ، حاول تاني.');
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        });
    });
</script>
@endsection