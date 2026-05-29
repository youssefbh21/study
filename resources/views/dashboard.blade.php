<x-app-layout>
    <div class="space-y-8 animate-fade-in">
        <!-- Welcome Hero Banner -->
        <div class="p-8 rounded-2xl glass-panel relative overflow-hidden bg-gradient-to-r from-indigo-900/40 via-purple-900/20 to-transparent border border-white/10">
            <div class="relative z-10 max-w-2xl space-y-3">
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/10 text-indigo-300 border border-indigo-500/20 uppercase tracking-wider">WORKSPACE ACTIVE</span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">Welcome back, {{ Auth::user()->name }}!</h1>
                <p class="text-gray-300 text-base leading-relaxed">
                    Ready to accelerate your learning? Upload your PDFs, Word documents, or PowerPoints, and let StudyAI generate visual roadmaps, flashcards, quizzes, and structured summaries instantly.
                </p>
                <div class="pt-2 flex flex-wrap gap-4">
                    <a href="{{ route('courses.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all shadow-lg shadow-indigo-500/20">
                        <i data-lucide="plus" class="w-4 h-4 me-2"></i>
                        Upload Study Material
                    </a>
                    <a href="{{ route('courses.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl text-sm font-semibold text-gray-300 bg-white/5 hover:bg-white/10 hover:text-white border border-white/5 transition-all">
                        <i data-lucide="folder" class="w-4 h-4 me-2"></i>
                        Browse Library
                    </a>
                </div>
            </div>
            <!-- Decorative circle -->
            <div class="absolute right-0 bottom-0 top-0 w-1/3 bg-gradient-to-l from-indigo-600/5 to-transparent pointer-events-none -z-10 rounded-r-2xl"></div>
        </div>

        <!-- Dashboard Stats Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- Stat 1: Total -->
            <div class="p-6 rounded-2xl glass-panel glass-panel-hover flex flex-col justify-between min-h-[120px]">
                <div class="flex items-center justify-between text-gray-400">
                    <span class="text-xs font-semibold uppercase tracking-wider">Total Uploads</span>
                    <div class="p-2 rounded-xl bg-white/5 text-gray-300">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="text-3xl font-bold text-white">{{ $totalCourses }}</div>
                    <p class="text-xs text-gray-500 mt-1">Study materials</p>
                </div>
            </div>

            <!-- Stat 2: Completed -->
            <div class="p-6 rounded-2xl glass-panel glass-panel-hover flex flex-col justify-between min-h-[120px]">
                <div class="flex items-center justify-between text-emerald-400">
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Processed</span>
                    <div class="p-2 rounded-xl bg-emerald-500/10">
                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="text-3xl font-bold text-white">{{ $completedCourses }}</div>
                    <p class="text-xs text-gray-500 mt-1">AI units ready</p>
                </div>
            </div>

            <!-- Stat 3: Processing -->
            <div class="p-6 rounded-2xl glass-panel glass-panel-hover flex flex-col justify-between min-h-[120px]">
                <div class="flex items-center justify-between text-amber-400">
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Processing</span>
                    <div class="p-2 rounded-xl bg-amber-500/10">
                        <i data-lucide="loader" class="w-5 h-5 animate-spin"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="text-3xl font-bold text-white">{{ $processingCourses }}</div>
                    <p class="text-xs text-gray-500 mt-1">In queue</p>
                </div>
            </div>

            <!-- Stat 4: Flashcards -->
            <div class="p-6 rounded-2xl glass-panel glass-panel-hover flex flex-col justify-between min-h-[120px]">
                <div class="flex items-center justify-between text-indigo-400">
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">AI Flashcards</span>
                    <div class="p-2 rounded-xl bg-indigo-500/10">
                        <i data-lucide="layers" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="text-3xl font-bold text-white">{{ $totalFlashcards }}</div>
                    <p class="text-xs text-gray-500 mt-1">Unique cards</p>
                </div>
            </div>

            <!-- Stat 5: Quizzes -->
            <div class="p-6 rounded-2xl glass-panel glass-panel-hover flex flex-col justify-between min-h-[120px]">
                <div class="flex items-center justify-between text-purple-400">
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">AI Quizzes</span>
                    <div class="p-2 rounded-xl bg-purple-500/10">
                        <i data-lucide="help-circle" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="text-3xl font-bold text-white">{{ $totalQuizzes }}</div>
                    <p class="text-xs text-gray-500 mt-1">Assessments</p>
                </div>
            </div>
        </div>

        <!-- Recent Uploads Table -->
        <div class="rounded-2xl glass-panel border border-white/5 overflow-hidden">
            <div class="px-6 py-5 border-b border-white/5 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-white flex items-center gap-2">
                        <i data-lucide="history" class="w-5 h-5 text-indigo-400"></i>
                        Recent Study Material
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">Your latest uploaded materials and processing status</p>
                </div>
                <a href="{{ route('courses.index') }}" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 transition-colors flex items-center gap-1">
                    View Library
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            @if($courses->isEmpty())
                <div class="p-12 text-center text-gray-500">
                    <div class="w-16 h-16 rounded-full bg-white/5 flex items-center justify-center mx-auto mb-4 text-gray-400">
                        <i data-lucide="folder-open" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-white font-semibold text-base mb-1">No materials uploaded yet</h3>
                    <p class="text-sm max-w-md mx-auto mb-6 text-gray-400">Upload your first course materials to unlock summaries, roadmaps, quizzes, and chat with AI.</p>
                    <a href="{{ route('courses.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-indigo-500 hover:bg-indigo-600 transition-all">
                        <i data-lucide="upload-cloud" class="w-4 h-4 me-2"></i>
                        Upload First Course
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white/[0.01] border-b border-white/5 text-gray-400 text-xs uppercase tracking-wider font-semibold">
                                <th class="px-6 py-4">Title / Name</th>
                                <th class="px-6 py-4">File Info</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Uploaded</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-sm text-gray-300">
                            @foreach($courses as $course)
                                <tr class="hover:bg-white/[0.02] transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="p-2 rounded-xl {{ $course->isCompleted() ? 'bg-indigo-500/10 text-indigo-400' : ($course->isFailed() ? 'bg-rose-500/10 text-rose-400' : 'bg-amber-500/10 text-amber-400') }}">
                                                @if(in_array(strtolower($course->file_type), ['pdf']))
                                                    <i data-lucide="file-text" class="w-5 h-5"></i>
                                                @elseif(in_array(strtolower($course->file_type), ['doc', 'docx']))
                                                    <i data-lucide="file-edit" class="w-5 h-5"></i>
                                                @else
                                                    <i data-lucide="presentation" class="w-5 h-5"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <a href="{{ $course->isCompleted() ? route('courses.show', $course) : '#' }}" class="font-semibold text-white hover:text-indigo-400 transition-colors {{ !$course->isCompleted() ? 'pointer-events-none cursor-default' : '' }}">
                                                    {{ $course->title }}
                                                </a>
                                                <p class="text-xs text-gray-500 truncate max-w-xs sm:max-w-sm mt-0.5">{{ $course->file_name }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-400">
                                        <div class="flex items-center gap-1.5 uppercase text-xs font-semibold">
                                            <span class="px-2 py-0.5 rounded bg-white/5 border border-white/5">{{ $course->file_type }}</span>
                                            <span class="text-gray-500">•</span>
                                            <span>{{ $course->file_size_formatted }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($course->isCompleted())
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Ready
                                            </span>
                                        @elseif($course->isProcessing())
                                            <div class="space-y-1.5 max-w-[150px]">
                                                <div class="flex items-center justify-between text-xs text-amber-400">
                                                    <span class="flex items-center gap-1">
                                                        <i data-lucide="loader" class="w-3.5 h-3.5 animate-spin"></i>
                                                        {{ $course->progress }}%
                                                    </span>
                                                    <span>processing</span>
                                                </div>
                                                <div class="w-full bg-white/5 rounded-full h-1.5 overflow-hidden">
                                                    <div class="bg-gradient-to-r from-amber-500 to-indigo-500 h-full rounded-full transition-all duration-500" style="width: {{ $course->progress }}%"></div>
                                                </div>
                                            </div>
                                        @elseif($course->isPending())
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-gray-500/10 text-gray-400 border border-white/5">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gray-500 animate-ping"></span>
                                                Queued
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                Failed
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-xs text-gray-500">
                                        {{ $course->created_at->diffForHumans() }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            @if($course->isCompleted())
                                                <a href="{{ route('courses.show', $course) }}" class="p-2 rounded-lg bg-indigo-500/10 text-indigo-400 hover:bg-indigo-500 hover:text-white transition-all" title="Study Workspace">
                                                    <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                                                </a>
                                            @endif
                                            
                                            <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this study material? This action is permanent.');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 rounded-lg bg-rose-500/10 text-rose-400 hover:bg-rose-500 hover:text-white transition-all" title="Delete">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
