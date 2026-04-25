{{-- resources/views/legal/accept.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-4xl">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900">
                    {{ $document->type === 'privacy_policy' ? 'Politique de confidentialité' : 'Conditions d\'utilisation' }}
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Version {{ $document->version }} - Effective depuis le {{ $document->effective_date->format('d/m/Y') }}
                </p>
            </div>

            @if($document->summary_changes)
            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-md">
                <h3 class="text-sm font-medium text-blue-900">Résumé des changements :</h3>
                <p class="mt-1 text-sm text-blue-800">{{ $document->summary_changes }}</p>
            </div>
            @endif

            <div class="prose max-w-none mb-8 max-h-96 overflow-y-auto border border-gray-200 rounded-md p-4">
                {!! $document->content !!}
            </div>

            <form method="POST" action="{{ route('legal.accept', $type) }}" class="space-y-6">
                @csrf
                <input type="hidden" name="document_id" value="{{ $document->id }}">

                <div class="flex items-center">
                    <input id="accepted" name="accepted" type="checkbox"
                           class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" required>
                    <label for="accepted" class="ml-2 block text-sm text-gray-900">
                        J'ai lu et j'accepte
                        {{ $document->type === 'privacy_policy' ? 'la politique de confidentialité' : 'les conditions d\'utilisation' }}
                    </label>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-md transition-colors">
                        Accepter et continuer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
