@extends('timesheets::layout')
@section('title', 'Bộ đếm giờ (MF-02)')
@section('content')
    <p>Giờ hiển thị theo giờ Việt Nam.</p>
    <section class="panel">
    <label for="task">Mã công việc</label>
    <input id="task" placeholder="Mã task, ví dụ TASK-A" maxlength="100">
    <button class="primary" onclick="send('', {task_ref: task.value})">Bắt đầu</button>
    <p id="msg" role="alert" style="color:#b00"></p>
    <div class="scroll"><table>
        <tr><th>Task</th><th>Bắt đầu</th><th>Dừng</th><th>Thời lượng theo ngày (giờ VN)</th><th>Trạng thái</th><th></th></tr>
        @foreach ($timers as $t)
            <tr>
                <td>{{ $t->task_ref }}</td><td>{{ $t->started_at }}</td>
                <td>{{ $t->stopped_at }}</td><td>
                    @if ($t->stopped_at)
                        @foreach (\Modules\Timesheets\Services\TimerService::parts($t->started_at, $t->stopped_at) as $p)
                            <div>{{ $p['date'] }}: {{ intdiv($p['seconds'], 60) }} phút {{ $p['seconds'] % 60 }} giây</div>
                        @endforeach
                    @endif
                </td><td>{{ $t->status }}</td>
                <td>
                    @if ($t->status === 'running')
                        <button class="primary" onclick="send('/{{ $t->id }}/stop')">Dừng</button>
                    @elseif ($t->status === 'stopped')
                        <button class="primary" onclick="send('/{{ $t->id }}/confirm')">Xác nhận</button>
                    @endif
                </td>
            </tr>
        @endforeach
    </table></div>
    </section>
    <script>
        async function send(path, body = {}) {
            try {
                const res = await fetch('/modules/timesheets/timers' + path, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    body: JSON.stringify(body)
                });
                if (res.ok) return location.reload();
                msg.textContent = res.status + ': ' + ((await res.json()).message || 'Lỗi');
            } catch (e) {
                msg.textContent = 'Mất kết nối. Tải lại trang rồi thử lại.';
            }
        }
    </script>
@endsection
