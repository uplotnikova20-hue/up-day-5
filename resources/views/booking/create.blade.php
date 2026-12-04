@extends('welcome')
@section('title', 'Оформление заявки')
@section('content')
<div class="row">
    <div class="col">
        <div class="card">
            <h3 class="mb-4">Оформление заявки на бронирование</h3>
            <form action="{{ route('booking.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Выберите помещение *</label>
                    <select name="room_id" class="form-select @error('room_id') is-invalid @enderror" required>
                        <option value="">— Выберите помещение —</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                {{ $room->name }} ({{ ['auditorium'=>'Аудитория','coworking'=>'Коворкинг','cinema'=>'Кинозал'][$room->type] }}, вместимость: {{ $room->capacity }} чел.)
                            </option>
                        @endforeach
                    </select>
                    @error('room_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Желаемая дата начала конференции *</label>
                    <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}" required>
                    @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Способ оплаты *</label>
                    <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                        <option value="">— Выберите —</option>
                        <option value="card">Банковская карта</option>
                        <option value="cash">Наличные</option>
                        <option value="invoice">Счёт на оплату</option>
                    </select>
                    @error('payment_method') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100">Отправить заявку</button>
                <a href="{{ route('dashboard') }}" class="btn btn-link w-100">Отмена</a>
            </form>
        </div>
    </div>
</div>
@endsection