<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrganizationController extends Controller
{
    /**
     * List Organizations belonging to the logged-in user.
     */
    public function index(Request $request)
    {
        $organizations = Organization::where('user_id', Auth::id())
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->input('search').'%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('organizations.index', [
            'organizations' => $organizations,
            'search' => $request->input('search', ''),
        ]);
    }

    /**
     * Show the Create Organization form.
     */
    public function create()
    {
        return view('organizations.create');
    }

    /**
     * Persist a newly created organization.
     */
    public function store(Request $request)
    {
        $validated = $this->validateOrganization($request);

        Auth::user()->organizations()->create($validated);

        return redirect()->route('organizations.index')
            ->with('status', 'Organization created successfully.');
    }

    /**
     * Show the Edit Organization form.
     */
    public function edit(Organization $organization)
    {
        $this->authorizeOwner($organization);

        return view('organizations.edit', [
            'organization' => $organization,
        ]);
    }

    /**
     * Update Organization details.
     */
    public function update(Request $request, Organization $organization)
    {
        $this->authorizeOwner($organization);

        $validated = $this->validateOrganization($request);

        $organization->update($validated);

        return redirect()->route('organizations.index')
            ->with('status', 'Organization updated successfully.');
    }

    /**
     * Delete an Organization.
     */
    public function destroy(Organization $organization)
    {
        $this->authorizeOwner($organization);

        $organization->delete();

        return redirect()->route('organizations.index')
            ->with('status', 'Organization deleted successfully.');
    }

    /**
     * Shared validation rules for create/update.
     */
    private function validateOrganization(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    /**
     * Ensure the current user owns the organization before edit/update/delete.
     */
    private function authorizeOwner(Organization $organization): void
    {
        abort_if($organization->user_id !== Auth::id(), 403);
    }
}
