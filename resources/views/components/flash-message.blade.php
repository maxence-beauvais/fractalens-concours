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
    <div class="mb-6 flex items-center gap-3 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-green-800 shadow-sm animate-slide-down"
         role="status" x-data="{ show: true }" x-init="setTimeout(() => show = false, 6000)" x-show="show"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2">
        <i class="fa-solid fa-circle-check"></i>
        <p class="grow">{{ $messages[$status] ?? $status }}</p>
        <button type="button" @click="show = false" aria-label="Fermer"
                class="rounded p-1 transition hover:rotate-90 hover:bg-green-100">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif
