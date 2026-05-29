<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6 animate-fade-in">
        <!-- Back Link -->
        <div class="flex items-center">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm text-gray-400 hover:text-white transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4 me-2"></i>
                Back to Dashboard
            </a>
        </div>

        <!-- Form Panel -->
        <div class="rounded-2xl glass-panel border border-white/5 p-6 sm:p-8 space-y-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                    <i data-lucide="upload-cloud" class="w-6 h-6 text-indigo-400"></i>
                    Upload Study Material
                </h1>
                <p class="text-sm text-gray-400 mt-1">Upload files to auto-generate summarized notes, roadmaps, flashcards, and quizzes.</p>
            </div>

            <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" id="upload-form" class="space-y-6">
                @csrf

                <!-- Title Input -->
                <div class="space-y-2">
                    <label for="title" class="block text-sm font-semibold text-gray-300">Document Title</label>
                    <input type="text" name="title" id="title" required placeholder="e.g. Intro to Artificial Intelligence" value="{{ old('title') }}" 
                           class="w-full px-4 py-3 rounded-xl border border-white/10 bg-white/5 text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-sm">
                    @error('title')
                        <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description Input -->
                <div class="space-y-2">
                    <label for="description" class="block text-sm font-semibold text-gray-300">Description (Optional)</label>
                    <textarea name="description" id="description" rows="3" placeholder="Brief details about what this study material covers..." 
                              class="w-full px-4 py-3 rounded-xl border border-white/10 bg-white/5 text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-sm resize-none">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- File Drop Zone -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-300">Upload File</label>
                    
                    <div id="drop-zone" class="border-2 border-dashed border-white/15 hover:border-indigo-500/50 rounded-2xl p-8 hover:bg-white/[0.01] transition-all flex flex-col items-center justify-center cursor-pointer relative">
                        <input type="file" name="file" id="file" accept=".pdf,.doc,.docx,.ppt,.pptx" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        
                        <div class="text-center space-y-4" id="drop-zone-prompt">
                            <div class="w-14 h-14 rounded-full bg-indigo-500/10 text-indigo-400 flex items-center justify-center mx-auto">
                                <i data-lucide="file-up" class="w-7 h-7"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-white">Drag and drop your file here, or <span class="text-indigo-400 hover:text-indigo-300">browse</span></p>
                                <p class="text-xs text-gray-500 mt-1.5">Supported formats: PDF, DOC, DOCX, PPT, PPTX (Max 50MB)</p>
                            </div>
                        </div>

                        <!-- Selected File Info (hidden initially) -->
                        <div class="text-center space-y-3 hidden" id="file-info">
                            <div class="w-14 h-14 rounded-full bg-emerald-500/10 text-emerald-400 flex items-center justify-center mx-auto">
                                <i data-lucide="file-check" class="w-7 h-7"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white" id="selected-file-name">filename.pdf</p>
                                <p class="text-xs text-gray-400 mt-1" id="selected-file-size">12.5 MB</p>
                            </div>
                            <button type="button" id="remove-file" class="text-xs font-semibold text-rose-400 hover:text-rose-300 flex items-center justify-center mx-auto gap-1">
                                <i data-lucide="x" class="w-3.5 h-3.5"></i> Remove file
                            </button>
                        </div>
                    </div>
                    @error('file')
                        <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button / Loader -->
                <div class="pt-2">
                    <button type="submit" id="submit-btn" class="w-full flex items-center justify-center px-6 py-3 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 transition-all shadow-lg shadow-indigo-500/20">
                        <i data-lucide="sparkles" class="w-4 h-4 me-2"></i>
                        Analyze with StudyAI
                    </button>
                    
                    <div id="processing-loader" class="hidden text-center space-y-4 py-3">
                        <div class="flex items-center justify-center gap-2 text-indigo-400">
                            <i data-lucide="loader" class="w-5 h-5 animate-spin"></i>
                            <span class="text-sm font-semibold">Uploading and analyzing document...</span>
                        </div>
                        <p class="text-xs text-gray-500">This can take up to a minute depending on the size of the document.</p>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Script to handle file selections & validations -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropZone = document.getElementById('drop-zone');
            const fileInput = document.getElementById('file');
            const fileInfo = document.getElementById('file-info');
            const dropZonePrompt = document.getElementById('drop-zone-prompt');
            const selectedFileName = document.getElementById('selected-file-name');
            const selectedFileSize = document.getElementById('selected-file-size');
            const removeFileBtn = document.getElementById('remove-file');
            const form = document.getElementById('upload-form');
            const submitBtn = document.getElementById('submit-btn');
            const loader = document.getElementById('processing-loader');

            function formatBytes(bytes, decimals = 2) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const dm = decimals < 0 ? 0 : decimals;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
            }

            // Drag and drop states
            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    dropZone.classList.add('border-indigo-500', 'bg-white/[0.02]');
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    dropZone.classList.remove('border-indigo-500', 'bg-white/[0.02]');
                }, false);
            });

            // When a file is chosen
            fileInput.addEventListener('change', function(e) {
                if (fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    selectedFileName.textContent = file.name;
                    selectedFileSize.textContent = formatBytes(file.size);
                    
                    dropZonePrompt.classList.add('hidden');
                    fileInfo.classList.remove('hidden');
                }
            });

            // Remove selected file
            removeFileBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                fileInput.value = '';
                dropZonePrompt.classList.remove('hidden');
                fileInfo.classList.add('hidden');
            });

            // Form Submit Loading spinner toggle
            form.addEventListener('submit', function(e) {
                submitBtn.classList.add('hidden');
                loader.classList.remove('hidden');
            });
        });
    </script>
</x-app-layout>
