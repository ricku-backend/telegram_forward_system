<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\SocialAccount;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'currentFont' => $request->user()->font_preference ?? '__global__',
            'globalFontName' => SiteSetting::fontConfig(SiteSetting::globalFont())['name'],
            'socialAccounts' => $request->user()->socialAccounts()
                ->whereNotNull('provider_avatar')
                ->orderByDesc('updated_at')
                ->get(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        $user = $request->user();

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        return Redirect::route('profile.edit')->with('status', 'avatar-updated');
    }

    public function removeAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->update(['avatar' => null]);

        return Redirect::route('profile.edit')->with('status', 'avatar-removed');
    }

    public function useSocialAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'social_account_id' => ['required', 'integer'],
        ]);

        $user = $request->user();

        $account = SocialAccount::where('id', $request->integer('social_account_id'))
            ->where('user_id', $user->id)
            ->firstOrFail();

        if (!filled($account->provider_avatar)) {
            return Redirect::route('profile.edit')->with('error', 'This social account has no profile image available.');
        }

        if ($user->avatar && !str_starts_with((string) $user->avatar, 'http') && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->update(['avatar' => $account->provider_avatar]);

        return Redirect::route('profile.edit')->with('status', 'avatar-updated');
    }

    /**
     * Update the user's personal font preference.
     */
    public function updateFont(Request $request): RedirectResponse
    {
        $validKeys = array_keys(SiteSetting::fontOptions());

        $request->validate([
            'font_preference' => 'required|string|in:__global__,' . implode(',', $validKeys),
        ]);

        $user = $request->user();
        $user->font_preference = $request->font_preference === '__global__' ? null : $request->font_preference;
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'font-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}