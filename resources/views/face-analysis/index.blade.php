<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z">
                        </path>
                    </svg>
                    <h2 id="pageTitle" class="font-bold text-3xl text-gray-900 leading-tight" data-key="pageTitle">
                        Face ID анализ эмоций
                    </h2>
                </div>
                <p id="pageDescription" class="text-gray-600 text-sm ml-11" data-key="pageDescription">Определение психологического состояния по выражению лица с помощью искусственного интеллекта</p>
            </div>
        </div>
    </x-slot>

    <!-- Модальное окно для результатов -->
    <div id="resultsModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70 backdrop-blur p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[85vh] overflow-hidden flex flex-col">
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-6 flex justify-between items-center">
                <h2 class="text-3xl font-bold" data-key="resultsTitle">📊 Результаты анализа</h2>
                <button onclick="document.getElementById('resultsModal').classList.add('hidden')" class="text-white hover:text-gray-200 text-3xl font-bold">✕</button>
            </div>
            <div id="modalResultsContent" class="flex-1 overflow-y-auto p-8">
                <!-- Результаты будут здесь -->
            </div>
        </div>
    </div>

    <div class="py-12 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- Вкладки -->
            <div class="mb-6">
                <div class="flex gap-2 border-b border-gray-200">
                    <button
                        class="tab-btn active px-6 py-4 border-b-2 border-blue-600 font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-2 transition"
                        data-tab="webcam">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                            </path>
                        </svg>
                        <span data-key="webcamTab">Веб-камера</span>
                    </button>
                    <button
                        class="tab-btn px-6 py-4 border-b-2 border-transparent font-semibold text-gray-600 hover:text-gray-900 flex items-center gap-2 transition"
                        data-tab="upload">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"></path>
                        </svg>
                        <span data-key="uploadTab">Загрузить фото</span>
                    </button>
                </div>
            </div>

            <!-- Содержимое вкладок -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100">
                <!-- Веб-камера -->
                <div id="webcam-tab" class="tab-content p-8">
                    <div id="webcamPreviewContainer" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Видео поток -->
                        <div class="lg:col-span-1 flex flex-col">
                            <div class="flex items-center gap-2 mb-4">
                                <div class="w-3 h-3 bg-red-500 rounded-full animate-pulse"></div>
                                <h3 class="text-lg font-bold text-gray-900" data-key="videoStream">Видео поток</h3>
                            </div>
                            <div class="relative bg-gradient-to-br from-gray-900 to-black rounded-2xl overflow-hidden shadow-2xl"
                                style="aspect-ratio: 16/9;">
                                <video id="videoElement" class="w-full h-full object-cover" autoplay
                                    playsinline></video>
                                <canvas id="videoCanvas" class="hidden"></canvas>
                                <div id="webcamLoader"
                                    class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-70 hidden backdrop-blur">
                                    <div class="text-white text-center">
                                        <svg class="w-16 h-16 animate-spin mx-auto mb-3 text-blue-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                            </path>
                                        </svg>
                                        <p class="text-lg font-semibold">Загрузка ИИ моделей...</p>
                                        <p class="text-sm text-gray-400 mt-2">Это займет несколько секунд</p>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6 flex gap-3">
                                <button id="startWebcamBtn"
                                    class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition shadow-lg flex items-center justify-center gap-2" data-key="startWebcam">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"></path>
                                    </svg>
                                    Запустить камеру
                                </button>
                                <button id="stopWebcamBtn"
                                    class="flex-1 px-6 py-3 bg-red-600 text-white font-semibold rounded-xl hover:bg-red-700 transition shadow-lg disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                                    disabled data-key="stopWebcam">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M6 4h12v12H6z"></path>
                                    </svg>
                                    Остановить
                                </button>
                            </div>
                        </div>

                        <!-- Результаты анализа -->
                        <div class="lg:col-span-2 flex flex-col max-h-96 lg:max-h-full">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span data-key="analysisResults">Результаты анализа</span>
                            </h3>
                            <div id="analysisResults"
                                class="flex-1 bg-gradient-to-br from-gray-50 to-blue-50 rounded-xl p-6 overflow-y-auto border border-gray-200">
                                <div class="text-center py-12 text-gray-500">
                                    <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                    <p class="font-semibold text-lg" data-key="enableCamera">Включите камеру для анализа</p>
                                    <p class="text-sm text-gray-400 mt-1" data-key="cameraWillAnalyze">Система будет анализировать вашу эмоцию в
                                        реальном времени</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Загрузка фото -->
                <div id="upload-tab" class="tab-content p-8 hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Загрузка -->
                        <div class="lg:col-span-1 flex flex-col">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"></path>
                                </svg>
                                <span data-key="uploadPhoto">Загрузить фото</span>
                            </h3>
                            <div class="flex-1">
                                <div id="uploadArea"
                                    class="border-3 border-dashed border-blue-300 rounded-2xl p-12 text-center hover:border-blue-500 hover:bg-blue-50 transition cursor-pointer bg-gradient-to-br from-blue-50 to-purple-50">
                                    <svg class="w-16 h-16 mx-auto mb-4 text-blue-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    <p class="text-gray-800 font-bold text-lg mb-1">Перетащите фото сюда</p>
                                    <p class="text-sm text-gray-600">или нажмите для выбора файла</p>
                                    <input id="fileInput" type="file" class="hidden" accept="image/*">
                                </div>
                            </div>
                            <div class="mt-4">
                                <img id="uploadedImage"
                                    class="hidden w-full rounded-xl shadow-lg border border-gray-200" alt="Uploaded">
                            </div>
                            <button id="analyzeImageBtn"
                                class="mt-8 px-8 py-4 bg-gradient-to-r from-purple-600 via-pink-600 to-red-600 text-white font-bold text-lg rounded-2xl hover:from-purple-700 hover:via-pink-700 hover:to-red-700 transition disabled:opacity-50 disabled:cursor-not-allowed shadow-2xl flex items-center justify-center gap-3 w-full hover:shadow-3xl transform hover:scale-105"
                                disabled>
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                🔍 АНАЛИЗИРОВАТЬ
                            </button>
                            <p class="text-center text-xs text-gray-500 mt-2">Система ИИ проанализирует ваши эмоции</p>
                        </div>

                        <!-- Результаты -->
                        <div class="lg:col-span-2 flex flex-col max-h-96 lg:max-h-full">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Результаты
                            </h3>
                            <div id="uploadAnalysisResults"
                                class="flex-1 bg-gradient-to-br from-gray-50 to-purple-50 rounded-xl p-6 overflow-y-auto border border-gray-200">
                                <div class="text-center py-12 text-gray-500">
                                    <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    <p class="font-semibold text-lg">Загрузите фото для анализа</p>
                                    <p class="text-sm text-gray-400 mt-1">Максимум 5 МБ, форматы: JPG, PNG</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Информация о возможностях -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-blue-500 hover:shadow-2xl transition">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-900 text-lg">7 основных эмоций</h4>
                    </div>
                    <p class="text-sm text-gray-600">Счастье, грусть, гнев, страх, удивление, отвращение, нейтральное
                        состояние</p>
                </div>

                <div
                    class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-purple-500 hover:shadow-2xl transition">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-900 text-lg">Интенсивность 0-100%</h4>
                    </div>
                    <p class="text-sm text-gray-600">Точное измерение силы каждой эмоции в процентах</p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-pink-500 hover:shadow-2xl transition">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-12 h-12 bg-pink-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-pink-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-900 text-lg">Психологический анализ</h4>
                    </div>
                    <p class="text-sm text-gray-600">Определение состояния и персональные рекомендации</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Подключение face-api.js -->
    <script async src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1.7.8/dist/face-api.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@3.0.0/dist/tf.min.js"></script>

    <script>
        // Инициализация
        let modelsLoaded = false;
        let isWebcamActive = false;
        
        let video = document.getElementById('videoElement');
        let canvas = document.getElementById('videoCanvas');
        let ctx = canvas ? canvas.getContext('2d') : null;
        let isAnalyzing = false;
        let stream = null;

        // Загрузка моделей
        async function loadModels() {
            const MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1.7.8/model/';
            try {
                console.log('Начинаю загрузку моделей ИИ...');
                const webcamLoader = document.getElementById('webcamLoader');
                if (webcamLoader) {
                    webcamLoader.classList.remove('hidden');
                }
                
                await faceapi.nets.tinyFaceDetector.load(MODEL_URL);
                console.log('✓ TinyFaceDetector загружен');
                
                await faceapi.nets.faceLandmark68Net.load(MODEL_URL);
                console.log('✓ FaceLandmark68Net загружен');
                
                await faceapi.nets.faceRecognitionNet.load(MODEL_URL);
                console.log('✓ FaceRecognitionNet загружен');
                
                await faceapi.nets.faceExpressionNet.load(MODEL_URL);
                console.log('✓ FaceExpressionNet загружен');
                
                modelsLoaded = true;
                const webcamLoader = document.getElementById('webcamLoader');
                if (webcamLoader) {
                    webcamLoader.classList.add('hidden');
                }
                console.log('✓ Все ИИ модели успешно загружены!');
            } catch (error) {
                console.error('❌ Ошибка загрузки моделей:', error);
                const webcamLoader = document.getElementById('webcamLoader');
                if (webcamLoader) {
                    webcamLoader.classList.add('hidden');
                }
                console.error('Ошибка при загрузке моделей ИИ: ' + error.message);
            }
        }

        // Инициализация при загрузке страницы
        window.addEventListener('load', () => {
            if (typeof faceapi !== 'undefined') {
                loadModels();
            }
        });

        // Переключение вкладок - инициализируем на DOMContentLoaded
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const tabName = e.currentTarget.dataset.tab;

                    // Скрыть все вкладки
                    document.querySelectorAll('.tab-content').forEach(tab => {
                        tab.classList.add('hidden');
                    });

                    // Удалить активный класс
                    document.querySelectorAll('.tab-btn').forEach(b => {
                        b.classList.remove('border-blue-600', 'text-blue-600');
                        b.classList.add('border-transparent', 'text-gray-600');
                    });

                    // Показать выбранную вкладку
                    const tabElement = document.getElementById(tabName + '-tab');
                    if (tabElement) {
                        tabElement.classList.remove('hidden');
                    }

                    // Добавить активный класс
                    e.currentTarget.classList.remove('border-transparent', 'text-gray-600');
                    e.currentTarget.classList.add('border-blue-600', 'text-blue-600');
                });
            });
        });

        // Веб-камера - инициализируем на DOMContentLoaded
        const startWebcamBtn = document.getElementById('startWebcamBtn');
        const stopWebcamBtn = document.getElementById('stopWebcamBtn');
        
        if (startWebcamBtn) {
            startWebcamBtn.addEventListener('click', async () => {
                if (!modelsLoaded) {
                    alert('Модели ещё загружаются. Подождите...');
                    return;
                }

                try {
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: { width: { ideal: 640 }, height: { ideal: 480 } }
                    });
                    video.srcObject = stream;
                    startWebcamBtn.disabled = true;
                    if (stopWebcamBtn) stopWebcamBtn.disabled = false;
                    isAnalyzing = true;
                    analyzeWebcam();
                } catch (error) {
                    console.error('Ошибка доступа к камере:', error);
                    alert('Не удалось получить доступ к камере: ' + error.message);
                }
            });
        }

        if (stopWebcamBtn) {
            stopWebcamBtn.addEventListener('click', () => {
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                    video.srcObject = null;
                }
                isAnalyzing = false;
                if (startWebcamBtn) startWebcamBtn.disabled = false;
                stopWebcamBtn.disabled = true;
                const analysisResults = document.getElementById('analysisResults');
                if (analysisResults) {
                    analysisResults.innerHTML = `
                <div class="text-center py-8 text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p>Включите камеру для анализа</p>
                </div>
            `;
                }
            });
        }

        // Анализ видео с веб-камеры
        async function analyzeWebcam() {
            if (!isAnalyzing) return;

            try {
                const detections = await faceapi.detectAllFaces(
                    video,
                    new faceapi.TinyFaceDetectorOptions()
                ).withFaceExpressions();

                if (detections.length > 0) {
                    const expressions = detections[0].expressions;
                    displayResults(expressions, 'analysisResults');
                }
            } catch (error) {
                console.error('Ошибка анализа:', error);
            }

            setTimeout(analyzeWebcam, 100);
        }

        // Загрузка фото
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');
        const uploadedImage = document.getElementById('uploadedImage');
        const analyzeImageBtn = document.getElementById('analyzeImageBtn');

        if (uploadArea && fileInput && analyzeImageBtn) {
            uploadArea.addEventListener('click', () => fileInput.click());
            uploadArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                uploadArea.classList.add('border-blue-500', 'bg-blue-100');
            });
            uploadArea.addEventListener('dragleave', () => {
                uploadArea.classList.remove('border-blue-500', 'bg-blue-100');
            });
            uploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadArea.classList.remove('border-blue-500', 'bg-blue-100');
                fileInput.files = e.dataTransfer.files;
                handleFileSelect();
            });

            fileInput.addEventListener('change', handleFileSelect);

            function handleFileSelect() {
                const file = fileInput.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        uploadedImage.src = e.target.result;
                        uploadedImage.classList.remove('hidden');
                        analyzeImageBtn.disabled = false;
                    };
                    reader.readAsDataURL(file);
                }
            }

            analyzeImageBtn.addEventListener('click', async () => {
                if (!modelsLoaded) {
                    alert('Модели ещё загружаются. Подождите...');
                    return;
                }

                analyzeImageBtn.disabled = true;
                const resultsEl = document.getElementById('uploadAnalysisResults');
                
                try {
                    resultsEl.innerHTML = '<div class="text-center py-8"><svg class="w-16 h-16 animate-spin mx-auto text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg><p class="mt-3 font-semibold">Анализирую фото...</p></div>';
                    
                    console.log('Начинаю анализ изображения...');
                    const detections = await faceapi.detectAllFaces(
                        uploadedImage,
                        new faceapi.TinyFaceDetectorOptions()
                    ).withFaceExpressions();

                    console.log('Детектированы лица:', detections);

                    if (detections && detections.length > 0) {
                        const expressions = detections[0].expressions;
                        console.log('Эмоции:', expressions);
                        displayResults(expressions, 'uploadAnalysisResults');
                    } else {
                        resultsEl.innerHTML = '<div class="text-center py-8 text-red-600"><svg class="w-16 h-16 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><p class="font-semibold text-lg">На фото не обнаружено лиц</p><p class="text-sm mt-2">Убедитесь, что лицо четко видно на фото</p></div>';
                    }
                } catch (error) {
                    console.error('Ошибка анализа:', error);
                    resultsEl.innerHTML = '<div class="text-center py-8 text-red-600"><p class="font-semibold">Ошибка при анализе фото</p><p class="text-sm mt-2">' + error.message + '</p></div>';
                }
                analyzeImageBtn.disabled = false;
            });
        }

        // Отображение результатов
        function displayResults(expressions, elementId) {
            // Эмоции и их интерпретация с переводами
            const emotionMap = {
                neutral: { icon: '😐', color: 'from-gray-400 to-gray-500' },
                happy: { icon: '😊', color: 'from-yellow-400 to-yellow-500' },
                sad: { icon: '😢', color: 'from-blue-400 to-blue-500' },
                angry: { icon: '😠', color: 'from-red-400 to-red-500' },
                fearful: { icon: '😨', color: 'from-purple-400 to-purple-500' },
                disgusted: { icon: '🤢', color: 'from-green-400 to-green-500' },
                surprised: { icon: '😮', color: 'from-orange-400 to-orange-500' }
            };

            // Найти главную эмоцию
            let mainEmotion = 'neutral';
            let maxValue = 0;
            for (const [emotion, value] of Object.entries(expressions)) {
                if (value > maxValue) {
                    maxValue = value;
                    mainEmotion = emotion;
                }
            }

            // Определить психологическое состояние
            let psychologicalState = '';
            let recommendations = '';
            let stateIcon = '';

            if (mainEmotion === 'happy' && expressions.happy > 0.7) {
                psychologicalState = currentLanguage === 'en' ? 'Positive emotional state' : (currentLanguage === 'kk' ? 'Оң эмоциялық күй' : 'Позитивное эмоциональное состояние');
                recommendations = currentLanguage === 'en' ? 'Stable and optimistic mood. Keep this state.' : (currentLanguage === 'kk' ? 'Тұрақты және оптимистік әрекет. Бұл күйді сақтаңыз.' : 'Стабильное и оптимистичное настроение. Рекомендуется сохранять данное состояние.');
                stateIcon = '✨';
            } else if (mainEmotion === 'sad' && expressions.sad > 0.6) {
                psychologicalState = currentLanguage === 'en' ? 'Low mood' : (currentLanguage === 'kk' ? 'Төмен көңіл-күй' : 'Пониженное настроение');
                recommendations = currentLanguage === 'en' ? 'Signs of sadness detected. Consult a specialist.' : (currentLanguage === 'kk' ? 'Қайғының белгілері анықталды. Мамандарға консультация алыңыз.' : 'Проявляются признаки грусти. Рекомендуется разговор со специалистом.');
                stateIcon = '💙';
            } else if (mainEmotion === 'angry' && expressions.angry > 0.6) {
                psychologicalState = currentLanguage === 'en' ? 'Increased irritability' : (currentLanguage === 'kk' ? 'Арттырылған ызалану' : 'Повышенная раздражительность');
                recommendations = currentLanguage === 'en' ? 'Stressed state. Relaxation recommended.' : (currentLanguage === 'kk' ? 'Стресстік күй. Релаксация ұсынылады.' : 'Наблюдается напряженное эмоциональное состояние. Рекомендуется релаксация.');
                stateIcon = '⚡';
            } else if (mainEmotion === 'fearful' && expressions.fearful > 0.6) {
                psychologicalState = currentLanguage === 'en' ? 'Anxious state' : (currentLanguage === 'kk' ? 'Алаңды күй' : 'Тревожное состояние');
                recommendations = currentLanguage === 'en' ? 'Signs of anxiety. Consult a psychologist.' : (currentLanguage === 'kk' ? 'Ынамсыздықтың белгілері. Психологқа консультация алыңыз.' : 'Присутствуют признаки беспокойства. Рекомендуется консультация психолога.');
                stateIcon = '🛡️';
            } else if (mainEmotion === 'surprised' && expressions.surprised > 0.6) {
                psychologicalState = currentLanguage === 'en' ? 'Active perception' : (currentLanguage === 'kk' ? 'Белсенді қабылдау' : 'Активное восприятие');
                recommendations = currentLanguage === 'en' ? 'High reactivity to stimuli. Normal state.' : (currentLanguage === 'kk' ? 'Ынамындағы жоғары реактивтілік. Норма күй.' : 'Высокая реактивность на внешние стимулы. Состояние в норме.');
                stateIcon = '🌟';
            } else {
                psychologicalState = currentLanguage === 'en' ? 'Stable neutral state' : (currentLanguage === 'kk' ? 'Тұрақты бейтарап күй' : 'Стабильное нейтральное состояние');
                recommendations = currentLanguage === 'en' ? 'Emotional state is within normal range.' : (currentLanguage === 'kk' ? 'Эмоциялық күй норма аймағында.' : 'Эмоциональное состояние находится в пределах нормы.');
                stateIcon = '☮️';
            }

            // HTML результатов
            let html = `
                <div class="space-y-4">
                    <!-- Основная эмоция -->
                    <div class="bg-gradient-to-br ${emotionMap[mainEmotion].color} rounded-xl p-4 text-white shadow-lg">
                        <div class="text-5xl mb-2 text-center">${emotionMap[mainEmotion].icon}</div>
                        <h4 class="font-bold text-xl text-center">${t('emotions.' + mainEmotion)}</h4>
                        <p class="text-center mt-1 text-base font-semibold opacity-90">${t('confidence')}: ${(maxValue * 100).toFixed(1)}%</p>
                    </div>

                    <!-- Психологическое состояние -->
                    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-lg p-4 border-l-4 border-indigo-500 shadow-sm">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-2xl">${stateIcon}</span>
                            <h4 class="font-bold text-gray-900 text-base">${t('emotionalState')}</h4>
                        </div>
                        <p class="text-gray-700 text-sm font-semibold ml-10">${psychologicalState}</p>
                    </div>

                    <!-- Рекомендации -->
                    <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-lg p-4 border-l-4 border-amber-500 shadow-sm">
                        <div class="flex items-center gap-2 mb-1">
                            <svg class="w-5 h-5 text-amber-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h4 class="font-bold text-gray-900 text-base">${t('recommendations')}</h4>
                        </div>
                        <p class="text-gray-700 text-sm ml-8">${recommendations}</p>
                    </div>

                    <!-- Детальный анализ -->
                    <div class="bg-white rounded-lg p-4 border border-gray-200 shadow-sm">
                        <h4 class="font-bold text-gray-900 mb-3 flex items-center gap-2 text-base">
                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            ${t('emotionAnalysis')}
                        </h4>
                        <div class="space-y-2">
            `;

            // Показать все эмоции с красивой визуализацией
            const emotionsOrder = ['happy', 'sad', 'angry', 'fearful', 'disgusted', 'surprised', 'neutral'];
            for (const emotion of emotionsOrder) {
                if (emotionMap[emotion] && expressions[emotion] !== undefined) {
                    const value = expressions[emotion];
                    const percentage = (value * 100).toFixed(1);
                    const barWidth = Math.round(value * 100);
                    html += `
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <div class="flex items-center gap-1">
                                    <span class="text-lg">${emotionMap[emotion].icon}</span>
                                    <span class="font-semibold text-gray-700 text-sm">${t('emotions.' + emotion)}</span>
                                </div>
                                <span class="font-bold text-sm text-gray-900">${percentage}%</span>
                            </div>
                            <div class="w-full bg-gray-300 rounded-full h-2 overflow-hidden shadow-sm">
                                <div class="bg-gradient-to-r ${emotionMap[emotion].color} h-2 rounded-full transition-all duration-500" style="width: ${barWidth}%"></div>
                            </div>
                        </div>
                    `;
                }
            }

            html += `
                        </div>
                    </div>
                </div>
            `;

            // Обновить оба контейнера
            document.getElementById(elementId).innerHTML = html;
            document.getElementById('modalResultsContent').innerHTML = html;
            
            // Показать модальное окно
            console.log('Показываю модальное окно с результатами');
            document.getElementById('resultsModal').classList.remove('hidden');
        }
            // Эмоции и их интерпретация с новыми иконками
            const emotionMap = {
                neutral: { label: 'Нейтральное', icon: '😐', color: 'from-gray-400 to-gray-500', bgColor: 'bg-gray-50' },
                happy: { label: 'Счастье', icon: '😊', color: 'from-yellow-400 to-yellow-500', bgColor: 'bg-yellow-50' },
                sad: { label: 'Грусть', icon: '😢', color: 'from-blue-400 to-blue-500', bgColor: 'bg-blue-50' },
                angry: { label: 'Гнев', icon: '😠', color: 'from-red-400 to-red-500', bgColor: 'bg-red-50' },
                fearful: { label: 'Страх', icon: '😨', color: 'from-purple-400 to-purple-500', bgColor: 'bg-purple-50' },
                disgusted: { label: 'Отвращение', icon: '🤢', color: 'from-green-400 to-green-500', bgColor: 'bg-green-50' },
                surprised: { label: 'Удивление', icon: '😮', color: 'from-orange-400 to-orange-500', bgColor: 'bg-orange-50' }
            };

            // Найти главную эмоцию
            let mainEmotion = 'neutral';
            let maxValue = 0;
            for (const [emotion, value] of Object.entries(expressions)) {
                if (value > maxValue) {
                    maxValue = value;
                    mainEmotion = emotion;
                }
            }

            // Определить психологическое состояние
            let psychologicalState = '';
            let recommendations = '';
            let stateIcon = '';

            if (mainEmotion === 'happy' && expressions.happy > 0.7) {
                psychologicalState = 'Позитивное эмоциональное состояние';
                recommendations = 'Стабильное и оптимистичное настроение. Рекомендуется сохранять данное состояние.';
                stateIcon = '✨';
            } else if (mainEmotion === 'sad' && expressions.sad > 0.6) {
                psychologicalState = 'Пониженное настроение';
                recommendations = 'Проявляются признаки грусти. Рекомендуется разговор со специалистом.';
                stateIcon = '💙';
            } else if (mainEmotion === 'angry' && expressions.angry > 0.6) {
                psychologicalState = 'Повышенная раздражительность';
                recommendations = 'Наблюдается напряженное эмоциональное состояние. Рекомендуется релаксация.';
                stateIcon = '⚡';
            } else if (mainEmotion === 'fearful' && expressions.fearful > 0.6) {
                psychologicalState = 'Тревожное состояние';
                recommendations = 'Присутствуют признаки беспокойства. Рекомендуется консультация психолога.';
                stateIcon = '🛡️';
            } else if (mainEmotion === 'surprised' && expressions.surprised > 0.6) {
                psychologicalState = 'Активное восприятие';
                recommendations = 'Высокая реактивность на внешние стимулы. Состояние в норме.';
                stateIcon = '🌟';
            } else {
                psychologicalState = 'Стабильное нейтральное состояние';
                recommendations = 'Эмоциональное состояние находится в пределах нормы.';
                stateIcon = '☮️';
            }

            // HTML результатов
            let html = `
                <div class="space-y-4">
                    <!-- Основная эмоция -->
                    <div class="bg-gradient-to-br ${emotionMap[mainEmotion].color} rounded-xl p-4 text-white shadow-lg">
                        <div class="text-5xl mb-2 text-center">${emotionMap[mainEmotion].icon}</div>
                        <h4 class="font-bold text-xl text-center">${emotionMap[mainEmotion].label}</h4>
                        <p class="text-center mt-1 text-base font-semibold opacity-90">Уверенность: ${(maxValue * 100).toFixed(1)}%</p>
                    </div>

                    <!-- Психологическое состояние -->
                    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-lg p-4 border-l-4 border-indigo-500 shadow-sm">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-2xl">${stateIcon}</span>
                            <h4 class="font-bold text-gray-900 text-base">Психологическое состояние</h4>
                        </div>
                        <p class="text-gray-700 text-sm font-semibold ml-10">${psychologicalState}</p>
                    </div>

                    <!-- Рекомендации -->
                    <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-lg p-4 border-l-4 border-amber-500 shadow-sm">
                        <div class="flex items-center gap-2 mb-1">
                            <svg class="w-5 h-5 text-amber-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h4 class="font-bold text-gray-900 text-base">💡 Рекомендации</h4>
                        </div>
                        <p class="text-gray-700 text-sm ml-8">${recommendations}</p>
                    </div>

                    <!-- Детальный анализ -->
                    <div class="bg-white rounded-lg p-4 border border-gray-200 shadow-sm">
                        <h4 class="font-bold text-gray-900 mb-3 flex items-center gap-2 text-base">
                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Анализ эмоций
                        </h4>
                        <div class="space-y-2">
            `;

            // Показать все эмоции с красивой визуализацией
            const emotionsOrder = ['happy', 'sad', 'angry', 'fearful', 'disgusted', 'surprised', 'neutral'];
            for (const emotion of emotionsOrder) {
                if (emotionMap[emotion] && expressions[emotion] !== undefined) {
                    const value = expressions[emotion];
                    const percentage = (value * 100).toFixed(1);
                    const barWidth = Math.round(value * 100);
                    html += `
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <div class="flex items-center gap-1">
                                    <span class="text-lg">${emotionMap[emotion].icon}</span>
                                    <span class="font-semibold text-gray-700 text-sm">${emotionMap[emotion].label}</span>
                                </div>
                                <span class="font-bold text-sm text-gray-900">${percentage}%</span>
                            </div>
                            <div class="w-full bg-gray-300 rounded-full h-2 overflow-hidden shadow-sm">
                                <div class="bg-gradient-to-r ${emotionMap[emotion].color} h-2 rounded-full transition-all duration-500" style="width: ${barWidth}%"></div>
                            </div>
                        </div>
                    `;
                }
            }

            html += `
                        </div>
                    </div>
                </div>
            `;

            // Обновить оба контейнера
            document.getElementById(elementId).innerHTML = html;
            document.getElementById('modalResultsContent').innerHTML = html;
            
            // Показать модальное окно
            console.log('Показываю модальное окно с результатами');
            document.getElementById('resultsModal').classList.remove('hidden');
        }

        // ===== СИСТЕМА ПЕРЕВОДОВ =====
        let currentLanguage = 'ru';
        
        const translations = {
            ru: {
                pageTitle: 'Face ID анализ эмоций',
                pageDescription: 'Определение психологического состояния по выражению лица с помощью искусственного интеллекта',
                webcamTab: 'Веб-камера',
                uploadTab: 'Загрузить фото',
                videoStream: 'Видео поток',
                startWebcam: 'Запустить камеру',
                stopWebcam: 'Остановить',
                analysisResults: 'Результаты анализа',
                uploadArea: 'Перетащите фото сюда',
                uploadAreaHint: 'или нажмите для выбора файла',
                analyzeButton: '🔍 АНАЛИЗИРОВАТЬ',
                systemAnalyze: 'Система ИИ проанализирует ваши эмоции',
                uploadPhoto: 'Загрузить фото',
                results: 'Результаты',
                resultsTitle: '📊 Результаты анализа',
                emotions: {
                    neutral: 'Нейтральное',
                    happy: 'Счастье',
                    sad: 'Грусть',
                    angry: 'Гнев',
                    fearful: 'Страх',
                    disgusted: 'Отвращение',
                    surprised: 'Удивление'
                },
                emotionalState: 'Психологическое состояние',
                recommendations: '💡 Рекомендации',
                emotionAnalysis: 'Анализ эмоций',
                confidence: 'Уверенность',
                enableCamera: 'Включите камеру для анализа',
                cameraWillAnalyze: 'Система будет анализировать вашу эмоцию в реальном времени',
                uploadForAnalysis: 'Загрузите фото для анализа',
                uploadMax: 'Максимум 5 МБ, форматы: JPG, PNG',
                analyzing: 'Анализирую фото...',
                faceNotFound: 'На фото не обнаружено лиц',
                ensureFaceVisible: 'Убедитесь, что лицо четко видно на фото',
                analysisError: 'Ошибка при анализе фото',
                sevenEmotions: '7 основных эмоций',
                sevenEmotionsDesc: 'Счастье, грусть, гнев, страх, удивление, отвращение, нейтральное состояние',
                intensity: 'Интенсивность 0-100%',
                intensityDesc: 'Точное измерение силы каждой эмоции в процентах',
                psychAnalysis: 'Психологический анализ',
                psychAnalysisDesc: 'Определение состояния и персональные рекомендации'
            },
            kk: {
                pageTitle: 'Face ID эмоция анализі',
                pageDescription: 'Жүз өрнегінің негіздемесінде психологиялық күйді анықтау.',
                webcamTab: 'Веб-камера',
                uploadTab: 'Суретті жүктеу',
                videoStream: 'Бейне ағыны',
                startWebcam: 'Камераны іске қосу',
                stopWebcam: 'Тоқтату',
                analysisResults: 'Анализ нәтижелері',
                uploadArea: 'Суретті осында сүйреңіз',
                uploadAreaHint: 'немесе файлды таңдау үшін басыңыз',
                analyzeButton: '🔍 ТАЛДАУ',
                systemAnalyze: 'ЖИ жүйесі сіздің эмоцияларыңызды талдайды',
                uploadPhoto: 'Суретті жүктеу',
                results: 'Нәтижелер',
                resultsTitle: '📊 Анализ нәтижелері',
                emotions: {
                    neutral: 'Бейтарап',
                    happy: 'Қуаныш',
                    sad: 'Қайғы',
                    angry: 'Ашу',
                    fearful: 'Қорқыныш',
                    disgusted: 'Жағымсыз',
                    surprised: 'Таң қалу'
                },
                emotionalState: 'Психологиялық күй',
                recommendations: '💡 Ұсынымдар',
                emotionAnalysis: 'Эмоция талдамасы',
                confidence: 'Сенімділік',
                enableCamera: 'Талдау үшін камераны қосыңыз',
                cameraWillAnalyze: 'Жүйе сіздің эмоцияңызды нақты уақытта талдайды',
                uploadForAnalysis: 'Талдау үшін суретті жүктеңіз',
                uploadMax: 'Ең көп 5 МБ, пішімі: JPG, PNG',
                analyzing: 'Суретті талдау...',
                faceNotFound: 'Суретте жүздер табылмады',
                ensureFaceVisible: 'Жүз суретте анық көрінгеніне көз жеткізіңіз',
                analysisError: 'Суретті талдау кезінде қате',
                sevenEmotions: '7 негізгі эмоция',
                sevenEmotionsDesc: 'Қуаныш, қайғы, ашу, қорқыныш, таң қалу, жағымсыз, бейтарап күй',
                intensity: 'Интенсивтігі 0-100%',
                intensityDesc: 'Әр эмоцияның күшінің дәл өлшемі пайыз арқылы',
                psychAnalysis: 'Психологиялық анализ',
                psychAnalysisDesc: 'Күйдің анықталуы және жеке ұсынымдар'
            },
            en: {
                pageTitle: 'Face ID Emotion Analysis',
                pageDescription: 'Determining psychological state by facial expression using artificial intelligence.',
                webcamTab: 'Webcam',
                uploadTab: 'Upload Photo',
                videoStream: 'Video Stream',
                startWebcam: 'Start Camera',
                stopWebcam: 'Stop',
                analysisResults: 'Analysis Results',
                uploadArea: 'Drag photo here',
                uploadAreaHint: 'or click to select file',
                analyzeButton: '🔍 ANALYZE',
                systemAnalyze: 'AI system will analyze your emotions',
                uploadPhoto: 'Upload Photo',
                results: 'Results',
                resultsTitle: '📊 Analysis Results',
                emotions: {
                    neutral: 'Neutral',
                    happy: 'Happiness',
                    sad: 'Sadness',
                    angry: 'Anger',
                    fearful: 'Fear',
                    disgusted: 'Disgust',
                    surprised: 'Surprise'
                },
                emotionalState: 'Emotional State',
                recommendations: '💡 Recommendations',
                emotionAnalysis: 'Emotion Analysis',
                confidence: 'Confidence',
                enableCamera: 'Enable camera for analysis',
                cameraWillAnalyze: 'System will analyze your emotion in real time',
                uploadForAnalysis: 'Upload a photo for analysis',
                uploadMax: 'Max 5 MB, formats: JPG, PNG',
                analyzing: 'Analyzing photo...',
                faceNotFound: 'No faces found on photo',
                ensureFaceVisible: 'Make sure face is clearly visible in photo',
                analysisError: 'Error analyzing photo',
                sevenEmotions: '7 Main Emotions',
                sevenEmotionsDesc: 'Happiness, sadness, anger, fear, surprise, disgust, neutral state',
                intensity: 'Intensity 0-100%',
                intensityDesc: 'Accurate measurement of emotion strength in percentage',
                psychAnalysis: 'Psychological Analysis',
                psychAnalysisDesc: 'State determination and personal recommendations'
            }
        };

        // Функция переключения языка
        function setLanguage(lang) {
            console.log('Переключение на язык:', lang);
            currentLanguage = lang;
            
            // Обновить активную кнопку языка
            setTimeout(() => {
                document.querySelectorAll('.lang-btn').forEach(btn => {
                    if (btn.dataset.lang === lang) {
                        btn.classList.remove('bg-gray-400');
                        btn.classList.add('bg-blue-600');
                        btn.classList.remove('hover:bg-gray-500');
                        btn.classList.add('hover:bg-blue-700');
                    } else {
                        btn.classList.remove('bg-blue-600');
                        btn.classList.add('bg-gray-400');
                        btn.classList.remove('hover:bg-blue-700');
                        btn.classList.add('hover:bg-gray-500');
                    }
                });
            }, 0);
            
            // Обновить все тексты на странице
            updatePageTexts();
        }

        // Функция получения текста на текущем языке
        function t(key) {
            const keys = key.split('.');
            let value = translations[currentLanguage];
            for (let k of keys) {
                value = value[k];
            }
            return value;
        }

        // Функция обновления текстов на странице
        function updatePageTexts() {
            console.log('Обновляю тексты на языке:', currentLanguage);
            
            // Обновить заголовок и описание
            const titleEl = document.getElementById('pageTitle');
            const descEl = document.getElementById('pageDescription');
            if (titleEl) titleEl.textContent = t('pageTitle');
            if (descEl) descEl.textContent = t('pageDescription');
            
            // Обновить вкладки
            document.querySelectorAll('.tab-btn').forEach(btn => {
                const span = btn.querySelector('span');
                if (btn.dataset.tab === 'webcam' && span) {
                    span.textContent = t('webcamTab');
                } else if (btn.dataset.tab === 'upload' && span) {
                    span.textContent = t('uploadTab');
                }
            });
            
            // Обновить все id текстов на странице
            const textElements = {
                'videoStreamTitle': 'videoStream',
                'analysisResultsTitle': 'analysisResults',
        // Слушатель события смены языка
        window.addEventListener('languageChanged', (e) => {
            updatePageTranslations();
            console.log('Переводы обновлены для языка:', e.detail.lang);
        });

        // Инициализация при загрузке страницы
        window.addEventListener('load', () => {
            updatePageTranslations();
        });
    </script>
</x-app-layout>