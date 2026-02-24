<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $type = $request->string('type')->toString();
        $scope = $request->string('scope')->toString();

        $contacts = Contact::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($type, fn ($q) => $q->where('type', $type))
            ->when($request->user()?->isSuperadmin() && $scope === 'deleted', fn ($query) => $query->onlyTrashed())
            ->when($request->user()?->isSuperadmin() && $scope === 'all', fn ($query) => $query->withTrashed())
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('contacts.index', compact('contacts', 'search', 'type', 'scope'));
    }

    public function create(): View
    {
        return view('contacts.create');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        Contact::create($request->validated());
        $this->logAction('create', 'contact', null, ['name' => $request->name]);

        return redirect()->route('contacts.index')->with('success', 'Contact created');
    }

    public function edit(Contact $contact): View
    {
        return view('contacts.edit', compact('contact'));
    }

    public function update(ContactRequest $request, Contact $contact): RedirectResponse
    {
        $contact->update($request->validated());
        $this->logAction('update', 'contact', $contact->id, ['name' => $contact->name]);

        return redirect()->route('contacts.index')->with('success', 'Contact updated');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        Gate::authorize('admin-or-superadmin');

        $contact->delete();
        $this->logAction('delete', 'contact', $contact->id, ['name' => $contact->name]);

        return redirect()->route('contacts.index')->with('success', 'Contact deleted');
    }

    public function restore(int $id): RedirectResponse
    {
        Gate::authorize('restore-force');

        $contact = Contact::withTrashed()->findOrFail($id);
        $contact->restore();
        $this->logAction('restore', 'contact', $contact->id, ['name' => $contact->name]);

        return redirect()->route('contacts.index', ['scope' => 'all'])->with('success', 'Contact restored');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        Gate::authorize('restore-force');

        $contact = Contact::withTrashed()->findOrFail($id);
        $contact->forceDelete();
        $this->logAction('force-delete', 'contact', $id, ['name' => $contact->name]);

        return redirect()->route('contacts.index')->with('success', 'Contact permanently deleted');
    }
}
