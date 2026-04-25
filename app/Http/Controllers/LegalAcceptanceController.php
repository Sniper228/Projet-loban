<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LegalDocument;
use App\Models\LegalDocumentType;
use App\Models\UserLegalAcceptance;
use Illuminate\Support\Facades\Auth;

class LegalAcceptanceController extends Controller
{
    public function show($type)
    {
        $documentType = LegalDocumentType::where('code', $type)->first();

        if (!$documentType) {
            abort(404);
        }

        $document = LegalDocument::getActiveVersion($documentType->id);

        if (!$document) {
            abort(404, 'Aucun document de ce type n\'est disponible.');
        }

        return view('legal.accept', compact('document', 'type'));
    }

    public function accept(Request $request, $type)
    {
        $request->validate([
            'accepted' => 'required|accepted',
            'document_id' => 'required|exists:legal_documents,id',
        ]);

        $document = LegalDocument::findOrFail($request->document_id);

        UserLegalAcceptance::recordAcceptance(
            Auth::id(),
            $document->id,
            $request->ip()
        );

        return redirect('/app');
    }

    public function view($type)
    {
        $documentType = LegalDocumentType::where('code', $type)->first();

        if (!$documentType) {
            abort(404);
        }

        /**
         * @var LegalDocument $document
         */
        $document = LegalDocument::getActiveVersion($documentType->id);

        $versions = LegalDocument::getAllVersions($documentType->id);

        if (empty($document) || empty($versions)) {
            abort(404);
        }

        return view('legal.view', compact('document', 'versions', 'type'));
    }
}
