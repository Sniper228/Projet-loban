<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    <div>
        @php

             $record = $getRecord();
            $collection = $entry?->getName();

            $media = $record?->getFirstMedia($collection);
            $url = $media?->getUrl();
        @endphp

        @if ($url)
            @if (Str::contains($media->mime_type, 'pdf'))
                <iframe src="{{ $url }}" style="width:100%; height:500px; border:none;"></iframe>
            @else
                <img src="{{ $url }}" alt="Document" style="max-width:100%;">
            @endif
            <a href="{{ $url }}" download>Télécharger</a>
        @else
            <p>Aucun fichier disponible</p>
        @endif

    </div>
</x-dynamic-component>
