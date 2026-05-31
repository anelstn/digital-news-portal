<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function users()
    {
        abort_unless(Auth::user()?->can('manage_users'), 403);

        return view('admin.users', ['users' => User::orderBy('role')->orderBy('name')->get()]);
    }

    public function updateRole(Request $request, User $user)
    {
        abort_unless(Auth::user()?->can('manage_users'), 403);

        $data = $request->validate(['role' => ['required', 'in:admin,editor,reader']]);
        $user->update($data);

        return back()->with('success', __('lang.role_updated'));
    }

    public function messages()
    {
        abort_unless(Auth::user()?->can('view_contact_messages'), 403);

        return view('admin.messages', ['messages' => ContactMessage::latest()->get()]);
    }

}
