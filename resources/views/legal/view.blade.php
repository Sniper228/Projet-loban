
{{-- resources/views/legal/view.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">
                {{ $document->type === 'privacy_policy' ? 'Politique de confidentialité' : 'Conditions d\'utilisation' }}
            </h1>
            <p class="mt-2 text-gray-600">
                Version {{ $document->version }} - Effective depuis le {{ $document->effective_date->format('d/m/Y') }}
            </p>
        </div>

        @if($versions->count() > 1)
        <div class="mb-6">
            <label for="version-select" class="block text-sm font-medium text-gray-700">
                Voir une autre version :
            </label>
            <select id="version-select" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @foreach($versions as $version)
                <option value="{{ route('legal.view', $type) }}?version={{ $version->id }}"
                        {{ $version->id === $document->id ? 'selected' : '' }}>
                    Version {{ $version->version }}
                    @if($version->is_active) (Actuelle) @endif
                    - {{ $version->effective_date->format('d/m/Y') }}
                </option>
                @endforeach
            </select>
        </div>
        @endif

        @if($document->summary_changes)
        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-md">
            <h3 class="text-sm font-medium text-blue-900">Résumé des changements :</h3>
            <p class="mt-1 text-sm text-blue-800">{{ $document->summary_changes }}</p>
        </div>
        @endif

        <div class="prose max-w-none">
            {!! $document->content !!}
        </div>
    </div>
</div>

<script>
document.getElementById('version-select').addEventListener('change', function() {
    if (this.value) {
        window.location.href = this.value;
    }
});
</script>
@endsection
