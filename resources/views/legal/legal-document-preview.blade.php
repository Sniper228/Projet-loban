{{-- resources/views/legal-document-preview.blade.php --}}
<div class="p-6">
    <div class="mb-6 border-b border-gray-200 pb-4">
        <h2 class="text-xl font-semibold text-gray-900">
            {{ $record->type === 'privacy_policy' ? 'Politique de confidentialité' : 'Conditions d\'utilisation' }}
        </h2>
        <div class="mt-2 flex flex-wrap gap-4 text-sm text-gray-600">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                Version {{ $record->version }}
            </span>
            @if($record->is_active)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Version active
                </span>
            @endif
            <span>Effective depuis le {{ $record->effective_date->format('d/m/Y à H:i') }}</span>
        </div>
    </div>

    @if($record->summary_changes)
    <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-lg">
        <h3 class="flex items-center text-sm font-medium text-amber-800 mb-2">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Résumé des changements
        </h3>
        <p class="text-sm text-amber-700">{{ $record->summary_changes }}</p>
    </div>
    @endif

    <div class="prose prose-sm max-w-none">
        {!! $record->content !!}
    </div>

    {{-- @if($record->acceptances()->count() > 0)
    <div class="mt-6 pt-4 border-t border-gray-200">
        <div class="flex items-center text-sm text-gray-500">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            {{ $record->acceptances()->count() }} utilisateur(s) ont accepté cette version
        </div>
    </div>
    @endif --}}
</div>
