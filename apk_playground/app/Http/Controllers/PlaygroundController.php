<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Playground;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlaygroundController extends Controller
{
    /**
     * Daftar playground untuk customer/publik. Hanya playground aktif (SoftDeletes mengecualikan trashed otomatis).
     */
    public function index()
    {
        $playgrounds = Playground::query()
            ->with('owner')
            ->withAvg('reviews as avg_rating', 'rating')
            ->orderBy('name')
            ->paginate(10);

        return view('playgrounds.index', compact('playgrounds'));
    }

    /**
     * Playground Saya: hanya playground milik owner/superadmin yang login (tidak termasuk soft-deleted).
     */
    public function myPlaygrounds()
    {
        $playgrounds = Playground::query()
            ->where('owner_id', Auth::id())
            ->withCount('bookings')
            ->orderBy('name')
            ->paginate(10);

        return view('playgrounds.my', compact('playgrounds'));
    }

    public function create()
    {
        $this->authorizeManagePlayground();

        return view('playgrounds.create');
    }

    public function store(Request $request)
    {
        $this->authorizeManagePlayground();

        $request->merge([
            'open_time' => $this->normalizeTimeToHi($request->input('open_time')),
            'close_time' => $this->normalizeTimeToHi($request->input('close_time')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:4096'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'open_time' => ['required', 'date_format:H:i'],
            'close_time' => ['required', 'date_format:H:i', 'after:open_time'],
            'type' => ['nullable', 'string', 'max:100'],
            'is_featured' => ['sometimes', 'boolean'],
        ]);

        $data['owner_id'] = Auth::id();
        $data['is_featured'] = $request->boolean('is_featured');
        $data['image'] = $request->file('image')->store('playgrounds', 'public');

        $playground = Playground::create($data);

        $role = Auth::user()->isSuperadmin() ? 'superadmin' : 'owner';
        ActivityLog::log(
            Auth::id(),
            $role,
            'playground.created',
            Playground::class,
            $playground->id,
            "Playground \"{$playground->name}\" dibuat.",
            null,
            $playground->only(['name', 'address', 'price_per_hour'])
        );

        return redirect()->route('owner.playgrounds.index')
            ->with('success', 'Playground berhasil dibuat.');
    }

    public function show(Playground $playground)
    {
        if ($playground->trashed() && ! auth()->user()?->isSuperadmin()) {
            abort(404);
        }
        $playground->load(['owner', 'reviews.user', 'bookings']);

        $canReview = false;

        if (auth()->check()) {
            $userId = auth()->id();

            $canReview = $playground->bookings()
                ->where('user_id', $userId)
                ->whereIn('status', [\App\Models\Booking::STATUS_CONFIRMED, \App\Models\Booking::STATUS_PENDING])
                ->exists();
        }

        return view('playgrounds.show', [
            'playground' => $playground,
            'canReview' => $canReview,
        ]);
    }

    public function edit(Playground $playground)
    {
        $this->authorizeOwnerOrSuperadmin($playground);

        return view('playgrounds.edit', compact('playground'));
    }

    public function update(Request $request, Playground $playground)
    {
        $this->authorizeOwnerOrSuperadmin($playground);

        $request->merge([
            'open_time' => $this->normalizeTimeToHi($request->input('open_time')),
            'close_time' => $this->normalizeTimeToHi($request->input('close_time')),
        ]);

        $oldValues = $playground->only(['name', 'address', 'price_per_hour', 'open_time', 'close_time']);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'open_time' => ['required', 'date_format:H:i'],
            'close_time' => ['required', 'date_format:H:i', 'after:open_time'],
            'type' => ['nullable', 'string', 'max:100'],
            'is_featured' => ['sometimes', 'boolean'],
        ];
        $rules['image'] = $playground->image
            ? ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:4096']
            : ['required', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:4096'];

        $data = $request->validate($rules);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            if ($playground->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($playground->image);
            }
            $data['image'] = $request->file('image')->store('playgrounds', 'public');
        } else {
            unset($data['image']);
        }

        $playground->update($data);

        $role = Auth::user()->isSuperadmin() ? 'superadmin' : 'owner';
        ActivityLog::log(
            Auth::id(),
            $role,
            'playground.updated',
            Playground::class,
            $playground->id,
            "Playground \"{$playground->name}\" diubah.",
            $oldValues,
            $playground->only(['name', 'address', 'price_per_hour', 'open_time', 'close_time'])
        );

        return redirect()->route('owner.playgrounds.index')
            ->with('success', 'Playground berhasil diupdate.');
    }

    /**
     * Soft delete playground. Owner dan Superadmin sama-sama soft delete.
     * Hanya Superadmin yang dapat force delete via halaman Soft Delete Playground.
     */
    public function destroy(Playground $playground)
    {
        $this->authorizeOwnerOrSuperadmin($playground);

        $name = $playground->name;
        $id = $playground->id;
        $snapshot = $playground->only(['name', 'address', 'price_per_hour']);

        $playground->delete(); // soft delete (Owner & Superadmin)

        $role = Auth::user()->isSuperadmin() ? 'superadmin' : 'owner';
        ActivityLog::log(
            Auth::id(),
            $role,
            'playground.deleted',
            Playground::class,
            $id,
            "Playground \"{$name}\" dihapus (soft delete).",
            $snapshot,
            null
        );

        return redirect()->route('owner.playgrounds.index')
            ->with('success', 'Playground berhasil dihapus.');
    }

    protected function authorizeManagePlayground(): void
    {
        if (! Auth::user()->canManagePlayground()) {
            abort(403);
        }
    }

    /**
     * Daftar playground yang di-soft delete (hanya Superadmin).
     */
    public function trashed()
    {
        $this->authorize('viewTrashedPlayground');

        $playgrounds = Playground::onlyTrashed()
            ->with('owner')
            ->orderByDesc('deleted_at')
            ->paginate(15);

        return view('superadmin.playgrounds.trashed', compact('playgrounds'));
    }

    /**
     * Restore playground yang di-soft delete (hanya Superadmin).
     */
    public function restore(int $id)
    {
        if (! Auth::user()->isSuperadmin()) {
            abort(403);
        }

        $playground = Playground::onlyTrashed()->findOrFail($id);
        $this->authorize('viewTrashedPlayground');
        $playground->restore();

        ActivityLog::log(
            Auth::id(),
            'superadmin',
            'playground.restored',
            Playground::class,
            $playground->id,
            "Playground \"{$playground->name}\" dipulihkan.",
            null,
            $playground->only(['name', 'address'])
        );

        return redirect()->route('superadmin.playgrounds.trashed')
            ->with('success', 'Playground berhasil dipulihkan.');
    }

    /**
     * Force delete playground (hanya Superadmin). Hapus permanen dari database.
     */
    public function forceDestroy(int $id)
    {
        $playground = Playground::onlyTrashed()->findOrFail($id);
        $this->authorize('forceDelete', $playground);
        $name = $playground->name;
        $snapshot = $playground->only(['name', 'address', 'price_per_hour']);
        $playground->forceDelete();

        ActivityLog::log(
            Auth::id(),
            'superadmin',
            'playground.force_deleted',
            Playground::class,
            $id,
            "Playground \"{$name}\" dihapus permanen.",
            $snapshot,
            null
        );

        return redirect()->route('superadmin.playgrounds.trashed')
            ->with('success', 'Playground berhasil dihapus permanen.');
    }

    protected function authorizeOwnerOrSuperadmin(Playground $playground): void
    {
        if (! Auth::user()->canManagePlayground()) {
            abort(403);
        }
        if ($playground->owner_id !== Auth::id()) {
            abort(403);
        }
    }

    /**
     * Normalize time to H:i (e.g. "06:59:00" or "06:59 AM" -> "06:59") so validation date_format:H:i passes.
     */
    protected function normalizeTimeToHi(?string $value): string
    {
        if (empty($value)) {
            return '';
        }
        $value = trim($value);
        if (preg_match('/^\d{1,2}:\d{2}$/', $value)) {
            return $value;
        }
        if (preg_match('/^(\d{1,2}):(\d{2})(?::\d{2})?/', $value, $m)) {
            return sprintf('%02d:%02d', (int) $m[1], (int) $m[2]);
        }
        try {
            return \Carbon\Carbon::parse($value)->format('H:i');
        } catch (\Throwable $e) {
            return $value;
        }
    }
}

