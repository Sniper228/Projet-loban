<?php

namespace App\Http\Controllers\Api;

use App\Enums\PiloteInvitationStatus;
use App\Http\Controllers\Controller;
use App\Http\Traits\TraitResponse;
use App\Models\Company;
use App\Models\DriverContract;
use App\Models\Pilote;
use App\Models\PiloteInvitation;
use App\Models\User;
use App\Notifications\PiloteInvitationAcceptedNotification;
use App\Notifications\PiloteInvitationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Propaganistas\LaravelPhone\PhoneNumber;

class PiloteInvitationController extends Controller
{
    use TraitResponse;

    /**
     * Envoyer une invitation à un pilote
     * 
     * POST /api/invitations/send
     */
    public function send(Request $request)
    {
        try {
            $user = Auth::guard('sanctum')->user();
            
            if (!$user) {
                return $this->ResponseUnauthorize('Non authentifié');
            }

            // Récupérer la compagnie de l'utilisateur
            $company = $user->company;
            
            if (!$company) {
                // Vérifier si l'utilisateur est membre d'une compagnie
                $company = $user->companies()->first();
            }

            if (!$company) {
                return $this->ResponseERROR('Vous devez être associé à une compagnie pour envoyer des invitations');
            }

            $validator = Validator::make($request->all(), [
                'email' => 'nullable|email|max:255',
                'phone' => 'nullable|string',
                'code' => 'nullable|string|exists:pilotes,code',
                'message' => 'nullable|string|max:1000',
                'pilote_id' => 'nullable|exists:pilotes,id',
            ]);

            if ($validator->fails()) {
                return $this->ResponseERROR('Validation échouée', $validator->errors());
            }

            // Vérifier qu'au moins un identifiant est fourni
            if (!$request->pilote_id && !$request->code && !$request->email && !$request->phone) {
                return $this->ResponseERROR('Vous devez fournir au moins un identifiant : pilote_id, code, email ou phone');
            }

            $email = $request->email;
            $phone = $request->phone;
            $code = $request->code;
            $piloteId = $request->pilote_id;

            // Si code est fourni, chercher le pilote par code
            if ($code && !$piloteId) {
                $pilote = Pilote::where('code', $code)->first();
                if (!$pilote) {
                    return $this->ResponseERROR('Aucun pilote trouvé avec ce code');
                }
                $piloteId = $pilote->id;
                // Utiliser l'email ou le téléphone du pilote si non fourni
                if (!$email && $pilote->email) {
                    $email = $pilote->email;
                }
                if (!$phone && $pilote->phone) {
                    $phone = $pilote->phone;
                }
            }

            // Si pilote_id est fourni, utiliser cet ID
            if ($piloteId) {
                $pilote = Pilote::find($piloteId);
                if (!$pilote) {
                    return $this->ResponseERROR('Pilote non trouvé');
                }

                // Vérifier si le pilote a déjà un contrat actif avec cette compagnie
                $existingContract = DriverContract::where('pilote_id', $piloteId)
                    ->where('company_id', $company->id)
                    ->where('status', 'active')
                    ->whereNull('end_date')
                    ->first();

                if ($existingContract) {
                    return $this->ResponseERROR('Ce pilote est déjà lié à votre compagnie');
                }

                // Vérifier s'il y a déjà une invitation en attente
                $existingInvitation = PiloteInvitation::where('company_id', $company->id)
                    ->where('pilote_id', $piloteId)
                    ->where('status', PiloteInvitationStatus::Pending)
                    ->where('expires_at', '>', now())
                    ->first();

                if ($existingInvitation) {
                    return $this->ResponseERROR('Une invitation est déjà en cours pour ce pilote');
                }
            } else {
                // Chercher un pilote existant par email ou téléphone
                $pilote = null;
                if ($email) {
                    $pilote = Pilote::where('email', $email)->first();
                }
                
                if (!$pilote && $phone) {
                    try {
                        $isoCode = $request->iso_code ?? 'TG';
                        $phoneNumber = new PhoneNumber($phone, $isoCode);
                        $normalizedPhone = $phoneNumber->formatE164();
                        
                        $pilote = Pilote::where('phone', $normalizedPhone)
                            ->orWhere('phone', $phone)
                            ->first();
                    } catch (\Exception $e) {
                        // Si le téléphone n'est pas valide, on continue sans pilote
                    }
                }

                if ($pilote) {
                    $piloteId = $pilote->id;

                    // Vérifier si le pilote a déjà un contrat actif avec cette compagnie
                    $existingContract = DriverContract::where('pilote_id', $piloteId)
                        ->where('company_id', $company->id)
                        ->where('status', 'active')
                        ->whereNull('end_date')
                        ->first();

                    if ($existingContract) {
                        return $this->ResponseERROR('Ce pilote est déjà lié à votre compagnie');
                    }

                    // Vérifier s'il y a déjà une invitation en attente
                    $existingInvitation = PiloteInvitation::where('company_id', $company->id)
                        ->where(function ($query) use ($email, $phone) {
                            if ($email) {
                                $query->where('email', $email);
                            }
                            if ($phone) {
                                $query->orWhere('phone', $phone);
                            }
                        })
                        ->where('status', PiloteInvitationStatus::Pending)
                        ->where('expires_at', '>', now())
                        ->first();

                    if ($existingInvitation) {
                        return $this->ResponseERROR('Une invitation est déjà en cours pour ce pilote');
                    }
                } else {
                    // Aucun pilote trouvé mais on peut quand même envoyer l'invitation avec email/phone
                    // Vérifier s'il y a déjà une invitation en attente pour cet email/téléphone
                    if ($email || $phone) {
                        $existingInvitation = PiloteInvitation::where('company_id', $company->id)
                            ->where(function ($query) use ($email, $phone) {
                                if ($email) {
                                    $query->where('email', $email);
                                }
                                if ($phone) {
                                    $query->orWhere('phone', $phone);
                                }
                            })
                            ->where('status', PiloteInvitationStatus::Pending)
                            ->where('expires_at', '>', now())
                            ->first();

                        if ($existingInvitation) {
                            return $this->ResponseERROR('Une invitation est déjà en cours pour ce contact');
                        }
                    }
                }
            }

            // Créer l'invitation
            $invitation = PiloteInvitation::create([
                'company_id' => $company->id,
                'pilote_id' => $piloteId,
                'email' => $email,
                'phone' => $phone,
                'message' => $request->message,
                'sent_by' => $user->id,
                'status' => PiloteInvitationStatus::Pending,
                'expires_at' => now()->addDays(7),
            ]);

            // Charger les relations
            $invitation->load('company');

            // Envoyer une notification au pilote/User
            $notifiableUser = null;
            
            // Si le pilote existe et a un user associé
            if ($piloteId) {
                $pilote = Pilote::with('user')->find($piloteId);
                if ($pilote && $pilote->user) {
                    $notifiableUser = $pilote->user;
                }
            }
            
            // Si aucun user trouvé via pilote, chercher par email ou phone
            if (!$notifiableUser) {
                if ($email) {
                    $notifiableUser = User::where('email', $email)->first();
                }
                
                if (!$notifiableUser && $phone) {
                    try {
                        $isoCode = $request->iso_code ?? 'TG';
                        $phoneNumber = new PhoneNumber($phone, $isoCode);
                        $normalizedPhone = $phoneNumber->formatE164();
                        
                        $notifiableUser = User::where('phone', $normalizedPhone)
                            ->orWhere('phone', $phone)
                            ->first();
                    } catch (\Exception $e) {
                        // Si le téléphone n'est pas valide, on continue sans user
                    }
                }
            }

            // Envoyer la notification si on a trouvé un user
            if ($notifiableUser) {
                $notifiableUser->notify(new PiloteInvitationNotification($invitation));
            }

            $responseData = [
                'invitation' => [
                    'id' => $invitation->id,
                    'token' => $invitation->token,
                    'email' => $invitation->email,
                    'phone' => $invitation->phone,
                    'status' => $invitation->status->value,
                    'expires_at' => $invitation->expires_at,
                    'company' => [
                        'id' => $company->id,
                        'name' => $company->name,
                    ],
                ]
            ];

            // Ajouter les infos du pilote si trouvé
            if ($piloteId) {
                $invitation->load('pilote');
                if ($invitation->pilote) {
                    $responseData['invitation']['pilote'] = [
                        'id' => $invitation->pilote->id,
                        'code' => $invitation->pilote->code,
                        'full_name' => $invitation->pilote->full_name,
                        'email' => $invitation->pilote->email,
                        'phone' => $invitation->pilote->phone,
                    ];
                }
            }

            return $this->ResponseSuccess('Invitation envoyée avec succès', $responseData);
        } catch (\Throwable $th) {
            return $this->ResponseServerError('Erreur serveur', $th->getMessage());
        }
    }

    /**
     * Accepter une invitation
     * 
     * POST /api/invitations/{token}/accept
     */
    public function accept(Request $request, string $token)
    {
        try {
            $user = Auth::guard('sanctum')->user();
            
            if (!$user) {
                return $this->ResponseUnauthorize('Non authentifié');
            }

            $invitation = PiloteInvitation::where('token', $token)
                ->where('status', PiloteInvitationStatus::Pending)
                ->first();

            if (!$invitation) {
                return $this->ResponseNotFound(false, 'Invitation non trouvée ou déjà traitée');
            }

            if ($invitation->isExpired()) {
                $invitation->markAsExpired();
                return $this->ResponseERROR('Cette invitation a expiré');
            }

            // Vérifier que l'utilisateur est bien le pilote invité
            $pilote = $user->pilote;
            
            if (!$pilote) {
                // Vérifier si l'email ou téléphone correspond
                if ($invitation->email && $user->email !== $invitation->email) {
                    return $this->ResponseERROR('Cette invitation ne vous est pas destinée');
                }
                
                if ($invitation->phone) {
                    $userPhone = $user->phone;
                    try {
                        $invitationPhone = new PhoneNumber($invitation->phone, 'TG');
                        $normalizedInvitationPhone = $invitationPhone->formatE164();
                        $normalizedUserPhone = new PhoneNumber($userPhone, 'TG');
                        $normalizedUserPhoneFormatted = $normalizedUserPhone->formatE164();
                        
                        if ($normalizedInvitationPhone !== $normalizedUserPhoneFormatted && $invitation->phone !== $userPhone) {
                            return $this->ResponseERROR('Cette invitation ne vous est pas destinée');
                        }
                    } catch (\Exception $e) {
                        if ($invitation->phone !== $userPhone) {
                            return $this->ResponseERROR('Cette invitation ne vous est pas destinée');
                        }
                    }
                }

                // Si le pilote n'existe pas encore, on ne peut pas accepter
                return $this->ResponseERROR('Vous devez d\'abord créer votre profil pilote');
            }

            // Vérifier que le pilote correspond à l'invitation
            if ($invitation->pilote_id && $invitation->pilote_id !== $pilote->id) {
                return $this->ResponseERROR('Cette invitation ne vous est pas destinée');
            }

            // Charger les relations avant l'acceptation
            $invitation->load(['company', 'pilote', 'sentBy']);

            // Accepter l'invitation
            if (!$invitation->accept()) {
                return $this->ResponseERROR('Impossible d\'accepter cette invitation');
            }

            // Notifier la compagnie (la personne qui a envoyé l'invitation)
            if ($invitation->sentBy) {
                $invitation->sentBy->notify(new PiloteInvitationAcceptedNotification($invitation->fresh()));
            } else {
                // Si pas d'envoyeur, notifier les membres de la compagnie
                $company = $invitation->company;
                if ($company) {
                    $companyMembers = $company->members()->get();
                    foreach ($companyMembers as $member) {
                        $member->notify(new PiloteInvitationAcceptedNotification($invitation->fresh()));
                    }
                }
            }

            return $this->ResponseSuccess('Invitation acceptée avec succès', [
                'invitation' => [
                    'id' => $invitation->id,
                    'status' => $invitation->status->value,
                    'accepted_at' => $invitation->accepted_at,
                    'company' => [
                        'id' => $invitation->company->id,
                        'name' => $invitation->company->name,
                    ],
                ],
                'pilote' => [
                    'id' => $pilote->id,
                    'full_name' => $pilote->full_name,
                    'company_id' => $pilote->company_id,
                ]
            ]);
        } catch (\Throwable $th) {
            return $this->ResponseServerError('Erreur serveur', $th->getMessage());
        }
    }

    /**
     * Refuser une invitation
     * 
     * POST /api/invitations/{token}/reject
     */
    public function reject(Request $request, string $token)
    {
        try {
            $user = Auth::guard('sanctum')->user();
            
            if (!$user) {
                return $this->ResponseUnauthorize('Non authentifié');
            }

            $invitation = PiloteInvitation::where('token', $token)
                ->where('status', PiloteInvitationStatus::Pending)
                ->first();

            if (!$invitation) {
                return $this->ResponseNotFound(false, 'Invitation non trouvée ou déjà traitée');
            }

            // Vérifier que l'utilisateur est bien le pilote invité
            $pilote = $user->pilote;
            
            if ($pilote && $invitation->pilote_id && $invitation->pilote_id !== $pilote->id) {
                return $this->ResponseERROR('Cette invitation ne vous est pas destinée');
            }

            $reason = $request->input('reason');

            if (!$invitation->reject($reason)) {
                return $this->ResponseERROR('Impossible de refuser cette invitation');
            }

            return $this->ResponseSuccess('Invitation refusée', [
                'invitation' => [
                    'id' => $invitation->id,
                    'status' => $invitation->status->value,
                    'rejected_at' => $invitation->rejected_at,
                ]
            ]);
        } catch (\Throwable $th) {
            return $this->ResponseServerError('Erreur serveur', $th->getMessage());
        }
    }

    /**
     * Lister les invitations d'une compagnie
     * 
     * GET /api/invitations
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::guard('sanctum')->user();
            
            if (!$user) {
                return $this->ResponseUnauthorize('Non authentifié');
            }

            $company = $user->company ?? $user->companies()->first();

            if (!$company) {
                return $this->ResponseERROR('Vous devez être associé à une compagnie');
            }

            $status = $request->input('status', 'all');
            $query = $company->piloteInvitations();

            if ($status !== 'all') {
                $query->where('status', $status);
            }

            $invitations = $query->with(['pilote', 'sentBy'])
                ->orderBy('created_at', 'desc')
                ->paginate($request->input('per_page', 15));

            return $this->ResponseOk(true, 'Invitations récupérées', $invitations);
        } catch (\Throwable $th) {
            return $this->ResponseServerError('Erreur serveur', $th->getMessage());
        }
    }

    /**
     * Lister les invitations d'un pilote
     * 
     * GET /api/invitations/my-invitations
     */
    public function myInvitations(Request $request)
    {
        try {
            $user = Auth::guard('sanctum')->user();
            
            if (!$user) {
                return $this->ResponseUnauthorize('Non authentifié');
            }

            $pilote = $user->pilote;

            if (!$pilote) {
                // Chercher par email ou téléphone
                $query = PiloteInvitation::where(function ($q) use ($user) {
                    if ($user->email) {
                        $q->where('email', $user->email);
                    }
                    if ($user->phone) {
                        $q->orWhere('phone', $user->phone);
                    }
                });
            } else {
                $query = PiloteInvitation::where('pilote_id', $pilote->id)
                    ->orWhere(function ($q) use ($user) {
                        if ($user->email) {
                            $q->where('email', $user->email);
                        }
                        if ($user->phone) {
                            $q->orWhere('phone', $user->phone);
                        }
                    });
            }

            $status = $request->input('status', 'all');
            if ($status !== 'all') {
                $query->where('status', $status);
            }

            $invitations = $query->with(['company', 'sentBy'])
                ->where('status', '!=', PiloteInvitationStatus::Rejected) // Par défaut, ne pas montrer les refusées
                ->orderBy('created_at', 'desc')
                ->paginate($request->input('per_page', 15));

            return $this->ResponseOk(true, 'Mes invitations', $invitations);
        } catch (\Throwable $th) {
            return $this->ResponseServerError('Erreur serveur', $th->getMessage());
        }
    }
}

