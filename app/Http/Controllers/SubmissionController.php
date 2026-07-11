<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubmissionRequest;
use App\Http\Requests\UpdateSubmissionRequest;
use App\Models\Category;
use App\Models\Submission;
use App\Models\SubmissionAttachment;
use App\Services\SubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function __construct(private readonly SubmissionService $submissionService) {}

    public function index(): View
    {
        // Ambil parameter filter dan pagination
        $perPage = request('per_page', 10);
        $search = request('search');
        $category = request('category');
        $startDate = request('start_date');
        $endDate = request('end_date');

        // Validasi perPage
        if (!in_array($perPage, [5, 10, 20])) {
            $perPage = 10;
        }

        // Query submissions
        $query = Submission::where('user_id', auth()->id())
            ->with('category');

        // Filter pencarian (no. pengajuan)
        if ($search) {
            $query->where('submission_number', 'like', "%{$search}%");
        }

        // Filter kategori
        if ($category) {
            $query->where('category_id', $category);
        }

        // Filter berdasarkan tanggal buat
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        // Default sorting
        $query->latest();

        // Pagination
        $submissions = $query->paginate($perPage)->appends(request()->query());

        // Ambil semua kategori untuk filter
        $categories = Category::orderBy('name')->get();

        return view('submissions.index', compact('submissions', 'categories'));
    }

    public function create(): View
    {
        $this->authorize('create', Submission::class);
        $categories = Category::all();
        return view('submissions.create', compact('categories'));
    }

    public function store(StoreSubmissionRequest $request): RedirectResponse
    {
        $submission = $this->submissionService->createDraft(auth()->user(), $request->validated());
        return redirect()->route('submissions.show', $submission)
            ->with('success', 'Pengajuan berhasil dibuat sebagai draft.');
    }

    public function show(Submission $submission): View
    {
        $this->authorize('view', $submission);
        $submission->load(['user', 'category', 'approvals.approver', 'payment.finance', 'attachments']);
        return view('submissions.show', compact('submission'));
    }

    public function edit(Submission $submission): View
    {
        $this->authorize('update', $submission);
        $categories = Category::all();
        $submission->load('attachments');
        return view('submissions.edit', compact('submission', 'categories'));
    }

    public function update(UpdateSubmissionRequest $request, Submission $submission): RedirectResponse
    {
        $this->authorize('update', $submission);
        $this->submissionService->update($submission, $request->validated());
        return redirect()->route('submissions.show', $submission)
            ->with('success', 'Pengajuan berhasil diperbarui.');
    }

    public function submit(Submission $submission): RedirectResponse
    {
        $this->authorize('submit', $submission);
        $this->submissionService->submit($submission);

        $message = $submission->fresh()->status === Submission::STATUS_REJECTED
            ? 'Pengajuan ditolak karena budget tidak mencukupi.'
            : 'Pengajuan berhasil disubmit dan menunggu approval.';

        return redirect()->route('submissions.show', $submission)
            ->with($submission->fresh()->status === Submission::STATUS_REJECTED ? 'error' : 'success', $message);
    }

    public function deleteAttachment(Submission $submission, SubmissionAttachment $attachment): RedirectResponse
    {
        $this->authorize('update', $submission);

        if ($attachment->submission_id !== $submission->id) {
            abort(403);
        }

        $this->submissionService->deleteAttachment($attachment);

        return redirect()->route('submissions.edit', $submission)
            ->with('success', 'Lampiran berhasil dihapus.');
    }
}

