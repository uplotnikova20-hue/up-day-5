@extends('welcome')
@section('title', 'Личный кабинет')
@section('content')
<h2 class="mb-4">Личный кабинет</h2>
<a href="{{ route('booking.create') }}" class="btn btn-success mb-4"><i class="bi bi-plus-circle"></i> Оформить новую заявку</a>

<div class="card mb-4">
    <div class="card-header bg-white"><h5 class="mb-0">Мои заявки на бронирование</h5></div>
    <div class="card-body">
        @forelse($bookings as $booking)
            <div class="border rounded p-3 mb-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $booking->room->name }}</strong>
                        <span class="badge bg-secondary ms-2">{{ ['auditorium'=>'Аудитория','coworking'=>'Коворкинг','cinema'=>'Кинозал'][$booking->room->type] }}</span><br>
                        <small class="text-muted">
                            Дата: {{ \Carbon\Carbon::parse($booking->start_date)->format('d.m.Y') }} |
                            Оплата: {{ ['card'=>'Карта','cash'=>'Наличные','invoice'=>'Счёт'][$booking->payment_method] }}
                        </small>
                    </div>
                    <span class="badge status-{{ $booking->status }}">
                        {{ ['new'=>'Новая','scheduled'=>'Мероприятие назначено','completed'=>'Мероприятие завершено'][$booking->status] }}
                    </span>
                </div>
                @if($booking->status === 'completed' && $booking->reviews->isEmpty())
                    <hr>
                    <form action="{{ route('review.store') }}" method="POST" class="mt-2">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                        <div class="mb-2">
                            <textarea name="text" class="form-control" placeholder="Ваш отзыв (мин. 10 символов)" required></textarea>
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <select name="rating" class="form-select w-auto">
                                <option value="5">5</option><option value="4">4</option>
                                <option value="3">3</option><option value="2">2</option>
                                <option value="1">1</option>
                            </select>
                            <button class="btn btn-sm btn-primary">Оставить отзыв</button>
                        </div>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-muted">У вас пока нет заявок.</p>
        @endforelse
    </div>
</div>

@if($reviews->isNotEmpty())
<div class="card">
    <div class="card-header bg-white"><h5 class="mb-0">Мои отзывы</h5></div>
    <div class="card-body">
        @foreach($reviews as $review)
            <div class="border rounded p-3 mb-2">
                <strong>{{ $review->booking->room->name }}</strong>
                <span class="badge bg-warning text-dark">{{ '⭐' . $review->rating }}</span>
                <p class="mb-0 mt-2">{{ $review->text }}</p>
                <small class="text-muted">{{ $review->created_at->format('d.m.Y H:i') }}</small>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection