@extends('layouts.app')
@section('title', __('messages.edit_user'))
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Foydalanuvchilar</a></li>
    <li class="breadcrumb-item active">{{ __('messages.tahrirlash') }}</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
    <div class="card-base">
        <div class="card-header-bar">
            <h6><i class="bi bi-pencil me-2 text-warning"></i>{{ $user->name }} — tahrirlash</h6>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf @method('PUT')
                @include('users._form', ['isEdit' => true])
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-warning text-dark">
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