@extends('welcome')
@section('title', 'Панель администратора')
@section('content')
<h2 class="mb-4">Панель администратора — Заявки на бронирование</h2>
<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Пользователь</th><th>Помещение</th>
                    <th>Дата начала</th><th>Оплата</th><th>Статус</th><th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>
                    <td>{{ $booking->user->fio }}<br><small class="text-muted">{{ $booking->user->login }}</small></td>
                    <td>{{ $booking->room->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d.m.Y') }}</td>
                    <td>{{ ['card'=>'Карта','cash'=>'Наличные','invoice'=>'Счёт'][$booking->payment_method] }}</td>
                    <td>
                        <span class="badge status-{{ $booking->status }}">
                            {{ ['new'=>'Новая','scheduled'=>'Мероприятие назначено','completed'=>'Мероприятие завершено'][$booking->status] }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('admin.booking.status', $booking->id) }}" method="POST" class="d-flex gap-1">
                            @csrf @method('PUT')
                            <select name="status" class="form-select form-select-sm">
                                <option value="new" {{ $booking->status=='new'?'selected':'' }}>Новая</option>
                                <option value="scheduled" {{ $booking->status=='scheduled'?'selected':'' }}>Мероприятие назначено</option>
                                <option value="completed" {{ $booking->status=='completed'?'selected':'' }}>Мероприятие завершено</option>
                            </select>
                            <button class="btn btn-sm btn-primary">Изменить</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">Заявок пока нет</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection