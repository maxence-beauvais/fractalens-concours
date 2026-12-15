{{--
    Displays the status message stored in the session after an action
    (for example by Fortify after a profile or password update).
--}}
@php
    $messages = [
        'profile-information-updated' => 'Votre profil a été mis à jour.',
        'password-updated' => 'Votre mot de passe a été modifié.',
        'image-submitted' => 'Votre image a été soumise au concours.',
        'review-created' => 'Votre avis a été publié.',
        'review-updated' => 'L\'avis a été modifié.',
        'review-deleted' => 'L\'avis a été supprimé.',
    ];
    $status = session('status');
@endphp

@if ($status)
    <div class="mb-6 flex items-center gap-3 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-green-800"
         role="status" x-data="{ show: true }" x-show="show">
        <i class="fa-solid fa-circle-check"></i>
        <p class="grow">{{ $messages[$status] ?? $status }}</p>
        <button type="button" @click="show = false" aria-label="Fermer">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif
