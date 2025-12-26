<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use App\Notifications\InvitationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class InvitationController extends Controller
{
    /**
     * List invitations
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('SuperAdmin')) {
            $invitations = Invitation::with('role', 'company')->latest()->get();
        } else {
            $invitations = Invitation::where('company_id', $user->company_id)
                ->with('role')
                ->latest()
                ->get();
        }

        return view('invitations.index', compact('invitations'));
    }

    /**
     * Show invite form
     */
    public function create()
    {
        return view('invitations.create', [
            'roles' => Role::all()
        ]);
    }

    /**
     * Store invitation
     */
    public function store(Request $request)
    {
        $request->validate([
            'email'        => 'required|email',
            'role'         => 'required|string',
            'company_name' => 'nullable|string'
        ]);

        $inviter = auth()->user();
        $role = Role::where('name', $request->role)->firstOrFail();

        // SuperAdmin creates company + admin
        if ($inviter->hasRole('SuperAdmin')) {
            $company = Company::create([
                'name' => $request->company_name
            ]);
        } else {
            $company = $inviter->company;
        }

        $invitation = Invitation::create([
            'email'      => $request->email,
            'company_id' => $company->id,
            'role_id'    => $role->id,
            'invited_by' => $inviter->id
        ]);

        // Send invitation email
        Notification::route('mail', $invitation->email)
            ->notify(new InvitationNotification($invitation));

        return redirect()
            ->route('invite.index')
            ->with('success', 'Invitation sent successfully.');
    }

    /**
     * Show accept invitation page
     */
    public function accept(string $token)
    {
        $invitation = Invitation::where('token', $token)
            ->whereNull('accepted_at')
            ->where('expires_at', '>', now())
            ->firstOrFail();

        return view('invitations.accept', compact('invitation'));
    }

    /**
     * Complete invitation & create user
     */
    public function complete(Request $request, string $token)
    {
        $invitation = Invitation::where('token', $token)
            ->whereNull('accepted_at')
            ->where('expires_at', '>', now())
            ->firstOrFail();

        $request->validate([
            'name'     => 'required|string|max:255',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::create([
            'name'       => $request->name,
            'email'      => $invitation->email,
            'password'   => bcrypt($request->password),
            'company_id' => $invitation->company_id
        ]);

        $user->roles()->attach($invitation->role_id);

        $invitation->update([
            'accepted_at' => now()
        ]);

        return redirect('/login')
            ->with('success', 'Account created successfully. Please login.');
    }
}
