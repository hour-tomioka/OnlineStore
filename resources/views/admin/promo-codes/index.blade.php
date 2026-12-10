<x-admin-layout title="Promo codes">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 mb-0"><i class="bi bi-ticket-perforated"></i> Promo codes</h1>
        <a href="{{ route('admin.promo-codes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> New promo code
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Code</th>
                        <th>Type</th>
                        <th class="text-end">Value</th>
                        <th class="text-center">Used / max</th>
                        <th>Expires</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($promoCodes as $promoCode)
                        <tr>
                            <td class="ps-4 fw-semibold font-monospace">{{ $promoCode->code }}</td>
                            <td class="text-muted small">{{ $promoCode->type->label() }}</td>
                            <td class="text-end text-nowrap">
                                {{ $promoCode->formattedValue() }}
                                @if ($promoCode->min_subtotal !== null)
                                    <div class="small text-muted">min ${{ number_format((float) $promoCode->min_subtotal, 2) }}</div>
                                @endif
                            </td>
                            <td class="text-center">{{ $promoCode->used_count }} / {{ $promoCode->max_uses ?? '∞' }}</td>
                            <td class="small text-nowrap">{{ $promoCode->expires_at?->format('M j, Y H:i') ?? 'Never' }}</td>
                            <td>
                                @if (! $promoCode->is_active)
                                    <span class="badge text-bg-secondary">Inactive</span>
                                @elseif ($promoCode->isExpired())
                                    <span class="badge text-bg-danger">Expired</span>
                                @elseif ($promoCode->isUsedUp())
                                    <span class="badge text-bg-warning">Used up</span>
                                @else
                                    <span class="badge text-bg-success">Active</span>
                                @endif
                            </td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('admin.promo-codes.edit', $promoCode) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('admin.promo-codes.destroy', $promoCode) }}" class="d-inline"
                                      onsubmit="return confirm('Delete this promo code?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No promo codes yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $promoCodes->links() }}
    </div>
</x-admin-layout>
