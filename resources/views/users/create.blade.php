@extends('layouts.app')
@section('title', 'Foydalanuvchi qo\'shish')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Foydalanuvchilar</a></li>
    <li class="breadcrumb-item active">{{ __('messages.new_user') }}</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
    <div class="card-base">
        <div class="card-header-bar">
            <h6><i class="bi bi-person-plus me-2 text-primary"></i>{{ __('messages.new_user') }}</h6>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                @include('users._form')
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Saqlash
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Bekor qilish</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection