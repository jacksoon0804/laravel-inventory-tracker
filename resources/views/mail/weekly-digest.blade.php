<x-mail::message>
# Laravel Inventory Tracker — weekly digest

Total audits this week: {{ $totalAudits }}

@foreach ($rows as $r)
- **{{ $r['label'] }}**: {{ $r['audits'] }} audit(s), avg perf {{ $r['avg_perf'] }}
@endforeach

Thanks,<br>
Laravel Inventory Tracker
</x-mail::message>
