@extends('layouts.app')
@section('title', 'Importer un devis')
@section('page-title', 'Importer un devis')
@section('page-subtitle', 'Le document sera analysé automatiquement par OCR')

@section('content')
<div class="max-w-xl mx-auto">

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-6">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-8">
        <form method="POST" action="{{ route('company.quotes.store') }}" enctype="multipart/form-data" id="upload-form">
            @csrf

            {{-- Drop zone --}}
            <label id="drop-zone"
                   class="flex flex-col items-center justify-center w-full h-56 border-2 border-dashed border-gray-200
                          rounded-2xl cursor-pointer bg-nude-warm/40 hover:border-vert-doux hover:bg-vert-doux/5
                          transition-all duration-200 group">

                <div id="drop-content" class="flex flex-col items-center gap-3 text-center px-6">
                    <div class="w-14 h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center
                                group-hover:shadow-md transition-shadow">
                        <svg xmlns="http://www.w3.org/2000/svg" class="text-vert-doux" style="width:26px;height:26px"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="17 8 12 3 7 8"/>
                            <line x1="12" y1="3" x2="12" y2="15"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-700 font-medium">Glissez votre document ici</p>
                        <p class="text-gray-400 text-sm mt-1">ou <span class="text-vert-profond font-medium">cliquez pour parcourir</span></p>
                        <p class="text-gray-300 text-xs mt-2">PDF, JPG, PNG, WEBP · max 10 Mo</p>
                    </div>
                </div>

                <div id="file-selected" class="hidden flex-col items-center gap-2 text-center px-6">
                    <div class="w-14 h-14 bg-vert-succes/10 rounded-2xl flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="text-vert-profond" style="width:26px;height:26px"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                        </svg>
                    </div>
                    <p id="file-name" class="text-gray-700 font-medium text-sm"></p>
                    <p class="text-gray-400 text-xs">Cliquez pour changer</p>
                </div>

                <input type="file" name="document" id="document-input" class="hidden"
                       accept=".pdf,.jpg,.jpeg,.png,.webp">
            </label>

            {{-- Loading state --}}
            <div id="loading-state" class="hidden mt-6 flex flex-col items-center gap-3 py-4">
                <div class="w-8 h-8 border-3 border-vert-doux/30 border-t-vert-profond rounded-full animate-spin" style="border-width:3px"></div>
                <p class="text-gray-500 text-sm">Analyse OCR en cours…</p>
            </div>

            <button type="submit" id="submit-btn"
                    class="mt-6 w-full bg-vert-profond hover:bg-vert-succes text-white font-semibold py-3.5 rounded-xl
                           transition-all duration-150 text-sm active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed"
                    disabled>
                Analyser le document
            </button>
        </form>
    </div>

    <p class="text-center text-xs text-gray-400 mt-4">
        Les informations extraites seront vérifiables avant enregistrement.
    </p>
</div>

<script>
    const input    = document.getElementById('document-input');
    const dropZone = document.getElementById('drop-zone');
    const content  = document.getElementById('drop-content');
    const selected = document.getElementById('file-selected');
    const fileName = document.getElementById('file-name');
    const submitBtn= document.getElementById('submit-btn');
    const form     = document.getElementById('upload-form');
    const loading  = document.getElementById('loading-state');

    function setFile(file) {
        if (!file) return;
        fileName.textContent = file.name;
        content.classList.add('hidden');
        selected.classList.remove('hidden');
        selected.classList.add('flex');
        submitBtn.disabled = false;
    }

    input.addEventListener('change', () => setFile(input.files[0]));

    dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('border-vert-doux', 'bg-vert-doux/10'); });
    dropZone.addEventListener('dragleave', () => { dropZone.classList.remove('border-vert-doux', 'bg-vert-doux/10'); });
    dropZone.addEventListener('drop', e => {
        e.preventDefault();
        dropZone.classList.remove('border-vert-doux', 'bg-vert-doux/10');
        if (e.dataTransfer.files[0]) {
            input.files = e.dataTransfer.files;
            setFile(e.dataTransfer.files[0]);
        }
    });

    form.addEventListener('submit', () => {
        submitBtn.disabled = true;
        loading.classList.remove('hidden');
        loading.classList.add('flex');
    });
</script>
@endsection
