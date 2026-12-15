<div class="follow-up-fields">
    <label>Penanggung jawab
        <input name="follow_up_assignee" value="{{ old('follow_up_assignee', $complaint->follow_up_assignee) }}"
               placeholder="Contoh: Tim fasilitas desa" required maxlength="120">
    </label>
    <label>Rencana tindakan
        <textarea name="follow_up_action" rows="4" required maxlength="5000">{{ old('follow_up_action', $complaint->follow_up_action) }}</textarea>
    </label>
    <label>Target penyelesaian
        <input name="follow_up_due_on" type="date" value="{{ old('follow_up_due_on', $complaint->follow_up_due_on?->format('Y-m-d')) }}"
               min="{{ now()->toDateString() }}" required>
    </label>
</div>
