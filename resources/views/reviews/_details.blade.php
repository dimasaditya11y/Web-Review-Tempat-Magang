@php
    $hasQualifications = $review->academic_requirements || $review->required_documents || $review->hard_skills || $review->selection_stages;
@endphp

@if ($review->position || $review->work_scheme)
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        @if ($review->position)
            <span class="px-2 py-1 rounded small fw-medium" style="background-color: var(--rm-surface-subtle); color: var(--rm-ink);">
                Posisi: {{ $review->position }}
            </span>
        @endif
        @if ($review->work_scheme)
            <span class="px-2 py-1 rounded small rm-mono" style="background-color: var(--rm-surface-subtle); color: var(--rm-ink-muted); font-size: 0.78rem;">
                {{ $review->work_scheme }}
            </span>
        @endif
    </div>
@endif

@if ($hasQualifications)
    <details class="mb-3 rounded" style="border: 1px solid var(--rm-border); background-color: var(--rm-surface);">
        <summary class="px-3 py-2 small fw-semibold" style="cursor: pointer; color: var(--rm-ink);">
            Informasi Syarat &amp; Kualifikasi Magang
        </summary>
        <div class="px-3 pb-3 pt-2 border-top small" style="border-color: var(--rm-surface-subtle) !important;">
            <dl class="row mb-0 g-2">
                @if ($review->academic_requirements)
                    <dt class="col-sm-4 fw-medium" style="color: var(--rm-ink-muted);">Syarat Akademik</dt>
                    <dd class="col-sm-8 mb-0" style="color: #2B2A27;">{{ $review->academic_requirements }}</dd>
                @endif
                @if ($review->required_documents)
                    <dt class="col-sm-4 fw-medium" style="color: var(--rm-ink-muted);">Dokumen / Portofolio</dt>
                    <dd class="col-sm-8 mb-0" style="color: #2B2A27;">{{ $review->required_documents }}</dd>
                @endif
                @if ($review->hard_skills)
                    <dt class="col-sm-4 fw-medium" style="color: var(--rm-ink-muted);">Hard Skill</dt>
                    <dd class="col-sm-8 mb-0" style="color: #2B2A27;">{{ $review->hard_skills }}</dd>
                @endif
                @if ($review->selection_stages)
                    <dt class="col-sm-4 fw-medium" style="color: var(--rm-ink-muted);">Tahapan Seleksi</dt>
                    <dd class="col-sm-8 mb-0" style="color: #2B2A27;">{{ $review->selection_stages }}</dd>
                @endif
            </dl>
        </div>
    </details>
@endif
