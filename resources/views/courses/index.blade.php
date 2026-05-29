<x-app-layout>
    <div class="space-y-6 animate-fade-in">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                    <i data-lucide="folder" class="w-6 h-6 text-indigo-400"></i>
                    Study Library
                </h1>
                <p class="text-sm text-gray-400">Manage your study materials, lecture files, and interactive AI workspace links.</p>
            </div>
            <a href="{{ route('courses.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 transition-all shadow-lg shadow-indigo-500/20 self-start sm:self-auto">
                <i data-lucide="plus" class="w-4 h-4 me-2"></i>
                Upload Material
            </a>
        </div>

        @if($courses->isEmpty())
            <div class="rounded-2xl glass-panel p-16 text-center border border-white/5">
                <div class="w-20 h-20 rounded-full bg-white/5 flex items-center justify-center mx-auto mb-6 text-gray-400">
                    <i data-lucide="book-open" class="w-10 h-10"></i>
                </div>
                <h2 class="text-white font-bold text-lg mb-2">No study materials in your library</h2>
                <p class="text-gray-400 max-w-md mx-auto mb-8 text-sm">Upload lecture PDFs, DOCX study notes, or presentation slides to auto-generate custom learning tools.</p>
                <a href="{{ route('courses.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-indigo-500 hover:bg-indigo-600 transition-all">
                    <i data-lucide="upload-cloud" class="w-4 h-4 me-2"></i>
                    Upload Your First Document
                </a>
            </div>
        @else
            <!-- Grid of Courses -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($courses as $course)
                    <div class="rounded-2xl glass-panel glass-panel-hover flex flex-col justify-between overflow-hidden border border-white/5 relative min-h-[220px]">
                        <!-- Card Top Info -->
                        <div class="p-6 space-y-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="p-2.5 rounded-xl {{ $course->isCompleted() ? 'bg-indigo-500/10 text-indigo-400' : ($course->isFailed() ? 'bg-rose-500/10 text-rose-400' : 'bg-amber-500/10 text-amber-400') }}">
                                    @if(in_array(strtolower($course->file_type), ['pdf']))
                                        <i data-lucide="file-text" class="w-5 h-5"></i>
                                    @elseif(in_array(strtolower($course->file_type), ['doc', 'docx']))
                                        <i data-lucide="file-edit" class="w-5 h-5"></i>
                                    @else
                                        <i data-lucide="presentation" class="w-5 h-5"></i>
                                    @endif
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-white/5 border border-white/5 text-gray-400">
                                    {{ $course->file_type }}
                                </span>
                            </div>
                            
                            <div class="space-y-1">
                                <h3 class="font-bold text-white text-base leading-tight truncate-two-lines">
                                    @if($course->isCompleted())
                                        <a href="{{ route('courses.show', $course) }}" class="hover:text-indigo-400 transition-colors">
                                            {{ $course->title }}
                                        </a>
                                    @else
                                        <span class="text-gray-400">{{ $course->title }}</span>
                                    @endif
                                </h3>
                                <p class="text-xs text-gray-500 truncate mt-1" title="{{ $course->file_name }}">{{ $course->file_name }}</p>
                            </div>
                        </div>

                        <!-- Card Bottom Info -->
                        <div class="px-6 pb-6 pt-3 border-t border-white/5 bg-black/10">
                            <!-- Status bar / metrics -->
                            <div class="mb-4">
                                @if($course->isCompleted())
                                    <div class="flex items-center justify-between text-xs text-gray-400">
                                        <span class="inline-flex items-center gap-1 bg-emerald-500/10 text-emerald-400 px-2 py-0.5 rounded-full text-[10px]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Ready
                                        </span>
                                        <span>{{ $course->file_size_formatted }}</span>
                                    </div>
                                @elseif($course->isProcessing())
                                    <div class="space-y-1.5">
                                        <div class="flex items-center justify-between text-xs text-amber-400">
                                            <span class="flex items-center gap-1">
                                                <i data-lucide="loader" class="w-3.5 h-3.5 animate-spin"></i>
                                                Analyzing ({{ $course->progress }}%)
                                            </span>
                                        </div>
                                        <div class="w-full bg-white/5 rounded-full h-1">
                                            <div class="bg-gradient-to-r from-amber-500 to-indigo-500 h-full rounded-full transition-all duration-500" style="width: {{ $course->progress }}%"></div>
                                        </div>
                                    </div>
                                @elseif($course->isPending())
                                    <div class="flex items-center justify-between text-xs text-gray-400">
                                        <span class="inline-flex items-center gap-1 bg-gray-500/10 text-gray-400 px-2 py-0.5 rounded-full text-[10px]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-500 animate-ping"></span> Queued
                                        </span>
                                    </div>
                                @else
                                    <div class="flex items-center justify-between text-xs text-rose-400">
                                        <span class="inline-flex items-center gap-1 bg-rose-500/10 text-rose-400 px-2 py-0.5 rounded-full text-[10px]">
                                            Failed
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center justify-between gap-2">
                                <div class="text-[10px] text-gray-500">
                                    {{ $course->created_at->diffForHumans() }}
                                </div>
                                <div class="flex items-center gap-1.5">
                                    @if($course->isCompleted())
                                        <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-white bg-indigo-500 hover:bg-indigo-600 transition-colors">
                                            Study
                                            <i data-lucide="chevron-right" class="w-3.5 h-3.5 ms-1"></i>
                                        </a>
                                    @endif
                                    
                                    <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Delete this study material permanently?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg border border-white/5 bg-white/5 text-gray-400 hover:text-rose-400 hover:bg-rose-500/10 hover:border-rose-500/20 transition-all">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination Section -->
            <div class="mt-8">
                {{ $courses->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
