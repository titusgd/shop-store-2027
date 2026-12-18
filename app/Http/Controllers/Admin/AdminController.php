<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AdminRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAdminRequest;
use App\Http\Requests\Admin\UpdateAdminRequest;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Admin::class);

        $search = trim((string) $request->string('q'));

        $admins = Admin::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_active')
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.admins.index', [
            'admins' => $admins,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Admin::class);

        return view('admin.admins.create', [
            'roles' => AdminRole::cases(),
        ]);
    }

    public function store(StoreAdminRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'email', 'password', 'role', 'is_active']);

        Admin::query()->create($data);

        return redirect()
            ->route('admin.admins.index')
            ->with('status', '已新增管理者帳號。');
    }

    public function edit(Admin $admin): View
    {
        $this->authorize('update', $admin);

        return view('admin.admins.edit', [
            'admin' => $admin,
            'roles' => AdminRole::cases(),
        ]);
    }

    public function update(UpdateAdminRequest $request, Admin $admin): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'email', 'role', 'is_active']);

        if ($request->filled('password')) {
            $data['password'] = $request->string('password')->toString();
        }

        $admin->update($data);

        return redirect()
            ->route('admin.admins.index')
            ->with('status', '已更新管理者帳號。');
    }

    public function toggleActive(Request $request, Admin $admin): RedirectResponse
    {
        $this->authorize('update', $admin);

        /** @var Admin $actor */
        $actor = $request->user('admin');

        if ($actor->is($admin)) {
            return back()->withErrors(['admin' => '無法停用目前登入中的帳號。']);
        }

        $nextActive = ! $admin->is_active;

        if (
            $admin->isSuperAdmin()
            && $admin->is_active
            && ! $nextActive
            && ! Admin::query()
                ->where('role', AdminRole::SuperAdmin)
                ->where('is_active', true)
                ->whereKeyNot($admin->id)
                ->exists()
        ) {
            return back()->withErrors(['admin' => '系統至少需保留一位啟用中的超級管理者。']);
        }

        $admin->update(['is_active' => $nextActive]);

        return back()->with(
            'status',
            $nextActive ? '已啟用管理者帳號。' : '已停用管理者帳號。',
        );
    }
}
