<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Qaror Hisoboti — {{ $session->getLocalizedTitle() }}</title>
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; margin: 0; padding: 20px; }
  h1 { font-size: 18px; color: #1a56db; border-bottom: 2px solid #1a56db; padding-bottom: 6px; margin-bottom: 4px; }
  h2 { font-size: 14px; color: #334155; margin: 16px 0 8px; }
  .meta { color: #64748b; font-size: 11px; margin-bottom: 16px; }
  table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
  th { background: #1a56db; color: #fff; padding: 7px 10px; text-align: left; font-size: 11px; }
  td { padding: 6px 10px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
  tr:nth-child(even) td { background: #f8faff; }
  .badge-local   { background: #dcfce7; color: #166534; padding: 2px 7px; border-radius: 3px; }
  .badge-foreign { background: #dbeafe; color: #1e40af; padding: 2px 7px; border-radius: 3px; }
  .rank-1 { font-weight: bold; color: #f59e0b; }
  .rank-2 { font-weight: bold; color: #94a3b8; }
  .rank-3 { font-weight: bold; color: #b45309; }
  .footer { margin-top: 24px; color: #94a3b8; font-size: 10px; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 10px; }
</style>
</head>
<body>

<h1>{{ $session->getLocalizedTitle() }}</h1>
<div class="meta">
    Metod: <strong>{{ strtoupper($session->method) }}</strong> &nbsp;|&nbsp;
    Yaratuvchi: <strong>{{ $session->creator->name }}</strong> &nbsp;|&nbsp;
    Tasdiqlagan: <strong>{{ $session->approver?->name ?? '—' }}</strong> &nbsp;|&nbsp;
    Sana: <strong>{{ $session->approved_at?->format('d.m.Y') ?? now()->format('d.m.Y') }}</strong>
    @if($session->consistency_ratio)
    &nbsp;|&nbsp; CR = <strong>{{ $session->consistency_ratio }}</strong>
    @endif
</div>

{{-- Reyting natijalari --}}
<h2>Reyting natijalari</h2>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Muqobil nomi</th>
            <th>Turi</th>
            <th>Mamlakat / Viloyat</th>
            <th>Closeness coefficient</th>
        </tr>
    </thead>
    <tbody>
        @foreach($session->final_rankings ?? [] as $r)
        @php $alt = $session->alternatives->find($r['alternative_id']); @endphp
        <tr>
            <td class="{{ $r['rank'] <= 3 ? 'rank-'.$r['rank'] : '' }}">{{ $r['rank'] }}</td>
            <td>{{ $alt?->getLocalizedTitle() ?? '—' }}</td>
            <td>
                @if($alt)
                    <span class="{{ $alt->type === 'local' ? 'badge-local' : 'badge-foreign' }}">
                        {{ $alt->type === 'local' ? 'Mahalliy' : 'Xorijiy' }}
                    </span>
                @endif
            </td>
            <td>{{ $alt?->country ?? $alt?->region ?? '—' }}</td>
            <td><strong>{{ number_format($r['closeness_coefficient'] ?? $r['score'] ?? 0, 4) }}</strong></td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- Gap tahlil --}}
<h2>Farq tahlili (mahalliy vs xorijiy)</h2>
<table>
    <thead>
        <tr>
            <th>Mezon</th>
            <th>Mahalliy o'rtacha</th>
            <th>Xorijiy o'rtacha</th>
            <th>Farq</th>
        </tr>
    </thead>
    <tbody>
        @foreach($comparisonData['criteria_comparison'] ?? [] as $row)
        <tr>
            <td>{{ $row['criteria'] }}</td>
            <td>{{ $row['local_avg'] }}</td>
            <td>{{ $row['foreign_avg'] }}</td>
            <td>{{ $row['gap'] > 0 ? '+' : '' }}{{ $row['gap'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    Qaror qabul qilish tizimi &nbsp;|&nbsp; {{ now()->format('d.m.Y H:i') }}
</div>
</body>
</html>