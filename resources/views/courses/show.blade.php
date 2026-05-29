<x-app-layout>
    <!-- Main Workspace Container -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start animate-fade-in"
         x-data="workspaceData({
            courseId: {{ $course->id }},
            initialMessages: {{ json_encode($course->aiMessages->map(fn($m) => ['role' => $m->role, 'content' => $m->content, 'time' => $m->created_at->format('H:i')])) }},
            flashcards: {{ json_encode($course->flashcards->map(fn($f) => ['question' => $f->question, 'answer' => $f->answer])) }},
            quizQuestions: {{ json_encode($course->quiz ? $course->quiz->questions->map(fn($q) => ['id' => $q->id, 'question' => $q->question, 'options' => $q->options, 'correct' => $q->correct_answer, 'explanation' => $q->explanation]) : []) }}
         })">

        <!-- Left Column: Study Workspace (Tabs) -->
        <div class="lg:col-span-8 space-y-6">
            <!-- Course Title Bar -->
            <div class="p-6 rounded-2xl glass-panel border border-white/5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="space-y-1">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-500/10 text-indigo-300 border border-indigo-500/20 uppercase tracking-wider">WORKSPACE OPEN</span>
                    <h1 class="text-2xl font-extrabold text-white tracking-tight">{{ $course->title }}</h1>
                    <p class="text-xs text-gray-400 flex items-center gap-1.5 mt-1">
                        <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                        {{ $course->file_name }}
                        <span>•</span>
                        <span class="uppercase font-semibold">{{ $course->file_type }}</span>
                        <span>•</span>
                        <span>{{ $course->file_size_formatted }}</span>
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('courses.index') }}" class="inline-flex items-center px-3 py-2 rounded-xl text-xs font-semibold text-gray-400 bg-white/5 hover:bg-white/10 hover:text-white border border-white/5 transition-colors">
                        <i data-lucide="arrow-left" class="w-4 h-4 me-1.5"></i>
                        Library
                    </a>
                </div>
            </div>

            <!-- Tab Headers -->
            <div class="flex border-b border-white/5 bg-white/[0.02] p-1.5 rounded-2xl gap-1.5">
                <button @click="activeTab = 'summary'" :class="activeTab === 'summary' ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-500/20' : 'text-gray-400 hover:text-gray-200 hover:bg-white/5'" 
                        class="flex-1 py-3 px-4 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-all">
                    <i data-lucide="file-text" class="w-4.5 h-4.5"></i>
                    <span class="hidden sm:inline">Summary</span>
                </button>
                <button @click="activeTab = 'roadmap'" :class="activeTab === 'roadmap' ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-500/20' : 'text-gray-400 hover:text-gray-200 hover:bg-white/5'" 
                        class="flex-1 py-3 px-4 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-all">
                    <i data-lucide="map" class="w-4.5 h-4.5"></i>
                    <span class="hidden sm:inline">Roadmap</span>
                </button>
                <button @click="activeTab = 'flashcards'" :class="activeTab === 'flashcards' ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-500/20' : 'text-gray-400 hover:text-gray-200 hover:bg-white/5'" 
                        class="flex-1 py-3 px-4 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-all">
                    <i data-lucide="layers" class="w-4.5 h-4.5"></i>
                    <span class="hidden sm:inline">Flashcards</span>
                </button>
                <button @click="activeTab = 'quiz'" :class="activeTab === 'quiz' ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-500/20' : 'text-gray-400 hover:text-gray-200 hover:bg-white/5'" 
                        class="flex-1 py-3 px-4 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-all">
                    <i data-lucide="help-circle" class="w-4.5 h-4.5"></i>
                    <span class="hidden sm:inline">Quiz</span>
                </button>
            </div>

            <!-- Tab Contents -->
            <div class="rounded-2xl glass-panel border border-white/5 p-6 sm:p-8 min-h-[400px]">
                
                <!-- Tab: Summary -->
                <div x-show="activeTab === 'summary'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="space-y-6">
                    <div class="flex items-center justify-between border-b border-white/5 pb-4">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <i data-lucide="file-text" class="text-indigo-400 w-5 h-5"></i>
                            AI Comprehensive Summary
                        </h2>
                    </div>
                    @if($course->summary)
                        <div class="prose prose-invert max-w-none text-gray-300 space-y-4 leading-relaxed">
                            {!! $course->summary->content !!}
                        </div>
                    @else
                        <div class="py-12 text-center text-gray-500 space-y-4">
                            <i data-lucide="alert-triangle" class="w-12 h-12 text-amber-500 mx-auto"></i>
                            <p class="text-sm">Summary could not be generated for this course.</p>
                        </div>
                    @endif
                </div>

                <!-- Tab: Roadmap -->
                <div x-show="activeTab === 'roadmap'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="space-y-8">
                    <div class="flex items-center justify-between border-b border-white/5 pb-4">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <i data-lucide="map" class="text-indigo-400 w-5 h-5"></i>
                            Learning Roadmap
                        </h2>
                    </div>

                    @if($course->roadmap && is_array($course->roadmap->steps))
                        <div class="relative border-l-2 border-indigo-500/20 ms-4 md:ms-8 space-y-8 py-2">
                            @foreach($course->roadmap->steps as $index => $step)
                                <div class="relative ps-6 md:ps-10">
                                    <!-- Node marker -->
                                    <div class="absolute left-[-11px] top-1.5 w-5 h-5 rounded-full bg-[#0b0f19] border-2 border-indigo-500 flex items-center justify-center shadow-lg shadow-indigo-500/30">
                                        <div class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-pulse"></div>
                                    </div>
                                    
                                    <!-- Step Box -->
                                    <div class="p-5 rounded-xl glass-card hover:border-indigo-500/20 hover:bg-white/[0.01] transition-all space-y-2">
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-bold px-2 py-0.5 rounded bg-indigo-500/10 text-indigo-300 border border-indigo-500/20 uppercase">
                                                    Step {{ $step['order'] ?? ($index + 1) }}
                                                </span>
                                                <h3 class="font-bold text-white text-base">{{ $step['title'] ?? 'untitled step' }}</h3>
                                            </div>
                                            @isset($step['duration'])
                                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                                    <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                                    {{ $step['duration'] }}
                                                </span>
                                            @endisset
                                        </div>
                                        <p class="text-sm text-gray-400 leading-relaxed">{{ $step['description'] ?? '' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-12 text-center text-gray-500 space-y-4">
                            <i data-lucide="alert-triangle" class="w-12 h-12 text-amber-500 mx-auto"></i>
                            <p class="text-sm">Roadmap could not be generated for this course.</p>
                        </div>
                    @endif
                </div>

                <!-- Tab: Flashcards -->
                <div x-show="activeTab === 'flashcards'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="space-y-6">
                    <div class="flex items-center justify-between border-b border-white/5 pb-4">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <i data-lucide="layers" class="text-indigo-400 w-5 h-5"></i>
                            Study Flashcards
                        </h2>
                        <div class="text-xs text-gray-400" x-show="totalCards > 0">
                            Card <span x-text="currentCardIndex + 1"></span> of <span x-text="totalCards"></span>
                        </div>
                    </div>

                    <div x-show="totalCards > 0" class="space-y-8">
                        <!-- Card Deck -->
                        <div class="flex justify-center">
                            <div class="flip-card w-full max-w-lg h-72 cursor-pointer"
                                 :class="flipped ? 'flipped' : ''"
                                 @click="flipped = !flipped">
                                <div class="flip-card-inner">
                                    <!-- Front -->
                                    <div class="flip-card-front rounded-2xl glass-panel border border-white/10 flex flex-col justify-between p-8 text-center bg-gradient-to-br from-indigo-900/10 via-slate-900/40 to-slate-950/60 shadow-xl">
                                        <div class="text-xs font-bold text-indigo-400 uppercase tracking-wider">QUESTION</div>
                                        <div class="text-lg sm:text-xl font-semibold text-white px-2 flex items-center justify-center flex-1" x-text="currentCard.question"></div>
                                        <div class="text-xs text-gray-500 flex items-center justify-center gap-1"><i data-lucide="repeat" class="w-3.5 h-3.5"></i> Click card to reveal answer</div>
                                    </div>
                                    <!-- Back -->
                                    <div class="flip-card-back rounded-2xl glass-panel border border-indigo-500/20 flex flex-col justify-between p-8 text-center bg-gradient-to-br from-slate-900/60 via-indigo-950/20 to-slate-950 shadow-xl">
                                        <div class="text-xs font-bold text-purple-400 uppercase tracking-wider">ANSWER</div>
                                        <div class="text-sm sm:text-base text-gray-200 px-2 overflow-y-auto flex-1 flex items-center justify-center" x-text="currentCard.answer"></div>
                                        <div class="text-xs text-gray-500 flex items-center justify-center gap-1"><i data-lucide="repeat" class="w-3.5 h-3.5"></i> Click card to flip back</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Controls -->
                        <div class="flex items-center justify-center gap-6">
                            <button @click="prevCard()" class="p-3 rounded-xl border border-white/5 bg-white/5 text-gray-300 hover:text-white hover:bg-white/10 disabled:opacity-30 disabled:pointer-events-none transition-all">
                                <i data-lucide="arrow-left" class="w-5 h-5"></i>
                            </button>
                            
                            <button @click="flipped = !flipped" class="px-5 py-2.5 rounded-xl border border-indigo-500/30 bg-indigo-500/5 text-indigo-300 hover:bg-indigo-500/10 transition-all font-semibold text-sm">
                                Flip Card
                            </button>

                            <button @click="nextCard()" class="p-3 rounded-xl border border-white/5 bg-white/5 text-gray-300 hover:text-white hover:bg-white/10 disabled:opacity-30 disabled:pointer-events-none transition-all">
                                <i data-lucide="arrow-right" class="w-5 h-5"></i>
                            </button>
                        </div>
                    </div>

                    <div x-show="totalCards === 0" class="py-12 text-center text-gray-500 space-y-4">
                        <i data-lucide="alert-triangle" class="w-12 h-12 text-amber-500 mx-auto"></i>
                        <p class="text-sm">Flashcards could not be generated for this course.</p>
                    </div>
                </div>

                <!-- Tab: Quiz -->
                <div x-show="activeTab === 'quiz'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="space-y-6">
                    <div class="flex items-center justify-between border-b border-white/5 pb-4">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <i data-lucide="help-circle" class="text-indigo-400 w-5 h-5"></i>
                            Interactive Knowledge Quiz
                        </h2>
                    </div>

                    <div x-show="quizQuestions.length > 0" class="space-y-8">
                        <!-- Score Banner (when submitted) -->
                        <div x-show="quizSubmitted" class="p-6 rounded-2xl border border-indigo-500/30 bg-indigo-500/10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 animate-scale-up">
                            <div class="space-y-1">
                                <h3 class="text-lg font-bold text-white">Assessment Complete!</h3>
                                <p class="text-sm text-gray-300">You scored <span class="font-bold text-indigo-400" x-text="score"></span> out of <span class="font-bold" x-text="quizQuestions.length"></span> correct.</p>
                            </div>
                            <button @click="resetQuiz()" class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-indigo-500 hover:bg-indigo-600 transition-all">
                                <i data-lucide="rotate-ccw" class="w-4 h-4 me-1.5"></i>
                                Retake Quiz
                            </button>
                        </div>

                        <!-- Quiz Questions list -->
                        <div class="space-y-6">
                            <template x-for="(q, qIndex) in quizQuestions" :key="q.id || qIndex">
                                <div class="p-6 rounded-xl border border-white/5 bg-white/[0.01] space-y-4">
                                    <div class="flex items-start gap-3">
                                        <span class="w-6 h-6 rounded bg-indigo-500/10 text-indigo-400 text-xs font-bold flex items-center justify-center border border-indigo-500/20 shrink-0 mt-0.5" x-text="qIndex + 1"></span>
                                        <h3 class="font-bold text-white text-base" x-text="q.question"></h3>
                                    </div>

                                    <!-- Option grid -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        <template x-for="option in q.options" :key="option">
                                            <button @click="selectAnswer(qIndex, option)" 
                                                    :disabled="quizSubmitted"
                                                    :class="getOptionClass(qIndex, option)"
                                                    class="w-full text-left p-3.5 rounded-xl border text-sm font-medium transition-all flex items-center justify-between">
                                                <span x-text="option"></span>
                                                
                                                <!-- Check/Cross Indicators -->
                                                <span class="shrink-0 ms-2">
                                                    <template x-if="quizSubmitted && option === q.correct">
                                                        <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400"></i>
                                                    </template>
                                                    <template x-if="quizSubmitted && quizAnswers[qIndex] === option && option !== q.correct">
                                                        <i data-lucide="x-circle" class="w-4 h-4 text-rose-400"></i>
                                                    </template>
                                                </span>
                                            </button>
                                        </template>
                                    </div>

                                    <!-- Explanation panel -->
                                    <div x-show="quizSubmitted && q.explanation" class="p-4 rounded-xl bg-indigo-500/[0.03] border border-indigo-500/10 text-xs text-indigo-300 leading-relaxed flex gap-2">
                                        <i data-lucide="info" class="w-4.5 h-4.5 text-indigo-400 shrink-0"></i>
                                        <div>
                                            <span class="font-bold">Explanation: </span>
                                            <span x-text="q.explanation"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Quiz Submit Button -->
                        <div x-show="!quizSubmitted" class="flex justify-end">
                            <button @click="submitQuiz()" 
                                    :disabled="quizAnswers.filter(Boolean).length < quizQuestions.length"
                                    class="inline-flex items-center px-6 py-3 rounded-xl text-sm font-semibold text-white bg-indigo-500 hover:bg-indigo-600 disabled:opacity-30 disabled:pointer-events-none transition-all shadow-lg shadow-indigo-500/20">
                                <i data-lucide="check" class="w-4.5 h-4.5 me-2"></i>
                                Submit Answers
                            </button>
                        </div>
                    </div>

                    <div x-show="quizQuestions.length === 0" class="py-12 text-center text-gray-500 space-y-4">
                        <i data-lucide="alert-triangle" class="w-12 h-12 text-amber-500 mx-auto"></i>
                        <p class="text-sm">Quiz could not be generated for this course.</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Right Column: AI Chat Sidebar (Tutor) -->
        <div class="lg:col-span-4 rounded-2xl glass-panel border border-white/5 overflow-hidden flex flex-col h-[650px] relative">
            
            <!-- Sidebar Header -->
            <div class="px-5 py-4 border-b border-white/5 bg-white/[0.01] flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></div>
                    <div>
                        <h2 class="text-sm font-bold text-white">AI Learning Partner</h2>
                        <p class="text-[10px] text-gray-500">Ask questions about your course material</p>
                    </div>
                </div>
                
                <!-- Clear chat button -->
                <form action="{{ route('chat.clear', $course) }}" method="POST" onsubmit="return confirm('Clear chat history?');">
                    @csrf
                    <button type="submit" class="p-1.5 rounded bg-white/5 text-gray-400 hover:text-rose-400 hover:bg-rose-500/10 transition-colors" title="Clear Chat">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>

            <!-- Chat Message log -->
            <div class="flex-1 overflow-y-auto p-5 space-y-4 scroll-smooth" id="chat-messages-container">
                
                <!-- Bot Intro message if empty -->
                <template x-if="messages.length === 0">
                    <div class="flex gap-3">
                        <div class="w-7 h-7 rounded-lg bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 flex items-center justify-center text-[10px] font-bold shrink-0">AI</div>
                        <div class="p-3.5 rounded-2xl bg-white/5 border border-white/5 text-sm text-gray-300 max-w-[85%] space-y-1">
                            <p class="font-semibold text-white text-xs">StudyAI Tutor</p>
                            <p>Hi! I'm your AI tutor for this course. Feel free to ask me to explain concepts, expand on summary sections, or test you on the material.</p>
                        </div>
                    </div>
                </template>

                <!-- Messages loop -->
                <template x-for="m in messages">
                    <div class="flex gap-3" :class="m.role === 'user' ? 'flex-row-reverse' : ''">
                        <!-- Avatar -->
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center text-[10px] font-bold shrink-0"
                             :class="m.role === 'user' ? 'bg-indigo-500 text-white' : 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20'">
                            <span x-text="m.role === 'user' ? 'ME' : 'AI'"></span>
                        </div>
                        
                        <!-- Content bubble -->
                        <div class="p-3.5 rounded-2xl text-sm max-w-[85%] space-y-1 shadow-md"
                             :class="m.role === 'user' ? 'bg-indigo-600 text-white border border-indigo-500/30' : 'bg-white/5 border border-white/5 text-gray-300'">
                            <div class="flex justify-between items-center gap-4 text-[10px] text-gray-400" :class="m.role === 'user' ? 'text-indigo-200' : ''">
                                <span class="font-semibold" x-text="m.role === 'user' ? 'You' : 'StudyAI Tutor'"></span>
                                <span x-text="m.time"></span>
                            </div>
                            <p class="leading-relaxed whitespace-pre-line" x-text="m.content"></p>
                        </div>
                    </div>
                </template>

                <!-- Typing/Loading Loader -->
                <div class="flex gap-3" x-show="sending">
                    <div class="w-7 h-7 rounded-lg bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 flex items-center justify-center text-[10px] font-bold shrink-0">AI</div>
                    <div class="p-3.5 rounded-2xl bg-white/5 border border-white/5 text-gray-300 max-w-[80%] flex items-center gap-1 py-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-bounce" style="animation-delay: 0ms"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-bounce" style="animation-delay: 150ms"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-bounce" style="animation-delay: 300ms"></span>
                    </div>
                </div>

            </div>

            <!-- Chat Inputs at Bottom -->
            <div class="p-4 border-t border-white/5 bg-white/[0.01]">
                <form @submit.prevent="sendMessage()" class="flex gap-2 relative">
                    <input type="text" x-model="userInput" :disabled="sending" placeholder="Ask a question..." 
                           class="w-full px-4 py-3 pr-12 rounded-xl border border-white/10 bg-white/5 text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-sm">
                    <button type="submit" :disabled="sending || !userInput.trim()" 
                            class="absolute right-2 top-1/2 -translate-y-1/2 p-1.5 rounded-lg bg-indigo-500 text-white hover:bg-indigo-600 transition-colors disabled:opacity-30 disabled:pointer-events-none">
                        <i data-lucide="send" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
            
        </div>

    </div>

    <!-- Script for handling clientside reactivity -->
    <script>
        function workspaceData(config) {
            return {
                activeTab: 'summary',
                courseId: config.courseId,
                
                // Chat variables
                messages: config.initialMessages || [],
                userInput: '',
                sending: false,

                // Flashcard variables
                flashcards: config.flashcards || [],
                currentCardIndex: 0,
                flipped: false,
                get currentCard() {
                    return this.flashcards[this.currentCardIndex] || { question: '', answer: '' };
                },
                get totalCards() {
                    return this.flashcards.length;
                },

                // Quiz variables
                quizQuestions: config.quizQuestions || [],
                quizAnswers: [],
                quizSubmitted: false,
                score: 0,

                init() {
                    // Populate initial empty answers for quiz
                    this.quizAnswers = Array(this.quizQuestions.length).fill(null);
                    
                    // Auto-scroll chat to bottom
                    this.scrollToBottom();
                },

                // Flashcard Navigation
                nextCard() {
                    if (this.currentCardIndex < this.totalCards - 1) {
                        this.flipped = false;
                        setTimeout(() => {
                            this.currentCardIndex++;
                            // Re-init lucide icons on flip back
                            setTimeout(() => lucide.createIcons(), 50);
                        }, 150);
                    }
                },
                prevCard() {
                    if (this.currentCardIndex > 0) {
                        this.flipped = false;
                        setTimeout(() => {
                            this.currentCardIndex--;
                            setTimeout(() => lucide.createIcons(), 50);
                        }, 150);
                    }
                },

                // Quiz Actions
                selectAnswer(questionIndex, option) {
                    if (!this.quizSubmitted) {
                        this.quizAnswers[questionIndex] = option;
                    }
                },
                getOptionClass(questionIndex, option) {
                    const isSelected = this.quizAnswers[questionIndex] === option;
                    const isCorrect = this.quizQuestions[questionIndex].correct === option;
                    
                    if (this.quizSubmitted) {
                        if (isCorrect) {
                            return 'border-emerald-500 bg-emerald-500/10 text-emerald-300';
                        }
                        if (isSelected && !isCorrect) {
                            return 'border-rose-500 bg-rose-500/10 text-rose-300';
                        }
                        return 'border-white/5 bg-white/5 text-gray-500 opacity-60';
                    }
                    
                    if (isSelected) {
                        return 'border-indigo-500 bg-indigo-500/10 text-indigo-300';
                    }
                    return 'border-white/10 bg-white/5 text-gray-300 hover:bg-white/10 hover:border-white/20';
                },
                submitQuiz() {
                    let calcScore = 0;
                    this.quizQuestions.forEach((q, index) => {
                        if (this.quizAnswers[index] === q.correct) {
                            calcScore++;
                        }
                    });
                    this.score = calcScore;
                    this.quizSubmitted = true;
                    
                    // Initialize lucide icons in explanations
                    setTimeout(() => lucide.createIcons(), 50);
                },
                resetQuiz() {
                    this.quizAnswers = Array(this.quizQuestions.length).fill(null);
                    this.quizSubmitted = false;
                    this.score = 0;
                },

                // Chat Actions
                async sendMessage() {
                    if (!this.userInput.trim() || this.sending) return;

                    const userMsgText = this.userInput;
                    this.userInput = '';
                    this.sending = true;

                    // Append user message local-side
                    const now = new Date();
                    const timeStr = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
                    this.messages.push({
                        role: 'user',
                        content: userMsgText,
                        time: timeStr
                    });

                    this.scrollToBottom();

                    try {
                        const response = await fetch(`/courses/${this.courseId}/chat`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ message: userMsgText })
                        });

                        if (response.ok) {
                            const data = await response.json();
                            this.messages.push({
                                role: 'assistant',
                                content: data.message,
                                time: data.created_at
                            });
                        } else {
                            this.messages.push({
                                role: 'assistant',
                                content: 'Sorry, I encountered an issue generating a response. Please try again.',
                                time: timeStr
                            });
                        }
                    } catch (err) {
                        this.messages.push({
                            role: 'assistant',
                            content: 'Connection lost. Please check your internet connection.',
                            time: timeStr
                        });
                    } finally {
                        this.sending = false;
                        this.scrollToBottom();
                    }
                },
                scrollToBottom() {
                    setTimeout(() => {
                        const container = document.getElementById('chat-messages-container');
                        if (container) {
                            container.scrollTop = container.scrollHeight;
                        }
                    }, 50);
                }
            };
        }
    </script>
</x-app-layout>
