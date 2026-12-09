@php
    $company = \App\Models\PoultrySettings::query()->with('company')->first()?->company;
    $logoUrl = $company?->logo ? \Illuminate\Support\Facades\Storage::disk('public')->url($company->logo) : null;
    $companyName = $company?->company_name ?? 'Birnihigo Farms';
@endphp

<div style="display: inline-flex; align-items: center; gap: 10px;">
    @if($logoUrl)
        <img src="{{ $logoUrl }}" alt="{{ $companyName }}" style="height: 32px; width: 32px; border-radius: 8px; object-fit: cover; flex-shrink: 0;" />
    @else
        <span style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; background: #047857; color: #fde68a; font-weight: 800; font-size: 15px; letter-spacing: -0.02em; flex-shrink: 0;">
            BF
        </span>
    @endif
    <span style="display: flex; flex-direction: column; line-height: 1.15;">
        <span style="font-size: 14px; font-weight: 700;">{{ $companyName }}</span>
        <span style="font-size: 10px; font-weight: 600; color: #059669; text-transform: uppercase; letter-spacing: 0.05em;">Poultry &amp; ERP</span>
    </span>
</div>
