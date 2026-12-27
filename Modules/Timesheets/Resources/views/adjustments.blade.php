@extends('timesheets::layout')
@section('title', 'Điều chỉnh giờ (MF-04)')
@section('content')
    <p><b>Dữ liệu giờ đã duyệt là dữ liệu giả</b>, chờ phần duyệt giờ (MF-03).</p>
    <button class="primary" onclick="send('/demo')">Tạo dữ liệu giả</button>
    <p id="msg" role="alert" style="color:#b00"></p>
    @foreach ($days as $d)
        <section class="panel">
        <p>Dòng #{{ $d->id }} · {{ $d->work_date }} · gốc <b>{{ $d->minutes }}</b> phút · sau điều chỉnh <b>{{ $d->total }}</b> phút · hóa đơn: {{ $d->invoice_ref ?? 'chưa có' }}</p>
        @foreach ($d->adjustments as $a)
            <p>Phiếu #{{ $a->id }}: {{ $a->delta_minutes }} phút, {{ $a->reason }}, {{ $a->status }} @if ($a->invoicing_status) (Invoicing: {{ $a->invoicing_status }}) @endif
                @if ($a->status === 'pending' && $d->manager_ref === $me)
                    <button class="primary" onclick="send('/{{ $a->id }}/decision', {decision: 'approved'})">Duyệt</button>
                    <button class="primary" onclick="send('/{{ $a->id }}/decision', {decision: 'rejected'})">Từ chối</button>
                @endif
            </p>
        @endforeach
        @if ($d->employee_ref === $me)
            <input id="m{{ $d->id }}" type="number" placeholder="Số phút, ví dụ -15">
            <input id="r{{ $d->id }}" placeholder="Lý do" maxlength="500">
            <button class="primary" onclick="send('/days/{{ $d->id }}', {delta_minutes: m{{ $d->id }}.value, reason: r{{ $d->id }}.value})">Gửi yêu cầu</button>
        @endif
        </section>
    @endforeach
    <script>
        async function send(path, body = {}) {
            const res = await fetch('/modules/timesheets/adjustments' + path, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                body: JSON.stringify(body)
            });
            if (res.ok) return location.reload();
            msg.textContent = res.status + ': ' + ((await res.json()).message || 'Lỗi');
        }
    </script>
@endsection
