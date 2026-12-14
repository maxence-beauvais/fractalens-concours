<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

/**
 * Manages the users' profiles.
 *
 * Access control: every route of this controller is protected by the "auth"
 * middleware, and the edition of a profile by the UserPolicy (see routes/web.php).
 */
class ProfileController extends Controller
{
    /**
     * Shows the profile of the authenticated user.
     */
    public function show(Request $request): View
    {
        return $this->editView($request, $request->user());
    }

    /**
     * Shows the edition form of the profile of any user
     * (only allowed for this user or an administrator).
     */
    public function edit(Request $request, User $user): View
    {
        return $this->editView($request, $user);
    }

    /**
     * Updates the personal information of a user, reusing the Fortify action
     * (which validates the data in the "updateProfileInformation" error bag).
     */
    public function update(Request $request, User $user, UpdatesUserProfileInformation $updater): RedirectResponse
    {
        $updater->update($user, $request->only(['name', 'email']));

        $route = $request->user()->is($user)
            ? route('profile.show')
            : route('users.edit', $user);

        return redirect($route)->with('status', 'profile-information-updated');
    }

    /**
     * Builds the profile edition view for the given user.
     */
    private function editView(Request $request, User $user): View
    {
        return view('profile.edit', [
            'user' => $user,
            'isOwnProfile' => $request->user()->is($user),
            'images' => $user->images()->with('author')->latest()->get(),
            // An administrator can access the profile of any user.
            'users' => $request->user()->isAdmin() ? User::query()->orderBy('name')->get() : null,
        ]);
    }
}
