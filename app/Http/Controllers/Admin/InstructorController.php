<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AccountRequest;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Http\Request;

class InstructorController extends Controller
{
    private function ensureInstructor(User $instructor): void
    {
        abort_unless($instructor->hasRole('instructor'), 404);
    }

    public function index(Request $request)
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $status = $request->query('status');

        $instructors = User::role('instructor')
            ->withCount('courses')
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . addcslashes($q, '%_\\') . '%';
                $digits = ltrim(preg_replace('/\D+/', '', $q), '0');

                $query->where(function ($w) use ($like, $digits) {
                    $w->where('name', 'like', $like)->orWhere('email', 'like', $like);

                    if ($digits !== '') {
                        $w->orWhere('phone', 'like', '%' . $digits . '%');
                    }
                });
            })
            ->when(in_array($status, ['active', 'blocked'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.instructors.index', compact('instructors'));
    }

    public function create()
    {
        return view('admin.instructors.create', ['account' => new User]);
    }

    public function store(AccountRequest $request, AccountService $accounts)
    {
        [$user, $password] = $accounts->createInstructor($request->validated());

        return redirect()->route('admin.instructors.index')
            ->with('status', "Mwalimu {$user->name} ameongezwa. Anaingia kwa namba ya simu au barua pepe.")
            ->with('temp_password', $password)
            ->with('temp_note', 'Mpe mwalimu kwa njia salama (si hadharani). Halitaonyeshwa tena. Akishaingia atalazimika kuwasha 2FA, na anashauriwa abadilishe nenosiri kwenye "Akaunti yangu".');
    }

    public function edit(User $instructor)
    {
        $this->ensureInstructor($instructor);

        return view('admin.instructors.edit', ['account' => $instructor]);
    }

    public function update(AccountRequest $request, User $instructor)
    {
        $this->ensureInstructor($instructor);

        $data = $request->validated();

        $instructor->update([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => filled($data['email'] ?? null) ? strtolower($data['email']) : null,
        ]);

        return redirect()->route('admin.instructors.index')->with('status', 'Taarifa za mwalimu zimehifadhiwa.');
    }

    public function destroy(User $instructor)
    {
        $this->ensureInstructor($instructor);

        // courses.instructor_id ni restrictOnDelete; kozi (hata zilizofutwa laini) zinazuia kufuta
        if ($instructor->courses()->withTrashed()->exists()) {
            return back()->with('error', 'Mwalimu huyu ana kozi. Mzuie badala ya kumfuta.');
        }

        $instructor->delete();

        return back()->with('status', 'Mwalimu amefutwa.');
    }

        public function updateFee(Request $request, User $instructor)
    {
        $this->ensureInstructor($instructor);

        $data = $request->validate(['platform_fee_percent' => ['required', 'numeric', 'between:0,100']]);
        $instructor->forceFill($data)->save();

        return back()->with('status', 'Asilimia imehifadhiwa. Inahusu mauzo mapya tu.');
    }
}